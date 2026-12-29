<?php

declare(strict_types=1);

/*
 * Installs .agents/ into a Laravel repository, without overwriting the instructions the repository already has.
 * Run it from the scaffold, naming the repository to install into:
 *
 *   php .agents/scripts/install.php <repository>              Install.
 *   php .agents/scripts/install.php <repository> --dry-run    Say what would be done, and change nothing.
 *   php .agents/scripts/install.php <repository> --no-skills  Don't copy the skills to .claude/skills/.
 *
 *   --create  Create a missing project directory under an existing parent. Never initialize Git or Laravel.
 *   --gitlab  Add GitLab templates and a CI job, creating an absent .gitlab-ci.yml only.
 *   --runtime=local|git|external  Select work item storage (default local).
 * It writes only in <repository>:
 *   - .gitignore, append missing baseline, preview and applicable runtime exclusions;
 *   - .agents/, with the selected policy in repository-map.md, copied whole, leaving out any work items in runtime/ and the SCAFFOLD marker;
 *   - AGENTS.md and CLAUDE.md: created if missing. Otherwise everything already in the file is kept, and the
 *     scaffold's text is added before a Laravel Boost block if there is one (a Laravel 13 app ships both files
 *     with one), or at the end;
 *   - .agents/scaffold-manifest.json, an upgrade baseline for files owned by the scaffold;
 *   - optional GitLab issue and MR templates and CI configuration with --gitlab;
 *   - .claude/skills/, through sync-skills.php, unless --no-skills is given.
 * It stops without writing anything if <repository> already has .agents/, has a composer.json for something other
 * than a Laravel app, or if this copy of .agents/ isn't the scaffold (no SCAFFOLD marker, or context filled in).
 * See .agents/scripts/README.md.
 */

require __DIR__.'/git-guard.php';

$args = array_slice($argv, 1);
$dryRun = in_array('--dry-run', $args, true);
$skills = ! in_array('--no-skills', $args, true);
$policy = null;
$paths = [];
foreach ($args as $arg) {
    if (preg_match('/^--runtime=(local|git|external)$/D', $arg, $matches) && $policy === null) {
        $policy = $matches[1];
    } elseif (str_starts_with($arg, '--')) {
        if (! in_array($arg, ['--create', '--dry-run', '--no-skills', '--gitlab'], true)) {
            fail("Unknown option $arg");
        }
    } else {
        $paths[] = $arg;
    }
}
if (count($paths) !== 1 || trim($paths[0]) === '') {
    fail('Name the repository to install into: php .agents/scripts/install.php <repository> [--create] [--dry-run] [--no-skills] [--gitlab] [--runtime=local|git|external]');
}

