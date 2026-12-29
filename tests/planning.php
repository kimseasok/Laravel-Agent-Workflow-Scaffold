<?php

declare(strict_types=1);

// Invoke only installed commands. All data, commits and clones are disposable.
require __DIR__.'/fixtures.php';

function example(string $path): object
{
    if (!preg_match('/^```json\n(.*?)^```$/ms', file_get_contents($path), $block)) {
        throw new RuntimeException("Missing JSON example in $path");
    }

    return json_decode($block[1], false, 128, JSON_THROW_ON_ERROR);
}

function copyPlan(object $plan): object
{
    return json_decode(json_encode($plan, JSON_THROW_ON_ERROR), false, 128, JSON_THROW_ON_ERROR);
}

function expectText(string $value, string ...$parts): void
{
    foreach ($parts as $part) {
        if (!str_contains($value, $part)) {
            throw new RuntimeException("Missing '$part' in:\n$value");
        }
    }
}

$tmp = fixtureDirectory();
try {
    $dir = "$tmp/project";
    mkdir($dir);
    run([PHP_BINARY, '.agents/scripts/install.php', $dir], dirname(__DIR__));
    $agents = "$dir/.agents";
    $check = [PHP_BINARY, '.agents/scripts/check-agents.php'];
    $cli = [PHP_BINARY, '.agents/scripts/project-plan.php', '--report'];
    $overview = "$agents/context/project-overview.md";
    $base = file_get_contents($overview);
    $path = 'docs/project/plan.json';
    expectText(file_get_contents("$agents/templates/README.md"),
        '| `brief.md` | [prd](product/prd.md) | G1 Scope |',
        '| `tasks.md` | [implementation-plan](engineering/implementation-plan.md) | G2 Design |');
    $plan = example("$agents/templates/product/project-plan.md");
    $outcome = example("$agents/templates/engineering/sprint-backlog.md");
    $configure = function (string $mode, string $source, string $status = 'approved') use ($base, $overview): void {
        $body = str_replace('status: template', "status: $status", $base);
        foreach (['Delivery mode' => $mode, 'Planning source' => $source, 'Planning agreement' => 'Product, weekly forecast in hours'] as $label => $value) {
            $body = preg_replace("/^\\| $label \\| [^|]+ \\| [^|]+ \\|/m", "| $label | $value | Fixture |", $body, -1, $count);
            if ($count !== 1) {
                throw new RuntimeException("Expected one $label setting");
            }
        }
        file_put_contents($overview, $body);
    };
    $save = fn (object $data) => file_put_contents("$dir/$path", json_encode($data, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));
    $report = function (object $data, string $error = '', ?object $prior = null) use ($tmp, $dir, $cli, $save): string {
        $save($data);
        $args = $cli;
        if ($prior !== null) {
            file_put_contents("$tmp/prior.json", json_encode($prior, JSON_THROW_ON_ERROR));
            $args[] = "--previous=$tmp/prior.json";
        }
        $text = run($args, $dir, $error === '' ? 0 : 1, $error ?: '# Project status');
        if (preg_match('/PHP (Warning|Notice|Fatal error)/', $text)) {
            throw new RuntimeException($text);
        }

        return $text;
    };
    $reject = function (object $data, string $error, callable $change, ?object $prior = null) use ($report): void {
        $invalid = copyPlan($data);
        $change($invalid);
        $report($invalid, $error, $prior);
    };

    run(['git', 'init', '-q', '-b', 'chore/20261201-plan'], $dir);
    run([PHP_BINARY, '.agents/scripts/git-guard.php', '--enable-hook'], $dir);
    run($check, $dir);
    run($cli, $dir, 1, 'No configured repository plan');
    foreach ([['on-demand', 'none'], ['sprint', 'external']] as [$mode, $source]) {
        $configure($mode, $source);
        run($check, $dir);
        run($cli, $dir, 1, 'No configured repository plan');
        if (is_file("$dir/$path")) {
            throw new RuntimeException('Unexpected local backlog');
        }
    }
    $configure('sprint', 'none');
    run($check, $dir, 1, 'Incompatible delivery mode');
    $configure('sprint', '.agents/runtime/plan.json');
    run($check, $dir, 1, 'Expected a durable JSON plan');
    $configure('sprint', $path, 'draft');
    run($check, $dir);
    run([...$check, '--setup'], $dir, 1, 'project-plan:');
    run($cli, $dir, 1, 'Expected a durable JSON plan');
    $configure('sprint', $path);
    run($check, $dir, 1, 'Expected a durable JSON plan');
    mkdir("$dir/docs/project", 0700, true);
    file_put_contents("$dir/$path", '{');
    run($check, $dir, 1, 'Syntax error');
    $roadmap = copyPlan($plan);
    $roadmap->items = $roadmap->sprints = [];
    $roadmap->risks[0]->target = 'M-001';
    expectText($report($roadmap), 'M-001 · open');
    $configure('kanban', $path);
    run($check, $dir, 1, 'Delivery mode disagrees');
    $configure('sprint', $path);
    echo "PASS templates, drafts, mode and source policy, roadmap before refinement\n";

    $ignore = file_get_contents("$dir/.gitignore");
    file_put_contents("$dir/.gitignore", "\n/$path\n", FILE_APPEND);
    run($check, $dir, 1, 'Git must allow the configured plan');
    file_put_contents("$dir/.gitignore", $ignore);
    run([...$cli, $path], $dir, 0, 'M-001 · open');

    $summary = $report($plan, '', $roadmap);
    expectText($summary, 'GOAL-001', 'EPIC-001', 'M-001', '2026-12-18', 'depends on PBI-001',
        'No measurement recorded.', 'Allocation (hours) · Backend 6, QA 2', 'Backend · 6/6 hours', 'QA · 2/3 hours', '1 unallocated', 'RISK-001', 'Next eligible for intake checks: none');
    if (strpos($summary, '**PBI-001**') >= strpos($summary, '**PBI-002**')) {
        throw new RuntimeException('Backlog order lost');
    }
    $reject($plan, 'duplicate ID', fn ($p) => $p->items[] = $p->items[0]);
    $reject($plan, 'unknown epic', fn ($p) => $p->items[1]->epic = 'EPIC-099');
    $reject($plan, 'unknown workflow', fn ($p) => $p->items[1]->route = 'unknown');
    $reject($plan, 'unknown risk target', fn ($p) => $p->risks[0]->target = 'M-9');
    $reject($plan, 'invalid calendar date', fn ($p) => $p->asOf = '2026-02-29');
    $reject($plan, 'unknown dependency', fn ($p) => $p->items[0]->dependsOn = ['PBI-9']);
    $reject($plan, 'dependency cycle', fn ($p) => $p->items[0]->dependsOn = ['PBI-002']);
    $reject($plan, 'invalid owner', fn ($p) => $p->items[1]->owner = new stdClass());
    $reject($plan, 'temporary reference', fn ($p) => $p->items[1]->source = '.agents/runtime/demo/brief.md');
    $reject($plan, 'invalid or duplicate capacity', fn ($p) => $p->sprints[0]->capacity[0]->reserve = -1);
    $reject($plan, 'invalid allocation', fn ($p) => $p->sprints[0]->selection[0]->allocation->Unknown = 1);
    $reject($plan, 'underallocated', fn ($p) => $p->items[0]->estimate = 7);
    $reject($plan, 'not eligible', fn ($p) => $p->items[0]->state = 'candidate');
    $reject($plan, 'duplicate selection', fn ($p) => $p->sprints[0]->selection[] = $p->sprints[0]->selection[0]);
    $reject($plan, 'invalid approval', fn ($p) => $p->sprints[0]->approval = '');
    $reject($plan, 'delivery claims without acceptance', fn ($p) => $p->items[0]->release = 'v1');

    // Sequential work has to fit both contributors after reserve.
    $both = copyPlan($plan);
    $download = $both->items[1];
    $download->state = 'ready';
    $download->owner = 'Backend';
    $download->estimate = 2;
    $download->acceptance = 'Clerks can download only their own invoices.';
    $sprint = $both->sprints[0];
    $sprint->selection[] = (object) ['item' => $download->id, 'plan' => 'Verify download access',
        'allocation' => (object) ['Backend' => 2, 'QA' => 2]];
    $report($both, 'over capacity for Backend');
    $sprint->capacity[0]->available += 2;
    $report($both, 'over capacity for QA');
    run($check, $dir, 1, 'over capacity for QA');
    $sprint->capacity[1]->available++;
    $report($both);
    $reject($both, 'prerequisite', fn ($p) => $p->sprints[0]->selection = array_reverse($p->sprints[0]->selection));
    $reject($both, 'not eligible', fn ($p) => $p->items[1]->state = 'candidate');
    $report($both, 'missing or stale addition', $plan);
    $reject($both, 'addition: missing or invalid reason', fn ($p) => $p->sprints[0]->selection[1]->added = 'yes');
    $sprint->selection[1]->added = (object) ['date' => $plan->asOf, 'reason' => 'Extra review time', 'decision' => 'PD-14'];
    $report($both, 'revised forecast', $plan);
    $sprint->changes = [(object) ['date' => $plan->asOf, 'reason' => 'Extra capacity', 'decision' => 'PD-14', 'prior' => 'v1']];
    expectText($report($both, '', $plan), 'Added 2026-12-01 · Extra review time (PD-14)');
    $reject($both, 'missing original selection', fn ($p) => array_pop($p->sprints[0]->selection), $both);
    $removed = copyPlan($both);
    $removed->sprints[0]->selection[1]->result = 'removed';
    $removed->sprints[0]->selection[1]->reason = 'Deferred';
    $report($removed, 'invalid decision', $both);
    $removed->sprints[0]->selection[1]->decision = 'PD-15';
    expectText($report($removed, '', $both), 'removed · Deferred');
    echo "PASS priority order, dependencies, readiness, owner capacity, reserve and change evidence\n";

    $reject($plan, 'temporary reference', fn ($p) => $p->items[1]->source = '../../.agents/./%72untime/demo');
    $reject($plan, 'sprint has not started', fn ($p) => $p->sprints[0]->state = 'active');
    $reject($plan, 'revised forecast', fn ($p) => $p->items[0]->acceptance = 'Different scope', $plan);

    $active = copyPlan($plan);
    $active->asOf = '2026-12-02';
    $active->sprints[0]->state = 'active';
    expectText($report($active, '', $plan), 'Next eligible for intake checks: PBI-001');
    $first = $active->items[0];
    $first->state = 'active';
    $first->work = ['20261202-list-invoices'];
    $first->trace = 'PR 42, AC-1, T-1, TC-1';
    $report($active, '', $plan);
    $reject($active, 'missing work item', fn ($p) => $p->items[0]->work = []);
    $reject($active, 'invalid calendar date', fn ($p) => $p->items[0]->work = ['20261302-demo']);
    $reject($active, 'temporary reference', fn ($p) => $p->items[0]->trace = '.agents/runtime/test/status.md');
    $reject($active, 'outside active sprint', fn ($p) => $p->sprints = []);
    $reject($active, 'revised forecast', function ($p) {
        $p->items[0]->estimate = 1;
        $p->sprints[0]->selection[0]->allocation->Backend = 1;
    }, $active);
    $reject($active, 'revised forecast', fn ($p) => $p->sprints[0]->goal = 'New goal', $active);
    $reject($active, 'delivery claims without acceptance', fn ($p) => $p->items[0]->merge = 'PR 42');
    $reject($active, 'invalid accepted', fn ($p) => $p->items[0]->state = 'done');
    $done = copyPlan($active);
    $first = $done->items[0];
    $first->state = 'done';
    $first->accepted = 'QA result 22';
    expectText($report($done, '', $active), 'accepted QA result 22', 'Accepted: 1 · Merged: 0 · Go: 0 · Released: 0');
    $reject($done, 'invalid merge', fn ($p) => $p->items[0]->go = 'G6');
    $first->merge = 'PR 42';
    $reject($done, 'invalid go', fn ($p) => $p->items[0]->release = 'v1');
    $first->go = 'G6 record 14';
    expectText($report($done), 'Accepted: 1 · Merged: 1 · Go: 1 · Released: 0');
    $shipped = copyPlan($done);
    $shipped->items[0]->release = 'v1, deployment 42, post-release checks 43';
    expectText($report($shipped, '', $done), 'Released: 1', 'post-release checks 43');
    $report($done, 'removed release evidence', $shipped);
    echo "PASS sprint activation, trace, reforecast, acceptance, merge, Go and production evidence\n";

    $reviewed = copyPlan($both);
    $reviewed->asOf = '2026-12-08';
    $reviewed->items[0] = clone $done->items[0];
    $reviewed->items[1]->work = ['20261204-download'];
    $reviewed->items[1]->trace = 'Draft PR 43, AC-2';
    $review = $reviewed->sprints[0];
    $review->state = 'reviewed';
    $review->review = $outcome->review;
    $review->selection[0]->result = 'done';
    $review->selection[0]->evidence = 'QA result 22';
    $review->selection[1]->result = 'returned';
    $review->selection[1]->reason = 'Export incomplete, re-estimate at refinement';
    expectText($report($reviewed, '', $both), 'returned · Export incomplete', '20261204-download', 'Released: 0', 'Demo record DR-12');
    $reject($reviewed, 'removed work link', fn ($p) => $p->items[1]->work = [], $reviewed);
    $reject($reviewed, 'unresolved sprint result', fn ($p) => $p->sprints[0]->selection[1]->result = 'pending');
    $reject($reviewed, 'unfinished work must return', fn ($p) => $p->items[1]->state = 'active');
    $reject($reviewed, 'changed review history', fn ($p) => $p->sprints[0]->review->feedback = 'Changed', $reviewed);
    $rollback = copyPlan($both);
    $rollback->asOf = $reviewed->asOf;
    $rollback->items = $reviewed->items;
    $rollback->sprints[0]->state = 'active';
    $report($rollback, 'sprint moved backwards', $reviewed);
    $reject($reviewed, 'premature retrospective', fn ($p) => $p->sprints[0]->noActionReason = 'None');

    $closed = copyPlan($reviewed);
    $closed->sprints[0]->state = 'closed';
    $closed->sprints[0]->retro = $outcome->retro;
    $report($closed, 'invalid retrospective follow-up');
    $closed->items[] = (object) ['id' => 'PBI-003', 'title' => 'Prepare tenant fixtures', 'epic' => 'EPIC-001',
        'state' => 'candidate', 'route' => 'small-change', 'dependsOn' => [], 'work' => []];
    expectText($report($closed, '', $reviewed), 'PBI-003 · Prepare tenant fixtures', 'QA, 2026-12-11');
    $reject($closed, 'invalid noActionReason', fn ($p) => $p->sprints[0]->retro = []);
    $reject($closed, 'changed closed history', fn ($p) => $p->sprints[0]->retro[0]->owner = 'Other', $closed);
    $reject($closed, 'Removed IDs', fn ($p) => $p->sprints = [], $closed);
    echo "PASS sprint review, return without carryover, history and retrospective follow-ups\n";

    $reject($closed, 'sprint has not started', fn ($p) => $p->asOf = $plan->asOf);
    $reject($closed, 'conflicts with actions', fn ($p) => $p->sprints[0]->noActionReason = 'None');
    $reject($closed, 'invalid retrospective follow-up', fn ($p) => $p->sprints[0]->retro[] = $p->sprints[0]->retro[0]);
    $noAction = copyPlan($closed);
    $noAction->sprints[0]->retro = [];
    $noAction->sprints[0]->noActionReason = 'Existing experiment still running';
    expectText($report($noAction, '', $reviewed), 'Existing experiment still running');

    $numeric = copyPlan($closed);
    $numeric->sprints[0]->approval = '123';
    $reject($numeric, 'changed closed history', fn ($p) => $p->sprints[0]->approval = '0123', $numeric);
    $reordered = copyPlan($numeric);
    $reordered->sprints[0] = (object) array_reverse((array) $numeric->sprints[0], true);
    $report($reordered, '', $numeric);

    $configure('hybrid', $path);
    $hybrid = copyPlan($plan);
    $hybrid->mode = 'hybrid';
    $hybrid->wipLimit = 2;
    expectText($report($hybrid), 'Next eligible for intake checks: none');
    $hybrid->items[] = (object) ['id' => 'PBI-004', 'title' => 'Support request', 'epic' => 'EPIC-001',
        'state' => 'active', 'owner' => 'Support', 'route' => 'bug-fix', 'work' => ['20261201-support'],
        'trace' => 'PR 40', 'acceptance' => 'Issue resolved', 'dependsOn' => []];
    $blocked = $hybrid->items[1];
    $blocked->owner = 'Backend';
    $blocked->acceptance = 'Download own invoices';
    $blocked->work = ['20261201-export'];
    $blocked->trace = 'PR 41';
    $blocked->state = 'blocked';
    $blocked->blocker = 'Waiting on search';
    $blocked->next = 'Backend to review on 2026-12-03';
    expectText($report($hybrid), 'including blocked items: 2/2', 'Waiting on search');
    $reject($hybrid, 'exceeds limit', fn ($p) => $p->wipLimit = 1);
    $reject($hybrid, 'unfinished dependency', fn ($p) => $p->items[1]->state = 'active');
    $configure('kanban', $path);
    $flow = copyPlan($closed);
    $flow->mode = 'kanban';
    $flow->wipLimit = 1;
    expectText($report($flow, '', $closed), 'SPRINT-001 · closed', 'Next eligible for intake checks: PBI-002');
    $reject($flow, 'mode does not allow open sprints', fn ($p) => $p->sprints = $plan->sprints);
    $reject($flow, 'invalid wipLimit', fn ($p) => $p->wipLimit = 0);
    echo "PASS hybrid reserve and interruptions, Kanban work limits and migration with history\n";

    $flow->items[0]->release = $shipped->items[0]->release;
    $flow->asOf = '2026-12-19';
    $flow->goals[0]->observation = (object) ['date' => '2026-12-18', 'result' => '4 requests per 100 tenants', 'evidence' => 'SR-18'];
    $reject($flow, 'future observation', fn ($p) => $p->goals[0]->observation->date = '2026-12-22');
    $reject($flow, 'invalid evidence', fn ($p) => $p->goals[0]->observation->evidence = '');
    $observed = copyPlan($flow);
    $observed->milestones[0]->achieved = 'Pilot record PD-98 (2026-12-16)';
    $observed->items[0]->releaseNote = 'Rollback decision DR-1';
    expectText($report($observed), 'Target 2026-12-18', 'Achieved · Pilot record PD-98 (2026-12-16)', 'Rollback decision DR-1');
    $reject($observed, 'removed milestone evidence', fn ($p) => $p->milestones[0]->achieved = null, $observed);
    $reject($observed, 'missing or older measurement', fn ($p) => $p->goals[0]->observation = null, $observed);
    $reject($observed, 'removed releaseNote evidence', fn ($p) => $p->items[0]->releaseNote = null, $observed);

    $expected = $report($flow, '', $closed);
    expectText($expected, '4 requests per 100 tenants (SR-18)', 'target passed, outcome unconfirmed', 'RISK-001 · PBI-002 · overdue',
        'AC-1, T-1, TC-1', '20261202-list-invoices', 'post-release checks 43');
    mkdir("$agents/runtime/20261202-list-invoices");
    file_put_contents("$agents/runtime/20261202-list-invoices/status.md", "Local fixture\n");
    run($check, $dir);
    run(['git', 'add', '.gitignore', '.agents', '.claude', 'AGENTS.md', 'CLAUDE.md', $path], $dir);
    run([PHP_BINARY, '.agents/scripts/git-guard.php'], $dir);
    run(['git', '-c', 'user.name=Fixture', '-c', 'user.email=test@example.invalid',
        '-c', 'commit.gpgsign=false', 'commit', '-qm', 'docs: planning fixture'], $dir);
    $fresh = "$tmp/fresh";
    run(['git', 'clone', '-q', '--no-local', '.', $fresh], $dir);
    run($check, $fresh);
    run([PHP_BINARY, '.agents/scripts/sync-skills.php', '--check'], $fresh);
    if (is_dir("$fresh/.agents/runtime/20261202-list-invoices") || run($cli, $fresh) !== $expected
        || run(['git', 'status', '--porcelain', '--ignored'], $fresh) !== '') {
        throw new RuntimeException('Fresh clone lost evidence, leaked runtime files or changed during reporting');
    }
    echo "PASS fresh clone, identical read-only report and durable release trace without local runtime\n";
} finally {
    removeFixture($tmp);
}
