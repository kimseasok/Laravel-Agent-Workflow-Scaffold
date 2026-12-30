<?php

declare(strict_types=1);

require __DIR__.'/fixtures.php';

$root = dirname(__DIR__);
$scratch = fixtureDirectory();
try {
    $installer = [PHP_BINARY, "$root/.agents/scripts/install.php"];
    $cwd = "$scratch/scaffold";
    mkdir($cwd);
    $project = "$scratch/my project";
    $new = [...$installer, '../my project/', '--gitlab'];
    run($new, $cwd, 2, '--create');
    run([...$new, '--dry-run'], $cwd, 2, '--create');
    run([...$new, '--create', '--dry-run'], $cwd, 0, 'would be created');
    run([...$installer, '--create', '../missing/child'], $cwd, 2, 'parent directory');
    run([...$new, '--create', '--runtime=invalid'], $cwd, 2, 'Unknown option');
    run([...$installer, '--create', "$root/.agents/new", '--dry-run'], $cwd, 2, 'scaffold itself');
    if (array_diff(scandir($scratch), ['.', '..', 'scaffold']) || count(scandir($cwd)) !== 2) {
        throw new RuntimeException('Preview or invalid installation wrote files');
    }

    run([...$new, '--create'], $cwd, 0, 'Project directory');
    foreach (['.gitignore', '.gitlab-ci.yml', '.gitlab/issue_templates/Delivery.md', 'AGENTS.md', 'CLAUDE.md',
        '.agents/runtime/README.md', '.claude/skills/manage-gitlab/SKILL.md'] as $file) {
        if (!is_file("$project/$file")) {
            throw new RuntimeException("Missing $file in the created project");
        }
    }
    foreach (['.git', '.agents/SCAFFOLD', 'composer.json', 'artisan', 'vendor'] as $path) {
        if (file_exists("$project/$path")) {
            throw new RuntimeException("Unexpected $path in the created project");
        }
    }
    run([PHP_BINARY, '.agents/scripts/check-agents.php'], $project);
    run([PHP_BINARY, '.agents/scripts/sync-skills.php', '--check'], $project);
    run([...$new, '--create'], $cwd, 2, 'already has .agents/');
    run([PHP_BINARY, '.agents/scripts/install.php', '../invalid-source', '--create'], $project, 2, 'installed in a project');
    if (file_exists("$scratch/invalid-source")) {
        throw new RuntimeException('Created a directory before checking the source');
    }
    run(['git', 'init', '-q'], $project);
    run([PHP_BINARY, '.agents/scripts/check-agents.php'], $project);
    run(['git', 'check-ignore', '.agents/runtime/example/status.md'], $project);
    run(['git', 'check-ignore', '.env'], $project);

    $plain = "$scratch/plain";
    run([...$installer, '--create', $plain, '--runtime=external', '--no-skills'], $cwd, 0, 'Runtime policy: external');
    if (!is_file("$plain/.agents/context/repository-map.md") || file_exists("$plain/.gitlab") || file_exists("$plain/.claude")) {
        throw new RuntimeException('Unexpected scaffold options in created directory');
    }
    file_put_contents("$scratch/occupied", 'keep');
    run([...$installer, '--create', '../occupied'], $cwd, 2, "isn't a folder");
    mkdir("$scratch/unrelated");
    file_put_contents("$scratch/unrelated/composer.json", '{"require":{"php":"^8.1"}}');
    run([...$installer, '--create', '../unrelated'], $cwd, 2, "doesn't require laravel/framework");
    if (array_diff(scandir("$scratch/unrelated"), ['.', '..', 'composer.json'])) {
        throw new RuntimeException('Modified a non-Laravel project');
    }
    if (PHP_OS_FAMILY !== 'Windows') {
        symlink("$scratch/missing", "$scratch/dangling");
        run([...$installer, '../dangling/', '--create'], $cwd, 2, 'existing file or link');
        $locked = "$scratch/no-search";
        mkdir($locked, 0600);
        try {
            if (is_writable($locked) && !is_executable($locked)) {
                run([...$installer, "$locked/app", '--create', '--dry-run'], $cwd, 2, 'parent directory');
                run([...$installer, "$locked/app", '--create'], $cwd, 2, 'parent directory');
            }
        } finally {
            chmod($locked, 0700);
        }
        if (file_exists("$locked/app")) {
            throw new RuntimeException('Created a project under an inaccessible parent');
        }
    }
    if (file_get_contents("$scratch/occupied") !== 'keep' || file_exists("$scratch/missing")) {
        throw new RuntimeException('Overwrote a conflicting destination');
    }
    echo "PASS explicit project directory creation, dry runs, preflight, GitLab and Git exclusions\n";
} finally {
    removeFixture($scratch);
}

