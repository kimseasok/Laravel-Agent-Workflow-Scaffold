<?php

declare(strict_types=1);

/*
 * Runs dependency-free integration tests for the scaffold maintenance scripts.
 * It creates disposable repositories only under the system temporary directory and removes them when done.
 * It does not touch the network, database, git, or the repository under test.
 *
 *   php .agents/scripts/test-scripts.php
 */

require __DIR__.'/lib.php';

$scaffold = dirname(agentsDir());
$temporaryRoot = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR.'laravel-agent-workflow-tests-'.bin2hex(random_bytes(6));
if (! mkdir($temporaryRoot, 0700, true)) {
    testFail("Could not create $temporaryRoot");
}
register_shutdown_function(fn () => removeTestDirectory($temporaryRoot));

$tests = 0;
$failures = [];

test('dry run writes nothing', function () use ($scaffold, $temporaryRoot): void {
    $target = testDirectory($temporaryRoot, 'dry-run');
    $result = runPhp("$scaffold/.agents/scripts/install.php", [$target, '--dry-run', '--no-skills']);
    expect($result['exit'] === 0, $result['output']);
    expect(! file_exists("$target/.agents"), 'Dry run created .agents/.');
    expect(! file_exists("$target/AGENTS.md"), 'Dry run created AGENTS.md.');
}, $tests, $failures);

test('installer does not mistake mentions for integration', function () use ($scaffold, $temporaryRoot): void {
    $target = testDirectory($temporaryRoot, 'instruction-merge');
    file_put_contents("$target/AGENTS.md", "# Existing\n\nSee .agents/README.md someday.\n");
    file_put_contents("$target/CLAUDE.md", "# Existing\n\nThe literal text @AGENTS.md is discussed here, not imported.\n");
    file_put_contents("$target/README.md", "# Project\n\n# Developer notes\n");
    $result = runPhp("$scaffold/.agents/scripts/install.php", [$target, '--no-skills']);
    expect($result['exit'] === 0, $result['output']);
    expect(str_contains(read("$target/AGENTS.md"), '<!-- laravel-agent-workflow-scaffold:AGENTS.md -->'), 'AGENTS.md did not receive the scaffold marker.');
    expect(str_contains(read("$target/CLAUDE.md"), '<!-- laravel-agent-workflow-scaffold:CLAUDE.md -->'), 'CLAUDE.md did not receive the scaffold marker.');
}, $tests, $failures);

$installed = testDirectory($temporaryRoot, 'installed');
test('installer produces a consistent project and current skill copies', function () use ($scaffold, $installed): void {
    $result = runPhp("$scaffold/.agents/scripts/install.php", [$installed]);
    expect($result['exit'] === 0, $result['output']);
    expect(is_file("$installed/.agents/scaffold-manifest.json"), 'The scaffold upgrade baseline is missing.');
    expect(is_file("$installed/.claude/skills/apply-rules/.sync-manifest.json"), 'The generated skill manifest is missing.');
    $check = runPhp("$installed/.agents/scripts/check-agents.php", [], $installed);
    expect($check['exit'] === 0, $check['output']);
    $skills = runPhp("$installed/.agents/scripts/sync-skills.php", ['--check'], $installed);
    expect($skills['exit'] === 0, $skills['output']);
}, $tests, $failures);

