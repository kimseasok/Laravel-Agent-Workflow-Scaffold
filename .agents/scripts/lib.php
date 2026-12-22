<?php

declare(strict_types=1);

/*
 * Helpers shared by the scripts in .agents/scripts/. Not meant to be run on its own.
 */

/** The .agents/ folder: the parent of this scripts/ folder, with forward slashes. */
function agentsDir(): string
{
    return slash(dirname(__DIR__));
}

/** A path with forward slashes, so that Windows paths compare and split like the others. */
function slash(string $path): string
{
    return str_replace('\\', '/', $path);
}

/** Whether this .agents/ folder is the scaffold itself. The marker file isn't installed into projects. */
function isScaffold(string $agents): bool
{
    return is_file("$agents/SCAFFOLD");
}

function read(string $path): string
{
    $text = file_get_contents($path);
    if ($text === false) {
        fwrite(STDERR, "Can't read $path\n");
        exit(2);
    }

    if (str_starts_with($text, "\xEF\xBB\xBF")) {
        $text = substr($text, 3);
    }

    return str_replace("\r\n", "\n", $text);
}

/** The base names of the files a glob matches, without .md, leaving out README.md. */
function names(string $pattern): array
{
    $names = [];
    foreach (glob($pattern) as $path) {
        if (basename($path) !== 'README.md') {
            $names[] = basename($path, '.md');
        }
    }

    return $names;
}

/**
 * The YAML frontmatter at the top of a file, as simple "key: value" lines.
 * A value written as [a, b] becomes a list. Returns null when there is none.
 */
function frontmatter(string $text): ?array
{
    if (! preg_match('/^---\n(.*?)\n---\n/s', $text, $m)) {
        return null;
    }
    $meta = [];
    foreach (explode("\n", $m[1]) as $line) {
        if (! str_contains($line, ': ')) {
            continue;
        }
        [$key, $value] = explode(': ', $line, 2);
        $value = trim($value);
        if (str_starts_with($value, '[') && str_ends_with($value, ']')) {
            $value = array_values(array_filter(array_map('trim', explode(',', substr($value, 1, -1))), 'strlen'));
        }
        $meta[trim($key)] = $value;
    }

    return $meta;
}

function isLaravelProject(string $root): bool
{
    if (! is_file("$root/composer.json")) {
        return false;
    }
    $composer = json_decode(read("$root/composer.json"), true);

    return is_array($composer) && isset($composer['require']['laravel/framework']);
}

/** Whether Markdown text links to a path, with or without a section. */
function linksTo(string $text, string $path): bool
{
    return str_contains($text, "]($path)") || str_contains($text, "]($path#");
}

/** Every Markdown file in .agents/, leaving out the work items in runtime/. */
function markdownFiles(string $agents): array
{
    $files = [];
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($agents, FilesystemIterator::SKIP_DOTS));
    foreach ($iterator as $file) {
        $path = slash($file->getPathname());
        $rel = substr($path, strlen($agents) + 1);
        if (! str_ends_with($path, '.md') || (str_starts_with($rel, 'runtime/') && $rel !== 'runtime/README.md')) {
            continue;
        }
        $files[] = $path;
    }
    sort($files);

    return $files;
}

/** Resolves "." and ".." in a path without touching the file system. */
function normalizePath(string $path): string
{
    $parts = [];
    foreach (explode('/', slash($path)) as $i => $part) {
        if ($part === '' && $i > 0) {
            continue;
        }
        if ($part === '.') {
            continue;
        }
        if ($part === '..' && $parts !== [] && end($parts) !== '..' && end($parts) !== '') {
            array_pop($parts);

            continue;
        }
        $parts[] = $part;
    }

    return implode('/', $parts);
}

