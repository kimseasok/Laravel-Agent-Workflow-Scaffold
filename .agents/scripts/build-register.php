<?php

declare(strict_types=1);

/*
 * Rebuilds the generated parts of .agents/register.md from each file's frontmatter and its folder's README.
 *
 *   php .agents/scripts/build-register.php           Rewrites the parts between the "generated" markers.
 *   php .agents/scripts/build-register.php --check   Changes nothing; exits with 1 if the register is out of date.
 *
 * Everything outside the markers is written by hand and left alone. See .agents/scripts/README.md.
 */

require __DIR__.'/lib.php';

$check = in_array('--check', array_slice($argv, 1), true);
$agents = agentsDir();
$path = "$agents/register.md";
$register = read($path);

$parts = buildParts($agents);
$updated = $register;
foreach ($parts as $name => $body) {
    $start = "<!-- generated: $name -->";
    $end = "<!-- end generated: $name -->";
    $pattern = '/'.preg_quote($start, '/').'.*?'.preg_quote($end, '/').'/s';
    if (! preg_match($pattern, $updated)) {
        fwrite(STDERR, "register.md has no '$start' ... '$end' markers.\n");
        exit(2);
    }
    $updated = preg_replace_callback($pattern, fn () => "$start\n$body\n$end", $updated);
}

if ($updated === $register) {
    echo "build-register: register.md is up to date.\n";
    exit(0);
}
if ($check) {
    echo "build-register: register.md is out of date. Run php .agents/scripts/build-register.php\n";
    exit(1);
}
file_put_contents($path, $updated);
echo "build-register: register.md rebuilt.\n";
exit(0);

