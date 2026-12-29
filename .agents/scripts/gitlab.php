<?php

declare(strict_types=1);

/*
 * GitLab team checks. ci uses only GitLab's predefined variables. report, draft,
 * trace, resume and sync require --snapshot=FILE or explicit --live via glab.
 * No local writes. Only sync --live --apply=REVIEWED_DIGEST can edit one issue.
 * See scripts/README.md for the required independent checks and approvals.
 */

require_once __DIR__.'/lib.php';
require_once __DIR__.'/gitlab-api.php';

function ensure(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function number(string $value): int
{
    ensure((string) (int) $value === $value && (int) $value > 0, 'Expected a positive numeric ID.');

    return (int) $value;
}

function field(string $text, string $name): string
{
    $matches = preg_match_all('/^'.preg_quote($name, '/').':[ \t]*([^\r\n]*)/mi', $text, $rows);
    $value = trim($rows[1][0] ?? '');
    ensure($matches === 1 && $value !== '' && !str_contains($value, '<'), "Missing, duplicate or unfinished $name field.");

    return $value;
}

function branchItem(string $branch, ?int $iid, ?string $work = null): string
{
    [$type, $stem] = array_pad(explode('/', $branch, 2), 2, '');
    $work ??= $stem;
    $suffix = substr($stem, strlen($work));
    ensure(in_array($type, ['feat', 'fix', 'hotfix', 'refactor', 'chore', 'ci', 'docs'], true)
        && str_starts_with($stem, $work) && ($suffix === '' || ($type === 'chore' && $suffix === '-close')
            || ($type === 'hotfix' && preg_match('/^-(?:merge-back|[2-9]|[1-9]\d+)$/D', $suffix))),
        'MR work item and branch disagree.');
    ensure(preg_match('/^(\d{4})(\d\d)(\d\d)-(.+)$/D', $work, $m) && checkdate((int) $m[2], (int) $m[3], (int) $m[1])
        && (preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $m[4])
            || ($type === 'chore' && preg_match('/^release-[A-Za-z0-9]+(?:[.-][A-Za-z0-9]+)*$/D', $m[4]))),
        'Expected type/YYYYMMDD-slug on the source branch.');
    $linked = preg_match('/^gl(\d+)(?:-|$)/', $m[4], $issue);
    ensure($iid === null ? !$linked : ($linked && $issue[1] === (string) $iid && str_starts_with($m[4], "gl$iid-")),
        'Branch must carry exactly the linked issue IID, for example feat/20261229-gl42-invoices.');

    return $work;
}

function criteria(string $value): array
{
    ensure((bool) preg_match('/^AC-[1-9]\d*(?:,\s*AC-[1-9]\d*)*$/D', $value), 'Expected a comma-separated list of AC IDs.');
    $ids = preg_split('/,\s*/', $value);
    ensure(count($ids) === count(array_unique($ids)), 'Duplicate acceptance criterion.');
    sort($ids, SORT_NATURAL);

    return $ids;
}

function issueCriteria(string $text): array
{
    $ids = $tasks = $covered = [];
    foreach (explode("\n", $text) as $line) {
        $line = trim($line);
        if (str_starts_with($line, '- AC-')) {
            ensure(preg_match('/^- (AC-[1-9]\d*): [^<]+$/D', $line, $m) && !isset($ids[$m[1]]), 'Duplicate or unfinished issue criterion.');
            $ids[$m[1]] = true;
        } elseif (str_starts_with($line, '- T-')) {
            ensure(preg_match('/^- (T-[1-9]\d*) \[([^\]]+)\]: [^<]+$/D', $line, $m) && !isset($tasks[$m[1]]), 'Duplicate or unfinished issue task.');
            $tasks[$m[1]] = true;
            foreach (criteria($m[2]) as $ac) {
                $covered[$ac] = true;
            }
        }
    }
    ensure($ids && !array_diff_key($ids, $covered) && !array_diff_key($covered, $ids), 'Issue task coverage is missing or references unknown criteria.');

    return criteria(implode(', ', array_keys($ids)));
}

