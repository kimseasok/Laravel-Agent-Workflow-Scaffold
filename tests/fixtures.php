<?php

declare(strict_types=1);

// Run from any directory. All mutations are confined to a fresh temporary installation.
function run(array $command, string $dir, int $expected = 0, string $message = ''): string
{
    $process = proc_open($command, [1 => ['pipe', 'w'], 2 => ['redirect', 1]], $pipes, $dir);
    if (!is_resource($process)) {
        throw new RuntimeException('Cannot start '.implode(' ', $command));
    }
    $output = stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    $code = proc_close($process);
    if ($code !== $expected || !str_contains($output, $message)) {
        throw new RuntimeException(implode(' ', $command)." returned $code, expected $expected $message\n$output");
    }

    return $output;
}

// Keep an inherited hook environment from redirecting fixture Git commands to the caller.
foreach (['GIT_DIR', 'GIT_COMMON_DIR', 'GIT_WORK_TREE', 'GIT_OBJECT_DIRECTORY', 'GIT_INDEX_FILE'] as $variable) {
    putenv($variable);
}

function fixtureDirectory(): string
{
    $tmp = sys_get_temp_dir().'/agent scaffold '.bin2hex(random_bytes(10));
    if (!mkdir($tmp, 0700)) {
        throw new RuntimeException('Cannot create test directory');
    }

    return $tmp;
}

function removeFixture(string $tmp): void
{
    $files = new RecursiveDirectoryIterator($tmp, FilesystemIterator::SKIP_DOTS);
    foreach (new RecursiveIteratorIterator($files, RecursiveIteratorIterator::CHILD_FIRST) as $file) {
        $file->isDir() && !$file->isLink() ? rmdir($file->getPathname()) : unlink($file->getPathname());
    }
    rmdir($tmp);
}
