<?php

declare(strict_types=1);

/*
 * Copies the skills in .agents/skills/ to the folder an agent tool loads skills from.
 * Claude Code loads project skills from .claude/skills/, which is the default target.
 *
 *   php .agents/scripts/sync-skills.php                    Copy or update every skill.
 *   php .agents/scripts/sync-skills.php --check            Change nothing; exit with 1 if a copy is missing or out of date.
 *   php .agents/scripts/sync-skills.php --target=<folder>  Another tool's skills folder, relative to the repository root.
 *   php .agents/scripts/sync-skills.php --prune            Also delete copies whose skill no longer exists in .agents/skills/.
 *
 * The copies are generated: relative links are rewritten to point back into .agents/, and each SKILL.md
 * says where it came from. Edit the source in .agents/skills/, then run this again.
 * A skill folder in the target that this script didn't create is never changed or deleted.
 * See .agents/scripts/README.md.
 */

require __DIR__.'/lib.php';

$args = array_slice($argv, 1);
$check = in_array('--check', $args, true);
$prune = in_array('--prune', $args, true);
$target = '.claude/skills';
foreach ($args as $arg) {
    if (str_starts_with($arg, '--target=')) {
        $target = trim(substr($arg, strlen('--target=')), '/');
    } elseif (! in_array($arg, ['--check', '--prune'], true)) {
        fwrite(STDERR, "Unknown option $arg\n");
        exit(2);
    }
}

$agents = slash((string) realpath(agentsDir()));
$root = slash((string) realpath(dirname($agents)));
$targetDir = normalizePath("$root/$target");
if (! str_starts_with($targetDir, "$root/") || $targetDir === $agents || str_starts_with($targetDir, "$agents/")) {
    fwrite(STDERR, "The target must be inside the repository and outside .agents/.\n");
    exit(2);
}
assertNoSymlinkComponents($root, $targetDir);

$outOfDate = [];
$skipped = [];
$sources = [];
foreach (glob("$agents/skills/*", GLOB_ONLYDIR) as $sourceDir) {
    $name = basename($sourceDir);
    if (! is_file("$sourceDir/SKILL.md")) {
        continue;
    }
    $sources[] = $name;
    $destDir = "$targetDir/$name";
    assertNoSymlinkComponents($root, $destDir);

    if (is_file("$destDir/SKILL.md") && ! isOurs(read("$destDir/SKILL.md"))) {
        echo "  skipped    $name: $target/$name wasn't made by this script, so it is left alone\n";
        $skipped[] = $name;

        continue;
    }
    $manifestPath = "$destDir/.sync-manifest.json";
    if (is_dir($destDir) && ! is_file("$destDir/SKILL.md") && ! isOurManifest($manifestPath) && directoryEntries($destDir) !== []) {
        echo "  skipped    $name: $target/$name already has files and wasn't made by this script, so it is left alone\n";
        $skipped[] = $name;

        continue;
    }

    $changed = false;
    $isNew = ! is_file("$destDir/SKILL.md");
    $sourceFiles = [];
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($sourceDir, FilesystemIterator::SKIP_DOTS));
    foreach ($iterator as $file) {
        $rel = substr(slash($file->getPathname()), strlen(slash($sourceDir)) + 1);
        $sourceFiles[$rel] = $file->getPathname();
    }
    ksort($sourceFiles);
    $wantedFiles = array_keys($sourceFiles);
    $previousFiles = manifestFiles($manifestPath);
    $staleFiles = array_values(array_diff($previousFiles, $wantedFiles));
    if ($staleFiles !== []) {
        $changed = true;
        if (! $check) {
            foreach ($staleFiles as $rel) {
                $stale = "$destDir/$rel";
                assertNoSymlinkComponents($root, $stale);
                if (is_file($stale)) {
                    unlink($stale);
                    removeEmptyParents(dirname($stale), $destDir);
                }
            }
        }
    }
    foreach ($sourceFiles as $rel => $sourceFile) {
        $destination = "$destDir/$rel";
        assertNoSymlinkComponents($root, $destination);
        $wanted = copyOf($sourceFile, $destination, $name, $sourceDir, $agents, $targetDir);
        $current = is_file("$destDir/$rel") ? read("$destDir/$rel") : null;
        if ($current === $wanted) {
            continue;
        }
        $changed = true;
        if (! $check) {
            if (! is_dir(dirname("$destDir/$rel"))) {
                mkdir(dirname("$destDir/$rel"), 0777, true);
            }
            file_put_contents("$destDir/$rel", $wanted);
        }
    }
    assertNoSymlinkComponents($root, $manifestPath);
    $wantedManifest = manifest($wantedFiles);
    if (! is_file($manifestPath) || read($manifestPath) !== $wantedManifest) {
        $changed = true;
        if (! $check) {
            if (! is_dir($destDir)) {
                mkdir($destDir, 0777, true);
            }
            file_put_contents($manifestPath, $wantedManifest);
        }
    }
    if ($changed) {
        $outOfDate[] = $name;
    }
    echo '  '.str_pad($changed ? ($isNew ? ($check ? 'missing' : 'copied') : ($check ? 'outdated' : 'updated')) : 'current', 10)." $name\n";
}

