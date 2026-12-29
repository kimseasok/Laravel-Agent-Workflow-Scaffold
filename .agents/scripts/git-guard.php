<?php

declare(strict_types=1);

/*
 * Check effective exclusions and the Git index before a commit (default, read only).
 * --enable-hook creates only an absent .git/hooks/pre-commit in a normal checkout.
 * --merge-ignore FILE appends missing Laravel patterns to the root .gitignore.
 */

require_once __DIR__.'/lib.php';

// Each pattern has a representative path for testing the effective Git rules.
function protectedPaths(): array
{
    return [
        '.env' => '.env', '.env*' => '.env.local', 'auth.json' => 'auth.json',
        '*.pem' => 'private.pem', '*.key' => 'private.key', '*.p12' => 'client.p12',
        '*.pfx' => 'client.pfx', '*.crt' => 'client.crt', '*.cer' => 'client.cer',
        '/vendor/' => 'vendor/autoload.php', 'node_modules/' => 'node_modules/package/index.js',
        '/public/build/' => 'public/build/manifest.json', '/public/hot' => 'public/hot',
        '/public/storage' => 'public/storage', '*.log' => 'storage/logs/laravel.log',
        '*.sqlite' => 'database/database.sqlite', '*.sqlite3' => 'database/db.sqlite3',
        '*.dump' => 'backup.dump', '*.sql.gz' => 'backup.sql.gz', '*dump*.sql' => 'dump.sql',
        '*backup*.sql' => 'backup.sql', '/.idea/' => '.idea/workspace.xml',
        '/.vscode/' => '.vscode/settings.json', '/.claude/settings.local.json' => '.claude/settings.local.json',
    ];
}

/** Preserve existing bytes and line endings. Never reorder or delete project rules. */
function ignoreBlock(string $existing, array $lines, string $title): string
{
    $known = preg_split('/\r?\n/', $existing);
    $new = [];
    foreach ($lines as $line) {
        if (trim($line) === '' || str_starts_with($line, '#')) {
            continue;
        }
        if (in_array($line, $known, true)) {
            // Git uses the last match. A newly added wildcard can undo an earlier exception.
            if (!str_starts_with($line, '!')) {
                continue;
            }
            $target = ltrim(substr($line, 1), '/');
            $needed = false;
            foreach ($new as $pattern) {
                if (fnmatch(ltrim($pattern, '!/'), $target)) {
                    $needed = $pattern[0] !== '!';
                }
            }
            if (!$needed) {
                continue;
            }
        }
        $known[] = $new[] = $line;
    }
    if (!$new) {
        return '';
    }
    $eol = str_contains($existing, "\r\n") ? "\r\n" : "\n";
    $prefix = $existing !== '' && !str_ends_with($existing, "\n") ? $eol : '';

    return $prefix."# $title".$eol.implode($eol, $new).$eol;
}

/** Use NUL-delimited paths, including for names with tabs or newlines. */
function gitPaths(string $root, array $args, array $input = []): array
{
    $process = proc_open(['git', '-C', $root, ...$args], [0 => ['pipe', 'r'], 1 => ['pipe', 'w']], $pipes);
    if (!$process) {
        throw new RuntimeException('Could not start Git');
    }
    if ($input) {
        fwrite($pipes[0], implode("\0", $input)."\0");
    }
    fclose($pipes[0]);
    $output = stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    $status = proc_close($process);
    if ($output === false || ($status !== 0 && !($input && $status === 1))) {
        throw new RuntimeException('Git check failed: '.$args[0]);
    }

    return $output === '' ? [] : explode("\0", rtrim($output, "\0"));
}

