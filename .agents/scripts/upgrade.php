<?php

declare(strict_types=1);

/*
 * Safely upgrades an installed .agents/ copy from this scaffold.
 *
 *   php .agents/scripts/upgrade.php <repository> --dry-run
 *   php .agents/scripts/upgrade.php <repository>
 *
 * Compare the upstream baseline, local files and incoming content. Use --keep=<path> after reviewing
 * a conflicting local resolution. Validate changes before publishing the new baseline.
 */

require __DIR__.'/lib.php';

$args = array_slice($argv, 1);
$dryRun = in_array('--dry-run', $args, true);
$paths = array_values(array_filter($args, fn (string $arg): bool => ! str_starts_with($arg, '--')));
$keep = [];
foreach ($args as $arg) {
    if (str_starts_with($arg, '--keep=')) {
        $keep[substr($arg, strlen('--keep='))] = true;
    } elseif (str_starts_with($arg, '--') && $arg !== '--dry-run') {
        upgradeFail("Unknown option $arg");
    }
}
if (count($paths) !== 1) {
    upgradeFail('Name the installed repository: php .agents/scripts/upgrade.php <repository> [--dry-run] [--keep=<path>]');
}

$sourceAgents = agentsDir();
$sourceRoot = dirname($sourceAgents);
$targetRoot = realpath($paths[0]);
if (! isScaffold($sourceAgents)) {
    upgradeFail('Run upgrade.php from the scaffold, not from an installed project.');
}
if ($targetRoot === false || ! is_dir($targetRoot) || ! is_dir("$targetRoot/.agents")) {
    upgradeFail("{$paths[0]} is not an installed project with .agents/.");
}
$targetRoot = slash($targetRoot);
if ($targetRoot === $sourceRoot || str_starts_with("$targetRoot/", "$sourceAgents/") || isScaffold("$targetRoot/.agents")) {
    upgradeFail('Name an installed project, not the scaffold itself.');
}

$manifestPath = "$targetRoot/.agents/scaffold-manifest.json";
if (upgradePathHasSymlink($targetRoot, '.agents/scaffold-manifest.json')) {
    upgradeFail('the installed manifest path passes through a symlink.');
}
if (! is_file($manifestPath)) {
    upgradeFail('the installed project has no scaffold-manifest.json baseline. Upgrade it manually once; a later scaffold install or upgrade can then be automated safely.');
}
$oldBytes = file_get_contents($manifestPath);
$old = $oldBytes === false ? null : json_decode($oldBytes, true);
if (! is_array($old) || ($old['format'] ?? null) !== 1 || ! is_array($old['files'] ?? null)) {
    upgradeFail('the installed scaffold-manifest.json is invalid or uses an unsupported format.');
}
foreach ($old['files'] as $rel => $hash) {
    if (! is_string($rel)
        || ! isScaffoldOwnedPath($rel)
        || ! is_string($hash)
        || preg_match('/^[a-f0-9]{64}$/', $hash) !== 1) {
        upgradeFail("the installed scaffold-manifest.json has an unsafe or invalid entry: $rel");
    }
}

$new = scaffoldManifest($sourceRoot);
$oldFiles = $old['files'];
$newFiles = $new['files'];
$changes = $conflicts = $kept = $originals = $originalModes = [];

foreach (array_keys($oldFiles + $newFiles) as $rel) {
    $target = "$targetRoot/$rel";
    if (upgradePathHasSymlink($targetRoot, $rel)) {
        $conflicts[$rel] = 'path passes through a symlink';
        continue;
    }
    if (file_exists($target) && ! is_file($target)) {
        $conflicts[$rel] = 'path is not a regular file';
        continue;
    }
    $current = is_file($target) ? file_get_contents($target) : null;
    if ($current === false) {
        upgradeFail("can't read $rel");
    }
    $currentHash = $current === null ? null : hash('sha256', $current);
    $oldHash = $oldFiles[$rel] ?? null;
    $newHash = $newFiles[$rel] ?? null;
    if ($currentHash === $newHash || $oldHash === $newHash) {
        continue;
    }
    if ($currentHash !== $oldHash) {
        if (isset($keep[$rel])) {
            unset($keep[$rel]);
            $kept[] = $rel;
        } else {
            $conflicts[$rel] = 'local and upstream changes differ';
        }
        continue;
    }
    $incoming = $newHash === null ? null : file_get_contents("$sourceRoot/$rel");
    if ($newHash !== null && ($incoming === false || hash('sha256', $incoming) !== $newHash)) {
        upgradeFail("source changed while planning $rel");
    }
    $changes[$rel] = $incoming;
    $originals[$rel] = $current;
    if ($current !== null) {
        $mode = fileperms($target);
        if ($mode === false) {
            upgradeFail("can't read permissions for $rel");
        }
        $originalModes[$rel] = $mode & 0777;
    }
}
if ($keep !== []) {
    upgradeFail('--keep must name a current content conflict: '.implode(', ', array_keys($keep)));
}

