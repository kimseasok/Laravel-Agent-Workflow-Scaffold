<?php

declare(strict_types=1);

/*
 * Read-only local UI handoff check. Never contacts Figma, Git or a runtime store.
 * --fingerprint --design=PATH
 * --plan --design=PATH [--status=PATH --current=REVISION]
 * --review --design=PATH [--status=PATH --current=REVISION --report=PATH --head=SHA]
 * Bracketed inputs are required in both Figma modes. One PATH may be - for stdin.
 */

require __DIR__.'/lib.php';

function uiStop(string $message, int $code = 1): never
{
    fwrite(STDERR, "check-ui: $message\n");
    exit($code);
}

function uiDocument(string $path): string
{
    if ($path !== '-' && (!is_file($path) || !is_readable($path))) {
        uiStop('Cannot read selected handoff file.', 2);
    }
    return read($path === '-' ? 'php://stdin' : $path);
}

function uiVisible(string $document): string
{
    return uiRecordText($document) ?? uiStop('Use standalone HTML comments and close comments and code fences.');
}

function uiValidDate(string $date): bool
{
    return preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $date, $parts)
        && checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]);
}

function uiHeader(string $document): string
{
    return explode("\n## ", $document, 2)[0];
}

function uiSection(string $document, string $title): string
{
    $parts = preg_split('/^## '.preg_quote($title, '/').'[ \t]*$/m', $document);
    if (count($parts) !== 2) {
        uiStop("Expected one $title section.");
    }
    return trim(preg_split('/^## /m', $parts[1], 2)[0]);
}

function uiValue(string $text): string
{
    $value = trim($text);
    if (uiUnresolved($value)) {
        uiStop('Missing evidence or unresolved placeholder.');
    }
    return $value;
}

// A real screen or state can start with a word such as "Open" or "Pending".
function uiLabel(string $value): string
{
    if (preg_match('~^(?:|-+|n/a|tbd|<.*>)$~iD', $value)) {
        uiStop('Missing screen or state label.');
    }
    return $value;
}

function uiField(string $section, string $label): string
{
    $pattern = str_replace(' ', '[ \t]+', preg_quote($label, '/'));
    preg_match_all('/^[-*+][ \t]+'.$pattern.'[ \t]*:[ \t]*([^\n]*)$/mi', $section, $matches);
    if (count($matches[1]) !== 1) {
        uiStop("Expected one $label field.");
    }
    return uiValue($matches[1][0]);
}

function uiTable(string $section, string $header): array
{
    $columns = explode(' | ', $header);
    $rows = [];
    foreach (explode("\n", $section) as $line) {
        $line = trim($line);
        if (!str_starts_with($line, '|')) {
            continue;
        }
        $row = array_map('trim', explode('|', substr($line, 1, -1)));
        if (!str_ends_with($line, '|') || count($row) !== count($columns)) {
            uiStop("Malformed table: $header");
        }
        $rows[] = $row;
    }
    if (count($rows) < 3 || array_shift($rows) !== $columns || preg_grep('/^:?-{3,}:?$/', array_shift($rows), PREG_GREP_INVERT)) {
        uiStop("Expected a populated table: $header");
    }
    return $rows;
}

function uiAlias(string $name): string
{
    if (!preg_match('/^[a-z0-9][a-z0-9_.-]*$/iD', uiValue($name))) {
        uiStop('Use distinct, safe reviewer and author aliases.');
    }
    return strtolower($name);
}

