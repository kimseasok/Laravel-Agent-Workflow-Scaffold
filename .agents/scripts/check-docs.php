<?php

declare(strict_types=1);

/*
 * Read only. Check the Documentation impact table in the selected record.
 * --plan --record=PATH
 * (--discovery | --feature) --base=SHA [--head=SHA] (--record=PATH | --list)
 * Use --record=- for an authorized stream. No network or automatic runtime lookup.
 */

require __DIR__.'/lib.php';

function usageError(string $reason): never
{
    fwrite(STDERR, "check-docs: $reason\n");
    exit(2);
}

function impactGit(string ...$args): string
{
    $process = proc_open(['git', ...$args], [1 => ['pipe', 'w'], 2 => ['redirect', 1]], $pipes, dirname(agentsDir()));
    if (!is_resource($process)) {
        usageError('Git is required for revision checks.');
    }
    $output = stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    if (proc_close($process) !== 0) {
        usageError('Cannot read Git history. Check the base, head and checkout depth.');
    }
    return $output;
}

// Compare blobs, so mode-only changes, untracked files and symlinks cannot count as updates.
function impactTree(string $sha): array
{
    $files = [];
    foreach (explode("\0", impactGit('ls-tree', '-rz', $sha)) as $entry) {
        if (preg_match('/^100[0-7]{3} blob ([a-f0-9]+)\t(.*)$/sD', $entry, $match)) {
            $files[$match[2]] = $match[1];
        }
    }
    return $files;
}

function impactRows(string $text): array
{
    $parts = preg_split('/^## Documentation impact[ \t]*$/m', str_replace("\r\n", "\n", $text));
    if (count($parts) !== 2) {
        return [[], ['Expected exactly one Documentation impact section.']];
    }
    $lines = explode("\n", trim(preg_split('/^#{1,2} /m', $parts[1], 2)[0]));
    $rows = [];
    $errors = [];
    foreach ($lines as $i => $line) {
        $line = trim($line);
        $cells = array_map('trim', explode('|', substr($line, 1, -1)));
        if (!str_starts_with($line, '|') || !str_ends_with($line, '|') || count($cells) !== 5
            || ($i === 0 && $cells !== ['Topic', 'Destination', 'Owner', 'Status', 'Evidence'])
            || ($i === 1 && preg_grep('/^:?-{3,}:?$/', $cells, PREG_GREP_INVERT))) {
            $errors[] = 'Malformed Documentation impact table at row '.($i + 1);
        } elseif ($i >= 2) {
            $rows[] = $cells;
        }
    }
    return [$rows, $errors];
}

function usableCell(string $value): bool
{
    return !preg_match('/^(?:|-+|none|unknown|tbd|todo|n\/?a|pending|blocked|unchanged|updated|not applicable|<.*>)$/iD', $value);
}

function durableDestination(string $path): bool
{
    if (str_starts_with($path, 'external:')) {
        return (bool) preg_match('~^external:[a-zA-Z0-9][a-zA-Z0-9._-]*$~D', $path);
    }
    return usableCell($path) && !preg_match('~(?:^|/)(?:\.{0,2}|\.git|\.diagram-previews|\.agents/runtime)(?:/|$)|[\\\\:<>\x00-\x1f]~i', $path)
        && !preg_match('~\.(?:php|js|ts|vue|jsx|tsx|blade|lock)$|^(?:composer|package(?:-lock)?)\.json$~iD', $path);
}

$options = [];
foreach (array_slice($argv, 1) as $arg) {
    if (!preg_match('/^--(?:(plan|discovery|feature|list)|(record|base|head)=(.+))$/D', $arg, $match)) {
        usageError('Expected --plan, --discovery or --feature with --record=PATH or --list and review revisions.');
    }
    $key = $match[1] ?: $match[2];
    if (isset($options[$key])) {
        usageError("Duplicate --$key.");
    }
    $options[$key] = $match[3] ?? true;
}
$plan = isset($options['plan']);
$discovery = isset($options['discovery']);
if (count(array_intersect(['plan', 'discovery', 'feature'], array_keys($options))) !== 1
    || isset($options['record']) === isset($options['list'])
    || ($plan && (isset($options['head']) || isset($options['base']))) || (!$plan && !isset($options['base']))) {
    usageError('Choose one phase, --record=PATH or --list, and --base=SHA for reviews only.');
}