test('upgrader previews and applies only unchanged scaffold files', function () use ($scaffold, $installed, $temporaryRoot): void {
    $newScaffold = testDirectory($temporaryRoot, 'new-scaffold');
    copyTestDirectory("$scaffold/.agents", "$newScaffold/.agents");
    copy("$scaffold/AGENTS.md", "$newScaffold/AGENTS.md");
    copy("$scaffold/CLAUDE.md", "$newScaffold/CLAUDE.md");

    $sourceReadme = "$newScaffold/.agents/README.md";
    file_put_contents($sourceReadme, "\nUpgrade fixture.\n", FILE_APPEND);
    $obsolete = '.agents/obsolete-fixture.txt';
    file_put_contents("$newScaffold/$obsolete", "temporary fixture\n");
    // Upgrade must preserve project-owned context even without the new guidance heading.
    $designContext = "$installed/.agents/context/design-system.md";
    $currentDesign = read($designContext);
    $earlierDesign = preg_replace('/^## Visual design agreement.*?(?=^## Brand)/ms', '', $currentDesign);
    expect($earlierDesign !== $currentDesign, 'Expected the new design guidance in the template.');
    file_put_contents($designContext, $earlierDesign);
    $targetContext = "$installed/.agents/context/product-context.md";
    file_put_contents($targetContext, "\nFilled project context fixture.\n", FILE_APPEND);
    file_put_contents("$newScaffold/.agents/context/product-context.md", "\nNew template fixture.\n", FILE_APPEND);
    $contextBefore = read($targetContext);
    $before = read("$installed/.agents/README.md");
    $preview = runPhp("$newScaffold/.agents/scripts/upgrade.php", [$installed, '--dry-run']);
    expect($preview['exit'] === 0, $preview['output']);
    expect(str_contains($preview['output'], 'update  .agents/README.md'), $preview['output']);
    expect(read("$installed/.agents/README.md") === $before, 'Dry-run changed the installed README.');

    $apply = runPhp("$newScaffold/.agents/scripts/upgrade.php", [$installed]);
    expect($apply['exit'] === 0, $apply['output']);
    expect(read("$installed/.agents/README.md") === read($sourceReadme), 'Upgrade did not apply the safe README update.');
    expect(read($targetContext) === $contextBefore, 'Upgrade changed project-owned context.');
    expect(read($designContext) === $earlierDesign, 'Upgrade rewrote earlier design decisions.');
    file_put_contents($designContext, $currentDesign);

    $targetApi = "$installed/.agents/rules/api.md";
    file_put_contents($targetApi, "\nLocal project edit.\n", FILE_APPEND);
    file_put_contents("$newScaffold/.agents/rules/api.md", "\nNew scaffold edit.\n", FILE_APPEND);
    file_put_contents($sourceReadme, "\nSecond scaffold edit.\n", FILE_APPEND);
    $readmeBeforeConflict = read("$installed/.agents/README.md");
    $conflict = runPhp("$newScaffold/.agents/scripts/upgrade.php", [$installed]);
    expect($conflict['exit'] === 1, "Expected an upgrade conflict.\n{$conflict['output']}");
    expect(str_contains($conflict['output'], '.agents/rules/api.md (local and upstream changes differ)'), $conflict['output']);
    expect(read("$installed/.agents/README.md") === $readmeBeforeConflict, 'A conflicting upgrade partially changed another file.');

    $keep = runPhp("$newScaffold/.agents/scripts/upgrade.php", [$installed, '--keep=.agents/rules/api.md']);
    expect($keep['exit'] === 0, $keep['output']);
    expect(str_contains(read($targetApi), 'Local project edit.'), 'Accepting the merge discarded the local edit.');
    $retry = runPhp("$newScaffold/.agents/scripts/upgrade.php", [$installed, '--dry-run']);
    expect($retry['exit'] === 0 && str_contains($retry['output'], 'Planned file changes: 0.'), $retry['output']);

    $manifest = read("$installed/.agents/scaffold-manifest.json");
    $beforeFailure = read("$installed/.agents/README.md");
    if (DIRECTORY_SEPARATOR !== '\\') {
        expect(chmod("$installed/$obsolete", 0751), 'Could not set the obsolete fixture permissions.');
    }
    unlink("$newScaffold/$obsolete");
    file_put_contents($sourceReadme, "\n[Missing](invalid-upgrade-fixture.md)\n", FILE_APPEND);
    $failure = runPhp("$newScaffold/.agents/scripts/upgrade.php", [$installed]);
    expect($failure['exit'] === 2 && str_contains($failure['output'], 'rolled back'), $failure['output']);
    expect(read("$installed/.agents/README.md") === $beforeFailure, 'Failed validation did not restore the file.');
    expect(read("$installed/.agents/scaffold-manifest.json") === $manifest, 'Failed validation advanced the baseline.');
    expect(read("$installed/$obsolete") === "temporary fixture\n", 'Failed validation did not restore the removed file.');
    clearstatcache(true, "$installed/$obsolete");
    if (DIRECTORY_SEPARATOR !== '\\') {
        expect((fileperms("$installed/$obsolete") & 0777) === 0751, 'Rollback did not restore file permissions.');
    }
}, $tests, $failures);

