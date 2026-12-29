<?php

declare(strict_types=1);

// php .agents/scripts/render-diagrams.php NEW_FOLDER [file-or-directory ...]
// Writes an SVG, PNG and private index in NEW_FOLDER. Scratch files stay in a temporary folder.
// The validator uses the same pipeline without retaining its output.
require_once __DIR__.'/lib.php';

if (realpath($argv[0]) === __FILE__) {
    if (!isset($argv[1])) {
        fwrite(STDERR, "Usage: render-diagrams.php NEW_FOLDER [file-or-directory ...]\n");
        exit(2);
    }
    exit(diagramMain(array_slice($argv, 2), $argv[1]));
}

function diagramSources(string $path): Generator
{
    if (is_link($path)) {
        return;
    }
    if (is_dir($path)) {
        foreach (new DirectoryIterator($path) as $file) {
            if ($file->isDot() || $file->isLink() || in_array($file->getFilename(), [
                '.git', 'vendor', 'node_modules', '.claude', 'storage', '.next',
            ], true)) {
                continue;
            }
            yield from diagramSources($file->getPathname());
        }
        return;
    }
    $type = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    if (!in_array($type, ['md', 'markdown', 'mmd', 'mermaid', 'puml', 'plantuml'], true)) {
        return;
    }
    $text = file_get_contents($path);
    if ($text === false) {
        throw new RuntimeException("Cannot read $path");
    }
    $text = str_replace("\r\n", "\n", preg_replace('/^\xEF\xBB\xBF/', '', $text));
    if (!in_array($type, ['md', 'markdown'], true)) {
        yield [$path, in_array($type, ['puml', 'plantuml'], true) ? 'plantuml' : 'mermaid', $text, basename($path)];
        return;
    }
    $title = '';
    $fence = null;
    foreach (explode("\n", $text) as $index => $line) {
        if ($fence === null) {
            if (preg_match('/^#{1,6} +(.+)$/', $line, $heading)) {
                $title = trim($heading[1]);
            }
            if (preg_match('/^\s*(`{3,}|~{3,})\s*([^\s]*)/', $line, $match)) {
                // Backtick fences cannot have backticks in their info string.
                if ($match[1][0] === '`' && str_contains(substr(ltrim($line), strlen($match[1])), '`')) {
                    continue;
                }
                $fence = $match[1];
                $kind = match (strtolower($match[2])) {
                    'mermaid', 'mmd' => 'mermaid',
                    'plantuml', 'puml' => 'plantuml',
                    default => null,
                };
                $start = $path.':'.($index + 1);
                $body = '';
            }
        } elseif (preg_match('/^\s*'.$fence[0].'{'.strlen($fence).',}\s*$/', $line)) {
            if ($kind !== null) {
                yield [$start, $kind, $body, $title];
            }
            $fence = null;
        } elseif ($kind !== null) {
            $body .= $line."\n";
        }
    }
    if ($fence !== null && $kind !== null) {
        throw new RuntimeException("$start unclosed $kind block");
    }
}

function diagramCommand(array $args, string $cwd, string $operation): string
{
    $process = @proc_open($args, [0 => ['file', 'php://stdin', 'r'], 1 => ['pipe', 'w'], 2 => ['file', "$cwd/error.log", 'w']], $pipes, $cwd);
    if (!is_resource($process)) {
        throw new RuntimeException("$operation failed to start. Check the configured executable path.");
    }
    $result = stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    $exit = proc_close($process);
    if ($exit !== 0) {
        // Renderer errors may contain private source excerpts. Return locations without copying them.
        $errors = file_get_contents("$cwd/error.log");
        $line = preg_match('/(?:line |at |Error line )(\d+)/i', $errors, $m) ? " near line $m[1]" : '';
        throw new RuntimeException("$operation failed$line (exit $exit). Check the local tool and source.");
    }
    return $result;
}

function drawDiagram(string $tmp, string $type, string $source, bool $png): string
{
    if (trim($source) === '' || preg_match('/(?:https?|file):\/\/|<img\b|<image\b|^\s*!(?:include|import)|%%\{|^\s*---\s*$/im', $source)) {
        throw new RuntimeException('Empty or unsupported source. Use self-contained diagrams without remote resources or configuration directives.');
    }
    $formats = $png ? ['svg', 'png'] : ['svg'];
    if ($type === 'mermaid') {
        $cli = getenv('MERMAID_CLI') ?: 'mmdc';
        file_put_contents("$tmp/view.mmd", $source);
        foreach ($formats as $format) {
            diagramCommand([$cli, '-i', 'view.mmd', '-o', "view.$format", '-t', 'neutral',
                '-c', 'theme.json', '-b', 'white', '-s', '2'], $tmp, "Mermaid $format");
        }
    } else {
        if (preg_match_all('/^\s*@start/im', $source) !== 1 || !preg_match('/\A\s*@startuml[ \t]*\n.*\n@enduml\s*\z/is', $source)) {
            throw new RuntimeException('Use one @startuml / @enduml pair per PlantUML source, without output filenames.');
        }
        file_put_contents("$tmp/view.puml", $source);
        $cmd = getenv('PLANTUML_JAR') ? ['java', '-Djava.awt.headless=true', '-jar', getenv('PLANTUML_JAR')] : ['plantuml'];
        foreach ($formats as $format) {
            diagramCommand([...$cmd, '-failfast2', '-SdefaultFontSize=16', '-SArrowFontSize=15', '-charset', 'UTF-8', '-t'.$format, 'view.puml'], $tmp, "PlantUML $format");
        }
    }
    $svg = file_get_contents("$tmp/view.svg");
    if (!$svg || !str_contains($svg, '<svg') || preg_match('/data-diagram-type="ERROR"|Syntax error in text/i', $svg)) {
        throw new RuntimeException('Missing or invalid SVG');
    }
    if ($png && (@getimagesize("$tmp/view.png")[2] ?? null) !== IMAGETYPE_PNG) {
        throw new RuntimeException('Missing or invalid PNG');
    }
    return $svg;
}

