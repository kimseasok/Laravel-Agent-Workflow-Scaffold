<?php

declare(strict_types=1);

/*
 * Read-only project planning checks. Reads the configured source or one JSON file.
 * --report prints Markdown. --previous=FILE also checks the prior snapshot.
 * No tracker access, network calls, writes or changes to work item state.
 */

require_once __DIR__.'/lib.php';

final class ProjectPlan
{
    public const MODES = ['on-demand', 'kanban', 'sprint', 'hybrid'];
    public array $goals = [], $epics = [], $milestones = [], $items = [], $risks = [], $sprints = [];
    private const PHASES = ['planned', 'active', 'reviewed', 'closed'];
    private array $load = [], $activeSelection = [], $plannedSelection = [];
    private int $wip = 0;

    private static function check(bool $ok, string $reason): void
    {
        if (!$ok) {
            throw new InvalidArgumentException($reason);
        }
    }

    private static function fields(mixed $row, string $where, string ...$names): void
    {
        foreach ($names as $name) {
            $value = $row->$name ?? null;
            self::check(is_string($value) && trim($value) !== '', "$where: missing or invalid $name");
            $reference = normalizePath(rawurldecode($value));
            self::check(!preg_match('~(?:\.agents/runtime|\.diagram-previews)(?:[/?#\s)]|$)~i', $reference), "$where: temporary reference in $name");
        }
    }

    private static function date(mixed $value, string $where): void
    {
        self::check(is_string($value) && preg_match('/^(\d{4})-(\d\d)-(\d\d)$/D', $value, $m)
            && checkdate((int) $m[2], (int) $m[3], (int) $m[1]), "$where: invalid calendar date");
    }

    private static function rows(mixed $rows, string $where): array
    {
        self::check(is_array($rows), "$where: expected a list");

        return $rows;
    }

    private static function index(mixed $rows, string $prefix): array
    {
        $index = [];
        foreach (self::rows($rows, $prefix) as $row) {
            $id = $row->id ?? null;
            self::check(is_string($id) && preg_match("/^$prefix-[0-9]+$/D", $id), "$prefix: invalid ID");
            self::check(!isset($index[$id]), "duplicate ID $id");
            $index[$id] = $row;
        }

        return $index;
    }

    public static function load(string $file): self
    {
        self::check(!str_contains($file, '://') && is_file($file) && is_readable($file), "Plan file unavailable: $file");
        $data = json_decode(read($file), false, 128, JSON_THROW_ON_ERROR);
        self::check(is_object($data), 'Expected a JSON plan object');

        return new self($data);
    }

    private function __construct(public readonly object $data)
    {
        self::fields($data, 'plan', 'mode', 'unit');
        self::check(in_array($data->mode, self::MODES, true), 'Unknown delivery mode');
        self::date($data->asOf ?? null, 'asOf');
        foreach (['goals' => 'GOAL', 'epics' => 'EPIC', 'milestones' => 'M', 'items' => 'PBI', 'risks' => 'RISK', 'sprints' => 'SPRINT'] as $key => $prefix) {
            $this->$key = self::index($data->$key ?? null, $prefix);
        }
        foreach ($this->goals as $id => $goal) {
            self::fields($goal, $id, 'outcome', 'measure');
            if (isset($goal->observation)) {
                self::fields($goal->observation, $id, 'result', 'evidence');
                self::date($goal->observation->date ?? null, $id);
                self::check($goal->observation->date <= $data->asOf, "$id: future observation");
            }
        }
        foreach ($this->epics as $id => $epic) {
            self::fields($epic, $id, 'goal', 'title');
            self::check(isset($this->goals[$epic->goal]), "$id: unknown goal");
        }
        foreach ($this->milestones as $id => $milestone) {
            self::fields($milestone, $id, 'epic', 'owner', 'outcome');
            self::check(isset($this->epics[$milestone->epic]), "$id: unknown epic");
            self::date($milestone->target ?? null, $id);
            if (isset($milestone->achieved)) {
                self::fields($milestone, $id, 'achieved');
            }
        }
        foreach ($this->risks as $id => $risk) {
            self::fields($risk, $id, 'target', 'owner', 'impact', 'action');
            $target = $risk->target;
            self::check(isset($this->items[$target]) || isset($this->epics[$target]) || isset($this->milestones[$target]), "$id: unknown risk target");
            if (isset($risk->resolved)) {
                self::fields($risk, $id, 'resolved');
            }
            self::date($risk->due ?? null, $id);
        }
        $this->checkItems();
        $this->checkSprints();
    }

