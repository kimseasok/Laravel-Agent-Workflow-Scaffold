<?php

declare(strict_types=1);

/*
 * Checks the .agents/ folder.
 *
 *   php .agents/scripts/check-agents.php           Consistency: links, section links, rule IDs, paths,
 *                                                  frontmatter, folder READMEs and the register.
 *   php .agents/scripts/check-agents.php --setup   Readiness of this project: context files, open entries,
 *                                                  the Commands table in AGENTS.md, and the skills copy.
 *   --skills-target=<folder>                       With --setup: where your agent tool loads skills from.
 *                                                  Default .claude/skills, checked only if .claude/ exists.
 *   --project-markdown                            Include an installed project's root Markdown in consistency checks.
 *
 * Exits with 1 when it finds a problem (or, with --setup, something still to do), otherwise 0.
 * It only reads files. See .agents/scripts/README.md.
 */

require __DIR__.'/lib.php';

$args = array_slice($argv, 1);
$setup = in_array('--setup', $args, true);
$projectMarkdown = in_array('--project-markdown', $args, true);
$skillsTarget = null;
foreach ($args as $arg) {
    if (str_starts_with($arg, '--skills-target=')) {
        $skillsTarget = trim(substr($arg, strlen('--skills-target=')), '/');
    } elseif (! in_array($arg, ['--setup', '--project-markdown'], true)) {
        fwrite(STDERR, "Unknown option $arg\n");
        exit(2);
    }
}

exit($setup ? setupReport($skillsTarget) : consistencyReport($projectMarkdown));

