<?php

declare(strict_types=1);

// No real GitLab instance, account or CLI. All edits happen under fixtureDirectory().
require __DIR__.'/fixtures.php';

function checkTeam(bool $ok, string $message): void
{
    if (!$ok) {
        throw new RuntimeException($message);
    }
}

function copyTeam(object $source): object
{
    return json_decode(json_encode($source, JSON_THROW_ON_ERROR), false, 128, JSON_THROW_ON_ERROR);
}

function disposableClone(string $dir, string $branch, string $work, bool $shared): string
{
    run(['git', 'init', '-q', '-b', $branch], $dir);
    run([PHP_BINARY, '.agents/scripts/git-guard.php', '--enable-hook'], $dir);
    mkdir("$dir/.agents/runtime/$work");
    file_put_contents("$dir/.agents/runtime/$work/status.md", "Synthetic handoff\n- Work item: $work\n- Branch: $branch\n- Active session: none\n");
    run([PHP_BINARY, '.agents/scripts/check-agents.php'], $dir);
    run(['git', 'add', '.gitignore', '.agents', 'AGENTS.md', 'CLAUDE.md', '.claude', '.gitlab', '.gitlab-ci.yml'], $dir);
    run([PHP_BINARY, '.agents/scripts/git-guard.php'], $dir);
    run(['git', '-c', 'user.name=Fixture', '-c', 'user.email=test@example.invalid', '-c', 'commit.gpgsign=false',
        'commit', '-qm', 'chore: GitLab team fixture'], $dir);
    run(['git', 'clone', '-q', '--no-local', '.', "$dir-fresh"], $dir);
    checkTeam(is_file("$dir-fresh/.agents/runtime/$work/status.md") === $shared, 'Wrong runtime visibility in clone');
    run([PHP_BINARY, '.agents/scripts/check-agents.php'], "$dir-fresh");
    run([PHP_BINARY, '.agents/scripts/build-register.php', '--check'], "$dir-fresh");
    run([PHP_BINARY, '.agents/scripts/sync-skills.php', '--check'], "$dir-fresh");

    return trim(run(['git', 'rev-parse', 'HEAD'], "$dir-fresh"));
}