    private function checkItems(): void
    {
        $routes = names(agentsDir().'/workflows/*.md');
        foreach ($this->items as $id => $item) {
            self::fields($item, $id, 'title', 'epic', 'state', 'route');
            self::check(isset($this->epics[$item->epic]), "$id: unknown epic");
            self::check(in_array($item->route, $routes, true), "$id: unknown workflow");
            self::check(in_array($item->state, ['candidate', 'ready', 'active', 'blocked', 'done', 'cancelled'], true), "$id: invalid state");
            foreach (['owner', 'source', 'trace', 'acceptance', 'reason', 'next', 'blocker', 'merge', 'go', 'release', 'releaseNote'] as $name) {
                if (isset($item->$name)) {
                    self::fields($item, $id, $name);
                }
            }
            if ($item->state === 'cancelled') {
                self::fields($item, $id, 'reason');
            } elseif ($item->state !== 'candidate') {
                self::fields($item, $id, 'owner', 'acceptance');
            }
            if (isset($item->estimate)) {
                self::check(is_int($item->estimate) && $item->estimate > 0, "$id: invalid estimate");
            }
            $work = self::rows($item->work ?? null, "$id work");
            $linked = [];
            foreach ($work as $ref) {
                self::check(is_string($ref) && preg_match('/^\d{8}-[a-z0-9]+(?:-[a-z0-9]+)*$/D', $ref), "$id: invalid work item ID");
                self::date(substr($ref, 0, 4).'-'.substr($ref, 4, 2).'-'.substr($ref, 6, 2), $id);
                self::check(!isset($linked[$ref]), "$id: duplicate work item");
                $linked[$ref] = true;
            }
            if (in_array($item->state, ['active', 'blocked', 'done'], true)) {
                self::check($work !== [], "$id: missing work item");
                self::fields($item, $id, 'trace');
            }
            if ($item->state === 'blocked') {
                self::fields($item, $id, 'blocker', 'next');
            }
            $this->wip += (int) in_array($item->state, ['active', 'blocked'], true);
            if ($item->state === 'done') {
                self::fields($item, $id, 'accepted');
            } else {
                self::check(!isset($item->accepted) && !isset($item->merge) && !isset($item->go) && !isset($item->release), "$id: delivery claims without acceptance");
            }
            if (isset($item->merge) || isset($item->go) || isset($item->release)) {
                self::fields($item, $id, 'merge');
            }
            if (isset($item->release)) {
                self::fields($item, $id, 'go');
            }
            $seen = [];
            foreach (self::rows($item->dependsOn ?? null, "$id dependsOn") as $dep) {
                self::check(is_string($dep) && isset($this->items[$dep]), "$id: unknown dependency");
                self::check(!isset($seen[$dep]), "$id: duplicate dependency");
                $seen[$dep] = true;
            }
        }
        $visited = [];
        $visit = function (string $id) use (&$visit, &$visited): void {
            if (isset($visited[$id])) {
                self::check($visited[$id], "$id: dependency cycle");

                return;
            }
            $visited[$id] = false;
            foreach ($this->items[$id]->dependsOn as $dep) {
                $visit($dep);
                if (in_array($this->items[$id]->state, ['active', 'done'], true)) {
                    self::check($this->items[$dep]->state === 'done', "$id: unfinished dependency $dep");
                }
            }
            $visited[$id] = true;
        };
        foreach (array_keys($this->items) as $id) {
            $visit($id);
        }
        if (in_array($this->data->mode, ['kanban', 'hybrid'], true)) {
            $limit = $this->data->wipLimit ?? null;
            self::check(is_int($limit) && $limit > 0, 'Missing or invalid wipLimit');
            self::check($this->wip <= $limit, "Work in progress exceeds limit ($this->wip/$limit)");
        }
    }