test('upgrader refuses a legacy installation without a baseline', function () use ($scaffold, $temporaryRoot): void {
    $legacy = testDirectory($temporaryRoot, 'legacy');
    mkdir("$legacy/.agents");
    $result = runPhp("$scaffold/.agents/scripts/upgrade.php", [$legacy, '--dry-run']);
    expect($result['exit'] === 2, "Expected exit 2.\n{$result['output']}");
    expect(str_contains($result['output'], 'no scaffold-manifest.json baseline'), $result['output']);
}, $tests, $failures);

test('upgrader rejects unsafe manifest paths', function () use ($scaffold, $temporaryRoot): void {
    $target = testDirectory($temporaryRoot, 'unsafe-manifest');
    mkdir("$target/.agents");
    $outside = "$target/outside.txt";
    file_put_contents($outside, "keep\n");
    $manifest = [
        'format' => 1,
        'source_fingerprint' => str_repeat('0', 64),
        'files' => ['.agents/../../outside.txt' => hash_file('sha256', $outside)],
    ];
    file_put_contents("$target/.agents/scaffold-manifest.json", json_encode($manifest));
    $result = runPhp("$scaffold/.agents/scripts/upgrade.php", [$target]);
    expect($result['exit'] === 2, "Expected exit 2.\n{$result['output']}");
    expect(read($outside) === "keep\n", 'Unsafe manifest path changed a file outside .agents/.');
}, $tests, $failures);

test('installed checker validates host root Markdown only when requested', function () use ($installed): void {
    file_put_contents("$installed/README.md", "# Project\n\n[Missing](does-not-exist.md)\n");
    $default = runPhp("$installed/.agents/scripts/check-agents.php", [], $installed);
    $result = runPhp("$installed/.agents/scripts/check-agents.php", ['--project-markdown'], $installed);
    unlink("$installed/README.md");
    expect($default['exit'] === 0, $default['output']);
    expect($result['exit'] === 1, "Expected exit 1.\n{$result['output']}");
    expect(str_contains($result['output'], 'README.md: broken link does-not-exist.md'), $result['output']);
}, $tests, $failures);

test('checker validates prompt contracts', function () use ($installed): void {
    $path = "$installed/.agents/prompts/plan-feature.md";
    $original = read($path);
    $changed = str_replace('workflow: feature-development', 'workflow: missing-workflow', $original);
    $changed = str_replace("\n## Related\n", "\n## Removed related fixture\n", $changed);
    file_put_contents($path, $changed);
    $result = runPhp("$installed/.agents/scripts/check-agents.php", [], $installed);
    file_put_contents($path, $original);
    expect($result['exit'] === 1, "Expected exit 1.\n{$result['output']}");
    expect(str_contains($result['output'], "workflow 'missing-workflow' doesn't exist"), $result['output']);
    expect(str_contains($result['output'], "missing required section 'Related'"), $result['output']);
}, $tests, $failures);

test('checker validates continuous rule numbering', function () use ($installed): void {
    $path = "$installed/.agents/rules/api.md";
    $original = read($path);
    $changed = preg_replace('/^- \*\*api\.12\*\*.*\n/m', '', $original, 1);
    expect(is_string($changed) && $changed !== $original, 'Could not create the rule numbering fixture.');
    file_put_contents($path, $changed);
    $result = runPhp("$installed/.agents/scripts/check-agents.php", [], $installed);
    file_put_contents($path, $original);
    expect($result['exit'] === 1, "Expected exit 1.\n{$result['output']}");
    expect(str_contains($result['output'], 'rules/api.md: rule numbers must be unique and continuous from 1'), $result['output']);
}, $tests, $failures);