$agents = agentsDir();
$source = dirname($agents);
$target = realpath($paths[0]);
$missing = $target === false;
if ($missing) {
    if (! in_array('--create', $args, true)) {
        fail("Cannot find $paths[0]. Check the path or use --create to create the project directory.");
    }
    // Resolve the existing parent first so the same preflight checks run even on a dry run.
    $parent = realpath(dirname($paths[0]));
    if ($parent === false || ! is_dir($parent) || ! is_writable($parent)
        || (PHP_OS_FAMILY !== 'Windows' && ! is_executable($parent))) {
        fail("The parent directory of $paths[0] must exist and allow creating a directory inside it.");
    }
    $target = rtrim($parent, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR.basename($paths[0]);
    if (is_link($target) || file_exists($target)) {
        fail("Cannot create $target over an existing file or link.");
    }
} elseif (! is_dir($target)) {
    fail("$paths[0] isn't a folder.");
}
if (slash($target) === $source || str_starts_with(slash($target).'/', "$agents/")) {
    fail('Name another repository: this is the scaffold itself.');
}
if (file_exists("$target/.agents") || is_link("$target/.agents")) {
    fail("$target already has .agents/. This script only installs; it doesn't update or merge an existing copy.");
}
if (is_file("$target/composer.json") && ! isLaravelProject($target)) {
    fail("$target has a composer.json that doesn't require laravel/framework, so it isn't a Laravel app.");
}
if (! isScaffold($agents)) {
    fail('This copy of .agents/ is installed in a project (it has no SCAFFOLD marker). Install from the scaffold.');
}
foreach (glob("$agents/context/*.md") as $path) {
    if (basename($path) !== 'README.md' && (frontmatter(read($path))['status'] ?? '') !== 'template') {
        fail('This copy of .agents/ has context files that are filled in. Install from the scaffold, whose context files are all at status: template.');
    }
}
foreach (['AGENTS.md', 'CLAUDE.md'] as $file) {
    if (! is_file("$source/$file")) {
        fail("The scaffold's $file is missing from $source.");
    }
}

// Preflight the whole optional bundle before writing even the baseline ignore rules.
$gitlab = [];
if (in_array('--gitlab', $args, true)) {
    $gitlab = [
        '.gitlab/issue_templates/Delivery.md' => 'Delivery.md',
        '.gitlab/issue_templates/Task.md' => 'Task.md',
        '.gitlab/issue_templates/Sprint.md' => 'Sprint.md',
        '.gitlab/merge_request_templates/Delivery.md' => 'Merge.md',
        '.gitlab/ci/agents.yml' => 'agents.yml',
    ];
    if (!file_exists("$target/.gitlab-ci.yml") && !is_link("$target/.gitlab-ci.yml")) {
        $gitlab['.gitlab-ci.yml'] = 'root.yml';
    } else {
        echo "Existing .gitlab-ci.yml preserved. Review and include /.gitlab/ci/agents.yml and add a root merge request rule before relying on CI.\n";
    }
    foreach ($gitlab as $relative => $asset) {
        $file = "$target/$relative";
        for ($dir = dirname($file); $dir !== $target; $dir = dirname($dir)) {
            if (is_link($dir) || (file_exists($dir) && !is_dir($dir))) {
                fail("Unsafe directory for $relative");
            }
        }
        $contents = read("$agents/skills/manage-gitlab/assets/$asset");
        if (is_link($file) || file_exists($file)) {
            if (is_link($file) || !is_file($file) || read($file) !== $contents) {
                fail("GitLab file conflict at $relative. Install without --gitlab and integrate manually.");
            }
            unset($gitlab[$relative]);
        } else {
            $gitlab[$relative] = $contents;
        }
    }
}

$policy ??= 'local';
$ignore = "$target/.gitignore";
if (is_link($ignore) || (file_exists($ignore) && (!is_file($ignore) || !is_writable($ignore)))) {
    fail('Cannot safely append to .gitignore.');
}
$existing = is_file($ignore) ? file_get_contents($ignore) : '';
if ($existing === false) {
    fail('Cannot read existing .gitignore.');
}
$lines = [...array_keys(protectedPaths()), '!.env.example', '/.diagram-previews/'];
if ($policy !== 'git') {
    $lines[] = '/.agents/runtime/*';
    $lines[] = '!/.agents/runtime/README.md';
}
$map = preg_replace('/^(\| Runtime policy [^|]+\| )<value> \| <source> /m', '$1'.$policy.' | install.php --runtime='.$policy.' ',
    read("$agents/context/repository-map.md"), -1, $count);
if ($count !== 1) {
    fail('Expected one runtime policy row in repository-map.md.');
}

echo ($dryRun ? 'Dry run: nothing is written. ' : '')."Installing .agents/ into $target\n\n";

if ($missing) {
    if (! $dryRun && ! mkdir($target)) {
        fail("Cannot create the project directory $target.");
    }
    echo "  Project directory $target ".($dryRun ? 'would be created' : 'created')."\n";
}

$block = ignoreBlock($existing, $lines, 'Project protection and local agent files');
echo "  Runtime policy: $policy. Missing .gitignore rules:\n".$block;
if (!$dryRun && $block !== '') {
    if (file_put_contents($ignore, $block, FILE_APPEND | LOCK_EX) !== strlen($block)) {
        fail('Could not write .gitignore.');
    }
}

// 1. .agents/, leaving out work items.
$copied = 0;
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($agents, FilesystemIterator::SKIP_DOTS));
foreach ($iterator as $file) {
    $rel = substr(slash($file->getPathname()), strlen($agents) + 1);
    if ($file->isLink() || $rel === 'SCAFFOLD' || (str_starts_with($rel, 'runtime/') && $rel !== 'runtime/README.md')) {
        continue;
    }
    if (! $dryRun) {
        if (! is_dir(dirname("$target/.agents/$rel"))) {
            mkdir(dirname("$target/.agents/$rel"), 0777, true);
        }
        if ($rel === 'context/repository-map.md') {
            file_put_contents("$target/.agents/$rel", $map);
        } else {
            copy($file->getPathname(), "$target/.agents/$rel");
        }
    }
    $copied++;
}
echo "  .agents/      ".($dryRun ? 'would be copied' : 'copied').", $copied files\n";

// 2. AGENTS.md and CLAUDE.md: create them, or add our text and keep what is there:
//    before a <laravel-boost-guidelines> block if there is one, otherwise at the end.
$boost = [];
foreach (['AGENTS.md', 'CLAUDE.md'] as $file) {
    $ours = read("$source/$file");
    if (! is_file("$target/$file")) {
        $dryRun || file_put_contents("$target/$file", $ours);
        echo "  $file     ".($dryRun ? 'would be created' : 'created')."\n";

        continue;
    }
    $theirs = read("$target/$file");
    if (hasScaffoldInstructions($file, $theirs)) {
        echo "  $file     already points to the scaffold, left as it is\n";

        continue;
    }
    $at = strpos($theirs, '<laravel-boost-guidelines>');
    if ($at === false) {
        $merged = rtrim($theirs)."\n\n".$ours;
        $where = 'at the end';
    } else {
        $before = rtrim(substr($theirs, 0, $at));
        $merged = ($before === '' ? '' : "$before\n\n").rtrim($ours)."\n\n".substr($theirs, $at);
        $where = 'before its Laravel Boost block';
        $boost[] = $file;
    }
    $dryRun || file_put_contents("$target/$file", $merged);
    echo "  $file     kept, with the scaffold's text ".($dryRun ? 'to be added' : 'added')." $where\n";
}