    private function checkSprints(): void
    {
        $selected = $completed = [];
        $active = false;
        $lastEnd = '';
        foreach ($this->sprints as $id => $s) {
            self::fields($s, $id, 'goal', 'state', 'approval', 'basis');
            self::date($s->start ?? null, $id);
            self::date($s->end ?? null, $id);
            self::check($lastEnd < $s->start && $s->start <= $s->end, "$id: overlapping or unordered sprint dates");
            $lastEnd = $s->end;
            self::check($s->state === 'closed' || in_array($this->data->mode, ['sprint', 'hybrid'], true), "$id: mode does not allow open sprints");
            self::check(in_array($s->state, self::PHASES, true), "$id: invalid sprint state");
            self::check($s->state === 'planned' || $this->data->asOf >= $s->start, "$id: sprint has not started yet");
            if ($s->state === 'active') {
                self::check(!$active, "$id: multiple active sprints");
                $active = true;
            }
            $reviewed = in_array($s->state, ['reviewed', 'closed'], true);
            $lastChange = '';
            foreach (self::rows($s->changes ?? [], "$id changes") as $change) {
                self::fields($change, $id, 'reason', 'decision', 'prior');
                self::date($change->date ?? null, $id);
                self::check($change->date >= $lastChange && $change->date <= $this->data->asOf, "$id: invalid change chronology");
                $lastChange = $change->date;
            }
            $capacity = [];
            foreach (self::rows($s->capacity ?? null, "$id capacity") as $c) {
                self::fields($c, $id, 'owner');
                self::check(!isset($capacity[$c->owner]) && is_int($c->available ?? null) && is_int($c->reserve ?? null)
                    && $c->available >= $c->reserve && $c->reserve >= 0, "$id: invalid or duplicate capacity");
                $capacity[$c->owner] = $c->available - $c->reserve;
                $this->load[$id][$c->owner] = 0;
            }
            $selection = self::rows($s->selection ?? null, "$id selection");
            self::check($selection !== [], "$id: empty sprint");
            $seen = [];
            foreach ($selection as $row) {
                self::fields($row, $id, 'item', 'plan');
                $key = $row->item;
                self::check(isset($this->items[$key]) && !isset($seen[$key]), "$id: unknown or duplicate selection $key");
                $item = $this->items[$key];
                $result = $row->result ?? 'pending';
                $seen[$key] = $result;
                self::check(is_object($row->allocation ?? null) && (array) $row->allocation, "$id $key: missing allocation");
                foreach ($row->allocation as $owner => $units) {
                    self::check(isset($capacity[$owner]) && is_int($units) && $units > 0, "$id $key: invalid allocation");
                    if ($result !== 'removed') {
                        $this->load[$id][$owner] += $units;
                        self::check($this->load[$id][$owner] <= $capacity[$owner], "$id: over capacity for $owner");
                    }
                }
                if (isset($row->added)) {
                    self::fields($row->added, "$id $key addition", 'reason', 'decision');
                    self::date($row->added->date ?? null, "$id $key addition");
                    self::check($row->added->date <= $this->data->asOf, "$id $key: future addition");
                }
                foreach (['reason', 'decision', 'evidence'] as $name) {
                    if (isset($row->$name)) {
                        self::fields($row, $id, $name);
                    }
                }
                if ($result === 'removed') {
                    self::fields($row, $id, 'reason', 'decision');
                    continue;
                }
                if ($reviewed) {
                    self::check(in_array($result, ['done', 'returned'], true), "$id $key: unresolved sprint result");
                    self::fields($row, $id, $result === 'done' ? 'evidence' : 'reason');
                    if ($result === 'done') {
                        self::check($item->state === 'done', "$id $key: missing acceptance for sprint result");
                        self::check(!isset($completed[$key]), "$id $key: already completed in another sprint");
                        $completed[$key] = true;
                    } elseif ($s->state === 'reviewed') {
                        self::check(in_array($item->state, ['candidate', 'ready', 'blocked'], true), "$id $key: unfinished work must return to backlog");
                    }
                    continue;
                }
                self::check($result === 'pending' && !isset($selected[$key]) && !isset($completed[$key]), "$id $key: conflicting sprint selection");
                self::check(in_array($item->state, $s->state === 'planned' ? ['ready'] : ['ready', 'active', 'blocked', 'done'], true),
                    "$id $key: not eligible for selection");
                self::check(isset($item->estimate) && ($row->allocation->{$item->owner} ?? 0) >= $item->estimate, "$id $key: missing or underallocated estimate");
                foreach ($item->dependsOn as $dep) {
                    self::check($this->items[$dep]->state === 'done' || (isset($seen[$dep]) && $seen[$dep] !== 'removed'),
                        "$id $key: prerequisite $dep must be done or selected first");
                }
                $selected[$key] = $id;
                if ($s->state === 'active') {
                    $this->activeSelection[$key] = true;
                } else {
                    $this->plannedSelection[$key] = true;
                }
            }
            if ($reviewed) {
                self::fields($s->review ?? null, $id, 'outcome', 'feedback', 'evidence');
            } else {
                self::check(!isset($s->review), "$id: premature review");
            }
            if ($s->state === 'closed') {
                $actions = self::rows($s->retro ?? null, "$id retro");
                if (!$actions) {
                    self::fields($s, $id, 'noActionReason');
                } else {
                    self::check(!isset($s->noActionReason), "$id: noActionReason conflicts with actions");
                }
                foreach ($actions as $action) {
                    self::fields($action, $id, 'owner', 'action', 'followUp');
                    self::date($action->due ?? null, $id);
                    self::check(isset($this->items[$action->followUp]) && !isset($seen[$action->followUp]), "$id: invalid retrospective follow-up");
                    $seen[$action->followUp] = 'follow-up';
                }
            } else {
                self::check(!isset($s->retro) && !isset($s->noActionReason), "$id: premature retrospective");
            }
        }
        if ($this->data->mode === 'sprint') {
            foreach ($this->items as $id => $item) {
                self::check($item->state !== 'active' || isset($this->activeSelection[$id]), "$id: active work outside active sprint");
            }
        }
    }