function mrTrace(string $path, string $branch, string $body, ?int $expected = null): array
{
    ensure(!preg_match('~\b(?:clos(?:e[sd]?|ing)|fix(?:e[sd])?|resolv(?:e[sd]?|ing)|implement(?:s|ed)?)\b[ \t:]+(?:[\w./:-]*#\d+|https?://\S+/issues/\d+)~i', $body),
        'Use a neutral issue reference. Check closing patterns and commits independently.');
    $link = field($body, 'Issue');
    $iid = null;
    if (preg_match('~^'.preg_quote($path, '~').'#([1-9]\d*)$~D', $link, $m)) {
        $iid = number($m[1]);
    } else {
        ensure($expected === null && preg_match('/^N\/A - \S.+$/D', $link), 'Expected a project-qualified issue in this GitLab project.');
    }
    ensure($expected === null || $expected === $iid, 'MR references a different issue.');
    branchItem($branch, $iid, field($body, 'Work item'));
    field($body, 'Tests');
    $acs = field($body, 'Criteria');

    return $iid === null && preg_match('/^N\/A - \S.+$/D', $acs) ? [] : criteria($acs);
}

function checkPipeline(): void
{
    ensure(getenv('CI_PIPELINE_SOURCE') === 'merge_request_event', 'Expected a merge request pipeline.');
    $path = (string) getenv('CI_MERGE_REQUEST_PROJECT_PATH');
    $body = (string) getenv('CI_MERGE_REQUEST_DESCRIPTION');
    ensure($path !== '' && $body !== '' && getenv('CI_MERGE_REQUEST_DESCRIPTION_IS_TRUNCATED') !== 'true'
        && (getenv('CI_MERGE_REQUEST_DESCRIPTION_IS_TRUNCATED') === 'false' || strlen($body) < 2700),
        'Missing or truncated MR description. Shorten it and link reviewed evidence.');
    mrTrace($path, (string) getenv('CI_MERGE_REQUEST_SOURCE_BRANCH_NAME'), $body);
    echo "MR trace fields match the branch. Check issue, tests and reviews separately.\n";
}

function requireTracker(string $url): void
{
    $overview = read(agentsDir().'/context/project-overview.md');
    ensure(!isScaffold(agentsDir()) && (frontmatter($overview)['status'] ?? null) === 'approved', 'Requires an approved project overview.');
    foreach (['Planning source' => 'external', 'Planning agreement' => "GitLab $url"] as $label => $expected) {
        $count = preg_match_all('/^\|[ \t]*'.$label.'[ \t]*\|([^|\n]+)\|/m', $overview, $matches);
        $value = trim($matches[1][0] ?? '');
        ensure($count === 1 && ($value === $expected || ($label === 'Planning agreement' && str_starts_with($value, "$expected "))),
            'GitLab must be the approved external planning source at this exact project URL.');
    }
}

function flow(object $issue): string
{
    ensure(array_is_list($issue->labels) && count(array_filter($issue->labels, 'is_string')) === count($issue->labels), 'Invalid issue labels.');
    $states = array_intersect($issue->labels, ['flow-ready', 'flow-active', 'flow-blocked', 'flow-review', 'flow-done']);
    ensure(count($states) <= 1, 'Conflicting board states. Reconcile the issue before continuing.');

    return $states ? substr(reset($states), 5) : 'candidate';
}

function sprintLabel(object $issue): string
{
    $sprints = preg_grep('/^sprint-\d+$/iD', $issue->labels);
    ensure(!preg_grep('/^sprint-[1-9]\d*$/D', $sprints, PREG_GREP_INVERT),
        'Unsupported sprint label. Use the connector for zero-padded or nonstandard labels.');
    ensure(count($sprints) <= 1, 'Conflicting sprint labels. Reconcile the selection.');

    return $sprints ? reset($sprints) : '';
}