test('skill targets cannot traverse symlinks', function () use ($installed, $temporaryRoot): void {
    if (DIRECTORY_SEPARATOR === '\\') {
        return;
    }
    $outside = testDirectory($temporaryRoot, 'outside');
    $link = "$installed/linked-out";
    expect(symlink($outside, $link), 'Could not create the symlink fixture.');
    $result = runPhp("$installed/.agents/scripts/sync-skills.php", ['--target=linked-out/skills'], $installed);
    expect($result['exit'] === 2, "Expected exit 2.\n{$result['output']}");
    expect(directoryEntriesForTest($outside) === [], 'The rejected target received files outside the repository.');

    $nestedTarget = "$installed/nested-target";
    mkdir($nestedTarget);
    expect(symlink($outside, "$nestedTarget/apply-rules"), 'Could not create the nested symlink fixture.');
    $nested = runPhp("$installed/.agents/scripts/sync-skills.php", ['--target=nested-target'], $installed);
    expect($nested['exit'] === 2, "Expected exit 2 for a symlinked skill folder.\n{$nested['output']}");
    expect(directoryEntriesForTest($outside) === [], 'The symlinked skill folder received files outside the repository.');
}, $tests, $failures);

test('skill sync removes only stale files recorded in its manifest', function () use ($installed): void {
    $source = "$installed/.agents/skills/apply-rules/references/obsolete.md";
    mkdir(dirname($source), 0777, true);
    file_put_contents($source, "# Temporary generated fixture\n");
    $first = runPhp("$installed/.agents/scripts/sync-skills.php", ['--target=generated-skills'], $installed);
    expect($first['exit'] === 0, $first['output']);
    $copy = "$installed/generated-skills/apply-rules/references/obsolete.md";
    expect(is_file($copy), 'The auxiliary source file was not copied.');
    unlink($source);
    rmdir(dirname($source));
    $second = runPhp("$installed/.agents/scripts/sync-skills.php", ['--target=generated-skills'], $installed);
    expect($second['exit'] === 0, $second['output']);
    expect(! file_exists($copy), 'The stale generated file was not removed.');
    $check = runPhp("$installed/.agents/scripts/sync-skills.php", ['--target=generated-skills', '--check'], $installed);
    expect($check['exit'] === 0, $check['output']);
}, $tests, $failures);

test('diagram arrows are separate from HTML comment validation', function () use ($installed): void {
    $path = "$installed/.agents/README.md";
    $original = read($path);
    file_put_contents($path, "\n```mermaid\nflowchart TD\n    A --> B\n```\n", FILE_APPEND);
    $valid = runPhp("$installed/.agents/scripts/check-agents.php", [], $installed);
    file_put_contents($path, "\n<!-- Unclosed comment\n", FILE_APPEND);
    $invalid = runPhp("$installed/.agents/scripts/check-agents.php", [], $installed);
    file_put_contents($path, $original);
    expect($valid['exit'] === 0, $valid['output']);
    expect($invalid['exit'] === 1 && str_contains($invalid['output'], 'unbalanced HTML comment'), $invalid['output']);
}, $tests, $failures);

test('checker rejects unknown rule namespaces', function () use ($installed): void {
    $path = "$installed/.agents/README.md";
    $original = read($path);
    file_put_contents($path, "\nInvalid fixture: `securty.1`.\n", FILE_APPEND);
    $result = runPhp("$installed/.agents/scripts/check-agents.php", [], $installed);
    file_put_contents($path, $original);
    expect($result['exit'] === 1, "Expected exit 1.\n{$result['output']}");
    expect(str_contains($result['output'], "unknown rule namespace 'securty'"), $result['output']);
}, $tests, $failures);

test('index checks concrete file locations and ignores placeholders', function () use ($installed): void {
    $index = "$installed/.agents/context/documentation-index.md";
    $original = read($index);
    $location = "$installed/Release notes.md";
    file_put_contents($location, "# Notes\n");
    file_put_contents($index, $original."\n| Notes | `Release notes.md` | writer | fixture |\n| Archive | N/A: no archive.md | writer | fixture |\n");
    $valid = runPhp("$installed/.agents/scripts/check-agents.php", [], $installed);
    unlink($location);
    file_put_contents($index, "| Guide | `AGENTS.md`, docs/guide.md | writer | fixture |\n", FILE_APPEND);
    $invalid = runPhp("$installed/.agents/scripts/check-agents.php", [], $installed);
    $setup = runPhp("$installed/.agents/scripts/check-agents.php", ['--setup'], $installed);
    file_put_contents($index, $original);
    expect($valid['exit'] === 0, $valid['output']);
    foreach ([$invalid, $setup] as $result) {
        expect($result['exit'] === 1 && str_contains($result['output'], 'broken link /Release notes.md')
            && str_contains($result['output'], 'broken link /docs/guide.md'), $result['output']);
    }
}, $tests, $failures);