// Measure rendered text, including HTML inside Mermaid foreignObject elements, in a local browser.
function inspectDiagram(string $tmp, string $svg): array
{
    $nonce = bin2hex(random_bytes(16));
    $page = <<<'HTML'
<!doctype html><meta charset="utf-8">
<meta http-equiv="Content-Security-Policy" content="default-src 'none'; script-src 'nonce-NONCE'; style-src 'unsafe-inline'; font-src data:; img-src data:">
<body><script nonce="NONCE">
const bytes = Uint8Array.from(atob("PAYLOAD"), c => c.charCodeAt(0));
const root = new DOMParser().parseFromString(new TextDecoder().decode(bytes), 'image/svg+xml').documentElement;
if (root.localName !== 'svg') throw Error('Invalid SVG');
root.querySelectorAll('script,iframe,object,embed').forEach(e => e.remove());
document.body.append(root);
const vb = root.viewBox.baseVal;
root.style.maxWidth = 'none';
root.style.width = vb.width + 'px';
root.style.height = vb.height + 'px';
const canvas = root.getBoundingClientRect();
const errors = new Set(), warnings = new Set(), boxes = [];
const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT);
for (let t; t = walker.nextNode();) {
    const el = t.parentElement, label = t.textContent.trim();
    if (!label || !el.closest('text,foreignObject') || el.closest('title,desc,style,defs')) continue;
    const style = getComputedStyle(el);
    if (style.visibility === 'hidden' || style.display === 'none') continue;
    const range = document.createRange();
    range.selectNodeContents(t);
    const rects = el.closest('text') ? [range.getBoundingClientRect()] : range.getClientRects();
    for (const box of rects) {
        if (box.width < 1 || box.height < 1) continue;
        if (label.length > 40) warnings.add('label exceeds 40 characters');
        if (parseFloat(style.fontSize) < 14) warnings.add('font below 14px');
        const limits = [canvas];
        const foreign = el.closest('foreignObject');
        if (foreign) limits.push(foreign.getBoundingClientRect());
        for (const b of limits) {
            if (box.left < b.left - 2 || box.right > b.right + 2 ||
                box.top < b.top - 2 || box.bottom > b.bottom + 2) errors.add('clipped label');
        }
        for (const old of boxes) {
            const x = Math.min(box.right,old.right) - Math.max(box.left,old.left);
            const y = Math.min(box.bottom,old.bottom) - Math.max(box.top,old.top);
            if (x > 2 && y > 2 && x*y > .12*Math.min(box.width*box.height,old.width*old.height))
                errors.add('overlapping labels');
        }
        boxes.push(box);
    }
}
const nodes = root.querySelectorAll('g.node, g.entity, g.stateGroup, g.classGroup').length;
const actors = root.querySelectorAll('rect.actor-top, g.participant, g.participant-head').length;
if (nodes > 15) warnings.add('more than 15 nodes');
if (actors > 7) warnings.add('more than 7 participants');
if (!boxes.length) errors.add('no visible labels measured');
if (canvas.width > 1200) warnings.add('wider than 1200px');
const result = {width:Math.ceil(canvas.width),height:Math.ceil(canvas.height),labels:boxes.length,
    nodes, actors, errors:[...errors], warnings:[...warnings]};
document.body.replaceChildren(document.createTextNode(JSON.stringify(result)));
</script>
HTML;
    file_put_contents("$tmp/check.html", strtr($page, ['PAYLOAD' => base64_encode($svg), 'NONCE' => $nonce]));
    $browser = getenv('DIAGRAM_BROWSER') ?: (getenv('PUPPETEER_EXECUTABLE_PATH') ?: 'google-chrome');
    $output = diagramCommand([$browser, '--headless', '--disable-gpu', '--disable-background-networking',
        '--no-first-run', '--user-data-dir='.$tmp.'/profile', '--dump-dom', 'file://'.str_replace(' ', '%20', $tmp).'/check.html'], $tmp, 'Browser inspection');
    if (!preg_match('/<body>(\{[^<]+\})\s*<\/body>/', $output, $m)) {
        throw new RuntimeException('Browser could not measure the SVG');
    }
    return json_decode($m[1], true, 512, JSON_THROW_ON_ERROR);
}