function reportTeam(GitLabSource $source): void
{
    $issues = $source->rows('issues', '/issues?scope=all&state=all&labels=agent-delivery&order_by=relative_position&sort=asc&per_page=100');
    $boards = $source->rows('boards', '/boards?per_page=100', true);
    $milestones = $source->rows('milestones', '/milestones?per_page=100', true);
    $iterations = $source->rows('iterations', '/iterations?state=all&per_page=100', true);
    $lines = ["# GitLab · $source->path · $source->asOf", '', 'Visible agent-delivery issues in relative position order. Closed and done are tracker states only.'];
    foreach (['Boards' => $boards, 'Project milestones' => $milestones, 'Iterations' => $iterations] as $label => $rows) {
        $lines[] = "- $label · ".($rows === null ? 'access unverified' : count($rows).' visible');
    }
    $lines[] = "\n## Backlog and progress";
    $iids = $periods = [];
    $wip = $blocked = $closed = $hidden = 0;
    foreach ($issues as $issue) {
        ensure(($issue->project_id ?? null) === $source->id && is_int($issue->iid ?? null) && $issue->iid > 0
            && !isset($iids[$issue->iid]) && is_array($issue->labels ?? null) && in_array('agent-delivery', $issue->labels, true)
            && in_array($issue->state ?? null, ['opened', 'closed'], true), 'Invalid, duplicate or out-of-scope issue.');
        $iids[$issue->iid] = true;
        if (($issue->confidential ?? true) !== false) {
            $hidden++;
            continue;
        }
        $flow = flow($issue);
        $state = $issue->state === 'closed' ? 'closed' : $flow;
        $closed += (int) ($state === 'closed');
        $wip += (int) in_array($state, ['active', 'blocked', 'review'], true);
        $blocked += (int) ($state === 'blocked');
        $period = [];
        $sprint = sprintLabel($issue);
        if ($sprint !== '') {
            $period[] = $sprint;
            $periods[$sprint][$state][] = "#$issue->iid";
        }
        foreach (['iteration', 'milestone'] as $kind) {
            if (isset($issue->$kind)) {
                $id = $issue->$kind->id ?? null;
                ensure(is_int($id) && $id > 0, 'Missing sprint or milestone ID.');
                $period[] = "$kind $id";
                $periods["$kind $id"][$state][] = "#$issue->iid";
            }
        }
        $assigned = count($issue->assignees ?? []) === 1 ? 'assigned' : 'check owner';
        $lines[] = "- [#$issue->iid]($source->url/-/issues/$issue->iid) · $state · $assigned · ".(implode(' · ', $period) ?: 'no visible period');
    }
    $lines[] = "\nReported WIP $wip (includes $blocked blocked) · closed $closed · restricted records omitted $hidden";
    $lines[] = "\n## Sprint and milestone membership";
    foreach ($periods as $key => $states) {
        foreach ($states as $state => $members) {
            $lines[] = "- $key · $state · ".implode(', ', $members);
        }
    }
    $lines[] = "\nCheck the sprint goal, owner capacity, board visibility, handoffs and release evidence before acting.";
    echo implode("\n", $lines)."\n";
}