$tmp = fixtureDirectory();
try {
    $install = [PHP_BINARY, '.agents/scripts/install.php', $tmp];
    $check = [PHP_BINARY, '.agents/scripts/check-agents.php'];
    $register = [PHP_BINARY, '.agents/scripts/build-register.php'];
    $sync = [PHP_BINARY, '.agents/scripts/sync-skills.php', '--check'];
    run([...$install, '--runtime=invalid'], $root, 2, 'Unknown option');
    run([...$install, '--dry-run'], $root);
    if (count(scandir($tmp)) !== 2) {
        throw new RuntimeException('Dry run wrote files');
    }
    run($install, $root);
    $agents = "$tmp/.agents";
    if (file_exists("$agents/SCAFFOLD") || array_diff(scandir("$agents/runtime"), ['.', '..', 'README.md'])) {
        throw new RuntimeException('Scaffold state leaked into the project');
    }
    run($check, $tmp);
    run([...$register, '--check'], $tmp);
    run($sync, $tmp);
    echo "PASS dry run, install, register and skills\n";

    $examples = 'skills/design-diagrams/examples.md';
    $models = file_get_contents("$agents/rules/visual-modeling.md");
    $guide = file_get_contents("$agents/$examples");
    $copy = file_get_contents("$tmp/.claude/$examples");
    preg_match_all('/^\| ([^|]+) \| [^|]+ \| ([a-z][a-z-]*) \| [^|]+ \|$/m', $models, $views);
    preg_match_all('/^## ([^\n]+)\n[^#]*^```mermaid\n(.*?)^```$/ms', $guide, $drawings);
    $owners = [
        'Use case' => 'business-analyst', 'Activity' => 'business-analyst',
        'Class' => 'software-architect', 'Sequence' => 'software-architect',
        'State machine' => 'software-architect', 'Component' => 'software-architect',
        'ER' => 'database-engineer', 'Deployment' => 'devops-engineer', 'User flow' => 'ui-ux-designer',
    ];
    if ($guide !== $copy || array_combine($views[1], $views[2]) !== $owners || $drawings[1] !== array_keys($owners)) {
        throw new RuntimeException('Diagram ownership, examples or skill copy changed');
    }
    $feature = file_get_contents("$agents/workflows/feature-development.md");
    foreach (['G1' => 3, 'G2' => 5] as $gate => $step) {
        $segment = explode("**Gate $gate", explode("### $step. ", $feature, 2)[1], 2)[0];
        if (!str_contains($segment, 'diagram-review.md')) {
            throw new RuntimeException("Diagram check missing before $gate");
        }
    }
    if (!str_contains(file_get_contents("$agents/workflows/code-review.md"), 'diagram-review.md')) {
        throw new RuntimeException('Implementation review no longer checks diagram drift');
    }
    echo "PASS nine diagram owners, examples, installed copy and gate references\n";
    $renderer = getenv('MERMAID_CLI');
    if ($renderer) {
        run([$renderer, '-i', ".agents/$examples", '-o', 'views.md'], $tmp);
        $outputs = glob("$tmp/views-*.svg");
        if (count($outputs) !== count($owners)) {
            throw new RuntimeException('Expected one rendered SVG per example');
        }
        foreach ($outputs as $output) {
            if (!str_contains(file_get_contents($output), '<svg')) {
                throw new RuntimeException("Missing SVG content in $output");
            }
        }
        file_put_contents("$tmp/invalid.mmd", "flowchart LR\nA --> B[unclosed\n");
        run([$renderer, '-i', 'invalid.mmd', '-o', 'invalid.svg'], $tmp, 1);
        echo "PASS rendered nine examples and rejected malformed Mermaid\n";
    } else {
        echo "SKIP syntax rendering (set MERMAID_CLI to an approved local executable)\n";
    }

    $cases = [
        ['prompts/plan-sprint.md', 'only step 3', 'only step 5', 'planning step disagrees'],
        ['prompts/plan-feature.md', 'workflow: feature-development', 'workflow: missing-workflow', 'unknown workflow'],
        ['prompts/plan-feature.md', 'workflow: feature-development', 'workflow: bug-fix', 'workflow disagrees'],
        ['prompts/audit-module.md', 'security-audit, qa-audit', 'security-audit, missing', 'unknown workflow'],
        ['prompts/implement-feature.md', 'Stop after the merge in step 12', 'Stop after the merge in step 13', 'merge stop'],
        ['prompts/resume-task.md', '```text', '```removed', 'missing prompt block'],
        ['prompts/resume-task.md', "workflow: the workflow named in the work item's status.md", 'workflow: hotfix', 'recorded workflow'],
        ['prompts/plan-feature.md', 'Stop when gate G2 passes', 'Stop when gate G5 passes', 'prompt stop'],
        ['prompts/repair-data.md', '1 and 3-7', '1 and 3-77', 'invalid step range'],
        ['prompts/request-change.md', 'feature-development steps 4-5', 'feature-development steps 4-99', 'invalid step range'],
        ['workflows/bug-fix.md', '**Gate G4.', '**Review.', 'gate declarations disagree'],
        ['prompts/implement-feature.md', 'steps: 6-12', 'steps: 6-99', 'invalid step range'],
        ['prompts/plan-feature.md', 'through gates G1 and G2', 'through gates G1 and G4', 'gates disagree'],
        ['workflows/feature-development.md', '### 3. Specification', '### 4. Specification', 'consecutive'],
        ['workflows/feature-development.md', '**Gate G5 Acceptance', '**Gate G9 Acceptance', 'unknown gate'],
        ['workflows/feature-development.md', '**Gate G5 Acceptance', '**Gate G5 Design', 'inconsistent gate'],
        ['roles/orchestrator.md', 'records a Go decision | the user', 'records a Go decision | orchestrator', 'approver for G6'],
        ['roles/backend-engineer.md', '## Done when', '## Removed', 'missing or empty role section'],
        ['skills/apply-rules/SKILL.md', '## Handoff check', '## Removed', 'missing or empty skill section'],
    ];
    foreach ($cases as [$path, $before, $after, $error]) {
        $file = "$agents/$path";
        $original = file_get_contents($file);
        $changed = str_replace($before, $after, $original, $count);
        if ($count !== 1) {
            throw new RuntimeException("Fixture changed in $path ($before, $count matches)");
        }
        file_put_contents($file, $changed);
        // Regenerate to prove the checker catches the defect even with a current register.
        run($register, $tmp);
        run($check, $tmp, 1, $error);
        file_put_contents($file, $original);
        echo "PASS $path rejects $error\n";
    }
    run($register, $tmp);
    run($check, $tmp);
    run($sync, $tmp);
    $score = [PHP_BINARY, "$root/tests/score.php"];
    $fixture = [];
    foreach (str_split('BCABCACBACBABCABCACBABCACBACBCABACBACAB') as $index => $choice) {
        $fixture[sprintf('C%02d', $index + 1)] = ['choice' => $choice, 'reason' => 'Synthetic test'];
    }
    file_put_contents("$tmp/first.json", json_encode($fixture));
    run([...$score, 'first.json'], $tmp, 0, '39/39');
    $fixture['C01']['choice'] = 'A';
    foreach (['first.json', 'second.json'] as $file) {
        file_put_contents("$tmp/$file", json_encode($fixture));
    }
    run([...$score, 'first.json', 'second.json'], $tmp, 1, 'Recurring: C01 failed in 2/2 runs');
    unset($fixture['C01']);
    file_put_contents("$tmp/partial.json", json_encode($fixture));
    run([...$score, 'partial.json'], $tmp, 2, 'exactly one response');
    echo "PASS scoring, repeated misses and incomplete responses\n";

    run(['git', 'init', '-q'], $tmp);
    $guard = [PHP_BINARY, '.agents/scripts/git-guard.php'];
    $enable = [...$guard, '--enable-hook'];
    $commit = ['git', '-c', 'user.name=Fixture', '-c', 'user.email=test@example.invalid',
        '-c', 'commit.gpgsign=false', 'commit', '-qm', 'fixture'];
    run($check, $tmp);
    run(['git', 'add', 'AGENTS.md'], $tmp);
    run($guard, $tmp, 1, 'Stage the root .gitignore');
    run(['git', 'rm', '--cached', 'AGENTS.md'], $tmp);
    foreach (['.env', '.env.local', '.env.production', 'auth.json', 'vendor/dummy', 'node_modules/dummy',
        'public/build/app.js', 'storage/logs/test.log', 'database/database.sqlite', 'private.pem'] as $file) {
        run(['git', 'check-ignore', '--no-index', $file], $tmp);
    }
    foreach (['.env.example', 'composer.lock', 'package-lock.json', 'resources/views/vendor/mail.blade.php'] as $file) {
        run(['git', 'check-ignore', '--no-index', $file], $tmp, 1);
    }
    $ignore = "$tmp/.gitignore";
    $baseline = file_get_contents($ignore);
    file_put_contents($ignore, "!auth.json\n", FILE_APPEND);
    run($check, $tmp, 1, 'auth.json: expected Git to ignore');
    file_put_contents($ignore, $baseline."docs/\n");
    run($check, $tmp, 1, 'docs/README.md: expected Git to allow');
    file_put_contents($ignore, $baseline);
    file_put_contents("$tmp/skeleton.ignore", "/vendor/\n/public/build/\n/laravel-specific/\n/laravel-specific/\n");
    foreach ([1, 2] as $pass) {
        run([...$guard, '--merge-ignore', "$tmp/skeleton.ignore"], $tmp);
    }
    if (file_get_contents($ignore) !== $baseline."# Laravel\n/laravel-specific/\n") {
        throw new RuntimeException('Skeleton merge duplicated or changed existing rules');
    }
    run(['git', 'check-ignore', 'laravel-specific/test'], $tmp);
    file_put_contents("$tmp/skeleton.ignore", "/.env*\n!.env.example\n");
    run([...$guard, '--merge-ignore', "$tmp/skeleton.ignore"], $tmp);
    $merged = file_get_contents($ignore);
    run([...$guard, '--merge-ignore', "$tmp/skeleton.ignore"], $tmp);
    if ($merged !== file_get_contents($ignore)) {
        throw new RuntimeException('Ordered exception merge was not idempotent');
    }
    run(['git', 'check-ignore', '.env.example'], $tmp, 1);
    run(['git', 'config', 'core.hooksPath', 'custom-hooks'], $tmp);
    run($enable, $tmp, 1, 'Custom hooks');
    run(['git', 'config', '--unset', 'core.hooksPath'], $tmp);
    $hook = "$tmp/.git/hooks/pre-commit";
    if (!is_dir(dirname($hook))) {
        mkdir(dirname($hook));
    }
    file_put_contents($hook, 'fixture hook');
    run($enable, $tmp, 1, 'Existing or unwritable');
    if (file_get_contents($hook) !== 'fixture hook') {
        throw new RuntimeException('Existing hook was changed');
    }
    unlink($hook);
    run($enable, $tmp);
    run($enable, $tmp);
    run([...$commit, '--allow-empty'], $tmp);
    run(['git', 'switch', '-c', 'chore/fixture'], $tmp);
    run(['git', 'add', '.gitignore'], $tmp);
    file_put_contents($ignore, "# unstaged\n", FILE_APPEND);
    run($guard, $tmp, 1, 'Unstaged ignore');
    run(['git', 'add', '.gitignore'], $tmp);
    foreach (['.env', '.env.local', 'auth.json', 'vendor/test', 'node_modules/dummy', 'public/build/app.js',
        'private key.pem', "test\nfile.log", 'database/database.sqlite'] as $file) {
        if (!is_dir(dirname("$tmp/$file"))) {
            mkdir(dirname("$tmp/$file"), 0700, true);
        }
        file_put_contents("$tmp/$file", "Synthetic fixture\n");
        run(['git', 'add', '-f', '--', $file], $tmp);
        run($commit, $tmp, 1, 'Prohibited Git index path');
        run(['git', 'rm', '--cached', '--', $file], $tmp);
    }
    foreach (['.env.example', 'composer.lock', 'package-lock.json'] as $file) {
        file_put_contents("$tmp/$file", "Synthetic fixture\n");
        run(['git', 'add', $file], $tmp);
    }
    run($guard, $tmp);
    echo "PASS baseline, Laravel merge, hook preservation and prohibited initial commits\n";
    mkdir("$agents/runtime/fixture");
    file_put_contents("$agents/runtime/fixture/status.md", "Synthetic fixture\n");
    mkdir("$tmp/docs");
    mkdir("$tmp/.diagram-previews");
    file_put_contents("$tmp/.diagram-previews/1.svg", '<svg/>');
    $guide = "$tmp/docs/guide.md";
    $valid = "# Guide\n[Start](#guide)\n[Root](../)\n## API_v2\n[API](#api_v2)\n`[example](fake.md)`\n~~~md\n[example](fake.md)\n~~~\n";
    $writing = [PHP_BINARY, '.agents/scripts/check-writing.php'];
    run([...$writing, 'missing.md'], $tmp, 2, 'Expected a readable Markdown file');
    $dense = "## Overview\nIt is important to note that the operationalization of the aforementioned refund request\n"
        ."functionality necessitates the prior facilitation of the appropriate transactional context in order to ensure the seamless execution of the relevant process.\n";
    file_put_contents($guide, $dense);
    foreach (['filler', 'jargon', 'long sentence'] as $flag) {
        run($writing, $tmp, 0, "guide.md:2: writing warning: $flag");
    }
    run($check, $tmp, 0, 'writing warning: long sentence');
    foreach (['Confirm the the payment.' => 'repeated word',
        'Check your payment status. Check your payment status.' => 'repeated sentence',
        'Check the RPO before restoring.' => 'consider explaining RPO'] as $fixture => $message) {
        file_put_contents($guide, $fixture);
        run([...$writing, 'docs/guide.md'], $tmp, 0, $message);
    }
    $technical = <<<'MARKDOWN'
---
title: It is important to note that
---
## Request a refund
Open Orders. Select the order and choose Request refund.
The recovery point objective (RPO) limits how much data you can lose.
Confirm the RPO before you continue.
Set the value to `true` to enable billing.
Set the environment variable to `test`. Set the environment variable to `production`.
Use `RTO` and `POST /refunds`. See [the guide](https://example.invalid/MFA).
GET /services/SLO
| RTO | It is important to note that |
```php
echo "the the operationalization";
```
~~~mermaid
flowchart LR
RTO --> MFA
~~~

    It is important to note that the the RTO matters.
MARKDOWN;
    file_put_contents($guide, $technical);
    run($writing, $tmp, 0, '1 file(s), 0 warning(s)');
    // A short instruction can still leave the reader guessing.
    file_put_contents($guide, 'Use the appropriate setting and continue.');
    run($writing, $tmp, 0, '0 warning(s). Independent reader review still required.');
    echo "PASS writing warnings, technical exclusions and advisory status\n";

    file_put_contents($guide, $valid);
    run($check, $tmp);
    run(['git', 'check-ignore', '.agents/runtime/fixture/status.md'], $tmp);
    run(['git', 'check-ignore', '.diagram-previews/1.svg'], $tmp);
    run(['git', 'check-ignore', 'docs/guide.md'], $tmp, 1);
    run(['git', 'check-ignore', '.agents/runtime/README.md'], $tmp, 1);
    foreach (['[bad](missing.md)' => 'broken link', '[bad](#missing)' => 'missing section',
        '[bad](../.agents/runtime/fixture/status.md)' => 'non-durable link',
        '![bad](../.diagram-previews/1.svg)' => 'non-durable link',
        "[bad](\n../.agents/runtime/fixture/status.md\n)" => 'non-durable link',
        '[bad]: ../.agents/%72untime/fixture/status.md' => 'non-durable link'] as $bad => $expected) {
        file_put_contents($guide, $bad);
        run($check, $tmp, 1, $expected);
    }
    file_put_contents($guide, $valid);
    $map = "$agents/context/repository-map.md";
    $before = file_get_contents($map);
    file_put_contents($map, "\n| Runtime policy (conflict) | unknown | test | git |\n", FILE_APPEND);
    run($check, $tmp, 1, 'expected one Runtime policy');
    file_put_contents($map, $before."\n| Runtime policy | git | user | git |\n");
    run($check, $tmp, 1, 'expected one Runtime policy');
    file_put_contents($map, $before);
    $index = "$agents/context/documentation-index.md";
    $original = file_get_contents($index);
    file_put_contents($index, "\n[bad](../runtime/fixture/status.md)\n", FILE_APPEND);
    run($check, $tmp, 1, 'non-durable link');
    file_put_contents($index, $original);
    file_put_contents("$agents/runtime/fixture/app.php", '<?php');
    run($check, $tmp, 1, 'misplaced application');
    unlink("$agents/runtime/fixture/app.php");
    $ignores = file_get_contents("$tmp/.gitignore");
    file_put_contents("$tmp/.gitignore", "/.diagram-previews/\n");
    run($check, $tmp, 1, 'expected Git to ignore');
    file_put_contents("$tmp/.gitignore", "/.diagram-previews/\n/.agents/runtime/20000101-probe/\n");
    run($check, $tmp, 1, 'fixture/status.md: expected Git to ignore');
    file_put_contents("$tmp/.gitignore", $ignores);
    run(['git', 'add', '.agents', '.gitignore', 'AGENTS.md', 'CLAUDE.md', 'docs'], $tmp);
    run($commit, $tmp);
    run(['git', 'add', '-f', '--', '.env'], $tmp);
    run($commit, $tmp, 1, 'Prohibited Git index path');
    run(['git', 'rm', '--cached', '--', '.env'], $tmp);
    run(['git', 'clone', '-q', '--no-local', '.', 'fresh'], $tmp);
    run($check, "$tmp/fresh");
    if (file_exists("$tmp/fresh/.agents/runtime/fixture") || !is_file("$tmp/fresh/docs/guide.md")) {
        throw new RuntimeException('Unexpected fresh checkout contents');
    }
    echo "PASS local runtime, preview exclusions, placement, documentation links and fresh checkout\n";

    foreach (['external', 'git'] as $mode) {
        $dir = "$tmp/$mode";
        mkdir($dir);
        run(['git', 'init', '-q'], $dir);
        file_put_contents("$dir/composer.json", '{"require":{"laravel/framework":"*"}}');
        file_put_contents("$dir/.gitignore", "existing-rule\r\nkeep\r\n/vendor/\r\n.env");
        $command = [PHP_BINARY, '.agents/scripts/install.php', $dir, "--runtime=$mode", '--no-skills'];
        if ($mode === 'external') {
            $command[] = '--create';
        }
        run([...$command, '--dry-run'], $root, 0, "Runtime policy: $mode");
        $existing = file_get_contents("$dir/.gitignore");
        if ($existing !== "existing-rule\r\nkeep\r\n/vendor/\r\n.env") {
            throw new RuntimeException('Dry run changed existing .gitignore');
        }
        run($command, $root);
        if (substr_count(file_get_contents("$dir/.gitignore"), "/vendor/\r\n") !== 1) {
            throw new RuntimeException('Duplicated existing dependency exclusion');
        }
        if (!str_starts_with(file_get_contents("$dir/.gitignore"), "existing-rule\r\nkeep\r\n")) {
            throw new RuntimeException('Existing ignore rules changed');
        }
        run($check, $dir);
        run(['git', 'check-ignore', '.agents/runtime/fixture/status.md'], $dir, $mode === 'git' ? 1 : 0);
    }
    $dir = "$tmp/git";
    mkdir("$dir/.agents/runtime/fixture");
    file_put_contents("$dir/.agents/runtime/fixture/status.md", "Synthetic fixture\n");
    run(['git', 'add', '.agents/runtime/fixture/status.md'], $dir);
    run($check, $dir);
    file_put_contents("$dir/.gitignore", $ignores);
    run($check, $dir, 1, 'expected Git to allow');
    copy("$agents/context/repository-map.md", "$dir/.agents/context/repository-map.md");
    run($check, $dir, 1, 'only .agents/runtime/README.md may be tracked');
    copy("$root/.agents/SCAFFOLD", "$dir/.agents/SCAFFOLD");
    run($check, $dir, 1, 'only .agents/runtime/README.md may be tracked');
    echo "PASS external and git modes, preserved exclusions, policy drift and scaffold tracking\n";
} finally {
    removeFixture($tmp);
}