function diagramMain(array $paths, ?string $output): int
{
    $tmp = sys_get_temp_dir().'/diagrams-'.bin2hex(random_bytes(10));
    if (!mkdir($tmp, 0700)) {
        return 2;
    }
    $count = $failed = 0;
    $explicit = $paths !== [];
    $gallery = '<!doctype html><meta charset="utf-8"><title>Diagram review</title>
        <style>body{font:16px system-ui;color:#172537;background:#f1f5fa;margin:3%}section{padding:24px;margin:24px 0;background:white;overflow:auto}img{display:block;margin:24px auto}code{overflow-wrap:anywhere}</style>
        <h1>Diagram review</h1><p>Inspect every preview and compare it with its requirements. Open the PNG for a high-resolution copy.</p>';
    try {
        if ($output !== null && (file_exists($output) || !mkdir($output, 0700))) {
            throw new RuntimeException('Choose a new output directory with an existing parent.');
        }
        putenv('PLANTUML_SECURITY_PROFILE=SANDBOX');
        file_put_contents("$tmp/theme.json", '{"securityLevel":"strict","fontFamily":"Arial, sans-serif","fontSize":16,"themeCSS":".edgeTerminals,.edgeTerminals * {font-size:14px!important}","flowchart":{"nodeSpacing":48,"rankSpacing":60}}');
        $versions = [];
        foreach ($paths ?: [dirname(agentsDir())] as $path) {
            if (!file_exists($path) || is_link($path)) {
                throw new RuntimeException("Missing or linked input: $path");
            }
            $before = $count;
            foreach (diagramSources($path) as [$location, $kind, $source, $title]) {
                $id = ++$count;
                $digest = hash('sha256', $source);
                echo "$location [$kind] sha256=$digest\n";
                try {
                    if (!isset($versions[$kind])) {
                        $version = $kind === 'mermaid' ? [getenv('MERMAID_CLI') ?: 'mmdc', '--version']
                            : (getenv('PLANTUML_JAR') ? ['java', '-jar', getenv('PLANTUML_JAR'), '-version'] : ['plantuml', '-version']);
                        $versions[$kind] = strtok(diagramCommand($version, $tmp, "$kind version check"), "\n");
                        echo $versions[$kind]."\n";
                    }
                    foreach (['view.svg', 'view.png'] as $preview) {
                        if (is_file("$tmp/$preview")) {
                            unlink("$tmp/$preview");
                        }
                    }
                    $svg = drawDiagram($tmp, $kind, $source, $output !== null);
                    $report = inspectDiagram($tmp, $svg);
                    $summary = $report['width'].' × '.$report['height'].' px, '.$report['labels'].' text regions';
                    foreach (['errors' => 'FAIL', 'warnings' => 'REVIEW'] as $key => $level) {
                        if ($report[$key]) {
                            $summary .= " | $level ".implode(', ', $report[$key]);
                        }
                    }
                    echo "  $summary\n";
                    if ($report['errors']) {
                        $failed++;
                    }
                    if ($output !== null) {
                        foreach (['svg', 'png'] as $ext) {
                            if (!copy("$tmp/view.$ext", "$output/$id.$ext")) {
                                throw new RuntimeException('Cannot publish preview');
                            }
                        }
                        $gallery .= "<section><h2>$id · ".htmlspecialchars($title ?: basename($location)).'</h2><p>'.
                            htmlspecialchars($location).' · '.htmlspecialchars($summary).
                            '</p><code>'.htmlspecialchars($versions[$kind])." · SHA-256 $digest</code><p><a href=\"$id.png\">PNG</a> · <a href=\"$id.svg\">SVG</a></p><img width=\"{$report['width']}\" alt=\"".htmlspecialchars($title ?: "Diagram $id")."\" src=\"$id.svg\"></section>";
                    }
                } catch (Throwable $e) {
                    $failed++;
                    $message = "$location: ".$e->getMessage();
                    $gallery .= '<section><strong>Failed</strong> '.htmlspecialchars($message).'</section>';
                    fwrite(STDERR, "$message\n");
                }
            }
            if ($explicit && $count === $before) {
                throw new RuntimeException("No diagram sources found in $path");
            }
        }
        echo "$count diagram(s), $failed failed. Visual review still required.\n";
        if ($output !== null) {
            if (!$count || !file_put_contents("$output/index.html", $gallery."<p>$count diagram(s), $failed failed.</p>")) {
                throw new RuntimeException('No gallery produced');
            }
        }
        return $failed ? 1 : 0;
    } catch (Throwable $e) {
        fwrite(STDERR, $e->getMessage()."\n");
        return 2;
    } finally {
        $tree = new RecursiveDirectoryIterator($tmp, FilesystemIterator::SKIP_DOTS);
        foreach (new RecursiveIteratorIterator($tree, RecursiveIteratorIterator::CHILD_FIRST) as $file) {
            $file->isDir() && !$file->isLink() ? rmdir($file->getPathname()) : unlink($file->getPathname());
        }
        rmdir($tmp);
    }
}