/** Both references must resolve to the latest dated entries, in review then decision order. */
function uiCheckHistory(string $status, string $approval, string $file, string $revision, string $digest): void
{
    $log = uiSection($status, 'Decisions, approvals and accepted risks');
    $latest = [];
    $ids = [];
    $lastDate = '';
    foreach (explode("\n", $log) as $line) {
        if (!preg_match('/^(?:[-*+][ \t]*)?(UX[ \t]+review|UI[ \t]+decision)\b/i', $line)) {
            continue;
        }
        if (!preg_match('/^- (UX review|UI decision): (.+)$/D', $line, $match)) {
            uiStop('Use the UI decision log format.');
        }
        $review = $match[1] === 'UX review';
        $fields = array_map('trim', explode('|', $match[2]));
        if (count($fields) !== 8) {
            uiStop('Expected eight fields per UX review or UI decision.');
        }
        [$id, $date, $result, $source, $version, $hash, $actor, $evidence] = $fields;
        $prefix = $review ? 'UX' : 'DEC';
        if (!preg_match('/^'.$prefix.'-[1-9][0-9]*$/D', $id) || isset($ids[$id])
            || !uiValidDate($date) || $date < $lastDate || !preg_match('/^[0-9a-f]{64}$/D', $hash)) {
            uiStop('Check UI record IDs, chronological dates and design digests.');
        }
        $ids[$id] = true;
        $lastDate = $date;
        $results = $review ? ['Pass', 'Failed', 'Blocked'] : ['Approved', 'Rejected', 'Withdrawn'];
        if (!in_array($result, $results, true) || $evidence === '' || preg_match('/<[^>]*>/', $evidence)) {
            uiStop('Use the recorded result and a nonempty evidence reference or decision.');
        }
        // Historical refusals can start with the user's actual word "Rejected".
        if ($result === 'Pass' || $result === 'Approved') {
            uiValue($evidence);
        }
        if ($review) {
            unset($latest['DEC']); // Any new review needs a fresh user decision.
        }
        $latest[$prefix] = [$id, $result, $source, $version, $hash, $actor];
    }
    $ux = uiField($approval, 'UX evidence');
    $decision = uiField($approval, 'Approval evidence');
    $reviewer = uiField($approval, 'UX reviewer');
    if (($latest['UX'] ?? null) !== [$ux, 'Pass', $file, $revision, $digest, $reviewer]
        || ($latest['DEC'] ?? null) !== [$decision, 'Approved', $file, $revision, $digest, $ux]) {
        uiStop('The latest UX review and user decision must match the approved file, revision and digest.');
    }
}

$options = [];
foreach (array_slice($argv, 1) as $arg) {
    if (!preg_match('/^--(?:(fingerprint|plan|review)|(design|status|current|report|head)=(.+))$/D', $arg, $match)) {
        uiStop('Unknown option. See check-ui.php in the scripts README.', 2);
    }
    $key = $match[1] ?: $match[2];
    if (isset($options[$key])) {
        uiStop("Duplicate --$key.", 2);
    }
    $options[$key] = $match[3] ?? true;
}
if (count(array_intersect(['plan', 'review', 'fingerprint'], array_keys($options))) !== 1 || !isset($options['design'])
    || count(array_keys($options, '-', true)) > 1) {
    uiStop('Choose one phase and --design=PATH. Use stdin at most once.', 2);
}

$mode = uiDesignMode(read(agentsDir().'/context/design-system.md'));
if ($mode === null) {
    uiStop('Confirm one UI design mode and source in design-system.md. No automatic fallback.');
}
$figma = $mode !== 'specification-only';
$required = ['design'];
if ($figma && !isset($options['fingerprint'])) {
    array_push($required, 'current', 'status');
    if (isset($options['review'])) {
        array_push($required, 'report', 'head');
    }
}
foreach ($required as $key) {
    if (!isset($options[$key])) {
        uiStop("Missing --$key for $mode.", 2);
    }
}
if (count($options) !== count($required) + 1) {
    uiStop('Unexpected options for this mode or phase.', 2);
}

$design = uiDocument($options['design']);
$visible = uiVisible($design);
$handoff = uiSection($visible, 'Visual handoff');
if (uiField($handoff, 'Mode') !== $mode) {
    uiStop('Design mode differs from the recorded project mode.');
}
$inventory = [];
foreach (uiTable(uiSection($visible, 'Screen inventory'), 'Screen | Route name and path | New or changed | Area | Flows') as $row) {
    $screen = uiLabel($row[0]);
    if (isset($inventory[$screen])) {
        uiStop('Duplicate screen in the inventory.');
    }
    $inventory[$screen] = true;
}
if (!$figma) {
    if (isset($options['fingerprint'])) {
        uiStop('Specification only needs no Figma fingerprint.', 2);
    }
    echo "Specification only. Check the written design, diagrams and rendered UI manually.\n";
    exit(0);
}

$header = uiHeader($visible);
$item = uiField($header, 'Work item');
if (!preg_match('/^\d{8}-[a-z0-9]+(?:-[a-z0-9]+)*$/D', $item)) {
    uiStop('Use the work item ID from the design header.');
}
$stage = uiField($header, 'Status');
if (!in_array($stage, ['Ready for G2', 'Ready for fix'], true)
    && !(str_starts_with($stage, 'Passed G2 on ') && uiValidDate(substr($stage, strlen('Passed G2 on '))))) {
    uiStop('Finalize the design before review or approval.');
}