$tmp = fixtureDirectory();
try {
    $root = dirname(__DIR__);
    $install = [PHP_BINARY, '.agents/scripts/install.php'];
    $dir = "$tmp/app";
    $fresh = "$dir-fresh";
    foreach ([$dir, "$tmp/other", "$tmp/existing", "$tmp/conflict", "$tmp/linked", "$tmp/tracked"] as $target) {
        mkdir($target);
    }
    run([...$install, "$tmp/other", '--no-skills'], $root);
    checkTeam(!file_exists("$tmp/other/.gitlab-ci.yml") && !file_exists("$tmp/other/.gitlab"), 'Unexpected GitLab defaults');
    run([...$install, $dir, '--gitlab', '--dry-run'], $root, 0, '.gitlab/issue_templates/Delivery.md');
    checkTeam(count(scandir($dir)) === 2, 'GitLab dry run wrote files');
    mkdir("$tmp/conflict/.gitlab/issue_templates", 0700, true);
    file_put_contents("$tmp/conflict/.gitlab/issue_templates/Sprint.md", 'existing');
    run([...$install, "$tmp/conflict", '--gitlab'], $root, 2, 'GitLab file conflict');
    checkTeam(!file_exists("$tmp/conflict/.gitignore") && !file_exists("$tmp/conflict/.agents"), 'Partial install on conflict');
    if (PHP_OS_FAMILY !== 'Windows') {
        symlink("$tmp/other", "$tmp/linked/.gitlab");
        run([...$install, "$tmp/linked", '--gitlab'], $root, 2, 'Unsafe directory');
    }
    $ci = "stages: [verify]\napp:\n  stage: verify\n  script: echo custom\n";
    file_put_contents("$tmp/existing/.gitlab-ci.yml", $ci);
    mkdir("$tmp/existing/.claude/skills/other", 0700, true);
    file_put_contents("$tmp/existing/.claude/skills/other/SKILL.md", 'Unrelated skill');
    run([...$install, "$tmp/existing", '--gitlab', '--no-skills'], $root, 0, 'preserved');
    checkTeam(file_get_contents("$tmp/existing/.gitlab-ci.yml") === $ci, 'Existing CI overwritten');
    run([...$install, $dir, '--gitlab'], $root);
    $assets = "$dir/.agents/skills/manage-gitlab/assets";
    foreach (['issue_templates/Delivery.md' => 'Delivery.md', 'issue_templates/Sprint.md' => 'Sprint.md',
        'issue_templates/Task.md' => 'Task.md', 'merge_request_templates/Delivery.md' => 'Merge.md', 'ci/agents.yml' => 'agents.yml'] as $path => $file) {
        checkTeam(file_get_contents("$dir/.gitlab/$path") === file_get_contents("$assets/$file"), "Missing or changed $path");
    }
    checkTeam(file_get_contents("$dir/.gitlab-ci.yml") === file_get_contents("$assets/root.yml"), 'Missing CI root');
    $job = file_get_contents("$dir/.gitlab/ci/agents.yml");
    checkTeam(str_contains($job, 'gitlab.php ci') && !str_contains($job, '--live'), 'Unexpected CI scope');
    if (PHP_OS_FAMILY !== 'Windows') {
        preg_match('/^    - (if grep .+)$/m', $job, $line);
        run(['sh', '-ec', $line[1]], "$tmp/existing");
    }
    echo "PASS optional GitLab bundle, CI preservation and collision checks\n";

    $work = '20261229-gl7-invoices';
    $branch = "feat/$work";
    $url = 'https://gitlab.example.test/team/app';
    $sha = disposableClone($dir, $branch, $work, false);
    $body = <<<ISSUE
## Acceptance criteria

- AC-1: Finance can view invoices.
- AC-2: Other roles receive a denial.

## Tasks

- T-1 [AC-1]: List invoices, TC-1.
- T-2 [AC-2]: Enforce policy, TC-2.

Branch: $branch
Writer: session-x
Checkpoint: $sha
Recovery: store:handoffs/invoices
Last gate: G2
Next: Review implementation.
ISSUE;
    $issue = (object) ['id' => 107, 'iid' => 7, 'project_id' => 42, 'state' => 'opened', 'confidential' => false,
        'title' => 'Fixture Person 123', 'description' => $body, 'labels' => ['agent-delivery', 'flow-review', 'other'],
        'assignees' => [(object) ['id' => 4, 'name' => 'Fixture Person']], 'lock_version' => 5,
        'milestone' => (object) ['id' => 21], 'iteration' => null, 'updated_at' => '2026-12-29T08:00:00.000Z'];
    $blocked = clone $issue;
    $blocked->id = 109;
    $blocked->iid = 9;
    $blocked->labels = ['agent-delivery', 'flow-blocked', 'sprint-10'];
    $hidden = clone $issue;
    $hidden->id = 110;
    $hidden->iid = 10;
    $hidden->confidential = true;
    $data = (object) ['asOf' => '2026-12-29T09:00:00Z',
        'project' => (object) ['id' => 42, 'web_url' => $url, 'path_with_namespace' => 'team/app'],
        'issue' => $issue, 'issues' => [$blocked, $issue, $hidden], 'boards' => [(object) ['id' => 50]],
        'labels' => [(object) ['id' => 12, 'name' => 'flow-active'], (object) ['id' => 14, 'name' => 'flow-blocked'],
            (object) ['id' => 51, 'name' => 'sprint-11']],
        'milestones' => [(object) ['id' => 21, 'state' => 'active'], (object) ['id' => 31, 'state' => 'active']]];
    $file = "$tmp/data.json";
    $cli = [PHP_BINARY, '.agents/scripts/gitlab.php'];
    $save = fn (object $row) => file_put_contents($file, json_encode($row, JSON_THROW_ON_ERROR));
    $offline = function (object $row, array $args, string $error = '', ?string $in = null) use ($save, $cli, $url, $file, $fresh): string {
        $save($row);
        $cmd = array_shift($args);

        return run([...$cli, $cmd, $url, ...$args, "--snapshot=$file"], $in ?? $fresh, $error === '' ? 0 : 1, $error);
    };
    $report = $offline($data, ['report']);
    checkTeam(str_contains($report, 'WIP 2 (includes 1 blocked)') && str_contains($report, 'Iterations · access unverified')
        && str_contains($report, 'milestone 21 · review · #7') && str_contains($report, 'sprint-10 · blocked · #9') && strpos($report, '#9') < strpos($report, '#7')
        && !str_contains($report, 'Fixture Person') && !str_contains($report, '#10'), 'Wrong count, order or disclosure');
    $bad = copyTeam($data);
    $bad->issues[1]->labels[] = 'flow-ready';
    $offline($bad, ['report'], 'Conflicting board');
    $bad->project->web_url .= '2';
    $offline($bad, ['report'], 'Unexpected GitLab project');
    $data->iterations = [(object) ['id' => 85, 'state' => 2, 'title' => null]];
    $blocked->iteration = (object) ['id' => 85];
    checkTeam(str_contains($offline($data, ['report']), 'iteration 85 · blocked · #9'), 'Missing iteration report');
    $sync = ['sync', '7'];
    checkTeam(str_contains($offline($data, [...$sync, 'iteration=85']), 'connector'), 'Expected connector for iterations');
    $offline($data, [...$sync, 'milestone=31', '--verify'], 'does not match');
    $offline($data, [...$sync, 'milestone=21', '--verify']);
    $bad = copyTeam($data);
    $bad->issue->labels = ['agent-delivery', 'sprint-10', 'sprint-11'];
    $offline($bad, [...$sync, 'sprint=11'], 'Conflicting sprint');
    $bad->issue->labels = ['agent-delivery', 'sprint-01'];
    $offline($bad, [...$sync, 'sprint=0', '--verify'], 'Unsupported sprint label');
    $offline($bad, [...$sync, 'sprint=11'], 'Unsupported sprint label');
    $offline($data, [...$sync, 'flow=done'], 'Missing board label');
    $offline($data, [...$sync, 'flow=active', '--apply='.str_repeat('0', 64)], 'Only a reviewed live sync');
    $offline($data, [...$sync, 'writer=none:session-y'], 'Writer conflict');
    $bad = copyTeam($data);
    unset($bad->issue->milestone, $bad->issue->iteration, $bad->issue->lock_version);
    foreach (['milestone', 'iteration'] as $kind) {
        $offline($bad, [...$sync, "$kind=0", '--verify'], 'visibility unknown');
    }
    $offline($bad, [...$sync, 'writer=none:session-x', '--verify']);
    $offline($bad, [...$sync, 'writer=session-x:none'], 'No issue lock');
    $bad->issue->confidential = true;
    $offline($bad, ['draft', '7'], 'nonconfidential');
    echo "PASS board order, disclosure, capability gaps, sprint mapping, conflicts and read-only verification\n";

    $resume = ['resume', '7', 'session-x'];
    $offline($data, $resume);
    $offline($data, ['resume', '7', 'session-y'], 'Writer or assignment mismatch');
    foreach (['TBD', ".agents/runtime/$work/status.md", "$url/-/blob/$sha/.agents/runtime/$work/status.md"] as $ref) {
        $bad = copyTeam($data);
        $bad->issue->description = str_replace('store:handoffs/invoices', $ref, $body);
        $offline($bad, $resume, 'Shared recovery evidence');
    }
    $bad->issue->description = str_replace($sha, str_repeat('0', 40), $body);
    $offline($bad, $resume, 'checkpoint mismatch');
    run([...$install, "$tmp/tracked", '--gitlab', '--runtime=git'], $root);
    $tracked = disposableClone("$tmp/tracked", $branch, $work, true);
    $bad->issue->description = str_replace([$sha, 'store:handoffs/invoices'],
        [$tracked, "$url/-/blob/$tracked/.agents/runtime/$work/status.md"], $body);
    $offline($bad, $resume, '', "$tmp/tracked-fresh");
    $status = ".agents/runtime/$work/status.md";
    $clear = file_get_contents("$tmp/tracked/$status");
    foreach (["- Active session: session-x\n## Log\n- Active session: none", "- Active session: session-x\n- Active session: none"] as $conflict) {
        file_put_contents("$tmp/tracked/$status", str_replace('- Active session: none', $conflict, $clear));
        run(['git', 'add', $status], "$tmp/tracked");
        run([PHP_BINARY, '.agents/scripts/git-guard.php'], "$tmp/tracked");
        run(['git', '-c', 'user.name=Fixture', '-c', 'user.email=test@example.invalid', '-c', 'commit.gpgsign=false',
            'commit', '-qm', 'chore: contested handoff fixture'], "$tmp/tracked");
        $head = trim(run(['git', 'rev-parse', 'HEAD'], "$tmp/tracked"));
        $bad->issue->description = str_replace([$sha, 'store:handoffs/invoices'],
            [$head, "$url/-/blob/$head/.agents/runtime/$work/status.md"], $body);
        $offline($bad, $resume, 'outgoing Active session', "$tmp/tracked");
    }
    echo "PASS local and Git handoffs in fresh clones, stale checkpoints and contested writer\n";

    $draft = $offline($data, ['draft', '7']);
    $fromTemplate = copyTeam($data);
    $fromTemplate->issue->description = str_replace(['<YYYYMMDD-glIID-slug>', '<type/YYYYMMDD-glIID-slug>'],
        [$work, $branch], file_get_contents("$dir/.gitlab/issue_templates/Delivery.md"));
    $fromTemplate->issue->description = preg_replace('/<[^>]+>/', 'synthetic example', $fromTemplate->issue->description);
    checkTeam($offline($fromTemplate, ['draft', '7']) === $draft, 'Installed delivery template failed MR draft');
    checkTeam(str_contains($draft, "Issue: team/app#7\nWork item: $work\nCriteria: AC-1, AC-2\nTests: <"), 'Draft lost issue links');
    foreach (['[AC-2]' => '[AC-3]', '- T-2' => '- T-1', '- AC-2' => '- AC-1'] as $from => $to) {
        $bad = copyTeam($data);
        $bad->issue->description = str_replace($from, $to, $body);
        $offline($bad, ['draft', '7'], $from === '[AC-2]' ? 'coverage' : 'Duplicate');
    }
    $mrBody = preg_replace('/<[^>]+>/', 'Verified TC-1 and TC-2 on the reviewed change.', $draft);
    $data->mr = (object) ['iid' => 2, 'source_project_id' => 42, 'target_project_id' => 42, 'state' => 'opened', 'draft' => false,
        'source_branch' => $branch, 'target_branch' => 'main', 'sha' => $sha, 'description' => $mrBody,
        'head_pipeline' => (object) ['id' => 90, 'project_id' => 42, 'sha' => $sha, 'status' => 'success']];
    $trace = ['trace', '7', '2', $sha, 'main'];
    checkTeam(str_contains($offline($data, $trace), 'No gate granted'), 'Trace lacks scope limit');
    $bad = copyTeam($data);
    $bad->mr->head_pipeline->status = 'running';
    $offline($bad, $trace, 'stale head pipeline');
    $bad->mr->head_pipeline->status = 'success';
    $bad->mr->head_pipeline->sha = str_repeat('a', 40);
    $offline($bad, $trace, 'stale head pipeline');
    foreach (['draft' => true, 'target_branch' => 'prod', 'source_project_id' => 77] as $field => $value) {
        $bad = copyTeam($data);
        $bad->mr->$field = $value;
        $offline($bad, $trace, 'MR identity');
    }
    $bad = copyTeam($data);
    $bad->mr->description = str_replace('AC-1, AC-2', 'AC-1', $mrBody);
    $offline($bad, $trace, 'criteria differ');
    $bad->mr->description = str_replace('#7', '#17', $mrBody);
    $offline($bad, $trace, 'different issue');

    putenv('CI_PIPELINE_SOURCE=merge_request_event');
    putenv('CI_MERGE_REQUEST_PROJECT_PATH=team/app');
    $ciCheck = function (string $branch, string $body, string $error = '', string $cut = 'false') use ($cli, $fresh): void {
        putenv("CI_MERGE_REQUEST_SOURCE_BRANCH_NAME=$branch");
        putenv("CI_MERGE_REQUEST_DESCRIPTION=$body");
        putenv("CI_MERGE_REQUEST_DESCRIPTION_IS_TRUNCATED=$cut");
        run([...$cli, 'ci'], $fresh, $error === '' ? 0 : 1, $error);
    };
    $ciCheck($branch, $mrBody);
    if (PHP_OS_FAMILY !== 'Windows') {
        // Run each installed shell line, without claiming this substitutes for GitLab CI Lint.
        preg_match_all('/^    - (.+)$/m', explode("\n  rules:", $job)[0], $commands);
        checkTeam(count($commands[1]) === 4, 'Expected four job commands');
        $jobScript = implode("\n", $commands[1]);
        run(['sh', '-ec', $jobScript], $fresh, 0, 'MR trace fields match');
        putenv('CI_PIPELINE_SOURCE=push');
        run(['sh', '-ec', $jobScript], $fresh, 0, 'no problems');
        putenv('CI_PIPELINE_SOURCE=merge_request_event');
    }
    $ciCheck($branch, $draft, 'unfinished Tests');
    $ciCheck($branch, $mrBody, 'truncated', 'true');
    $ciCheck($branch, $mrBody."\nCloses #7", 'neutral issue');
    $ciCheck($branch, $mrBody."\nIssue: team/app#7", 'duplicate');
    $ciCheck("feat/$work-wrong", $mrBody, 'branch disagree');
    $ciCheck($branch, str_replace('#7', '#8', $mrBody), 'linked issue IID');
    foreach (["chore/$work-close", "hotfix/$work-2", "hotfix/$work-merge-back"] as $secondary) {
        $ciCheck($secondary, $mrBody);
        $bad = copyTeam($data);
        $bad->issue->description = str_replace("Branch: $branch", "Work item: $work\nBranch: $secondary", $body);
        $bad->mr->source_branch = $secondary;
        $offline($bad, $trace);
        checkTeam($offline($bad, ['draft', '7']) === $draft, 'Secondary branch changed the work ID');
        $bad->mr->description = str_replace($work, explode('/', $secondary)[1], $mrBody);
        $offline($bad, $trace, 'MR work item differs');
    }
    $standalone = "Issue: N/A - setup\nWork item: 20261229-setup\nCriteria: N/A - setup\nTests: CI passed";
    $ciCheck('chore/20261229-setup', $standalone);
    $ciCheck('chore/20261229-release-1.2.3', str_replace('setup', 'release-1.2.3', $standalone));
    checkTeam(run(['git', 'status', '--porcelain', '--ignored'], $fresh) === '', 'Read-only operation modified checkout');
    echo "PASS draft, task coverage, CI variables, release and hotfix routes, stale pipeline and project checks\n";

    // Only this fixture can resolve as glab. Simulate GitLab REST, including lost responses.
    if (PHP_OS_FAMILY === 'Windows') {
        echo "SKIP POSIX CLI substitute on Windows\n";

        return;
    }
    mkdir("$tmp/bin");
    $stub = <<<'PHP'
<?php
$path = dirname(__DIR__);
$file = "$path/data.json";
$data = json_decode(file_get_contents($file));
[$script, $api, $endpoint, $hostFlag, $host, $methodFlag, $method] = $argv;
if ([$api, $hostFlag, $host, $methodFlag] !== ['api', '--hostname', 'gitlab.example.test', '--method']) {
    exit(4);
}
$tail = array_slice($argv, 7);
if ($method === 'PUT') {
    if ($endpoint !== 'projects/42/issues/7' || $tail !== ['--input', '-']) {
        exit(5);
    }
    $patch = json_decode(stream_get_contents(STDIN));
    file_put_contents("$path/writes", json_encode($patch)."\n", FILE_APPEND);
    $issue = $data->issue;
    $mode = getenv('FIXTURE_MODE');
    if ($mode === 'conflict' || $issue->lock_version !== $patch->lock_version) {
        fwrite(STDERR, "Private synthetic conflict");
        exit(9);
    }
    if (isset($patch->description)) {
        $issue->description = $patch->description;
        $issue->lock_version++;
    }
    if (isset($patch->remove_labels)) {
        $issue->labels = array_values(array_diff($issue->labels, [$patch->remove_labels]));
    }
    if (isset($patch->add_labels)) {
        $issue->labels[] = $patch->add_labels;
    }
    if (isset($patch->milestone_id)) {
        $issue->milestone = $patch->milestone_id ? (object) ['id' => $patch->milestone_id] : null;
    }
    if ($mode === 'reassigned') {
        $issue->assignees[0]->id++;
    } elseif ($mode === 'edited') {
        $issue->description .= "\nConcurrent edit";
        $issue->lock_version++;
    } elseif ($mode === 'relabelled') {
        $issue->labels[] = 'unrelated';
    }
    $issue->updated_at = '2026-12-29T09:15:00.000Z';
    file_put_contents($file, json_encode($data));
    if ($mode === 'lost') {
        exit(8);
    }
    echo json_encode($issue);
    exit(0);
}
if ($method !== 'GET') {
    exit(6);
}
$key = match (explode('?', $endpoint)[0]) {
    'projects/team%2Fapp' => 'project',
    'projects/42/issues/7' => 'issue',
    'projects/42/merge_requests/2' => 'mr',
    'projects/42/boards' => 'boards',
    'projects/42/issues' => 'issues',
    'projects/42/labels' => 'labels',
    'projects/42/milestones' => 'milestones',
    'projects/42/iterations' => 'iterations',
    default => null,
};
if (!$key || !isset($data->$key)) {
    exit(7);
}
if (is_array($data->$key)) {
    if ($tail !== ['--paginate', '--output', 'ndjson'] || !str_contains($endpoint, 'per_page=100')) {
        exit(8);
    }
    foreach ($data->$key as $row) {
        echo json_encode($row)."\n";
    }
} else {
    echo json_encode($data->$key);
}
PHP;
    file_put_contents("$tmp/bin/glab", '#!'.PHP_BINARY."\n".$stub);
    chmod("$tmp/bin/glab", 0700);
    $oldPath = getenv('PATH');
    checkTeam(putenv("PATH=$tmp/bin") && getenv('PATH') === "$tmp/bin", 'Cannot isolate mock CLI');
    putenv('FIXTURE_MODE');
    $save($data);
    $live = [...$cli, 'report', $url, '--live'];
    putenv('CI=true');
    run($live, $dir, 1, 'disabled in CI');
    putenv('CI');
    run($live, $dir, 1, 'approved project overview');
    $overview = "$dir/.agents/context/project-overview.md";
    $settings = str_replace('status: template', 'status: approved', file_get_contents($overview));
    foreach (['Delivery mode' => 'hybrid', 'Planning source' => 'external', 'Planning agreement' => "GitLab $url product weekly"] as $label => $value) {
        $settings = preg_replace("/^\\| $label \\| [^|]+ \\| [^|]+ \\|/m", "| $label | $value | Fixture |", $settings);
    }
    file_put_contents($overview, str_replace('| external |', '| none |', $settings));
    run($live, $dir, 1, 'approved external');
    file_put_contents($overview, $settings);
    run([...$cli, 'report', "$url-extra", '--live'], $dir, 1, 'approved external');
    run($live, $dir, 0, 'iteration 85 · blocked · #9');
    run([...$cli, 'trace', $url, '7', '2', $sha, 'main', '--live'], $dir, 0, 'pipeline succeeded');
    $action = [...$cli, 'sync', $url, '7', '--live'];
    $propose = function (string $change) use ($dir, $action): array {
        $preview = run([...$action, $change], $dir, 0, 'Proposed');
        checkTeam(preg_match('/revision ([a-f0-9]{64})/', $preview, $m) === 1, 'No proposal digest');

        return [...$action, $change, '--apply='.$m[1]];
    };
    $release = $propose('writer=session-x:none');
    $preview = $offline($data, [...$sync, 'writer=session-x:none']);
    preg_match('/revision ([a-f0-9]{64})/', $preview, $snapshot);
    run([...$action, 'writer=session-x:none', '--apply='.$snapshot[1]], $dir, 1, 'Stale issue');
    $bad = copyTeam($data);
    $bad->issue->updated_at = '2026-12-29T09:00:00Z';
    $save($bad);
    run($release, $dir, 1, 'Stale issue');
    $save($data);
    run($propose('iteration=85'), $dir, 1, 'require the work item connector');
    checkTeam(!file_exists("$tmp/writes"), 'Unexpected write on preview or stale approval');
    run($release, $dir, 0, 'confirmed by readback');
    run($release, $dir, 1, 'already reached');
    run($propose('writer=none:session-y'), $dir, 0, 'confirmed by readback');
    run([...$action, 'writer=none:session-x'], $dir, 1, 'Writer conflict');
    foreach (['flow=blocked', 'sprint=11', 'sprint=0', 'milestone=31', 'milestone=0'] as $change) {
        $output = run($propose($change), $dir, 0, 'confirmed by readback');
        checkTeam(!str_contains($output, 'No write'), 'Incorrect write outcome');
        run([...$action, $change, '--verify'], $dir, 0, 'No write');
    }
    checkTeam(count(file("$tmp/writes")) === 7, 'Unexpected write count');
    foreach (['conflict', 'lost', 'reassigned', 'edited', 'relabelled'] as $mode) {
        $save($data);
        putenv("FIXTURE_MODE=$mode");
        $count = count(file("$tmp/writes"));
        $output = run($propose('flow=active'), $dir, 1, 'Do not retry');
        checkTeam(!str_contains($output, 'Private synthetic') && count(file("$tmp/writes")) === $count + 1, 'Disclosure or retry');
        if ($mode === 'lost') {
            run([...$action, 'flow=active', '--verify'], $dir, 0, 'No write');
        }
    }
    putenv("PATH=$oldPath");
    echo "PASS isolated CLI transport, approved-source restrictions, preview, stale revision, narrow updates and lost-response reconciliation\n";
} finally {
    removeFixture($tmp);
}