test('UI readiness requires an explicit choice and cannot bypass Figma approval', function () use ($installed, $temporaryRoot): void {
    $context = "$installed/.agents/context/design-system.md";
    $original = read($context);
    $design = "$temporaryRoot/design.md";
    $sample = "## Screen inventory\n| Screen | Route name and path | New or changed | Area | Flows |\n"
        ."| --- | --- | --- | --- | --- |\n| Form | create /new | New | Tenant | Add |\n"
        ."\n## Visual handoff\n- Mode: specification-only\n";
    file_put_contents($design, $sample);
    $args = ['--plan', "--design=$design"];
    $script = "$installed/.agents/scripts/check-ui.php";
    $missing = runPhp($script, $args, $installed);
    $configured = str_replace(['status: template', 'UI design mode | <value> | <source>'],
        ['status: approved', 'UI design mode | specification-only | User decision'], $original);
    try {
        file_put_contents($context, $configured);
        $pass = runPhp($script, $args, $installed);
        file_put_contents($context, $configured."\n| UI design mode | figma-reference | User | `frontend` | <!-- conflict -->\n");
        $conflict = runPhp($script, $args, $installed);
        expect($conflict['exit'] === 1 && str_contains($conflict['output'], 'Confirm one UI design mode'), $conflict['output']);
        file_put_contents($context, str_replace('specification-only', 'figma-required', $configured));
        $mismatch = runPhp($script, $args, $installed);
        $approval = runPhp($script, [...$args, '--current=v1'], $installed);
    } finally {
        file_put_contents($context, $original);
    }
    expect($missing['exit'] === 1 && str_contains($missing['output'], 'Confirm one UI design mode'), $missing['output']);
    expect($pass['exit'] === 0 && str_contains($pass['output'], 'Specification only'), $pass['output']);
    expect($mismatch['exit'] !== 0 && $approval['exit'] === 2 && str_contains($approval['output'], '--status'), $approval['output']);
}, $tests, $failures);

test('UI design approval binds the latest decision to the work item and review', function () use ($installed, $temporaryRoot): void {
    $context = "$installed/.agents/context/design-system.md";
    $original = read($context);
    $design = "$temporaryRoot/ui-fix.md";
    $status = "$temporaryRoot/ui-status.md";
    $script = "$installed/.agents/scripts/check-ui.php";
    $plan = ['--plan', "--design=$design", "--status=$status", '--current=v7'];
    $item = '- Work item: 20261230-message';
    try {
        file_put_contents($context, str_replace(['status: template', 'UI design mode | <value> | <source>'],
            ['status: approved', 'UI design mode | figma-reference | User decision'], $original));
        file_put_contents($design, "$item\n- Status: Ready for fix\n\n## Screen inventory\n"
            ."| Screen | Route name and path | New or changed | Area | Flows |\n| --- | --- | --- | --- | --- |\n"
            ."| Form | create /new | Changed | Tenant | Add |\n\n## Visual handoff\n- Mode: figma-reference\n"
            ."- File: external:form\n- Revision: v7\n- Designer: author\n- Prototype start: single-screen\n"
            ."| Screen | Criterion | Width | State | Frame |\n| --- | --- | --- | --- | --- |\n"
            ."| Form | BUG-1 | 390 | Validation | 12:34 |\n");
        $result = runPhp($script, ['--fingerprint', "--design=$design"], $installed);
        expect($result['exit'] === 0, $result['output']);
        $hash = trim($result['output']);
        $record = "$item\n\n## Decisions, approvals and accepted risks\n"
            ."- UX review: UX-1 | 2026-12-30 | Pass | external:form | v7 | $hash | peer | validation checked\n"
            ."- UI decision: DEC-1 | 2026-12-30 | Approved | external:form | v7 | $hash | UX-1 | decision-7\n"
            ."\n## UI approval\n- Design digest: $hash\n- UX reviewer: peer\n- UX result: Pass\n"
            ."- UX evidence: UX-1\n- User decision: Approved\n- Approval evidence: DEC-1\n";
        file_put_contents($status, $record);
        $valid = runPhp($script, $plan, $installed);
        expect($valid['exit'] === 0, $valid['output']);
        foreach (['v7' => 'v6', $item => "$item-other", 'Approved |' => 'Withdrawn |',
            '- User decision: Approved' => "- User decision: Approved\n- User decision: Rejected <!-- later -->"] as $from => $to) {
            file_put_contents($status, str_replace($from, $to, $record));
            $invalid = runPhp($script, $plan, $installed);
            expect($invalid['exit'] === 1, "Accepted inconsistent UI record: $from");
        }
    } finally {
        file_put_contents($context, $original);
    }
}, $tests, $failures);