$file = uiField($handoff, 'File');
$revision = uiField($handoff, 'Revision');
$designer = uiAlias(uiField($handoff, 'Designer'));
if (!preg_match('/^external:[a-z0-9][a-z0-9_.-]*$/iD', $file) || !preg_match('/^[a-z0-9][a-z0-9_.-]*$/iD', $revision)
    || in_array(strtolower($revision), ['latest', 'current', 'draft', 'head'], true)) {
    uiStop('Use a safe external file ID and a stable revision.');
}
$frames = [];
$covered = [];
foreach (uiTable($handoff, 'Screen | Criterion | Width | State | Frame') as [$screen, $criterion, $width, $state, $node]) {
    if (!isset($inventory[$screen]) || !preg_match('/^(?:AC|BUG)-[1-9][0-9]*$/D', $criterion)
        || !preg_match('/^[1-9][0-9]*$/D', $width) || !preg_match('/^[0-9]+:[0-9]+$/D', $node) || isset($frames[$node])) {
        uiStop('Check screen, criterion, width and unique Figma frame IDs.');
    }
    uiLabel($state);
    $frames[$node] = true;
    $covered[$screen] = true;
}
if (array_diff_key($inventory, $covered)) {
    uiStop('Missing frame coverage for an inventory screen.');
}
$start = uiField($handoff, 'Prototype start');
if (!isset($frames[$start]) && !($start === 'single-screen' && count($inventory) === 1)) {
    uiStop('A multi-screen prototype must start at a mapped frame.');
}

// Passing G2 changes the workflow status, not the design the user saw.
$parts = explode("\n## ", $design, 2);
$parts[0] = preg_replace('/^- Status: (?:Ready for fix|Ready for G2|Passed G2 on \d{4}-\d{2}-\d{2})$/m', '- Status:', $parts[0]);
$digest = hash('sha256', implode("\n## ", $parts));
if (isset($options['fingerprint'])) {
    echo "$digest\n";
    exit(0);
}
if ($options['current'] !== $revision) {
    uiStop('Current design revision differs. Revisit the design and approval.');
}

$status = uiVisible(uiDocument($options['status']));
if (uiField(uiHeader($status), 'Work item') !== $item) {
    uiStop('Approval belongs to another work item.');
}
$approval = uiSection($status, 'UI approval');
if (uiField($approval, 'Design digest') !== $digest) {
    uiStop('Design changed since approval.');
}
if (uiAlias(uiField($approval, 'UX reviewer')) === $designer || uiField($approval, 'UX result') !== 'Pass') {
    uiStop('Independent UX review must pass.');
}
if (uiField($approval, 'User decision') !== 'Approved') {
    uiStop('Explicit user approval required.');
}
uiCheckHistory($status, $approval, $file, $revision, $digest);

if (isset($options['review'])) {
    $report = uiVisible(uiDocument($options['report']));
    if (uiField(uiHeader($report), 'Work item') !== $item) {
        uiStop('Visual comparison belongs to another work item.');
    }
    $comparison = uiSection($report, 'Visual comparison');
    $range = uiField(uiHeader($report), 'Reviewed');
    $sha = '(?:[a-f0-9]{40}|[a-f0-9]{64})';
    if (!preg_match("/^$sha\\.\\.($sha)$/D", $range, $match) || $match[1] !== $options['head']
        || uiField($comparison, 'Design digest') !== $digest) {
        uiStop('Reviewed head or design digest is stale.');
    }
    $reviewer = uiAlias(uiField($comparison, 'Visual reviewer'));
    $authors = array_map('uiAlias', array_map('trim', explode(',', uiField($comparison, 'UI implementers'))));
    if ($reviewer === $designer || in_array($reviewer, $authors, true)) {
        uiStop('An independent visual reviewer is required.');
    }
    foreach (uiTable($comparison, 'Frame | Result | Evidence') as [$node, $result, $evidence]) {
        if (!isset($frames[$node]) || $result !== 'Pass') {
            uiStop('Unexpected, duplicate or failing frame comparison.');
        }
        uiValue($evidence);
        unset($frames[$node]);
    }
    if ($frames) {
        uiStop('Missing frame comparisons.');
    }
}
echo "UI handoff evidence passed for $mode. Verify actual access, approval and visual results independently.\n";
