<?php

declare(strict_types=1);

// No account or network. Exercise installed checks with the tutorial's synthetic screen map.
require __DIR__.'/fixtures.php';

$root = dirname(__DIR__);
$dir = fixtureDirectory();
try {
    run([PHP_BINARY, "$root/.agents/scripts/install.php", $dir], $root);
    $guide = file_get_contents("$root/docs/user-guides/08-figma-before-development.md");
    if (!preg_match('/^```markdown\n(.*?)^```$/ms', $guide, $match)) {
        throw new RuntimeException('Missing Figma handoff example.');
    }
    $design = "# Design: Product visibility\n\n- Work item: 20261230-visibility\n- Status: Ready for G2\n\n".$match[1];
    $context = "$dir/.agents/context/design-system.md";
    $original = file_get_contents($context);
    $template = '| UI design mode | <value> | <source> | `frontend` |';
    $mode = static function (string $mode, string $source = 'User, 2026-12-30, setup') use ($original, $template): string {
        return str_replace(['status: template', $template], ['status: approved', "| UI design mode | $mode | $source | `frontend` |"], $original);
    };
    $cli = [PHP_BINARY, '.agents/scripts/check-ui.php', '--design=design.md'];
    $fingerprint = [...$cli, '--fingerprint'];
    $plan = [...$cli, '--plan', '--current=v42', '--status=status.md'];
    $head = str_repeat('a', 40);
    $review = [...$cli, '--review', '--current=v42', '--status=status.md', '--report=code-review.md', "--head=$head"];
    $write = static function (string $path, string $text) use ($dir): void {
        file_put_contents("$dir/$path", $text);
    };
    $write('design.md', $design);
    run($fingerprint, $dir, 1, 'mode');
    $configured = $mode('figma-required');
    $line = '| UI design mode | figma-required | User, 2026-12-30, setup | `frontend` |';
    foreach (['None', 'Pending', 'Deferred', 'Open: Q-1', 'User, <YYYY-MM-DD>, <work-item>'] as $source) {
        file_put_contents($context, $mode('specification-only', $source));
        run($fingerprint, $dir, 1, 'Confirm one');
    }
    foreach (['', $line."\n".$line, $line."\n  ".str_replace('figma-required', 'specification-only', $line), '| UI design mode | specification-only | `frontend` |',
        $line."\n".str_replace('figma-required', 'specification-only', $line).' <!-- second choice -->',
        "  ```md\n$line\n  ````", "<!--\n$line\n-->"] as $replacement) {
        file_put_contents($context, str_replace($line, $replacement, $configured));
        run($fingerprint, $dir, 1, 'Confirm one');
    }
    run([PHP_BINARY, '.agents/scripts/check-agents.php', '--setup'], $dir, 1, 'Confirm one UI design mode');
    file_put_contents($context, $mode('specification-only'));
    run([...$cli, '--plan'], $dir, 1, 'differs');
    $write('design.md', explode('## Visual handoff', $design)[0]."## Visual handoff\n- Mode: specification-only\n");
    foreach (['--plan', '--review'] as $phase) {
        run([...$cli, $phase], $dir, 0, 'Specification only');
    }
    echo "PASS unconfigured, ambiguous and unresolved choices held, specification-only path and mode mismatch\n";

    file_put_contents($context, $configured);
    foreach ([
        ['12:35', '12:34', 'unique'],
        ['Prototype start: 12:34', 'Prototype start: single-screen', 'prototype'],
        ['external:merchant-ui', 'https://invalid.example/private', 'safe external'],
        ['v42', 'latest', 'stable revision'],
        ['| Public card | AC-3', '| Unknown | AC-3', 'screen'],
        ['| 390 |', '| phone |', 'width'],
        ['| AC-3 |', '| missing |', 'criterion'],
    ] as [$before, $after, $message]) {
        $write('design.md', str_replace($before, $after, $design));
        run($fingerprint, $dir, 1, $message);
    }
    $write('design.md', preg_replace('/^\| Public card \| AC-3.*$/m', '', $design));
    run($fingerprint, $dir, 1, 'Missing frame');
    $write('design.md', str_replace(['Card editor', 'Published'], ['Open orders', 'Pending review'], $design));
    run($fingerprint, $dir);
    $single = preg_replace('/^\| Public card .+$/m', '', $design);
    $write('design.md', str_replace('Prototype start: 12:34', 'Prototype start: single-screen', $single));
    run($fingerprint, $dir);
    echo "PASS tutorial mapping, missing screens, duplicate frames, unsafe references and prototype requirements\n";

    foreach (['figma-required', 'figma-reference'] as $choice) {
        file_put_contents($context, $mode($choice));
        $actual = str_replace('figma-required', $choice, $design);
        $write('design.md', $actual);
        $digest = trim(run($fingerprint, $dir));
        if ($digest !== hash('sha256', str_replace('Status: Ready for G2', 'Status:', $actual))) {
            throw new RuntimeException('Unexpected approval fingerprint.');
        }
        $status = <<<RECORD
# Product visibility

- Work item: 20261230-visibility

## Decisions, approvals and accepted risks
- UX review: UX-1 | 2026-12-29 | Pass | external:merchant-ui | v42 | $digest | reader-a | private-ux-2, cancellation and old-link paths traced
- UI decision: DEC-1 | 2026-12-30 | Approved | external:merchant-ui | v42 | $digest | UX-1 | fixture decision 2026-12-30 for merchant-ui v42

## UI approval

- Design digest: $digest
- UX reviewer: reader-a
- UX result: Pass
- UX evidence: UX-1
- User decision: Approved
- Approval evidence: DEC-1

## Log
RECORD;
        $report = "# Review\n- Work item: 20261230-visibility\n- Reviewed: ".str_repeat('b', 40)."..$head\n\n".<<<REPORT
## Visual comparison

- Design digest: $digest
- Visual reviewer: reader-b
- UI implementers: engineer-a, engineer-b

| Frame | Result | Evidence |
| --- | --- | --- |
| 12:34 | Pass | pair-1 controls align at 390 |
| 12:35 | Pass | pair-2 unavailable message matches |
REPORT;
        $write('status.md', $status);
        $write('code-review.md', $report);
        run([...$cli, '--plan'], $dir, 2, 'Missing');
        run($plan, $dir, 0, 'passed');
        run($review, $dir, 0, 'passed');
        run([...$review, '--head=other'], $dir, 2, 'Duplicate');
        run([...$cli, '--plan', '--current=v43', '--status=status.md'], $dir, 1, 'revision differs');
        $write('design.md', str_replace("\n", "\r\n", str_replace('Ready for G2', 'Passed G2 on 2026-12-30', $actual)));
        run($review, $dir, 0, 'passed');
        $write('design.md', str_replace('Published', 'Revised', $actual));
        run($plan, $dir, 1, 'changed since');
        $write('design.md', $actual);
        foreach (['Rejected', 'Pending', 'Approved later'] as $answer) {
            $write('status.md', str_replace('Approved', $answer, $status));
            run($plan, $dir, 1);
        }
        foreach ([
            str_replace('20261230-visibility', '20261230-other', $status),
            str_replace('2026-12-29', '2026-02-30', $status),
            str_replace('2026-12-29', '2026-12-31', $status),
            str_replace(' | Approved |', ' | Withdrawn |', $status),
            str_replace(' | UX-1 |', ' | UX-2 |', $status),
            str_replace(' | reader-a |', ' | reader-b |', $status),
            str_replace('external:merchant-ui', 'external:other', $status),
            str_replace('v42', 'v41', $status),
            str_replace('Approval evidence: DEC-1', 'Approval evidence: DEC-2', $status),
            str_replace('UX evidence: UX-1', 'UX evidence: Awaiting user', $status),
            str_replace('private-ux-2, cancellation and old-link paths traced', 'Not checked', $status),
            str_replace('fixture decision 2026-12-30 for merchant-ui v42', '`Pending`', $status),
            str_replace('## UI approval', "- UI decision: DEC-2 | 2026-12-30 | Withdrawn | external:merchant-ui | v42 | $digest | UX-1 | user withdrew\n\n## UI approval", $status),
            str_replace('## UI approval', "- UX review: UX-2 | 2026-12-30 | Pass | external:merchant-ui | v42 | $digest | reader-a | checked again\n\n## UI approval", $status),
            str_replace('## UI approval', "- UI decision: DEC-1 | 2026-12-30 | Approved | external:merchant-ui | v42 | $digest | UX-1 | duplicate\n\n## UI approval", $status),
            str_replace('## UI approval', "- UI  decision: DEC-2 | 2026-12-30 | Withdrawn | external:merchant-ui | v42 | $digest | UX-1 | user withdrew\n\n## UI approval", $status),
            str_replace('## UI approval', "-\tUI decision: DEC-2 | 2026-12-30 | Withdrawn | external:merchant-ui | v42 | $digest | UX-1 | user withdrew\n\n## UI approval", $status),
            str_replace('- User decision: Approved', "- User decision: Approved\n-\tUser  decision: Withdrawn", $status),
            str_replace('## UI approval', "- UI decision: malformed\n\n## UI approval", $status),
            str_replace('- User decision: Approved', "- User decision: Approved\n- User decision: Rejected <!-- new decision -->", $status),
            "<!--\n$status\n-->", "  ~~~md\n$status\n  ~~~~~", $status."\n".$status,
            str_replace('- User decision: Approved', "- User decision: Approved\n  - User decision: Rejected", $status),
            str_replace('fixture decision 2026-12-30 for merchant-ui v42', 'Not applicable', $status),
            str_replace('reader-a', 'Designer-A', $status), str_replace('UX result: Pass', 'UX result: Failed', $status),
            str_replace('fixture decision 2026-12-30 for merchant-ui v42', 'None yet', $status),
            str_replace('private-ux-2, cancellation and old-link paths traced', 'Pending: Q-1', $status)] as $invalid) {
            $write('status.md', $invalid);
            run($plan, $dir, 1);
        }
        $write('status.md', $status);
        foreach ([
            ['20261230-visibility', '20261230-other'],
            ['pair-1 controls align at 390', 'Not checked'],
            ['pair-1 controls align at 390', '`Pending`'],
            [$digest, str_repeat('f', 64)], [$head, str_repeat('c', 40)], ['reader-b', 'engineer-b'],
            ['reader-b', 'designer-a'], ['12:35', '12:34'], ['12:35', '24:50'], ['| Pass |', '| Failed |'],
            ['pair-1 controls align at 390', 'None yet'], ['pair-1 controls align at 390', 'Not applicable'],
            ['pair-1 controls align at 390', 'Pending: Q-1'],
        ] as [$before, $after]) {
            $write('code-review.md', str_replace($before, $after, $report));
            run($review, $dir, 1);
        }
        $write('code-review.md', preg_replace('/^\| 12:35.*$/m', '', $report));
        run($review, $dir, 1, 'Missing frame comparisons');
        $write('code-review.md', $report."\n| 12:35 | Failed | differs | <!-- compared again -->\n");
        run($review, $dir, 1, 'standalone');
        $write('code-review.md', $report);
        $write('design.md', $actual."\n| Card editor | AC-3 | 1440 | Published <!-- wide --> | 12:36 |\n");
        run($fingerprint, $dir, 1, 'standalone');
        run($review, $dir, 1, 'standalone');
        $write('design.md', str_replace('Ready for G2', 'Draft', $actual));
        run($plan, $dir, 1, 'Finalize');

        // Updating the digest, even in every record, cannot carry forward v42 approval.
        $write('design.md', str_replace('v42', 'v43', $actual));
        $next = trim(run($fingerprint, $dir));
        $nextPlan = [...$cli, '--plan', '--current=v43', '--status=status.md'];
        $nextReview = str_replace('--current=v42', '--current=v43', $review);
        $write('status.md', str_replace($digest, $next, $status));
        $write('code-review.md', str_replace($digest, $next, $report));
        run($nextPlan, $dir, 1, 'latest');
        run($nextReview, $dir, 1, 'latest');
        $history = "- UX review: UX-2 | 2026-12-30 | Pass | external:merchant-ui | v43 | $next | reader-b | ux-check-3\n"
            ."- UI decision: DEC-2 | 2026-12-30 | Approved | external:merchant-ui | v43 | $next | UX-2 | user-confirmation-3\n";
        $fresh = str_replace(['## UI approval', "Design digest: $digest", 'reviewer: reader-a', 'evidence: UX-1', 'evidence: DEC-1'],
            [$history."\n## UI approval", "Design digest: $next", 'reviewer: reader-b', 'evidence: UX-2', 'evidence: DEC-2'], $status);
        foreach (['Rejected', 'Withdrawn'] as $past) {
            $historyKept = str_replace(['Approved | external:merchant-ui | v42', 'fixture decision 2026-12-30 for merchant-ui v42'],
                ["$past | external:merchant-ui | v42", "$past. Please fix the narrow view."], $fresh);
            $write('status.md', $historyKept);
            run($nextPlan, $dir, 0, 'passed');
        }
        $write('status.md', $fresh);
        run($nextPlan, $dir, 0, 'passed');
        $write('code-review.md', $report);
        run($nextReview, $dir, 1, 'stale');
        $write('code-review.md', str_replace($digest, $next, $report));
        run($nextReview, $dir, 0, 'passed');

        // A single-screen fix still requires design review, user approval and comparison.
        $one = str_replace(['figma-required','Prototype start: 12:34','Ready for G2','AC-3'],
            [$choice,'Prototype start: single-screen','Ready for fix','BUG-1'], $single);
        $write('design.md', $one);
        $fixDigest = trim(run($fingerprint, $dir));
        $write('status.md', str_replace($digest, $fixDigest, $status));
        $write('code-review.md', str_replace($digest, $fixDigest, preg_replace('/^\| 12:35.*$/m', '', $report)));
        run($plan, $dir, 0, 'passed');
        run($review, $dir, 0, 'passed');
        echo "PASS $choice independent approval, stale evidence, revision and commit changes, comparison failures\n";
    }
} finally {
    removeFixture($dir);
}