    /** Object key order is immaterial. Array order and exact strings (including leading zeros) matter. */
    private static function same(mixed $left, mixed $right): bool
    {
        if (is_object($left) && is_object($right)) {
            $left = (array) $left;
            $right = (array) $right;
        } elseif (!is_array($left) || !is_array($right)) {
            return $left === $right;
        }
        if (count($left) !== count($right)) {
            return false;
        }
        foreach ($left as $key => $value) {
            if (!array_key_exists($key, $right) || !self::same($value, $right[$key])) {
                return false;
            }
        }

        return true;
    }

    public function compare(self $old): void
    {
        self::check($this->data->asOf >= $old->data->asOf, 'Snapshot moved backwards');
        foreach (['goals', 'epics', 'milestones', 'items', 'risks', 'sprints'] as $key) {
            self::check(!array_diff_key($old->$key, $this->$key), "Removed IDs in $key");
        }
        foreach ($old->goals as $id => $goal) {
            if (isset($goal->observation)) {
                self::check(($this->goals[$id]->observation->date ?? '') >= $goal->observation->date, "$id: missing or older measurement");
            }
        }
        foreach ($old->milestones as $id => $milestone) {
            self::check(!isset($milestone->achieved) || isset($this->milestones[$id]->achieved), "$id: removed milestone evidence");
        }
        foreach ($old->items as $id => $item) {
            $now = $this->items[$id];
            self::check(!array_diff($item->work, $now->work), "$id: removed work link");
            foreach (['trace', 'accepted', 'merge', 'go', 'release', 'releaseNote'] as $field) {
                self::check(!isset($item->$field) || isset($now->$field), "$id: removed $field evidence");
            }
        }
        $phases = array_flip(self::PHASES);
        foreach ($old->sprints as $id => $before) {
            $after = $this->sprints[$id];
            self::check($this->data->unit === $old->data->unit, "$id: changed forecast units");
            self::check($phases[$after->state] >= $phases[$before->state], "$id: sprint moved backwards");
            if ($before->state === 'closed') {
                self::check(self::same($after, $before), "$id: changed closed history");
                continue;
            }
            if ($before->state === 'reviewed') {
                $snapshot = clone $after;
                $snapshot->state = 'reviewed';
                unset($snapshot->retro, $snapshot->noActionReason);
                self::check(self::same($snapshot, $before), "$id: changed review history");
                continue;
            }
            self::check($before->approval === $after->approval, "$id: changed original approval");
            $history = $before->changes ?? [];
            $changes = $after->changes ?? [];
            self::check(self::same(array_slice($changes, 0, count($history)), $history), "$id: changed forecast history");
            $revised = false;
            foreach (['capacity', 'start', 'end', 'goal', 'basis'] as $field) {
                $revised = $revised || !self::same($before->$field, $after->$field);
            }
            $prior = array_column($before->selection, null, 'item');
            $now = array_column($after->selection, null, 'item');
            self::check(!array_diff_key($prior, $now), "$id: missing original selection");
            foreach (array_diff_key($now, $prior) as $row) {
                self::check(isset($row->added) && $row->added->date >= $old->data->asOf, "$id: missing or stale addition record");
            }
            foreach ($prior as $key => $row) {
                $current = $now[$key];
                if (($row->result ?? '') === 'removed') {
                    self::check(self::same($current, $row), "$id $key: changed removal history");
                    continue;
                }
                self::check(self::same($row->added ?? null, $current->added ?? null), "$id $key: changed addition history");
                $revised = $revised || !self::same($row->allocation, $current->allocation) || $row->plan !== $current->plan;
                if (!in_array($current->result ?? '', ['removed', 'returned'], true)) {
                    foreach (['owner', 'estimate', 'acceptance', 'dependsOn', 'route'] as $field) {
                        $revised = $revised || $old->items[$key]->$field !== ($this->items[$key]->$field ?? null);
                    }
                }
            }
            if ($revised) {
                self::check(isset($changes[count($history)]) && $changes[count($history)]->date >= $old->data->asOf,
                    "$id: revised forecast requires a dated change with approval");
            }
        }
    }

