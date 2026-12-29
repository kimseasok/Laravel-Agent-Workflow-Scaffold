<?php

declare(strict_types=1);

// Exercise the real tools on isolated project records and deliberately defective fixtures.
require dirname(__DIR__).'/.agents/scripts/render-diagrams.php';

function expectDiagram(bool $condition, string $case): void
{
    if (!$condition) {
        throw new RuntimeException("FAIL $case");
    }
    echo "PASS $case\n";
}

function exerciseCli(string $tmp, string $file, string $source, int $code, string $needle): void
{
    $path = "$tmp/project/.agents/runtime/fixture/$file";
    file_put_contents($path, $source);
    $process = proc_open([PHP_BINARY, dirname(__DIR__).'/.agents/scripts/validate-diagrams.php', "$tmp/project"],
        [1 => ['pipe', 'w'], 2 => ['redirect', 1]], $pipes, $tmp);
    $log = stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    $exit = proc_close($process);
    unlink($path);
    expectDiagram($exit === $code && str_contains($log, $file) && str_contains($log, $needle), "$file $needle ($exit)");
}

$tmp = sys_get_temp_dir().'/model check '.bin2hex(random_bytes(8));
if (!mkdir("$tmp/project/.agents/runtime/fixture", 0700, true)) {
    throw new RuntimeException('Could not create fixture folder');
}
try {
    $fixture = "$tmp/samples.md";
    file_put_contents($fixture, "````markdown\n```mermaid\nignored\n```\n````\n## Example\n~~~mermaid\nflowchart LR\nA --> B\n~~~\n");
    $blocks = iterator_to_array(diagramSources($fixture), false);
    expectDiagram(count($blocks) === 1 && $blocks[0][0] === "$fixture:7" && $blocks[0][3] === 'Example', 'outer fences, title and location');

    file_put_contents($fixture, "```foo``` is inline.\n```mermaid\nflowchart LR\nA --> B\n```\n");
    $blocks = iterator_to_array(diagramSources($fixture), false);
    expectDiagram(count($blocks) === 1 && $blocks[0][0] === "$fixture:2", 'inline backticks before a diagram');

    $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 80"><text x="10" y="35">Order</text>';
    $bad = inspectDiagram($tmp, $svg.'<text x="15" y="35">Invoice</text><text x="315" y="55">Truncated</text></svg>');
    expectDiagram(in_array('overlapping labels', $bad['errors'], true), 'overlapping text');
    expectDiagram(in_array('clipped label', $bad['errors'], true), 'clipped text');

    $dense = $svg.str_repeat('<g class="node"/>', 16).str_repeat('<rect class="actor-top"/>', 8).'</svg>';
    $warnings = inspectDiagram($tmp, $dense)['warnings'];
    expectDiagram(in_array('more than 15 nodes', $warnings, true) && in_array('more than 7 participants', $warnings, true), 'density warnings');

    exerciseCli($tmp, 'broken.md', "```mermaid\nflowchart LR\nA --> B[missing\n```\n", 1, 'Mermaid svg failed');
    exerciseCli($tmp, 'unclosed.md', "~~~plantuml\n@startuml\n", 2, 'unclosed');
    exerciseCli($tmp, 'invalid.puml', "@startuml\nAlice -> Bob: ping\nthis cannot be parsed as a sequence\n@enduml\n", 1, 'PlantUML svg failed');
    exerciseCli($tmp, 'crowded.mmd', "flowchart TB\n".implode("\n", array_map(fn ($i) => "A --> B$i", range(1, 16))), 0, 'more than 15 nodes');
    // This valid picture contradicts its prose. It must pass the renderer and fail human review.
    exerciseCli($tmp, 'misleading.md', "Denied requests never ship.\n```mermaid\nflowchart LR\nDenied --> Ship\n```\n", 0, 'Visual review still required');
    putenv('MERMAID_CLI='.$tmp.'/missing');
    exerciseCli($tmp, 'missing.mmd', "flowchart LR\nA --> B\n", 1, 'version check failed');
} finally {
    $tree = new RecursiveDirectoryIterator($tmp, FilesystemIterator::SKIP_DOTS);
    foreach (new RecursiveIteratorIterator($tree, RecursiveIteratorIterator::CHILD_FIRST) as $file) {
        $file->isDir() && !$file->isLink() ? rmdir($file->getPathname()) : unlink($file->getPathname());
    }
    rmdir($tmp);
}