test('visible changes keep independent UX review, single-screen QA and written fix routing', function () use ($installed): void {
    foreach ([
        ['feature-development', '#independent-ux-review', 'step 4'],
        ['bug-fix', '#independent-ux-review', 'step 4'],
        ['hotfix', '#independent-ux-review', 'step 5'],
        ['feature-development', 'single screen', 'step 11'],
        ['small-change', '`specification-only`', 'step 1'],
    ] as [$workflow, $needle, $step]) {
        $path = "$installed/.agents/workflows/$workflow.md";
        $original = read($path);
        try {
            file_put_contents($path, str_replace($needle, '', $original));
            $check = runPhp("$installed/.agents/scripts/check-agents.php", [], $installed);
            expect($check['exit'] === 1 && str_contains($check['output'], "$step missing"), $check['output']);
        } finally {
            file_put_contents($path, $original);
        }
    }
}, $tests, $failures);

test('feature review cannot lose its UI evidence check', function () use ($installed): void {
    $path = "$installed/.agents/workflows/feature-development.md";
    $original = read($path);
    try {
        file_put_contents($path, str_replace('`--review`', 'a visual check', $original));
        $routing = runPhp("$installed/.agents/scripts/check-agents.php", [], $installed);
        $scenario = runPhp("$installed/.agents/scripts/test-workflows.php", [], $installed);
    } finally {
        file_put_contents($path, $original);
    }
    expect($routing['exit'] === 1 && str_contains($routing['output'], 'step 10 missing'), $routing['output']);
    expect($scenario['exit'] === 1 && str_contains($scenario['output'], 'step 10 does not reference output --review'), $scenario['output']);
}, $tests, $failures);

test('planning check reports missing assessments and malformed records', function () use ($installed): void {
    $script = "$installed/.agents/scripts/check-docs.php";
    $list = runPhp($script, ['--plan', '--list'], $installed);
    $empty = runPhp($script, ['--plan', '--record=AGENTS.md'], $installed);
    $missing = runPhp($script, ['--feature', '--record=AGENTS.md'], $installed);
    expect($list['exit'] === 0 && str_contains($list['output'], 'Preview only'), $list['output']);
    expect($empty['exit'] === 1 && str_contains($empty['output'], 'Missing topic guide'), $empty['output']);
    expect($missing['exit'] === 2 && str_contains($missing['output'], '--base'), $missing['output']);
}, $tests, $failures);

test('removing feature documentation cannot pass either workflow check', function () use ($installed): void {
    $path = "$installed/.agents/workflows/feature-development.md";
    $original = read($path);
    file_put_contents($path, preg_replace('/^### 9\..*?(?=^### 10\.)/ms', "### 9. Deployment\n\nPrepare deployment notes.\n\n", $original));
    $structure = runPhp("$installed/.agents/scripts/check-agents.php", [], $installed);
    $scenario = runPhp("$installed/.agents/scripts/test-workflows.php", [], $installed);
    file_put_contents($path, $original);
    expect($structure['exit'] === 1 && str_contains($structure['output'], 'step 9 missing documentation impact'), $structure['output']);
    expect($scenario['exit'] === 1 && str_contains($scenario['output'], 'step 9 does not reference output docs.md'), $scenario['output']);
}, $tests, $failures);

