<?php

declare(strict_types=1);

require __DIR__.'/fixtures.php';

// Match examples against fixed commands. Never pass shell text from Markdown to a shell.
$root = dirname(__DIR__);
$guides = "$root/docs/user-guides";
$index = file_get_contents("$guides/README.md");
$chapters = array_diff(array_map('basename', glob("$guides/*.md")), ['README.md', 'reference.md', 'troubleshooting.md']);
preg_match_all('~\[(\d{2}) · [^\]\n]+\]\(([^)]+)\)~', $index, $links, PREG_SET_ORDER);
foreach ($links as [, $label, $target]) {
    if (!in_array($target, $chapters, true) || !str_starts_with($target, "$label-")) {
        throw new RuntimeException("Check the tutorial index link for chapter $label: $target");
    }
}
foreach (array_values($chapters) as $i => $file) {
    $number = sprintf('%02d', $i + 1);
    $page = file_get_contents("$guides/$file");
    if (!str_starts_with($file, "$number-") || !preg_match('/^[^\n]*\bChapter '.$number.'\b/', $page)) {
        throw new RuntimeException("Check chapter $number in the filename and first line of $file");
    }
    if (!in_array($file, array_column($links, 2), true)) {
        throw new RuntimeException("Missing numbered tutorial link for $file");
    }
}
echo 'PASS '.count($chapters)." consecutive guide numbers, chapter headers and index links\n";

$examples = [];
foreach (["$root/README.md", ...glob("$guides/*.md")] as $file) {
    $page = file_get_contents($file);
    preg_match_all('/^```sh\n(.*?)^```$/ms', $page, $blocks);
    foreach ($blocks[1] as $block) {
        foreach (explode("\n", trim($block)) as $line) {
            $examples[$line] = basename($file);
        }
    }
    preg_match_all('~^Read AGENTS\.md\. Follow the full Prompt in (\.agents/prompts/[\w-]+\.md)\.$~m', $page, $prompts);
    foreach ($prompts[1] as $prompt) {
        if (!str_contains($page, "](../../$prompt)") || !str_contains(file_get_contents("$root/$prompt"), '## Prompt')) {
            throw new RuntimeException("Check the link and Prompt block for $prompt in $file");
        }
    }
}
$reference = file_get_contents("$guides/reference.md");
foreach (glob("$root/.agents/prompts/*.md") as $path) {
    $name = basename($path);
    if ($name !== 'README.md' && !str_contains($reference, "](../../.agents/prompts/$name)")) {
        throw new RuntimeException("Missing prompt in reference.md: $name");
    }
}

function example(string $command, string $cwd, string $expected, int $exit = 0): string
{
    global $root, $examples;
    if (!isset($examples[$command])) {
        throw new RuntimeException("Missing tutorial command: $command");
    }
    $examples[$command] = true;
    $args = explode(' ', $command);
    if ($args[0] === 'php') {
        $args[0] = PHP_BINARY;
        // Resolve the installer from the real scaffold but use a disposable sibling directory.
        if ($args[1] === '.agents/scripts/install.php') {
            $args[1] = "$root/".$args[1];
        }
    }

    return run($args, $cwd, $exit, $expected);
}