/** The path to $to, relative to the directory $fromDir. Both must be absolute. */
function relativePath(string $fromDir, string $to): string
{
    $from = explode('/', trim(normalizePath($fromDir), '/'));
    $target = explode('/', trim(normalizePath($to), '/'));
    while ($from !== [] && $target !== [] && $from[0] === $target[0]) {
        array_shift($from);
        array_shift($target);
    }

    return str_repeat('../', count($from)).implode('/', $target);
}

/** The section anchors of a Markdown file, as GitHub makes them. Headings inside code fences don't count. */
function anchors(string $path): array
{
    static $cache = [];
    if (! isset($cache[$path])) {
        $text = preg_replace('/^(`{3,})[^\n]*\n.*?^\1[ \t]*$/ms', '', read($path));
        preg_match_all('/^#{1,6} (.+)$/m', $text, $m);
        $cache[$path] = array_map(
            fn (string $heading): string => str_replace(' ', '-', preg_replace('/[^a-z0-9 -]/', '', strtolower(trim($heading)))),
            $m[1],
        );
    }

    return $cache[$path];
}

/** A hash of every file in a skill's folder, so that a copy can tell whether it is out of date. */
function skillHash(string $dir): string
{
    $files = [];
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS));
    foreach ($iterator as $file) {
        $files[substr(slash($file->getPathname()), strlen(slash($dir)) + 1)] = read($file->getPathname());
    }
    ksort($files);
    $hash = hash_init('sha1');
    foreach ($files as $rel => $content) {
        hash_update($hash, $rel."\0".$content."\0");
    }

    return substr(hash_final($hash), 0, 12);
}

/** The comment sync-skills.php puts in each copied SKILL.md, naming the source and its hash. */
function skillMarker(string $name, string $dir): string
{
    return "<!-- Copied from .agents/skills/$name/ by .agents/scripts/sync-skills.php (source ".skillHash($dir)."). Edit the source, then run the script again. -->";
}

/** Files owned by the scaffold upgrade mechanism, keyed by their path relative to the repository root. */
function scaffoldFiles(string $root): array
{
    $agents = slash($root).'/.agents';
    $files = [];
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($agents, FilesystemIterator::SKIP_DOTS));
    foreach ($iterator as $file) {
        $path = slash($file->getPathname());
        $rel = substr($path, strlen($agents) + 1);
        if (! $file->isFile() || $file->isLink() || ! isScaffoldOwnedPath(".agents/$rel")) {
            continue;
        }
        $files[".agents/$rel"] = hash_file('sha256', $path);
    }
    ksort($files);

    return $files;
}

function isScaffoldOwnedPath(string $path): bool
{
    return str_starts_with($path, '.agents/')
        && ! preg_match('~[\\\\:\x00-\x1f]~', $path)
        && array_intersect(explode('/', $path), ['', '.', '..']) === []
        && ! in_array($path, ['.agents/context', '.agents/runtime', '.agents/SCAFFOLD', '.agents/scaffold-manifest.json'], true)
        && ! str_starts_with($path, '.agents/context/')
        && (! str_starts_with($path, '.agents/runtime/') || $path === '.agents/runtime/README.md');
}

/** The upgrade baseline written into an installed project. Root instruction files are deliberately user-owned. */
function scaffoldManifest(string $sourceRoot): array
{
    $files = scaffoldFiles($sourceRoot);
    $fingerprint = hash('sha256', implode("\n", array_map(
        fn (string $path, string $hash): string => "$path\0$hash",
        array_keys($files),
        array_values($files),
    )));

    return [
        'format' => 1,
        'source_fingerprint' => $fingerprint,
        'files' => $files,
    ];
}

function writeScaffoldManifest(string $sourceRoot, string $targetRoot): void
{
    $json = json_encode(scaffoldManifest($sourceRoot), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    if ($json === false || file_put_contents("$targetRoot/.agents/scaffold-manifest.json", "$json\n") === false) {
        fwrite(STDERR, "Can't write $targetRoot/.agents/scaffold-manifest.json\n");
        exit(2);
    }
}