    public function report(): string
    {
        $d = $this->data;
        $lines = ["# Project status · $d->asOf · $d->mode", '', '## Roadmap'];
        foreach ($this->goals as $id => $g) {
            $lines[] = "- **$id** $g->outcome — $g->measure";
            $observation = $g->observation ?? null;
            $lines[] = $observation
                ? "  - $observation->date · $observation->result ($observation->evidence)"
                : "  - No measurement recorded.";
        }
        foreach ($this->epics as $id => $e) {
            $lines[] = "- $id $e->title ($e->goal)";
        }
        foreach ($this->milestones as $id => $m) {
            $progress = isset($m->achieved) ? "Achieved · $m->achieved"
                : ($m->target < $d->asOf ? 'target passed, outcome unconfirmed' : 'outcome unconfirmed');
            $lines[] = "- $id · Target $m->target · $m->epic · $m->outcome ($m->owner) · $progress";
        }
        $lines[] = "\n## Product backlog in priority order";
        $counts = ['accepted' => 0, 'merge' => 0, 'go' => 0, 'release' => 0];
        $limit = in_array($d->mode, ['kanban', 'hybrid'], true) ? $d->wipLimit : null;
        $next = null;
        foreach ($this->items as $id => $item) {
            $lines[] = "- **$id** $item->title · $item->state · $item->epic · ".($item->owner ?? 'unassigned')." · $item->route";
            if (isset($item->acceptance)) {
                $lines[] = "  - Acceptance · $item->acceptance";
            }
            $labels = [];
            foreach ($counts as $field => $value) {
                if (isset($item->$field)) {
                    $counts[$field]++;
                    $labels[] = "$field {$item->$field}";
                }
            }
            if (isset($item->releaseNote)) {
                $labels[] = $item->releaseNote;
            }
            if ($labels) {
                $lines[] = "  - ".implode(' · ', $labels);
            }
            $labels = [];
            if ($item->dependsOn) {
                $labels[] = 'depends on '.implode(', ', $item->dependsOn);
            }
            if ($item->work) {
                $labels[] = implode(', ', $item->work);
            }
            if (isset($item->trace)) {
                $labels[] = $item->trace;
            }
            if ($item->state === 'ready' && $next === null && !isset($this->plannedSelection[$id])
                && ($limit === null || $this->wip < $limit)
                && ($d->mode !== 'sprint' || isset($this->activeSelection[$id]))
                && !array_filter($item->dependsOn, fn ($dep) => $this->items[$dep]->state !== 'done')) {
                $next = $id;
            }
            if ($item->state === 'blocked') {
                $labels[] = "$item->blocker → $item->next";
            }
            if ($item->state === 'cancelled') {
                $labels[] = $item->reason;
            }
            if ($labels) {
                $lines[] = "  - ".implode(' · ', $labels);
            }
        }
        $lines[] = "\nRecorded milestones across backlog items (overlapping totals, pending evidence checks)\n\nAccepted: {$counts['accepted']} · Merged: {$counts['merge']} · Go: {$counts['go']} · Released: {$counts['release']}";
        if ($limit !== null) {
            $lines[] = "Work in progress including blocked items: $this->wip/$limit";
        }
        $lines[] = "Next eligible for intake checks: ".($next ?? 'none');
        foreach ($this->sprints as $id => $s) {
            $lines[] = "\n## $id · $s->state · $s->start – $s->end\n\n$s->goal\n";
            $lines[] = "Forecast · $s->basis ($s->approval)\n";
            foreach ($s->capacity as $c) {
                $used = $this->load[$id][$c->owner];
                $net = $c->available - $c->reserve;
                $left = $net - $used;
                $lines[] = "- $c->owner · $used/$net $d->unit planned after reserve ($c->reserve) · $left unallocated";
            }
            foreach ($s->selection as $row) {
                $result = $row->result ?? 'pending';
                if ($result === 'pending') {
                    $result = $this->items[$row->item]->state;
                }
                $detail = $row->reason ?? $row->evidence ?? '';
                $lines[] = "- $row->item · $row->plan · $result".($detail === '' ? '' : " · $detail");
                $allocations = [];
                foreach ($row->allocation as $owner => $units) {
                    $allocations[] = "$owner $units";
                }
                $lines[] = "  - Allocation ($d->unit) · ".implode(', ', $allocations);
                if (isset($row->added)) {
                    $lines[] = "  - Added {$row->added->date} · {$row->added->reason} ({$row->added->decision})";
                }
                if ($result === 'removed') {
                    $lines[] = "  - Removal decision · $row->decision";
                }
            }
            foreach ($s->changes ?? [] as $change) {
                $lines[] = "- $change->date · $change->reason ($change->decision, from $change->prior)";
            }
            if (isset($s->review)) {
                $lines[] = "\n{$s->review->outcome} ({$s->review->evidence}) · {$s->review->feedback}";
            }
            if (isset($s->noActionReason)) {
                $lines[] = "- No retrospective action · $s->noActionReason";
            }
            foreach ($s->retro ?? [] as $action) {
                $lines[] = "- $action->followUp · $action->action ($action->owner, $action->due)";
            }
        }
        $lines[] = "\n## Risks";
        foreach ($this->risks as $id => $risk) {
            $state = isset($risk->resolved) ? "resolved · $risk->resolved" : ($risk->due < $d->asOf ? 'overdue' : 'open');
            $lines[] = "- $id · $risk->target · $state · $risk->impact → $risk->action ($risk->owner, $risk->due)";
        }
        $lines[] = "\nSnapshot only. Verify the source revision and delivery evidence before acting.";

        return implode("\n", $lines)."\n";
    }
}

