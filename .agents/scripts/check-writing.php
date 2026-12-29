<?php

declare(strict_types=1);

/*
 * Advisory English prose checks for Markdown. Reads the named files, or the
 * root README and docs/ by default. Prints locations and reasons only.
 */

require_once __DIR__.'/lib.php';

function projectDocuments(string $root): array
{
    $documents = glob("$root/README.md");
    if (is_dir("$root/docs") && !is_link("$root/docs")) {
        $tree = new RecursiveDirectoryIterator("$root/docs", FilesystemIterator::SKIP_DOTS);
        foreach (new RecursiveIteratorIterator($tree) as $file) {
            if (!$file->isLink() && $file->isFile() && preg_match('/\.(md|markdown)$/i', $file->getFilename())) {
                $documents[] = slash($file->getPathname());
            }
        }
    }
    sort($documents);

    return $documents;
}

/** Yield prose paragraphs with their starting line, joining hard-wrapped sentences. */
function writingParagraphs(string $text): Generator
{
    $fence = null;
    $paragraph = '';
    $front = str_starts_with($text, "---\n") && preg_match('/\n(?:---|\.\.\.)[ \t]*(?:\n|$)/', $text);
    foreach (explode("\n", $text."\n") as $i => $line) {
        if ($front) {
            if ($i && in_array(trim($line), ['---', '...'], true)) {
                $front = false;
            }
            continue;
        }
        if ($fence !== null) {
            if (preg_match('/^\s*'.$fence[0].'{'.strlen($fence).',}\s*$/', $line)) {
                $fence = null;
            }
            continue;
        }
        if (preg_match('/^\s*(`{3,}(?!`)(?=[^`]*$)|~{3,})/', $line, $match)) {
            $fence = $match[1];
            $line = '';
        }
        if (preg_match('/^(?: {4}|\t|\s*(?:\||#{1,6}\s|\[[^\]]+\]:|<[^>]+>))/', $line)) {
            $line = '';
        }
        $list = preg_match('/^\s*(?:[-*+]|\d+[.)])\s+/', $line);
        if (($list || trim($line) === '') && $paragraph !== '') {
            yield $start => $paragraph;
            $paragraph = '';
        }
        if (trim($line) !== '') {
            if ($paragraph === '') {
                $start = $i + 1;
            }
            $paragraph .= ' '.trim($line);
        }
    }
}

function writingWarnings(string $path): array
{
    $warnings = [];
    $definitions = [];
    $previous = '';
    // Keep distinct technical spans apart without counting their contents as prose.
    $spans = [];
    $marker = static function (array $match) use (&$spans): string {
        $id = $spans[$match[0]] ??= count($spans);

        return " {$id} ";
    };
    foreach (writingParagraphs(read($path)) as $line => $paragraph) {
        $prose = preg_replace_callback('/(`+).*?\1/', $marker, $paragraph);
        $prose = preg_replace_callback('~\]\([^)]*\)|https?://\S+|<[^>]+>~i', $marker, $prose);
        $prose = preg_replace_callback('/\b(?:GET|POST|PUT|PATCH|DELETE|HEAD|OPTIONS)\s+\/\S+|\b\w+_\w+\b/', $marker, $prose);
        $prose = trim(preg_replace('/\s+/', ' ', $prose));
        preg_match_all('/\b[A-Za-z-]+(?: [A-Za-z-]+){1,7} \(([A-Z]{2,8})\)/', $prose, $matches);
        foreach ($matches[1] as $term) {
            $definitions[$term] = true;
        }
        $issues = [];
        if (preg_match('/\b(?:it is (?:important|worth) (?:to note|noting) that|in order to|due to the fact that|in the event that|seamless(?:ly)?|cutting-edge)\b/i', $prose)) {
            $issues[] = 'filler or promotional wording';
        }
        if (preg_match('/\b(?:operationalization|aforementioned|utilization|leveraging|synergies)\b/i', $prose)) {
            $issues[] = 'jargon: consider a concrete verb or noun';
        }
        if (preg_match('/\b([a-z]{2,})\s+\1\b/i', $prose)) {
            $issues[] = 'repeated word';
        }
        // Flag a small set of specialist abbreviations rather than every uppercase identifier.
        preg_match_all('/\b(?:RPO|RTO|MTTR|SLO|SLI|RBAC|ABAC|CQRS|SSO|MFA|ETL)\b/', $prose, $terms);
        foreach ($terms[0] as $term) {
            if (!isset($definitions[$term])) {
                $issues[] = "consider explaining $term on first use";
                $definitions[$term] = true;
            }
        }
        foreach (preg_split('/[.!?]+(?:\s+|$)/', $prose, -1, PREG_SPLIT_NO_EMPTY) as $sentence) {
            $words = preg_match_all("/\b[A-Za-z]+(?:['-][A-Za-z]+)*\b/", $sentence);
            if ($words > 32) {
                $issues[] = 'long sentence (over 32 words)';
            }
            $key = strtolower(trim($sentence));
            if ($words >= 4 && $key === $previous) {
                $issues[] = 'repeated sentence';
            }
            $previous = $key;
        }
        foreach (array_unique($issues) as $issue) {
            $warnings[] = "$path:$line: writing warning: $issue";
        }
    }

    return $warnings;
}

if (realpath($_SERVER['SCRIPT_FILENAME']) !== __FILE__) {
    return;
}

$paths = array_slice($argv, 1) ?: projectDocuments(dirname(agentsDir()));
$count = 0;
foreach ($paths as $path) {
    if (!is_file($path) || !is_readable($path) || !preg_match('/\.(md|markdown)$/i', $path)) {
        fwrite(STDERR, "Expected a readable Markdown file: $path\n");
        exit(2);
    }
    foreach (writingWarnings($path) as $warning) {
        echo $warning."\n";
        $count++;
    }
}
echo count($paths)." file(s), $count warning(s). Independent reader review still required.\n";