$context = [
    'overview' => 'project-overview', 'product' => 'product-context', 'terms' => 'domain-glossary',
    'domain' => 'domain-map', 'layout' => 'repository-map', 'decisions' => 'decision-index',
    'stack' => 'technology-stack', 'index' => 'documentation-index', 'constraints' => 'known-constraints',
    'architecture' => 'architecture-context', 'ui' => 'design-system', 'release' => 'current-release',
];
foreach ($context as $topic => $name) {
    $context[$topic] = ".agents/context/$name.md";
}
$required = $discovery ? ['scope', 'capabilities'] : ['scope', 'requirements', 'design', 'guide', 'changelog'];
$required = array_merge($required, ['overview', 'product', 'terms']);
$mandatory = $discovery ? ['scope', 'capabilities'] : ['scope', 'requirements', 'design'];
$modules = [];
$templates = false;
$errors = [];
$revision = 'planning';
if (!$plan) {
    foreach (['base', 'head'] as $key) {
        $id = $options[$key] ?? trim(impactGit('rev-parse', 'HEAD'));
        if (!preg_match('/^(?:[a-f0-9]{40}|[a-f0-9]{64})$/D', $id) || trim(impactGit('rev-parse', '--verify', "$id^{commit}")) !== $id) {
            usageError("Supply a full $key commit ID.");
        }
        $options[$key] = $id;
    }
    $base = $options['base'];
    $head = $options['head'];
    if (trim(impactGit('merge-base', $base, $head)) !== $base) {
        usageError('The comparison base must be an ancestor of the reviewed head.');
    }
    if (!$discovery && $head === $base) {
        usageError('Feature review requires a change from the comparison base.');
    }
    $revision = "$base..$head";
    $old = impactTree($base);
    $new = impactTree($head);
    $changed = array_diff_assoc($new, $old) + array_diff_assoc($old, $new);
    // Discovery can commit only the approved documents before setup tracks the scaffold.
    $untrackedSetup = $discovery && !array_intersect($context, array_keys($old + $new));
    $templates = $untrackedSetup;
    foreach ($context as $topic => $path) {
        if ($untrackedSetup) {
            continue;
        }
        if (isset($changed[$path])) {
            $required[] = $topic;
        }
        if (!isset($new[$path])) {
            $errors[] = "Missing context file $path";
        } else {
            $status = frontmatter(normalizedDocument(impactGit('show', "$head:$path")))['status'] ?? '';
            if (!in_array($status, ['template', 'draft', 'approved'], true)) {
                $errors[] = "Invalid context status in $path";
            }
            $templates = $templates || $status === 'template';
            if ($discovery && !isset($old[$path]) && $status !== 'template') {
                $errors[] = "Discovery cannot initialize context: $path";
            }
            if ($discovery && isset($old[$path], $changed[$path])) {
                $prior = frontmatter(normalizedDocument(impactGit('show', "$base:$path")))['status'] ?? '';
                $templates = $templates || $prior === 'template';
            }
        }
    }
    if ($templates && !$discovery) {
        $errors[] = 'Feature review requires an initialized project.';
    }
    if ($discovery && $templates) {
        foreach ($context as $path) {
            if (isset($old[$path], $changed[$path])) {
                $errors[] = "Leave context untouched before setup: $path";
            }
        }
        // A first commit can include the unfilled scaffold. It is not a product update.
        $required = ['scope', 'capabilities', 'overview', 'product', 'terms'];
    }
    if (!$discovery) {
        $signals = [
            '~^(?:composer\.(?:json|lock)|package(?:-lock)?\.json|yarn\.lock|pnpm-lock\.yaml)$~' => 'stack',
            '~(?:^|/)(?:routes/|Http/(?:Controllers|Requests|Resources)/)~i' => 'api',
            '~(?:^|/)(?:Policies/|Permissions/|[^/]*(?:Policy|Permission|AuthServiceProvider)\.php$)~i' => 'permissions',
            '~^(?:config/|\.env\.example$|bootstrap/|app/Console/Commands/)~' => 'setup',
            '~(?:^|/)(?:Jobs/|Console/|routes/console\.php|deploy/|infra/)~i' => 'operations',
            '~(?:^|/)(?:Events|Listeners)/~' => 'events',
            '~(?:^|/)database/migrations/~i' => 'data',
            '~^(?:resources/(?:js|views|css)/|app/Filament/)~' => 'ui',
            '~^docs/(?:architecture/)?(?:decisions|adr)/~i' => 'decisions',
        ];
        foreach ($changed as $path => $_) {
            if (!is_string($path) || str_starts_with($path, '.agents/')) {
                continue;
            }
            foreach ($signals as $pattern => $topic) {
                if (preg_match($pattern, $path)) {
                    $required[] = $topic;
                }
            }
            if (preg_match('~^((?:app/)?Modules/[^/]+)/~i', $path, $match)) {
                $modules[$match[1].'/README.md'] = true;
            }
        }
        foreach ($modules as $readme => $_) {
            $required[] = 'domain';
            if (!isset($old[$readme]) || !isset($new[$readme])) {
                array_push($required, 'layout', 'decisions');
            }
            if (!isset($new[$readme])) {
                $prefix = dirname($readme).'/';
                foreach ($new as $path => $_blob) {
                    if (str_starts_with((string) $path, $prefix)) {
                        $errors[] = "Missing module README $readme";
                        break;
                    }
                }
                unset($modules[$readme]); // A removed module has no current README.
            }
        }
    }
}