/** Returns null for unconfigured templates, on-demand without a plan and external trackers. */
function configuredPlan(string $root, bool $allowDraft = false): ?ProjectPlan
{
    $overview = read("$root/.agents/context/project-overview.md");
    $status = frontmatter($overview)['status'] ?? '';
    if ($status === 'template') {
        return null;
    }
    $settings = [];
    foreach (['Delivery mode', 'Planning source', 'Planning agreement'] as $label) {
        $count = preg_match_all('/^\|\s*'.preg_quote($label, '/').'\s*\|([^|\n]+)\|/m', $overview, $m);
        if ($count !== 1) {
            throw new InvalidArgumentException("Expected one $label row");
        }
        $value = trim($m[1][0]);
        if ($value === '' || str_starts_with($value, '<') || str_starts_with($value, 'Open:')) {
            if ($allowDraft && $status === 'draft') {
                return null;
            }
            throw new InvalidArgumentException("Unresolved $label");
        }
        $settings[$label] = $value;
    }
    $mode = $settings['Delivery mode'];
    $source = $settings['Planning source'];
    if (!in_array($mode, ProjectPlan::MODES, true) || ($source === 'none' && $mode !== 'on-demand')) {
        throw new InvalidArgumentException('Incompatible delivery mode or planning source');
    }
    if (in_array($source, ['none', 'external'], true)) {
        return null;
    }
    $file = "$root/$source";
    if (!preg_match('~^docs/(?:[^./\\\\][^/\\\\]*/)*[^./\\\\][^/\\\\]*\.json$~D', $source)) {
        throw new InvalidArgumentException("Expected a durable JSON plan under docs/: $source");
    }
    // Context drafts precede plan creation in setup. The setup report and standalone CLI stay strict.
    if ($allowDraft && $status === 'draft' && !file_exists($file) && !is_link($file)) {
        return null;
    }
    if (slash((string) realpath($file)) !== $file) {
        throw new InvalidArgumentException("Expected a durable JSON plan under docs/: $source");
    }
    if (file_exists("$root/.git")) {
        exec('git -C '.escapeshellarg($root).' check-ignore -q -- '.escapeshellarg($source), $unused, $exit);
        if ($exit !== 1) {
            throw new InvalidArgumentException("Git must allow the configured plan: $source");
        }
    }
    $plan = ProjectPlan::load($file);
    if ($plan->data->mode !== $mode) {
        throw new InvalidArgumentException('Delivery mode disagrees with plan');
    }

    return $plan;
}

if (realpath($_SERVER['SCRIPT_FILENAME']) !== __FILE__) {
    return;
}

try {
    $report = false;
    $file = $previous = null;
    foreach (array_slice($argv, 1) as $arg) {
        if ($arg === '--report') {
            $report = true;
        } elseif (str_starts_with($arg, '--previous=')) {
            $previous = substr($arg, 11);
        } elseif (str_starts_with($arg, '-') || $file !== null) {
            throw new InvalidArgumentException('Usage: project-plan.php [--report] [--previous=FILE] [plan.json]');
        } else {
            $file = $arg;
        }
    }
    $plan = $file === null ? configuredPlan(dirname(agentsDir())) : ProjectPlan::load($file);
    if (!$plan) {
        throw new InvalidArgumentException('No configured repository plan. Check project overview and use the approved source.');
    }
    if ($previous !== null) {
        $plan->compare(ProjectPlan::load($previous));
    }
    echo $report ? $plan->report() : "Project plan structure valid. Check approvals and evidence independently.\n";
} catch (InvalidArgumentException | JsonException $error) {
    fwrite(STDERR, 'project-plan: '.$error->getMessage()."\n");
    exit(1);
}