/** Compute a narrow patch and its approval boundary. Avoid replacing unrelated labels or fields. */
function synchronize(GitLabSource $source, object $issue, string $change, ?string $apply, bool $verify): void
{
    $iid = $issue->iid;
    $patch = [];
    $current = flow($issue);
    $sprint = sprintLabel($issue);
    $version = $issue->lock_version ?? null;
    foreach (['milestone', 'iteration'] as $kind) {
        if (isset($issue->$kind)) {
            ensure(is_int($issue->$kind->id ?? null) && $issue->$kind->id > 0, 'Malformed period ID.');
        }
    }
    $guard = [$source->offline, $source->url, $source->id, $iid, $change, $issue->updated_at, $version, $issue->description, $issue->labels,
        $issue->assignees, $issue->milestone->id ?? null, $issue->iteration->id ?? null, $issue->state];
    $connectorOnly = false;
    if (preg_match('/^(?:flow=(?:candidate|ready|active|blocked|review|done)|sprint=(?:0|[1-9]\d*))$/D', $change)) {
        [$kind, $wanted] = explode('=', $change);
        $before = $kind === 'flow' ? ($current === 'candidate' ? '' : "flow-$current") : $sprint;
        $target = in_array($wanted, ['candidate', '0'], true) ? '' : "$kind-$wanted";
        $matched = $before === $target;
        if ($before !== '') {
            $patch['remove_labels'] = $before;
        }
        if ($target !== '' && !$matched && !$verify) {
            $patch['add_labels'] = $target;
            $labels = $source->rows('labels', '/labels?per_page=100');
            $matches = array_keys(array_map(fn ($row) => $row->name ?? null, $labels), $target, true);
            ensure(count($matches) === 1, 'Missing board label or ambiguous name. Obtain approval to configure the board separately.');
            $guard[] = $matches[0];
        }
    } elseif (preg_match('/^(milestone|iteration)=(0|[1-9]\d*)$/D', $change, $m)) {
        $kind = $m[1];
        $target = $m[2] === '0' ? 0 : number($m[2]);
        $connectorOnly = $kind === 'iteration';
        ensure(property_exists($issue, $kind), 'Period visibility unknown. Check capabilities before selecting a sprint.');
        $before = $issue->$kind->id ?? 0;
        $matched = $before === $target;
        if ($target && !$matched) {
            $periods = $source->rows($kind.'s', '/'.$kind.'s?per_page=100'.($connectorOnly ? '&state=opened' : '&state=active'));
            $period = $periods[$target] ?? null;
            ensure($period && in_array($period->state ?? null, ['active', 'opened', 'current', 'upcoming', 1, 2], true),
                'Target period missing, unavailable or closed. Verify the selection.');
            $guard[] = [$period->id, $period->start_date ?? null, $period->due_date ?? null, $period->updated_at ?? null];
        }
        $patch[$kind.'_id'] = $target;
    } elseif (preg_match('/^writer=([a-z][a-z0-9-]{0,39}):([a-z][a-z0-9-]{0,39})$/D', $change, $m)) {
        [, $from, $to] = $m;
        ensure(($from === 'none') !== ($to === 'none'), 'Claim or release separately. Never take over another writer.');
        $writer = field($issue->description, 'Writer');
        $before = $writer;
        $matched = $writer === $to;
        ensure($matched || $writer === $from, 'Writer conflict. Stop and reconcile both sessions.');
        ensure(count($issue->assignees) === 1, 'Confirm one accountable assignee before changing the session.');
        if (!$matched && !$verify) {
            ensure(is_int($version) && $version >= 0, 'No issue lock version. Use the agreed serialized handoff procedure.');
            ensure(!preg_match('~^\s*/[a-z]~mi', $issue->description), 'Review GitLab quick actions manually before editing this description.');
        }
        $patch['description'] = preg_replace('/^Writer:[ \t]*[^\r\n]*/mi', "Writer: $to", $issue->description);
    } else {
        throw new RuntimeException('Use flow=STATE, sprint=NUMBER, milestone=ID, iteration=ID or writer=FROM:TO.');
    }

    if ($verify || $matched) {
        ensure($matched, 'Remote state does not match. Reconcile before any further write.');
        ensure($apply === null, 'Target already reached. No write. Verify the actor and revision before continuing.');
        echo "Observed $source->path#$iid $change target state. No write. Check actor, revision and unrelated changes separately.\n";

        return;
    }

    $digest = hash('sha256', json_encode($guard, JSON_THROW_ON_ERROR));
    if ($apply === null) {
        $before = $before ?: 'none';
        echo "Proposed $source->path#$iid · current $before → $change · revision $digest\n";
        echo $connectorOnly ? "Use the approved work item connector with verified global IDs, then --verify.\n"
            : "Preview only. Independent review and approval of this action and target are required.\n";

        return;
    }
    ensure(!$connectorOnly, 'Iteration edits require the work item connector.');
    ensure(hash_equals($digest, $apply), 'Stale issue, target period or action. Review a new proposal.');
    try {
        if (is_int($version)) {
            $patch['lock_version'] = $version;
        }
        $after = $source->update($iid, $patch);
        $labels = array_values(array_diff($issue->labels, [$patch['remove_labels'] ?? null]));
        if (isset($patch['add_labels'])) {
            $labels[] = $patch['add_labels'];
        }
        sort($labels);
        sort($after->labels);
        ensure($labels === $after->labels && $issue->assignees == $after->assignees
            && $after->description === ($patch['description'] ?? $issue->description)
            && ($issue->title ?? null) === ($after->title ?? null)
            && ($after->iteration->id ?? null) === ($issue->iteration->id ?? null)
            && property_exists($issue, 'iteration') === property_exists($after, 'iteration')
            && property_exists($issue, 'milestone') === property_exists($after, 'milestone')
            && ($after->milestone->id ?? 0) === ($patch['milestone_id'] ?? $issue->milestone->id ?? 0)
            && ($version === null || ($after->lock_version ?? null) === $version + (int) isset($patch['description'])),
            'Concurrent or incomplete update.');
        echo "Updated $source->path#$iid · $change confirmed by readback. Check the board and audit history.\n";
    } catch (Throwable) {
        throw new RuntimeException('Update outcome unknown or conflicting. Re-read the issue and audit history. Do not retry automatically.');
    }
}