$required = array_unique($required);
if (isset($options['list'])) {
    echo "Documentation topics for $revision (also review project-specific paths):\n";
    foreach ($required as $topic) {
        echo $topic.' '.($templates && $discovery && isset($context[$topic]) ? 'template' : ($context[$topic] ?? ''))."\n";
    }
    foreach ($modules as $readme => $_) {
        echo "module $readme\n";
    }
} else {
    $file = $options['record'];
    if ($file !== '-' && (!is_file($file) || !is_readable($file))) {
        usageError('Cannot read the selected documentation record.');
    }
    [$rows, $tableErrors] = impactRows(read($file === '-' ? 'php://stdin' : $file));
    $errors = array_merge($errors, $tableErrors);
    $seen = [];
    $preserved = [];
    $excluded = [];
    foreach ($rows as [$topic, $path, $owner, $state, $proof]) {
        if (!preg_match('/^[a-z][a-z0-9-]*$/D', $topic) || isset($seen[$topic][$path]) || isset($excluded[$topic])) {
            $errors[] = "Invalid, duplicate or contradictory topic: $topic";
        }
        if (!usableCell($owner) || !usableCell($proof)) {
            $errors[] = "$topic needs an owner and specific evidence.";
        }
        if (!in_array($state, ['Updated', 'Unchanged', 'Not applicable'], true) && !($state === 'Pending' && $plan)) {
            $errors[] = "$topic cannot pass in state $state.";
        }
        if ($state === 'Pending' && !preg_match('/\bT-[1-9][0-9]*\b/', $proof)) {
            $errors[] = "$topic needs a T-n task reference in its evidence.";
        }
        $deferred = $templates && $discovery && isset($context[$topic]);
        if ($state === 'Not applicable') {
            if ($path !== '-' || isset($seen[$topic]) || in_array($topic, $mandatory, true)
                || (isset($context[$topic]) && !$deferred) || $topic === 'module') {
                $errors[] = "$topic requires a destination or has conflicting exclusions.";
            }
            $excluded[$topic] = true;
        } elseif ($deferred) {
            $errors[] = "$topic is a template until initialization.";
        } elseif (!durableDestination($path) || (isset($context[$topic]) && $context[$topic] !== $path)
            || ($topic === 'module' && !str_ends_with($path, '/README.md'))) {
            $errors[] = "$topic has an invalid destination. Expected ".($context[$topic] ?? 'a durable document').'.';
        } elseif ($plan && $state !== 'Pending' && !str_starts_with($path, 'external:')) {
            $local = dirname(agentsDir()).'/'.$path;
            if (!is_file($local) || slash((string) realpath($local)) !== $local) {
                $errors[] = "$topic has no regular document at $path";
            }
        } elseif (!$plan && !str_starts_with($path, 'external:')) {
            if (!isset($new[$path])) {
                $errors[] = "$topic missing at reviewed head: $path";
            } elseif (($state === 'Updated') !== isset($changed[$path])) {
                $errors[] = "$topic state disagrees with committed change: $path";
            }
        }
        if ($state === 'Updated' || $state === 'Unchanged') {
            $preserved[$topic] = true;
        }
        $seen[$topic][$path] = true;
    }
    if ($plan) {
        foreach (array_diff($mandatory, array_keys($preserved)) as $topic) {
            $errors[] = "Preserve approved $topic before G2.";
        }
    }
    foreach ($required as $topic) {
        if (!isset($seen[$topic])) {
            $errors[] = "Missing topic $topic ".($context[$topic] ?? '');
        }
    }
    foreach ($modules as $readme => $_) {
        if (!isset($seen['module'][$readme])) {
            $errors[] = "Missing module assessment $readme";
        }
    }
}

if ($errors) {
    fwrite(STDERR, "check-docs: $revision\n  - ".implode("\n  - ", array_unique($errors))."\n");
    exit(1);
}
echo isset($options['list']) ? "Preview only. No record checked.\n" : "Documentation impact passed for $revision. Independent review required.\n";
