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

    return normalizedDocument($text);
}

function normalizedDocument(string $text): string
{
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
            fn (string $heading): string => str_replace(' ', '-', preg_replace('/[^\p{L}\p{N}_ -]/u', '', strtolower(trim($heading)))),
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

/** Check the selected storage mode against both the index and effective ignore rules. */
function storageProblems(string $root, bool $scaffold): array
{
    $problems = [];
    $policy = 'local';
    if (!$scaffold) {
        $map = read("$root/.agents/context/repository-map.md");
        if (preg_match_all('/^\s*\|\s*Runtime policy\b[^|\n]*\|\s*([^|\n]+?)\s*\|/m', $map, $rows) !== 1
            || !in_array($rows[1][0], ['local', 'git', 'external'], true)) {
            return ['repository-map.md: expected one Runtime policy row with local, git or external'];
        }
        $policy = $rows[1][0];
    }
    $runtime = "$root/.agents/runtime";
    if (is_dir($runtime) && !is_link($runtime)) {
        $tree = new RecursiveDirectoryIterator($runtime, FilesystemIterator::SKIP_DOTS);
        foreach (new RecursiveIteratorIterator($tree) as $file) {
            $path = slash($file->getPathname());
            if ($path === "$runtime/README.md") {
                continue;
            }
            if ($file->isLink() || preg_match('/\.(php\d*|phtml|js|jsx|ts|tsx|vue|py|sh|sql|css|html|exe)$/i', $path)
                || preg_match('~/(docs|app|tests|migrations|node_modules|vendor)/~i', substr($path, strlen($runtime)))) {
                $problems[] = relativePath($root, $path).': misplaced application or documentation file in runtime';
            }
        }
    }
    if (!file_exists("$root/.git")) {
        return $problems;
    }
    $git = 'git -C '.escapeshellarg($root);
    exec("$git ls-files -- .agents/runtime/ .diagram-previews/", $tracked, $exit);
    if ($exit !== 0) {
        $problems[] = 'Cannot inspect tracked work records';
    }
    foreach ($tracked as $path) {
        if (str_starts_with(ltrim($path, '"'), '.diagram-previews/')) {
            $problems[] = "$path: temporary preview tracked";
        } elseif ($policy !== 'git' && $path !== '.agents/runtime/README.md') {
            $problems[] = "$path: only .agents/runtime/README.md may be tracked";
        }
    }
    // Probe future items as well as checking every currently exposed record.
    $runtimeArg = $policy === 'git' ? '' : ' .agents/runtime/';
    exec("$git ls-files --others --exclude-standard -- .diagram-previews/$runtimeArg", $exposed, $exit);
    if ($exit !== 0) {
        $problems[] = 'Cannot check untracked records';
    }
    foreach (array_diff($exposed, ['.agents/runtime/README.md']) as $path) {
        $problems[] = "$path: expected Git to ignore this working file";
    }
    if ($policy === 'git') {
        exec("$git ls-files --others --ignored --exclude-standard -- .agents/runtime/", $hidden, $exit);
        if ($exit !== 0 || $hidden !== []) {
            $problems[] = 'Expected Git to allow runtime records. Check conflicting exclusions before staging.';
        }
    }
    foreach (['.agents/runtime/README.md' => false, '.agents/runtime/20000101-probe/status.md' => $policy !== 'git',
        '.diagram-previews/probe.svg' => true] as $path => $ignored) {
        exec("$git check-ignore -q --no-index -- ".escapeshellarg($path), $unused, $exit);
        if ($exit !== ($ignored ? 0 : 1)) {
            $problems[] = "$path: expected Git to ".($ignored ? 'ignore' : 'allow')." this path ($policy)";
        }
    }

    return $problems;
}

/** Only visible, top-level Markdown can supply UI decisions and evidence. */
function uiRecordText(string $text): ?string
{
    $visible = [];
    $fence = null;
    $comment = false;
    foreach (explode("\n", $text) as $line) {
        if ($fence !== null) {
            if (preg_match('/^ {0,3}'.$fence[0].'{'.strlen($fence).',}[ \t]*$/D', $line)) {
                $fence = null;
            }
            continue;
        }
        if (!$comment && preg_match('/^ {0,3}(`{3,}|~{3,})/', $line, $match)) {
            $fence = $match[1];
            continue;
        }
        // Only standalone comments are safe to skip. A mixed line can contain
        // a visible frame, a veto or part of an evidence field. Reject the record.
        if ($comment || str_contains($line, '<!--')) {
            $body = ltrim($line);
            if (!$comment) {
                if (!str_starts_with($body, '<!--')) {
                    return null;
                }
                $body = substr($body, 4);
            }
            $end = strpos($body, '-->');
            if (str_contains($body, '<!--') || ($end !== false && trim(substr($body, $end + 3)) !== '')) {
                return null;
            }
            $comment = $end === false;
            continue;
        }
        if (!preg_match('/^(?: {4}| *\t)/', $line)) {
            $visible[] = ltrim($line, ' ');
        }
    }
    return $comment || $fence !== null ? null : implode("\n", $visible);
}

function uiUnresolved(string $value): bool
{
    $text = trim($value, " \n\r\t`*_");
    return $text === '' || preg_match('~<[^>]*>|^(?:-+$|\?+$|(?:none|n/a|not applicable|not recorded|not reviewed|not approved|not checked|not verified|awaiting|rejected|withdrawn|revoked|failed|tbd|todo|pending|unknown|unverified|missing|deferred|blocked|open)(?=$|[\s:,.]))~i', $text);
}

/** Read a user-selected UI mode. Unset, ambiguous and template choices never imply a fallback. */
function uiDesignMode(string $context): ?string
{
    if (!in_array(frontmatter($context)['status'] ?? '', ['draft', 'approved'], true)) {
        return null;
    }
    $context = uiRecordText($context);
    if ($context === null) {
        return null;
    }
    preg_match_all('/^\|[ \t]*UI[ \t]+design[ \t]+mode[ \t]*\|([^\n]*)$/mi', $context, $matches);
    if (count($matches[1]) !== 1) {
        return null;
    }
    $row = array_map('trim', explode('|', $matches[1][0]));
    if (count($row) !== 4 || $row[3] !== '' || trim($row[2], '`') !== 'frontend' || uiUnresolved($row[1])) {
        return null;
    }

    return in_array($row[0], ['figma-required', 'figma-reference', 'specification-only'], true) ? $row[0] : null;
}

/** Concrete file paths in the Location column, relative to the project root. */
function indexedFiles(string $line): array
{
    if (!preg_match('/^\s*\|[^|]*\|([^|]*)\|/', $line, $match)) {
        return [];
    }
    $location = trim($match[1]);
    if (preg_match('/^(?:<|N\/A\b|Open:|external:)/i', $location)) {
        return [];
    }
    // Normal Markdown links already have their own path and anchor checks.
    $location = preg_replace('/\[[^\]]*]\([^)]+\)/', '', $location);
    preg_match_all('/`([^`]+)`/', $location, $spans);
    $plain = preg_replace('/`[^`]+`/', '', $location);
    $paths = array_merge($spans[1], preg_grep('/\s/', preg_split('/\s*[,;]\s*/', trim($plain)), PREG_GREP_INVERT));
    $files = [];
    foreach ($paths as $path) {
        if (preg_match('~^(?!//)[^:<>*?`#]+?\.(?:mdx?|markdown|rst|txt|ya?ml|json|html?|pdf|puml|mmd|adoc)(?:#([^\s]+))?$~iD', $path)) {
            $files[] = '/'.ltrim($path, '/');
        }
    }
    return $files;
}

/** Validate local Markdown links and reference definitions without fetching external content. */
function documentProblems(string $root, string $path): array
{
    $problems = [];
    $rel = relativePath($root, $path);
    $fence = null;
    $pending = '';
    $indexLocations = false;
    foreach (explode("\n", read($path)) as $i => $line) {
        if ($fence !== null) {
            if (preg_match('/^\s*'.$fence[0].'{'.strlen($fence).',}\s*$/', $line)) {
                $fence = null;
            }
            continue;
        }
        if (preg_match('/^\s*(`{3,}(?!`)(?=[^`]*$)|~{3,})/', $line, $match)) {
            $fence = $match[1];
            continue;
        }
        if ($rel === '.agents/context/documentation-index.md' && str_starts_with($line, '## ')) {
            $indexLocations = trim($line) === '## Where documents live';
        }
        $indexed = $indexLocations ? indexedFiles($line) : [];
        $line = preg_replace('/(`+).*?\1/', '', $line);
        $line = $pending.$line;
        $pending = '';
        if (preg_match('~(?:\]\(|^\s*\[[^\]]+\]:)\s*$~', $line)) {
            $pending = $line;
            continue;
        }
        preg_match_all('~(?:\]\(\s*|^\s*\[[^\]]+\]:\s*)(<[^>]+>|(?:[^\s()]|\([^()]*\))+)~', $line, $links);
        foreach (array_merge($links[1], $indexed) as $link) {
            $target = trim($link, '<>');
            if (preg_match('~^(?:[a-z][a-z0-9+.-]*:|//)~i', $target) && !str_starts_with(strtolower($target), 'file:')) {
                continue;
            }
            [$file, $anchor] = array_pad(explode('#', $target, 2), 2, '');
            $file = rawurldecode(explode('?', $file, 2)[0]);
            $base = str_starts_with($file, '/') ? $root : dirname($path);
            $resolved = $file === '' ? $path : normalizePath("$base/$file");
            $where = $rel.':'.($i + 1);
            if (str_contains($resolved, "\0") || ($resolved !== $root && !str_starts_with($resolved, "$root/")) || !file_exists($resolved)) {
                $problems[] = "$where: broken link $target";
                continue;
            }
            $real = slash((string) realpath($resolved));
            $dest = relativePath($root, $real);
            if (($real !== $root && !str_starts_with($real, "$root/")) || $dest === '.agents/SCAFFOLD'
                || preg_match('~^(?:\.agents/runtime(?!/README\.md$)|\.diagram-previews)(?:/|$)~', $dest)) {
                $problems[] = "$where: non-durable link $target";
            } elseif ($anchor !== '' && preg_match('/\.(md|markdown)$/i', $real)
                && !in_array(rawurldecode($anchor), anchors($real), true)) {
                $problems[] = "$where: missing section $target";
            }
        }
    }

    return $problems;
}