test('workflow contracts catch broken handoffs, gates and outputs', function () use ($installed): void {
    $prompt = "$installed/.agents/prompts/plan-feature.md";
    $workflow = "$installed/.agents/workflows/feature-development.md";
    $originalPrompt = read($prompt);
    $originalWorkflow = read($workflow);
    file_put_contents($prompt, str_replace('next: implement-feature', 'next: resume-task', $originalPrompt));
    file_put_contents($workflow, str_replace(
        ['**Gate G1 Scope.', 'Fill in `brief.md` from', '.agents/templates/product/prd.md'],
        ['**A decision.', 'Fill in `different.md` from', 'a template'],
        $originalWorkflow,
    ));
    $result = runPhp("$installed/.agents/scripts/test-workflows.php");
    file_put_contents($prompt, $originalPrompt);
    file_put_contents($workflow, $originalWorkflow);
    expect($result['exit'] === 1, $result['output']);
    foreach (['does not hand off to implement-feature', 'step 3 does not define G1', 'step 2 does not reference output brief.md', 'step 2 does not reference template templates/product/prd.md'] as $message) {
        expect(str_contains($result['output'], $message), $result['output']);
    }
}, $tests, $failures);

if ($failures !== []) {
    fwrite(STDERR, "test-scripts: ".count($failures)." of $tests tests failed:\n");
    foreach ($failures as $failure) {
        fwrite(STDERR, "  - $failure\n");
    }
    exit(1);
}

echo "test-scripts: $tests tests passed.\n";
exit(0);

function test(string $name, Closure $test, int &$count, array &$failures): void
{
    $count++;
    try {
        $test();
        echo "  PASS  $name\n";
    } catch (RuntimeException $exception) {
        $failures[] = "$name: {$exception->getMessage()}";
        echo "  FAIL  $name\n";
    }
}

function expect(bool $condition, string $message): void
{
    if (! $condition) {
        throw new RuntimeException(trim($message));
    }
}

function testFail(string $message): never
{
    fwrite(STDERR, "test-scripts: $message\n");
    exit(2);
}

function testDirectory(string $root, string $name): string
{
    $path = "$root/$name";
    if (! mkdir($path, 0700, true)) {
        testFail("Could not create $path");
    }

    return $path;
}

/** @return array{exit: int, output: string} */
function runPhp(string $script, array $arguments = [], ?string $workingDirectory = null): array
{
    $command = array_merge([PHP_BINARY, $script], $arguments);
    $pipes = [];
    $process = proc_open($command, [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes, $workingDirectory);
    if (! is_resource($process)) {
        testFail('Could not start '.implode(' ', $command));
    }
    $output = stream_get_contents($pipes[1]).stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);

    return ['exit' => proc_close($process), 'output' => $output];
}

/** @return list<string> */
function directoryEntriesForTest(string $directory): array
{
    return array_values(array_diff(scandir($directory) ?: [], ['.', '..']));
}

function copyTestDirectory(string $source, string $destination): void
{
    if (! mkdir($destination, 0700, true) && ! is_dir($destination)) {
        testFail("Could not create $destination");
    }
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($source, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::SELF_FIRST);
    foreach ($iterator as $entry) {
        $rel = substr($entry->getPathname(), strlen($source) + 1);
        $target = "$destination/$rel";
        if ($entry->isDir()) {
            is_dir($target) || mkdir($target, 0700, true);
        } elseif (! copy($entry->getPathname(), $target)) {
            testFail("Could not copy $rel");
        }
    }
}

function removeTestDirectory(string $directory): void
{
    if (! is_dir($directory) || is_link($directory)) {
        return;
    }
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
    foreach ($iterator as $entry) {
        if ($entry->isLink() || $entry->isFile()) {
            unlink($entry->getPathname());
        } else {
            rmdir($entry->getPathname());
        }
    }
    rmdir($directory);
}