foreach ($gitlab as $relative => $contents) {
    echo "  $relative  ".($dryRun ? 'would be created' : 'creating')."\n";
    if ($dryRun) {
        continue;
    }
    $dir = dirname("$target/$relative");
    if (!is_dir($dir) && !mkdir($dir, 0777, true)) {
        fail("Unable to create directory for $relative");
    }
    $handle = fopen("$target/$relative", 'xb');
    if (!$handle || fwrite($handle, $contents) !== strlen($contents) || !fclose($handle)) {
        fail("Unable to create $relative");
    }
}

// 3. Skills, for Claude Code.
if (! $skills) {
    echo "  .claude/skills/  not copied (--no-skills). Run php .agents/scripts/sync-skills.php in $target later if you use Claude Code.\n";
} elseif ($dryRun) {
    echo "  .claude/skills/  would be filled by sync-skills.php\n";
} else {
    echo "\n";
    passthru(escapeshellarg(PHP_BINARY).' '.escapeshellarg("$target/.agents/scripts/sync-skills.php"), $status);
    if ($status !== 0) {
        fail('sync-skills.php failed. Everything else is installed; run it again in the repository to finish.');
    }
}

// 4. Record the exact installed scaffold files, then validate the result. Root instruction files are merged
// with project-owned content and are intentionally outside this automatic upgrade baseline.
if (! $dryRun) {
    writeScaffoldManifest($source, $target);
    echo "  .agents/scaffold-manifest.json  upgrade baseline written\n";
    echo "\nValidating the installed scaffold:\n";
    passthru(escapeshellarg(PHP_BINARY).' '.escapeshellarg("$target/.agents/scripts/check-agents.php"), $status);
    if ($status !== 0) {
        fail('the files were installed, but check-agents.php found problems. Review the output above before using the scaffold.');
    }
}

if ($boost !== []) {
    echo "\nNote: ".implode(' and ', $boost).' '.(count($boost) > 1 ? 'hold' : 'holds').' Laravel Boost guidelines. boost:install rewrites only the <laravel-boost-guidelines> block, so the added text stays.';
}
if (count($boost) === 2) {
    echo "\nNote: Claude Code reads both files, because CLAUDE.md imports AGENTS.md. boost:install writes Claude Code's guidelines to CLAUDE.md,"
        ."\n      and writes AGENTS.md only for the other agents it supports, such as Codex, Cursor or Copilot. Until then, the block in"
        ."\n      AGENTS.md is the first-run text that asks for Boost to be installed. If you use only Claude Code, delete that block"
        ."\n      from AGENTS.md after running boost:install. If you also use one of those agents, keep it: Claude Code then reads"
        ."\n      Boost's guidelines twice, which costs some context but conflicts with nothing.";
}
echo "\n\nNext, in $target:\n";
echo "  Check the runtime policy and exclusions with php .agents/scripts/check-agents.php once Git is initialized.\n";
if ($policy === 'external') {
    echo "  Confirm the authorized external store and access before starting any work item.\n";
}
echo "  Before the first non-empty commit, enable php .agents/scripts/git-guard.php --enable-hook or integrate the guard with existing hooks.\n";
echo "  1. If the product isn't defined yet, run the discover-product prompt (.agents/prompts/discover-product.md).\n";
echo "  2. Run the initialize-project prompt (.agents/prompts/initialize-project.md).\n";
echo "  3. Run php .agents/scripts/check-agents.php --setup to see what is left.\n";
exit(0);

function fail(string $message): never
{
    fwrite(STDERR, "install: $message\n");
    exit(2);
}

/** Whether a root instruction file contains this scaffold's actual marker or its pre-marker canonical import. */
function hasScaffoldInstructions(string $file, string $text): bool
{
    if (str_contains($text, "<!-- laravel-agent-workflow-scaffold:$file -->")) {
        return true;
    }

    return $file === 'AGENTS.md'
        ? preg_match('#^Instructions for AI agents working in this repository\. Work here follows the role-based workflow in \[\.agents/\]\(\.agents/README\.md\)\.#m', $text) === 1
        : preg_match('/^@AGENTS\.md\s*$/m', $text) === 1;
}
