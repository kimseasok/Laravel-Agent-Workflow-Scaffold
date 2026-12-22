<?php

declare(strict_types=1);

/*
 * Validates deterministic golden routes through the prompt, workflow, gate and artifact graph.
 * It reads only .agents/scripts/fixtures/workflow-scenarios.json and the scaffold files it references.
 *
 *   php .agents/scripts/test-workflows.php
 */

require __DIR__.'/lib.php';

$agents = agentsDir();
$fixture = __DIR__.'/fixtures/workflow-scenarios.json';
$scenarios = json_decode(read($fixture), true);
if (! is_array($scenarios) || ! array_is_list($scenarios) || $scenarios === []) {
    workflowFail('workflow-scenarios.json must contain a non-empty scenario list.');
}

$problems = [];
foreach ($scenarios as $index => $scenario) {
    $name = is_array($scenario) ? ($scenario['name'] ?? "scenario $index") : "scenario $index";
    if (! is_array($scenario)) {
        $problems[] = "$name is not an object";
        continue;
    }
    foreach (['prompts', 'workflows', 'gates', 'artifacts'] as $field) {
        if (! isset($scenario[$field]) || ! is_array($scenario[$field]) || ! array_is_list($scenario[$field]) || $scenario[$field] === []) {
            $problems[] = "$name: '$field' must be a non-empty list";
            continue 2;
        }
    }
    foreach (array_merge($scenario['prompts'], $scenario['workflows']) as $slug) {
        if (! is_string($slug) || ! preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $slug)) {
            $problems[] = "$name: invalid prompt or workflow name";
            continue 2;
        }
    }
    $prompts = $scenario['prompts'] ?? [];
    $workflows = $scenario['workflows'] ?? [];
    foreach ($prompts as $position => $prompt) {
        $path = "$agents/prompts/$prompt.md";
        if (! is_file($path)) {
            $problems[] = "$name: prompt $prompt does not exist";
            continue;
        }
        $meta = frontmatter(read($path));
        $declared = (string) ($meta['workflow'] ?? '');
        if ($prompt !== 'resume-task' && array_intersect($workflows, array_map('trim', explode(',', $declared))) === []) {
            $problems[] = "$name: prompt $prompt declares '$declared', outside the scenario workflows";
        }
        $next = $prompts[$position + 1] ?? null;
        if ($next !== null && ! preg_match('/(?<![a-z0-9-])'.preg_quote($next, '/').'(?![a-z0-9-])/', (string) ($meta['next'] ?? ''))) {
            $problems[] = "$name: prompt $prompt does not hand off to $next";
        }
    }
    $steps = [];
    foreach ($workflows as $workflow) {
        if (! is_file("$agents/workflows/$workflow.md")) {
            $problems[] = "$name: workflow $workflow does not exist";
            continue;
        }
        $document = explode("\n## Steps\n", read("$agents/workflows/$workflow.md"), 2)[1] ?? '';
        $section = preg_split('/^## /m', $document, 2)[0];
        preg_match_all('/^### (\d+)\.[^\n]*\n(.*?)(?=^### \d+\.|\z)/ms', $section, $matches, PREG_SET_ORDER);
        foreach ($matches as $position => [, $number, $body]) {
            if ((int) $number !== $position + 1) {
                $problems[] = "$name: $workflow has an out-of-order or missing step at position ".($position + 1);
            }
            $steps[$workflow][(int) $number] = $body;
        }
    }
    $lastGate = 0;
    $lastPosition = [-1, 0];
    foreach ($scenario['gates'] as $entry) {
        if (! is_array($entry) || ! array_is_list($entry) || count($entry) !== 3
            || ! is_string($entry[0]) || ! is_int($entry[1]) || ! is_string($entry[2])) {
            $problems[] = "$name: each gate requires a workflow, step number and gate ID";
            continue;
        }
        [$workflow, $step, $gate] = $entry;
        $body = $steps[$workflow][$step] ?? '';
        $gateNumber = (int) substr($gate, 1);
        $position = [array_search($workflow, $workflows, true), $step];
        if (! preg_match('/^G[1-6]$/', $gate) || $gateNumber <= $lastGate || $position <= $lastPosition) {
            $problems[] = "$name: gate $gate is out of order";
        }
        if (! preg_match('/(?:\*\*Gate |Go or No-go at )'.preg_quote($gate, '/').'\b/', $body)) {
            $problems[] = "$name: $workflow step $step does not define $gate";
        }
        $lastGate = $gateNumber;
        $lastPosition = $position;
    }
    foreach ($scenario['artifacts'] as $entry) {
        if (! is_array($entry) || ! array_is_list($entry) || count($entry) !== 4
            || ! is_string($entry[0]) || ! is_int($entry[1]) || ! is_string($entry[2])
            || ($entry[3] !== null && (! is_string($entry[3]) || ! preg_match('~^templates/[a-z0-9-]+/[a-z0-9-]+\.md$~D', $entry[3])))) {
            $problems[] = "$name: each artifact requires a workflow, step number, output and template path or null";
            continue;
        }
        [$workflow, $step, $output, $template] = $entry;
        $body = $steps[$workflow][$step] ?? '';
        if (! str_contains($body, "`$output`")) {
            $problems[] = "$name: $workflow step $step does not reference output $output";
        }
        if ($template !== null) {
            if (! preg_match('~(?<![a-z0-9_/-])(?:\.agents/|\.\./)'.preg_quote($template, '~').'(?![a-z0-9_.-])~i', $body)) {
                $problems[] = "$name: $workflow step $step does not reference template $template";
            }
            $declaredOutput = is_file("$agents/$template") ? (frontmatter(read("$agents/$template"))['output'] ?? '') : '';
            if (! preg_match('~(?<![a-z0-9_.-])'.preg_quote($output, '~').'(?![a-z0-9_.-])~i', (string) $declaredOutput)) {
                $problems[] = "$name: $template does not produce $output";
            }
        }
    }
}

if ($problems !== []) {
    fwrite(STDERR, 'test-workflows: '.count($problems)." problem(s):\n  - ".implode("\n  - ", $problems)."\n");
    exit(1);
}

echo 'test-workflows: '.count($scenarios)." golden scenarios passed.\n";

function workflowFail(string $message): never
{
    fwrite(STDERR, "test-workflows: $message\n");
    exit(2);
}