echo ($dryRun ? 'Dry run: nothing is written. ' : '')."Upgrading .agents/ in $targetRoot\n";
foreach ($changes as $rel => $bytes) {
    $action = $bytes === null ? 'remove' : ($originals[$rel] === null ? 'add' : 'update');
    echo "  $action  $rel\n";
}
foreach ($kept as $rel) {
    echo "  keep    $rel (accepted local resolution)\n";
}
foreach ($conflicts as $rel => $reason) {
    echo "  keep    $rel ($reason)\n";
}

if ($conflicts !== []) {
    echo "\nUpgrade stopped: ".count($conflicts)." conflict(s) need a manual merge. No files were changed.\n";
    exit(1);
}
if ($dryRun) {
    echo "\nPlanned file changes: ".count($changes).".\n";
    exit(0);
}

$manifest = json_encode($new, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)."\n";
$applied = [];
try {
    foreach ($changes as $rel => $bytes) {
        upgradeReplace($targetRoot, $rel, $originals[$rel], $bytes);
        $applied[] = $rel;
    }
    echo "\nValidating the upgraded scaffold:\n";
    passthru(escapeshellarg(PHP_BINARY).' '.escapeshellarg("$targetRoot/.agents/scripts/check-agents.php"), $status);
    if ($status !== 0) {
        throw new RuntimeException('check-agents.php rejected the upgrade');
    }
    upgradeReplace($targetRoot, '.agents/scaffold-manifest.json', $oldBytes, $manifest);
} catch (RuntimeException $failure) {
    $rollbackFailures = [];
    foreach (array_reverse($applied) as $rel) {
        try {
            upgradeReplace($targetRoot, $rel, $changes[$rel], $originals[$rel], $originalModes[$rel] ?? null);
        } catch (RuntimeException $rollbackFailure) {
            $rollbackFailures[] = $rollbackFailure->getMessage();
        }
    }
    upgradeFail($failure->getMessage().($rollbackFailures === []
        ? '. Applied file changes were rolled back.'
        : '. Restore these paths from your backup: '.implode('; ', $rollbackFailures)));
}
echo "Upgrade complete. Root AGENTS.md and CLAUDE.md remain project-owned; merge instruction changes manually when their scaffold sections changed.\n";

function upgradeFail(string $message): never
{
    fwrite(STDERR, "upgrade: $message\n");
    exit(2);
}

function upgradePathHasSymlink(string $root, string $rel): bool
{
    $path = rtrim($root, '/');
    foreach (explode('/', $rel) as $part) {
        $path .= "/$part";
        if (is_link($path)) {
            return true;
        }
    }

    return false;
}

function upgradeReplace(string $root, string $rel, ?string $expected, ?string $bytes, ?int $mode = null): void
{
    clearstatcache(true);
    $path = "$root/$rel";
    if (upgradePathHasSymlink($root, $rel)
        || (file_exists($path) && ! is_file($path))
        || (is_file($path) ? file_get_contents($path) : null) !== $expected) {
        throw new RuntimeException("$rel changed after planning");
    }
    if ($bytes === null) {
        if (! unlink($path)) {
            throw new RuntimeException("can't remove $rel");
        }
        return;
    }
    $directory = dirname($path);
    if (! is_dir($directory) && ! mkdir($directory, 0777, true)) {
        throw new RuntimeException("can't create the parent directory for $rel");
    }
    $temporary = tempnam($directory, '.scaffold-upgrade-');
    if ($temporary === false || dirname(slash($temporary)) !== slash($directory)) {
        if ($temporary !== false) {
            unlink($temporary);
        }
        throw new RuntimeException("can't stage $rel");
    }
    try {
        $permissions = $mode ?? (is_file($path) ? fileperms($path) & 0777 : 0666 & ~umask());
        if (file_put_contents($temporary, $bytes) !== strlen($bytes)
            || ! chmod($temporary, $permissions)
            || ! rename($temporary, $path)) {
            throw new RuntimeException("can't replace $rel");
        }
    } finally {
        if (is_file($temporary)) {
            unlink($temporary);
        }
    }
}