function checkResume(GitLabSource $source, object $issue, string $branch, string $work, string $writer): void
{
    ensure($writer !== 'none' && preg_match('/^[a-z][a-z0-9-]{0,39}$/D', $writer)
        && field($issue->description, 'Writer') === $writer && count($issue->assignees) === 1, 'Writer or assignment mismatch.');
    $checkpoint = field($issue->description, 'Checkpoint');
    $recovery = field($issue->description, 'Recovery');
    $map = read(agentsDir().'/context/repository-map.md');
    ensure(preg_match_all('/^\| Runtime policy [^|]+\| ([^|]+) \|/m', $map, $policy) === 1
        && in_array($policy[1][0], ['git', 'local', 'external'], true), 'Unknown runtime policy.');
    $git = $policy[1][0] === 'git';
    ensure($git ? $recovery === "$source->url/-/blob/$checkpoint/.agents/runtime/$work/status.md"
        : (preg_match('~^(?:https://[a-zA-Z0-9.-]+/|store:)[\w./-]+$~D', $recovery)
            && !str_contains($recovery, '.agents/runtime')), 'Shared recovery evidence required.');
    foreach (['symbolic-ref --short HEAD' => $branch, 'rev-parse HEAD' => $checkpoint] as $command => $expected) {
        $line = exec('git -C '.escapeshellarg(dirname(agentsDir()))." $command", $unused, $exit);
        ensure($exit === 0 && $line === $expected, 'Branch or checkpoint mismatch. Do not resume.');
    }
    if ($git) {
        $file = "HEAD:.agents/runtime/$work/status.md";
        exec('git -C '.escapeshellarg(dirname(agentsDir())).' show '.escapeshellarg($file).' 2>&1', $lines, $exit);
        ensure($exit === 0, 'Cannot read the committed status.');
        $header = [];
        foreach ($lines as $line) {
            if (preg_match('/^##\s/', $line)) {
                break;
            }
            if (preg_match('/^- (Work item|Branch|Active session):\s*(.*)$/D', $line, $row)) {
                $header[$row[1]][] = trim($row[2]);
            }
        }
        foreach (['Work item' => $work, 'Branch' => $branch, 'Active session' => 'none'] as $key => $expected) {
            ensure(($header[$key] ?? []) === [$expected], 'Check the committed status, branch and outgoing Active session.');
        }
    }
    field($issue->description, 'Last gate');
    field($issue->description, 'Next');
    echo "Branch, head and writer match. Confirm access to the actual records and follow resume-task before editing.\n";
}

