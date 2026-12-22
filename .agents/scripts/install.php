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
 * It writes only in <repository>:
 *   - .agents/, copied whole, leaving out any work items in runtime/ and the SCAFFOLD marker;
 *   - AGENTS.md and CLAUDE.md: created if missing. Otherwise everything already in the file is kept, and the
 *     scaffold's text is added before a Laravel Boost block if there is one (a Laravel 13 app ships both files
 *     with one), or at the end;
 *   - .agents/scaffold-manifest.json, an upgrade baseline for files owned by the scaffold;
 *   - .claude/skills/, through sync-skills.php, unless --no-skills is given.
 * It stops without writing anything if <repository> already has .agents/, has a composer.json for something other
 * than a Laravel app, or if this copy of .agents/ isn't the scaffold (no SCAFFOLD marker, or context filled in).
 * See .agents/scripts/README.md.
 */

require __DIR__.'/lib.php';

$args = array_slice($argv, 1);
$dryRun = in_array('--dry-run', $args, true);
$skills = ! in_array('--no-skills', $args, true);
$paths = [];
foreach ($args as $arg) {
    if (str_starts_with($arg, '--')) {
        if (! in_array($arg, ['--dry-run', '--no-skills'], true)) {
            fail("Unknown option $arg");
        }
    } else {
        $paths[] = $arg;
    }
}
if (count($paths) !== 1) {
    fail('Name the repository to install into: php .agents/scripts/install.php <repository> [--dry-run] [--no-skills]');
}

$agents = agentsDir();
$source = dirname($agents);
$target = realpath($paths[0]);
if ($target === false || ! is_dir($target)) {
    fail("$paths[0] isn't a folder.");
}
if ($target === $source || str_starts_with("$target/", "$agents/")) {
    fail('Name another repository: this is the scaffold itself.');
}
if (file_exists("$target/.agents")) {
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

echo ($dryRun ? 'Dry run: nothing is written. ' : '')."Installing .agents/ into $target\n\n";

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
        copy($file->getPathname(), "$target/.agents/$rel");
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