/** @return array{totals: string, tables: string} */
function buildParts(string $agents): array
{
    $sections = [];
    $counts = [];

    // Roles come from the table in roles/README.md, which says what each produces.
    preg_match_all('/^\| \d+ \| \[.+?\]\(([a-z-]+)\.md\) \| (.+?) \| (.+?) \|$/m', read("$agents/roles/README.md"), $m, PREG_SET_ORDER);
    $rows = array_map(fn ($r) => "| [{$r[1]}.md](roles/{$r[1]}.md) | {$r[2]} | {$r[3]} |", $m);
    $counts['roles'] = count($rows);
    $sections[] = table('Roles', ['File', 'Responsible for', 'Produces'], $rows);

    $rows = [];
    $ruleTotal = 0;
    foreach (files("$agents/rules/*.md") as $file) {
        $meta = frontmatter(read($file));
        $n = count(array_unique(preg_match_all('/\*\*'.preg_quote($meta['name'], '/').'\.(\d+)\*\*/', read($file), $mm) ? $mm[1] : []));
        $ruleTotal += $n;
        $rows[] = "| [{$meta['name']}.md](rules/{$meta['name']}.md) | ".short($meta['description'])." | $n | ".count((array) $meta['applies_to']).' |';
    }
    $counts['rules'] = count($rows);
    $sections[] = table('Rules', ['File', 'Covers', 'Rules', 'Roles that follow it'], $rows);

    $rows = [];
    $templateFolders = [];
    foreach (files("$agents/templates/*/*.md") as $file) {
        $rel = substr($file, strlen("$agents/templates/"));
        $templateFolders[dirname($rel)] = true;
        $meta = frontmatter(read($file));
        $rows[] = "| [$rel](templates/$rel) | ".short($meta['description']).' | '.str_replace('|', '\|', $meta['output']).' | '.implode(', ', (array) $meta['filled_by']).' |';
    }
    $counts['templates'] = count($rows);
    $sections[] = table('Templates', ['File', 'Produces', 'Saved as', 'Filled in by'], $rows);

    $rows = [];
    foreach (files("$agents/workflows/*.md") as $file) {
        $meta = frontmatter(read($file));
        $rows[] = "| [{$meta['name']}.md](workflows/{$meta['name']}.md) | ".short($meta['description'])." | {$meta['track']} | ".count((array) $meta['roles']).' |';
    }
    $counts['workflows'] = count($rows);
    $sections[] = table('Workflows', ['File', 'Purpose', 'Track', 'Roles involved'], $rows);

    $rows = [];
    $itemTotal = 0;
    foreach (files("$agents/checklists/*.md") as $file) {
        $meta = frontmatter(read($file));
        $n = preg_match_all('/^\s*- \[ \] \*\*\d+\.\*\*/m', read($file));
        $itemTotal += $n;
        $rows[] = "| [{$meta['name']}.md](checklists/{$meta['name']}.md) | ".short($meta['description'])." | $n | {$meta['used_in']} |";
    }
    $counts['checklists'] = count($rows);
    $sections[] = table('Checklists', ['File', 'Checks', 'Items', 'Used in'], $rows);

    $rows = [];
    foreach (files("$agents/prompts/*.md") as $file) {
        $meta = frontmatter(read($file));
        $rows[] = "| [{$meta['name']}.md](prompts/{$meta['name']}.md) | {$meta['workflow']} | {$meta['steps']} | {$meta['next']} |";
    }
    $counts['prompts'] = count($rows);
    $sections[] = table('Prompts', ['File', 'Starts', 'Covers', 'Next'], $rows);

    // How many Project decisions entries in the rule files name each context file.
    $decisions = [];
    foreach (files("$agents/rules/*.md") as $file) {
        if (preg_match('/## Project decisions\n(.*?)\n## /s', read($file), $sec)) {
            preg_match_all('#context/([a-z-]+)\.md#', $sec[1], $mm);
            foreach ($mm[1] as $context) {
                $decisions[$context] = ($decisions[$context] ?? 0) + 1;
            }
        }
    }
    $rows = [];
    foreach (files("$agents/context/*.md") as $file) {
        $meta = frontmatter(read($file));
        $rows[] = "| [{$meta['name']}.md](context/{$meta['name']}.md) | ".short($meta['description']).' | '.($decisions[$meta['name']] ?? 0).' | '.implode(', ', (array) $meta['maintained_by']).' |';
    }
    $counts['context'] = count($rows);
    $sections[] = table('Context templates', ['File', 'Holds', 'Rule decisions', 'Maintained by'], $rows);

    $rows = [];
    foreach (glob("$agents/skills/*/SKILL.md") as $file) {
        $meta = frontmatter(read($file));
        $rows[] = "| [{$meta['name']}](skills/{$meta['name']}/SKILL.md) | ".short($meta['description']).' |';
    }
    $counts['skills'] = count($rows);
    $sections[] = table('Skills', ['Skill', 'Does'], $rows);

    $scripts = array_map('basename', glob("$agents/scripts/*.php"));
    $folders = array_keys($templateFolders);
    $totals = [
        "| [roles/](roles/README.md) | {$counts['roles']} | One per role, from orchestrator to release-manager |",
        "| [rules/](rules/README.md) | {$counts['rules']} | $ruleTotal numbered rules, cited as `<file>.<n>` |",
        "| [templates/](templates/README.md) | {$counts['templates']} | In ".count($folders).' folders: '.implode(', ', $folders).' |',
        "| [workflows/](workflows/README.md) | {$counts['workflows']} | Routes from request to production, and the stages inside them |",
        "| [checklists/](checklists/README.md) | {$counts['checklists']} | $itemTotal items |",
        "| [prompts/](prompts/README.md) | {$counts['prompts']} | Text to paste into a new agent session |",
        "| [context/](context/README.md) | {$counts['context']} | The project's facts and decisions, holding all ".array_sum($decisions).' rule decisions |',
        "| [skills/](skills/README.md) | {$counts['skills']} | Procedures, one `SKILL.md` each |",
        "| [runtime/](runtime/README.md) | - | Work item folders, created as work starts. Not counted, so that the register doesn't change with every work item |",
        "| [scripts/](scripts/README.md) | ".count($scripts).' | Scripts that install, check and maintain `.agents/`, run with PHP: '.implode(', ', $scripts).' |',
    ];

    return [
        'totals' => "| Folder | Files | Contents |\n| --- | --- | --- |\n".implode("\n", $totals),
        'tables' => implode("\n\n", $sections),
    ];
}

function files(string $pattern): array
{
    return array_values(array_filter(glob($pattern), fn ($p) => basename($p) !== 'README.md'));
}

/** The first clause of a description: up to " - ", or its first sentence. */
function short(string $description): string
{
    $first = str_contains($description, ' - ') ? explode(' - ', $description, 2)[0] : preg_split('/(?<=\.) /', $description, 2)[0];

    return str_replace('|', '\|', rtrim($first, '.'));
}

function table(string $title, array $headers, array $rows): string
{
    return "## $title\n\n| ".implode(' | ', $headers)." |\n|".str_repeat(' --- |', count($headers))."\n".implode("\n", $rows);
}