function gitProtectionProblems(string $root, bool $commit): array
{
    if (!file_exists("$root/.git")) {
        return $commit ? ['Initialize Git at the project root before committing.'] : [];
    }
    if (!is_file("$root/.gitignore") || is_link("$root/.gitignore")) {
        return ['Missing regular root .gitignore'];
    }
    $problems = [];
    $patterns = protectedPaths();
    $protected = [...array_values($patterns), '.env.production', '.env.testing', '.env-backup'];
    $allowed = ['.gitignore', '.env.example', 'composer.lock', 'package-lock.json', 'docs/README.md', 'docs/product/overview.md'];
    $ignored = gitPaths($root, ['check-ignore', '--no-index', '-z', '--stdin'], [...$protected, ...$allowed]);
    foreach (array_diff($protected, $ignored) as $path) {
        $problems[] = "$path: expected Git to ignore this path";
    }
    foreach (array_intersect($allowed, $ignored) as $path) {
        $problems[] = "$path: expected Git to allow this path";
    }

    // The index includes already tracked and force-added paths, even on an unborn branch.
    $files = gitPaths($root, ['ls-files', '--cached', '-z']);
    if ($commit && !in_array('.gitignore', $files, true)) {
        // The approved initial commit may be empty, but must never include staged files.
        exec('git -C '.escapeshellarg($root).' rev-parse --verify --quiet HEAD', $output, $exit);
        if ($files !== [] || $exit !== 1) {
            $problems[] = 'Stage the root .gitignore before committing.';
        }
    }
    if ($commit && gitPaths($root, ['diff', '--name-only', '-z', '--', '.gitignore', ':(glob)**/.gitignore', '.agents/context/repository-map.md'])) {
        $problems[] = 'Unstaged ignore or runtime policy changes. Review the index before committing.';
    }
    foreach ($files as $file) {
        $name = basename($file);
        if ($name === '.env.example') {
            // Only exempt the example from environment matching, never from directory bans.
            $name = '';
        }
        foreach ($patterns as $pattern => $_) {
            if ($pattern[0] === '/') {
                $prefix = trim($pattern, '/');
                $blocked = $file === $prefix || str_starts_with($file, "$prefix/");
            } elseif (str_ends_with($pattern, '/')) {
                $blocked = str_contains("/$file/", "/$pattern");
            } else {
                $blocked = fnmatch($pattern, $name);
            }
            if ($blocked) {
                $problems[] = 'Prohibited Git index path: '.json_encode($file, JSON_INVALID_UTF8_SUBSTITUTE);
                break;
            }
        }
    }

    return $problems;
}

function enableGuard(string $root): void
{
    $dir = "$root/.git/hooks";
    $file = "$dir/pre-commit";
    $script = "#!/bin/sh\nexec php .agents/scripts/git-guard.php\n";
    exec('git -C '.escapeshellarg($root).' config --get core.hooksPath', $output, $exit);
    if ($exit !== 1 || !is_dir("$root/.git") || is_link("$root/.git") || is_link($dir) || is_link($file)) {
        throw new RuntimeException('Custom hooks or shared Git directory. Integrate the guard with the existing hook owner.');
    }
    if (is_file($file) && read($file) === $script && is_executable($file)) {
        return;
    }
    if (!is_dir($dir) && !mkdir($dir)) {
        throw new RuntimeException('Cannot create Git hooks directory.');
    }
    $handle = @fopen($file, 'x');
    if (!$handle) {
        throw new RuntimeException('Existing or unwritable pre-commit hook. Keep it and integrate the guard separately.');
    }
    $written = fwrite($handle, $script);
    fclose($handle);
    if ($written !== strlen($script) || !chmod($file, 0755)) {
        throw new RuntimeException('Could not enable pre-commit hook.');
    }
}

if (realpath($_SERVER['SCRIPT_FILENAME']) !== __FILE__) {
    return;
}
$root = dirname(agentsDir());
try {
    if ($argc === 3 && $argv[1] === '--merge-ignore') {
        $target = "$root/.gitignore";
        if (!is_file($target) || is_link($target) || !is_file($argv[2])) {
            throw new RuntimeException('Expected an existing .gitignore and a Laravel ignore file.');
        }
        $block = ignoreBlock(file_get_contents($target), explode("\n", read($argv[2])), 'Laravel');
        if ($block !== '' && file_put_contents($target, $block, FILE_APPEND | LOCK_EX) !== strlen($block)) {
            throw new RuntimeException('Cannot append Laravel rules.');
        }
    } elseif ($argc !== 1 && !($argc === 2 && $argv[1] === '--enable-hook')) {
        throw new RuntimeException('Usage: git-guard.php [--enable-hook | --merge-ignore FILE]');
    }
    $issues = array_merge(storageProblems($root, isScaffold(agentsDir())), gitProtectionProblems($root, $argc === 1));
    if ($issues) {
        throw new RuntimeException(implode("\n", $issues));
    }
    if (($argv[1] ?? '') === '--enable-hook') {
        enableGuard($root);
    }
    echo "git-guard: checks passed. Review staged content separately.\n";
} catch (Throwable $error) {
    fwrite(STDERR, "git-guard: ".$error->getMessage()."\n");
    exit(1);
}