$tmp = fixtureDirectory();
try {
    $cwd = "$tmp/scaffold";
    mkdir($cwd);
    example('php -v', $cwd, 'PHP ');
    example('git --version', $cwd, 'git version');
    mkdir("$tmp/existing-shop");
    $original = "# Existing exclusions\n/shop-cache/\n";
    file_put_contents("$tmp/existing-shop/.gitignore", $original);
    file_put_contents("$tmp/existing-shop/composer.json", '{"require":{"laravel/framework":"^13.0"}}');

    foreach (['market-demo' => ' --create', 'existing-shop' => '', 'market-team' => ' --create --gitlab'] as $name => $flags) {
        $project = "$tmp/$name";
        $install = "php .agents/scripts/install.php ../$name$flags";
        $existing = $name === 'existing-shop';
        example("$install --dry-run", $cwd, $existing ? 'would be copied' : 'would be created');
        if ($existing ? (is_dir("$project/.agents") || file_get_contents("$project/.gitignore") !== $original) : file_exists($project)) {
            throw new RuntimeException("Preview modified $name");
        }
        example($install, $cwd, 'copied');
        foreach (['AGENTS.md', 'CLAUDE.md', '.gitignore', '.agents/prompts/discover-product.md'] as $file) {
            if (!is_file("$project/$file")) {
                throw new RuntimeException("Missing $name/$file");
            }
        }
        if (file_exists("$project/.agents/SCAFFOLD") || file_exists("$project/docs") || file_exists("$project/.git")) {
            throw new RuntimeException("Unexpected scaffold material or Git checkout in $name");
        }
        if ($existing && !str_contains(file_get_contents("$project/.gitignore"), '/shop-cache/')) {
            throw new RuntimeException('Existing project exclusions lost');
        }
        if ($name === 'market-team' && (!is_file("$project/.gitlab-ci.yml") || !is_file("$project/.gitlab/issue_templates/Delivery.md"))) {
            throw new RuntimeException('Missing GitLab assets');
        }
        if ($name === 'market-demo') {
            mkdir("$project/docs/product", 0700, true);
            copy("$root/docs/examples/features.md", "$project/docs/product/features.md");
        }
        example('php .agents/scripts/check-agents.php', $project, 'no problems');
        example('php .agents/scripts/check-agents.php --setup', $project, $existing ? 'Fill in' : 'No Laravel application yet', 1);
        echo "PASS $name preview, install and expected incomplete setup\n";
    }

    // Rehearse only the staged file set for pre-setup discovery, without a commit or remote.
    $demo = "$tmp/market-demo";
    run(['git', 'init', '-q', '-b', 'docs/20261229-market-discovery'], $demo);
    $guard = [PHP_BINARY, '.agents/scripts/git-guard.php'];
    run([PHP_BINARY, '.agents/scripts/check-agents.php'], $demo, 0, 'no problems');
    run([...$guard, '--enable-hook'], $demo);
    run(['git', 'check-ignore', '.agents/runtime/20261229-market-discovery/status.md'], $demo);
    foreach (['brief', 'capabilities'] as $artifact) {
        file_put_contents("$demo/docs/product/$artifact.md", "# Fictional discovery $artifact\n");
    }
    run(['git', 'add', '--', '.gitignore', 'docs/product/brief.md', 'docs/product/capabilities.md'], $demo);
    run($guard, $demo);
    $staged = run(['git', 'diff', '--cached', '--name-only'], $demo);
    if (trim($staged) !== ".gitignore\ndocs/product/brief.md\ndocs/product/capabilities.md"
        || file_get_contents("$demo/docs/product/features.md") !== file_get_contents("$root/docs/examples/features.md")) {
        throw new RuntimeException('Unexpected discovery changes');
    }
    echo "PASS discovery staging, source preservation and local runtime exclusion\n";

    $report = example('php .agents/scripts/project-plan.php --report docs/examples/market-plan.json', $root, 'SPRINT-001 · planned');
    foreach (['Developer · 6/6', 'Reviewer · 2/2', 'QA · 2/3', 'Released: 0', 'Next eligible for intake checks: none'] as $text) {
        if (!str_contains($report, $text)) {
            throw new RuntimeException("Unexpected forecast, missing $text");
        }
    }
    // Compare the issue body with the user-visible criteria and task coverage in the guide.
    $issue = json_decode(file_get_contents("$root/docs/examples/gitlab-visibility.json"), true, 512, JSON_THROW_ON_ERROR);
    $body = $issue['issue']['description'];
    $plan = file_get_contents("$guides/07-planning-a-feature.md");
    preg_match_all('/^\| (AC-\d+) \| (.+?) \|$/m', $plan, $criteria, PREG_SET_ORDER);
    preg_match_all('/^\| (T-\d+) · [^|]+\| [^|]+\| (AC-[^|]+) \|$/m', $plan, $tasks, PREG_SET_ORDER);
    if (count($criteria) !== 4 || count($tasks) !== 3) {
        throw new RuntimeException('Check the example criteria and tasks in chapter 07');
    }
    foreach ($criteria as [, $id, $description]) {
        if (!str_contains($body, "- $id: $description\n")) {
            throw new RuntimeException("GitLab example disagrees with $id");
        }
    }
    foreach ($tasks as [, $id, $coverage]) {
        if (!str_contains($body, "- $id [$coverage]:")) {
            throw new RuntimeException("GitLab example disagrees with the criteria for $id");
        }
    }

    $url = 'https://gitlab.example.test/demo/market';
    $snapshot = '--snapshot=docs/examples/gitlab-visibility.json';
    example("php .agents/scripts/gitlab.php report $url $snapshot", $root, 'review · assigned · sprint-11 · milestone 15');
    example("php .agents/scripts/gitlab.php draft $url 42 $snapshot", $root, 'Criteria: AC-1, AC-2, AC-3, AC-4');
    foreach ($examples as $line => $tested) {
        if ($tested !== true) {
            throw new RuntimeException("Add a safe test for $tested: $line");
        }
    }
    echo 'PASS offline reports, prompt index and '.count($examples)." unique shell commands\n";
} finally {
    removeFixture($tmp);
}