foreach (glob("$targetDir/*", GLOB_ONLYDIR) ?: [] as $destDir) {
    $name = basename($destDir);
    if (in_array($name, $sources, true) || ! is_file("$destDir/SKILL.md") || ! isOurs(read("$destDir/SKILL.md"))) {
        continue;
    }
    if ($prune && ! $check) {
        removeDir($destDir);
        echo "  removed    $name: no longer in .agents/skills/\n";
    } else {
        $outOfDate[] = $name;
        echo "  stale      $name: no longer in .agents/skills/. Run with --prune to delete the copy\n";
    }
}

$except = $skipped === [] ? '' : ', except '.implode(', ', $skipped).', which this script left alone';
if ($outOfDate === []) {
    echo "sync-skills: every skill in $target/ is current$except.\n";
    exit(0);
}
if ($check) {
    echo "sync-skills: ".count($outOfDate)." skill copies in $target/ need updating. Run php .agents/scripts/sync-skills.php\n";
    exit(1);
}
echo "sync-skills: $target/ updated.\n";
exit(0);

function isOurs(string $skill): bool
{
    return preg_match('#^<!-- Copied from \.agents/skills/[a-z0-9-]+/ by \.agents/scripts/sync-skills\.php \(source [a-f0-9]{12}\)\. Edit the source, then run the script again\. -->$#m', $skill) === 1;
}

/** @return list<string> */
function directoryEntries(string $dir): array
{
    return array_values(array_diff(scandir($dir) ?: [], ['.', '..']));
}

/** Reject a target whose existing path components include symlinks, which could escape the repository. */
function assertNoSymlinkComponents(string $root, string $targetDir): void
{
    $relative = substr($targetDir, strlen($root) + 1);
    $current = $root;
    foreach (explode('/', $relative) as $part) {
        $current .= "/$part";
        if (is_link($current)) {
            fwrite(STDERR, "The target must not pass through symlinks: $current\n");
            exit(2);
        }
    }
}

/** @return list<string> */
function manifestFiles(string $path): array
{
    if (! is_file($path)) {
        return [];
    }
    $manifest = json_decode(read($path), true);
    if (! is_array($manifest) || ($manifest['generated_by'] ?? null) !== '.agents/scripts/sync-skills.php' || ! is_array($manifest['files'] ?? null)) {
        return [];
    }

    return array_values(array_filter($manifest['files'], fn ($file) => is_string($file) && $file !== '' && ! str_starts_with($file, '/') && ! str_contains($file, '..')));
}

function isOurManifest(string $path): bool
{
    if (! is_file($path) || is_link($path)) {
        return false;
    }
    $manifest = json_decode(read($path), true);

    return is_array($manifest) && ($manifest['generated_by'] ?? null) === '.agents/scripts/sync-skills.php';
}

function manifest(array $files): string
{
    return json_encode([
        'generated_by' => '.agents/scripts/sync-skills.php',
        'files' => array_values($files),
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)."\n";
}

function removeEmptyParents(string $dir, string $stop): void
{
    while ($dir !== $stop && str_starts_with($dir, "$stop/") && is_dir($dir) && ! is_link($dir) && directoryEntries($dir) === []) {
        rmdir($dir);
        $dir = dirname($dir);
    }
}

/** The content a copied file should have: links rewritten for its new place, and the marker in SKILL.md. */
function copyOf(string $source, string $dest, string $name, string $sourceDir, string $agents, string $targetDir): string
{
    $text = read($source);
    if (! str_ends_with($source, '.md')) {
        return $text;
    }

    $text = preg_replace_callback('/\]\(([^)\s]+)\)/', function (array $m) use ($source, $dest, $agents, $targetDir): string {
        $link = $m[1];
        if (preg_match('#^(https?:|mailto:|\#|/)#', $link) || str_contains($link, '<')) {
            return $m[0];
        }
        [$path, $anchor] = array_pad(explode('#', $link, 2), 2, '');
        $resolved = normalizePath(dirname($source).'/'.$path);
        // A link to another skill points to that skill's copy, next to this one.
        if (str_starts_with($resolved, "$agents/skills/")) {
            $resolved = $targetDir.'/'.substr($resolved, strlen("$agents/skills/"));
        }

        return ']('.relativePath(dirname($dest), $resolved).($anchor !== '' ? "#$anchor" : '').')';
    }, $text);

    if (basename($source) === 'SKILL.md' && preg_match('/^---\n.*?\n---\n/s', $text, $fm)) {
        $text = $fm[0]."\n".skillMarker($name, $sourceDir)."\n".substr($text, strlen($fm[0]));
    }

    return $text;
}

function removeDir(string $dir): void
{
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
    foreach ($iterator as $file) {
        $file->isDir() ? rmdir($file->getPathname()) : unlink($file->getPathname());
    }
    rmdir($dir);
}