function traceReview(GitLabSource $source, object $issue, string $branch, string $work, int $mr, string $head, string $target): void
{
    $record = $source->one('mr', "/merge_requests/$mr");
    ensure(($record->iid ?? null) === $mr && ($record->source_project_id ?? null) === $source->id
        && ($record->target_project_id ?? null) === $source->id && ($record->source_branch ?? null) === $branch
        && ($record->target_branch ?? null) === $target && $target !== '' && ($record->state ?? null) === 'opened'
        && ($record->draft ?? true) === false, 'Check the MR identity, branches and readiness.');
    ensure(is_string($record->description ?? null) && field($record->description, 'Work item') === $work,
        'MR work item differs from the issue.');
    ensure(mrTrace($source->path, $branch, $record->description, $issue->iid) === issueCriteria($issue->description),
        'MR criteria differ from the issue and tasks.');
    ensure(preg_match('/^[0-9a-f]{40}(?:[0-9a-f]{24})?$/D', $head) && ($record->sha ?? null) === $head
        && ($record->head_pipeline->sha ?? null) === $head && ($record->head_pipeline->status ?? null) === 'success'
        && ($record->head_pipeline->project_id ?? null) === $source->id, 'Missing, failed or stale head pipeline.');
    echo "$source->path#$issue->iid → $branch → !$mr · pipeline succeeded on $head.\n";
    echo "Check independent review, required jobs, closing issues and current approvals before merge. No gate granted.\n";
}

function gitlabMain(array $args): void
{
    if ($args === ['ci']) {
        checkPipeline();

        return;
    }
    $options = $values = [];
    foreach ($args as $arg) {
        if (!str_starts_with($arg, '--')) {
            $values[] = $arg;
            continue;
        }
        ensure((bool) preg_match('/^--(?:(live|verify)|(snapshot|apply)=(.+))$/D', $arg, $m), 'Unknown option.');
        $key = $m[1] ?: $m[2];
        ensure(!isset($options[$key]), 'Duplicate option.');
        $options[$key] = $m[3] ?? true;
    }
    $command = $values[0] ?? '';
    $count = ['report' => 2, 'draft' => 3, 'trace' => 6, 'resume' => 4, 'sync' => 4];
    ensure(isset($count[$command]) && count($values) === $count[$command], 'See scripts/README.md for gitlab.php report, draft, sync, resume, trace or ci.');
    $url = $values[1];
    $live = isset($options['live']);
    $apply = $options['apply'] ?? null;
    $verify = isset($options['verify']);
    ensure($live !== isset($options['snapshot']), 'Select --live or --snapshot=FILE explicitly.');
    ensure(!$verify || ($command === 'sync' && !$apply), 'Only sync accepts --verify, separately from --apply.');
    ensure($apply === null || ($command === 'sync' && $live && preg_match('/^[a-f0-9]{64}$/D', $apply)), 'Only a reviewed live sync accepts --apply.');
    if ($live) {
        ensure(!getenv('CI'), 'Live tracker commands are disabled in CI.');
        requireTracker($url);
    }
    $source = new GitLabSource($url, $options['snapshot'] ?? null);
    if ($source->offline && !in_array($command, ['report', 'draft'], true)) {
        echo "Offline snapshot · $source->asOf. Confirm current evidence before acting.\n";
    }
    if ($command === 'report') {
        reportTeam($source);

        return;
    }
    $iid = number($values[2]);
    $issue = $source->issue($iid);
    if ($command === 'sync') {
        synchronize($source, $issue, $values[3], $apply, $verify);

        return;
    }
    $branch = field($issue->description, 'Branch');
    $work = branchItem($branch, $iid, preg_match('/^Work item:/mi', $issue->description)
        ? field($issue->description, 'Work item') : null);
    if ($command === 'resume') {
        checkResume($source, $issue, $branch, $work, $values[3]);
    } elseif ($command === 'trace') {
        traceReview($source, $issue, $branch, $work, number($values[3]), $values[4], $values[5]);
    } else {
        $ids = implode(', ', issueCriteria($issue->description));
        $template = read(agentsDir().'/skills/manage-gitlab/assets/Merge.md');
        echo str_replace(['<namespace/project#IID>', '<YYYYMMDD-glIID-slug>', '<AC-1, AC-2>'],
            ["$source->path#$iid", $work, $ids], $template);
    }
}

try {
    gitlabMain(array_slice($argv, 1));
} catch (Throwable $error) {
    $reason = $error instanceof RuntimeException ? $error->getMessage() : 'Invalid GitLab data. Verify input types, fields and access.';
    fwrite(STDERR, "gitlab: $reason\n");
    exit(1);
}