function consistencyReport(bool $projectMarkdown): int
{
    $agents = agentsDir();
    $root = dirname($agents);
    $problems = [];

    $roles = names("$agents/roles/*.md");
    $ruleFiles = names("$agents/rules/*.md");
    $ruleIds = [];

    foreach ($ruleFiles as $file) {
        $text = read("$agents/rules/$file.md");
        preg_match_all('/^\s*- \*\*('.preg_quote($file, '/').'\.\d+)\*\*/m', $text, $m);
        foreach (array_count_values($m[1]) as $id => $count) {
            if ($count > 1) {
                $problems[] = "rules/$file.md: rule $id is defined $count times";
            }
            $ruleIds[$id] = true;
        }
        $numbers = array_map(fn (string $id): int => (int) substr($id, strrpos($id, '.') + 1), array_unique($m[1]));
        sort($numbers);
        if ($numbers !== range(1, count($numbers))) {
            $problems[] = "rules/$file.md: rule numbers must be unique and continuous from 1";
        }
    }

    // Frontmatter, per folder.
    $kinds = [
        'roles' => ['glob' => 'roles/*.md', 'keys' => ['name', 'description'], 'roleLists' => []],
        'rules' => ['glob' => 'rules/*.md', 'keys' => ['name', 'description', 'applies_to'], 'roleLists' => ['applies_to']],
        'templates' => ['glob' => 'templates/*/*.md', 'keys' => ['name', 'description', 'filled_by', 'output'], 'roleLists' => ['filled_by']],
        'workflows' => ['glob' => 'workflows/*.md', 'keys' => ['name', 'description', 'track', 'roles'], 'roleLists' => ['roles']],
        'checklists' => ['glob' => 'checklists/*.md', 'keys' => ['name', 'description', 'used_by', 'used_in'], 'roleLists' => ['used_by']],
        'prompts' => ['glob' => 'prompts/*.md', 'keys' => ['name', 'description', 'workflow', 'steps', 'acts_as', 'next'], 'roleLists' => ['acts_as']],
        'context' => ['glob' => 'context/*.md', 'keys' => ['name', 'description', 'status', 'maintained_by', 'last_updated'], 'roleLists' => ['maintained_by']],
    ];

    $isScaffold = isScaffold($agents);
    $readmes = [];
    $register = is_file("$agents/register.md") ? read("$agents/register.md") : '';

    foreach ($kinds as $folder => $kind) {
        $readmes[$folder] = is_file("$agents/$folder/README.md") ? read("$agents/$folder/README.md") : '';
        foreach (glob("$agents/{$kind['glob']}") as $path) {
            if (basename($path) === 'README.md') {
                continue;
            }
            $rel = substr($path, strlen($agents) + 1);
            $inFolder = substr($rel, strlen($folder) + 1);
            $meta = frontmatter(read($path));

            if ($meta === null) {
                $problems[] = "$rel: no frontmatter";

                continue;
            }
            foreach ($kind['keys'] as $key) {
                if (! array_key_exists($key, $meta)) {
                    $problems[] = "$rel: frontmatter has no '$key'";
                }
            }
            if (($meta['name'] ?? null) !== basename($path, '.md')) {
                $problems[] = "$rel: 'name' doesn't match the file name";
            }
            $document = read($path);
            $requiredSections = match ($folder) {
                'roles' => basename($path) === 'orchestrator.md' ? ['Mission', 'Boundaries', 'Done when'] : ['Mission', 'Inputs', 'Boundaries', 'Done when'],
                'templates' => ['Checks before handoff'],
                'workflows' => ['Steps', 'Done when', 'Related'],
                'checklists' => ['Checklist'],
                default => [],
            };
            foreach ($requiredSections as $heading) {
                if (! preg_match('/^## '.preg_quote($heading, '/').'$/m', $document)) {
                    $problems[] = "$rel: missing required section '$heading'";
                }
            }
            foreach ($kind['roleLists'] as $key) {
                foreach ((array) ($meta[$key] ?? []) as $role) {
                    if (! in_array($role, $roles, true)) {
                        $problems[] = "$rel: '$key' names unknown role '$role'";
                    }
                }
            }
            if ($folder === 'prompts') {
                $workflow = (string) ($meta['workflow'] ?? '');
                foreach (array_map('trim', explode(',', $workflow)) as $namedWorkflow) {
                    if ($namedWorkflow !== '' && ! str_starts_with($namedWorkflow, 'the workflow named in ') && ! is_file("$agents/workflows/$namedWorkflow.md")) {
                        $problems[] = "$rel: workflow '$namedWorkflow' doesn't exist";
                    }
                }
                foreach (['Prompt', 'Placeholders', "Where you'll be asked", 'What you get', 'Related'] as $heading) {
                    if (! preg_match('/^## '.preg_quote($heading, '/').'$/m', read($path))) {
                        $problems[] = "$rel: missing required section '$heading'";
                    }
                }
            }
            if ($folder === 'workflows') {
                preg_match_all('/^### \d+\..+$/m', $document, $stepHeadings);
                foreach ($roles as $role) {
                    foreach ($stepHeadings[0] as $heading) {
                        if (str_contains($heading, $role) && ! in_array($role, (array) ($meta['roles'] ?? []), true)) {
                            $problems[] = "$rel: step heading names role '$role', but frontmatter does not";
                        }
                    }
                }
            }
            if ($folder === 'context') {
                $status = $meta['status'] ?? '';
                if (! in_array($status, ['template', 'draft', 'approved'], true)) {
                    $problems[] = "$rel: status '$status' isn't template, draft or approved";
                } elseif ($isScaffold && $status !== 'template') {
                    $problems[] = "$rel: status is '$status', but the scaffold keeps every context file at 'template'";
                }
            }
            if (! linksTo($readmes[$folder], $inFolder)) {
                $problems[] = "$folder/README.md doesn't list $inFolder";
            }
            if (! linksTo($register, $rel)) {
                $problems[] = "register.md doesn't list $rel";
            }
        }
    }

    // Skills: a folder with SKILL.md, whose frontmatter is only name and description.
    $skillsReadme = is_file("$agents/skills/README.md") ? read("$agents/skills/README.md") : '';
    foreach (glob("$agents/skills/*", GLOB_ONLYDIR) as $dir) {
        $name = basename($dir);
        $rel = "skills/$name/SKILL.md";
        if (! is_file("$dir/SKILL.md")) {
            $problems[] = "skills/$name: no SKILL.md";

            continue;
        }
        $meta = frontmatter(read("$dir/SKILL.md"));
        if ($meta === null || array_keys($meta) !== ['name', 'description']) {
            $problems[] = "$rel: frontmatter must hold only 'name' and 'description'";
        }
        if (($meta['name'] ?? null) !== $name) {
            $problems[] = "$rel: 'name' doesn't match the folder name";
        }
        if (! preg_match('/^[a-z0-9]+(-[a-z0-9]+)*$/', $name) || strlen($name) > 64) {
            $problems[] = "$rel: the name must be lowercase words joined by hyphens, at most 64 characters";
        }
        if (strlen((string) ($meta['description'] ?? '')) > 1024) {
            $problems[] = "$rel: the description is longer than 1,024 characters";
        }
        if (! linksTo($skillsReadme, "$name/SKILL.md")) {
            $problems[] = "skills/README.md doesn't list $name";
        }
        if (! linksTo($register, $rel)) {
            $problems[] = "register.md doesn't list $rel";
        }
    }

    // Scripts: each one is linked from the scripts README. The register's totals name them through build-register.php.
    $scriptsReadme = is_file("$agents/scripts/README.md") ? read("$agents/scripts/README.md") : '';
    foreach (glob("$agents/scripts/*.php") as $path) {
        if (! linksTo($scriptsReadme, basename($path))) {
            $problems[] = "scripts/README.md doesn't list ".basename($path);
        }
    }

    // Links, section links, rule IDs, paths and basic Markdown structure in every Markdown file.
    $files = markdownFiles($agents);
    foreach (glob("$root/*.md") as $top) {
        if ($isScaffold || $projectMarkdown) {
            $files[] = slash($top);
        }
    }
    $files = array_values(array_unique($files));
    sort($files);
    foreach ($files as $path) {
        $text = read($path);
        $rel = substr($path, strlen($root) + 1);

        $withoutFences = preg_replace('/^(`{3,}|~{3,})[^\n]*\n.*?^\1[ \t]*$/ms', '', $text);
        preg_match_all('/^# (.+)$/m', $withoutFences, $h1);
        if (! in_array(basename($path), ['AGENTS.md', 'CLAUDE.md'], true) && count($h1[1]) !== 1) {
            $problems[] = "$rel: expected exactly one level-one heading, found ".count($h1[1]);
        }
        preg_match_all('/^#{1,6} (.+)$/m', $withoutFences, $headings);
        foreach (array_count_values(array_map('trim', $headings[1])) as $heading => $count) {
            if ($count > 1) {
                $problems[] = "$rel: heading '$heading' appears $count times";
            }
        }
        if (preg_match_all('/^(`{3,}|~{3,})/m', $text) % 2 !== 0) {
            $problems[] = "$rel: unbalanced fenced code block";
        }
        if (substr_count($text, '<!--') !== substr_count($text, '-->')) {
            $problems[] = "$rel: unbalanced HTML comment";
        }

        preg_match_all('/\]\(([^)\s]+)\)/', $text, $m);
        foreach ($m[1] as $target) {
            if (preg_match('#^(https?:|mailto:)#', $target) || str_contains($target, '<')) {
                continue;
            }
            [$file, $anchor] = array_pad(explode('#', $target, 2), 2, '');
            $resolved = $file === '' ? $path : normalizePath(dirname($path).'/'.$file);
            if (! file_exists($resolved)) {
                $problems[] = "$rel: broken link $target";

                continue;
            }
            if ($resolved === "$agents/SCAFFOLD") {
                $problems[] = "$rel: links to SCAFFOLD, which install.php doesn't copy, so the link breaks in projects";
            }
            if ($anchor !== '' && str_ends_with($resolved, '.md') && ! in_array($anchor, anchors($resolved), true)) {
                $problems[] = "$rel: no section '#$anchor' in $file";
            }
        }

        preg_match_all('/`([a-z][a-z0-9-]*)\.(\d+)`/', $text, $m, PREG_SET_ORDER);
        foreach ($m as [, $file, $number]) {
            if (! isset($ruleIds["$file.$number"])) {
                $problems[] = in_array($file, $ruleFiles, true)
                    ? "$rel: cites $file.$number, which doesn't exist"
                    : "$rel: cites unknown rule namespace '$file' in $file.$number";
            }
        }

        preg_match_all('#\.agents/((?:[a-z0-9_-]+/)*[a-z0-9_.-]+\.(?:md|php))#i', $text, $m);
        foreach (array_unique($m[1]) as $ref) {
            if (! str_starts_with($ref, 'runtime/') && ! file_exists("$agents/$ref")) {
                $problems[] = "$rel: names .agents/$ref, which doesn't exist";
            }
        }
        preg_match_all('#`((?:templates|workflows|checklists|roles|rules|context|prompts|skills)/[a-z0-9/_-]+\.md)`#', $text, $m);
        foreach (array_unique($m[1]) as $ref) {
            if (! file_exists("$agents/$ref")) {
                $problems[] = "$rel: names $ref, which doesn't exist in .agents/";
            }
        }
    }

    // Standard roles repeat a self-contained safety block by design. Enforce exact equality so the approved
    // duplication cannot silently drift from one role to another.
    $canonicalRole = read("$agents/roles/backend-engineer.md");
    preg_match('/^## Ground rules\n\n(.*?)(?=^## )/ms', $canonicalRole, $canonicalGroundRules);
    foreach (glob("$agents/roles/*.md") as $path) {
        if (in_array(basename($path), ['README.md', 'orchestrator.md'], true)) {
            continue;
        }
        $text = read($path);
        preg_match('/^## Ground rules\n\n(.*?)(?=^## )/ms', $text, $groundRules);
        if (($groundRules[1] ?? null) !== ($canonicalGroundRules[1] ?? null)) {
            $problems[] = 'roles/'.basename($path).': standard Ground rules block differs from roles/backend-engineer.md';
        }
        if (! str_contains($text, 'Run as a separate agent, report as [AGENTS.md › Working as a role agent]')) {
            $problems[] = 'roles/'.basename($path).': missing the standard separate-agent handoff instruction';
        }
    }

    $count = count($files);
    if ($problems === []) {
        echo "check-agents: $count files checked, no problems.\n";

        return 0;
    }
    echo 'check-agents: '.$count.' files checked, '.count($problems).(count($problems) === 1 ? ' problem' : ' problems').":\n";
    foreach ($problems as $problem) {
        echo "  - $problem\n";
    }

    return 1;
}

function setupReport(?string $skillsTarget): int
{
    $agents = agentsDir();
    $root = dirname($agents);
    $todo = [];

    echo "Setup of .agents/ in $root\n\n";

    if (isScaffold($agents)) {
        echo "This is the scaffold itself (.agents/SCAFFOLD exists), where nothing is set up on purpose.\n";
        echo "Run this in the project you installed .agents/ into.\n";

        return 1;
    }
    if (! isLaravelProject($root)) {
        echo "No Laravel application yet: composer.json doesn't require laravel/framework. initialize-project creates it.\n\n";
        $todo[] = 'Create the Laravel application (initialize-project, step 5)';
    }

    echo "Context files (.agents/context/):\n";
    foreach (glob("$agents/context/*.md") as $path) {
        if (basename($path) === 'README.md') {
            continue;
        }
        $text = read($path);
        $status = frontmatter($text)['status'] ?? '?';
        [$open, $blank] = contextCounts($text);
        printf("  %-26s %-9s %3d rows open, %3d placeholders left\n", basename($path), $status, $open, $blank);
        $name = basename($path);
        if ($status === 'template' || $blank > 0) {
            $todo[] = "Fill in $name (initialize-project, or fill-context)";
        } elseif ($status === 'draft') {
            $todo[] = "Get $name approved by the user (project-initialization, last step)";
        }
        if ($open > 0) {
            $todo[] = "Answer the $open open ".($open === 1 ? 'entry' : 'entries')." in $name, or keep ".($open === 1 ? 'it' : 'them').' open on purpose';
        }
    }

    $commands = is_file("$root/AGENTS.md") ? preg_match_all('/<not recorded yet>/', read("$root/AGENTS.md")) : -1;
    echo "\nCommands table in AGENTS.md: ".($commands < 0 ? 'AGENTS.md is missing' : "$commands not recorded")."\n";
    if ($commands !== 0) {
        $todo[] = $commands < 0 ? 'Copy AGENTS.md to the repository root' : 'Record the commands in AGENTS.md (project-initialization, step 8)';
    }
    if (! is_file("$root/CLAUDE.md")) {
        $todo[] = 'Copy CLAUDE.md to the repository root, if you use Claude Code';
    }

    $target = $skillsTarget ?? '.claude/skills';
    if ($skillsTarget === null && ! is_dir("$root/.claude")) {
        echo "\nSkills: not checked. There is no .claude/ folder; give --skills-target=<folder> to check another tool's skills folder.\n";
    } else {
        echo "\nSkills in $target/:\n";
        foreach (glob("$agents/skills/*", GLOB_ONLYDIR) as $dir) {
            $name = basename($dir);
            $copy = "$root/$target/$name/SKILL.md";
            $state = ! is_file($copy) ? 'missing' : (str_contains(read($copy), skillMarker($name, $dir)) ? 'up to date' : 'out of date, or not made by sync-skills');
            printf("  %-24s %s\n", $name, $state);
            if ($state !== 'up to date') {
                $todo[] = "Run php .agents/scripts/sync-skills.php --target=$target ($name is $state)";
            }
        }
    }

    $items = glob("$agents/runtime/*", GLOB_ONLYDIR);
    echo "\nWork items in .agents/runtime/: ".count($items)."\n";

    $todo = array_values(array_unique($todo));
    if ($todo === []) {
        echo "\nReady: every context file is approved with nothing open, the commands are recorded, and the skills are in place.\n";

        return 0;
    }
    echo "\nStill to do:\n";
    foreach ($todo as $item) {
        echo "  - $item\n";
    }

    return 1;
}

/**
 * Counts in a context file's tables: rows with an open entry, and placeholders not filled in.
 * Placeholders are <...> in a table row, leaving out code spans and HTML comments.
 */
function contextCounts(string $text): array
{
    $open = 0;
    $blank = 0;
    foreach (explode("\n", $text) as $line) {
        if (! str_starts_with(ltrim($line), '|')) {
            continue;
        }
        $line = preg_replace(['/`[^`]*`/', '/<!--.*?-->/'], '', $line);
        if (preg_match('/\bOpen: /', $line)) {
            $open++;
        }
        $blank += preg_match_all('/<[a-z][^<>|]*>/i', $line);
    }

    return [$open, $blank];
}
