<?php

declare(strict_types=1);

// Exercise the installed workflow against committed changes in a disposable project.
require __DIR__.'/fixtures.php';

$dir = fixtureDirectory();
try {
    run([PHP_BINARY, dirname(__DIR__).'/.agents/scripts/install.php', $dir, '--no-skills'], $dir);
    $write = static function (string $path, string $content) use ($dir): void {
        if (!is_dir(dirname("$dir/$path"))) {
            mkdir(dirname("$dir/$path"), 0700, true);
        }
        file_put_contents("$dir/$path", $content."\n");
    };
    $git = static fn (...$args) => trim(run(['git', '-c', 'user.name=Fixture', '-c', 'user.email=tests@example.invalid',
        '-c', 'commit.gpgsign=false', '-c', 'core.autocrlf=false', ...$args], $dir));
    $save = static function (string $message) use ($git): string {
        $git('add', '.');
        $git('commit', '-m', $message);
        return $git('rev-parse', 'HEAD');
    };
    $git('init', '-b', 'fixture');
    $git('commit', '--allow-empty', '-m', 'Start fixture');
    $start = $git('rev-parse', 'HEAD');
    run([PHP_BINARY, '.agents/scripts/git-guard.php', '--enable-hook'], $dir);
    $header = "## Documentation impact\n\n| Topic | Destination | Owner | Status | Evidence |\n| --- | --- | --- | --- | --- |\n";
    $context = "| overview | .agents/context/project-overview.md | product-manager | Unchanged | Same audience as overview section 1 |\n"
        ."| product | .agents/context/product-context.md | product-manager | Unchanged | Scope already includes exports |\n"
        ."| terms | .agents/context/domain-glossary.md | business-analyst | Unchanged | Existing order definition applies |\n";
    $scope = "| scope | docs/scope.md | product-manager | Updated | Approved export scope, section 1 |\n";
    $capabilities = "| capabilities | docs/scope.md | business-analyst | Updated | Capability map in section 2 |\n";
    $script = [PHP_BINARY, '.agents/scripts/check-docs.php'];
    $check = static function (array $args, string $record, int $exit = 0, string $needle = 'passed') use ($dir, $script, $write): string {
        $write('.agents/runtime/test/status.md', "# Fixture\n\n".$record."\n## Log\n");
        return run([...$script, ...$args, '--record=.agents/runtime/test/status.md'], $dir, $exit, $needle);
    };

    $write('docs/scope.md', "# Approved scope\n\nOrder exports.\n\n## Capability map\n\nDownload orders.");
    $git('add', '--', '.gitignore', 'docs/scope.md');
    $git('commit', '-m', 'Approve discovery before setup');
    $discovered = $git('rev-parse', 'HEAD');
    $discovery = ['--discovery', "--base=$start", "--head=$discovered"];
    $beforeSetup = $header.$scope.$capabilities;
    foreach (['overview', 'product', 'terms'] as $topic) {
        $beforeSetup .= "| $topic | - | product-manager | Not applicable | Template deferred to initialization using docs/scope.md |\n";
    }
    $check($discovery, $beforeSetup);
    $check($discovery, $header.$scope.$capabilities.$context, 1, 'template');
    $check($discovery, str_replace($capabilities, '', $beforeSetup), 1, 'capabilities');

    $overview = "$dir/.agents/context/project-overview.md";
    $template = file_get_contents($overview);
    file_put_contents($overview, str_replace('status: template', 'status: draft', $template));
    $save('Accidentally mix a draft with templates');
    $check(['--discovery', "--base=$start"], $beforeSetup, 1, 'cannot initialize');
    file_put_contents($overview, "\xEF\xBB\xBF".str_replace("\n", "\r\n", $template));
    $templates = $save('Track templates before setup');
    $check(['--discovery', "--base=$start"], $beforeSetup);
    $check(['--feature', "--base=$start"], $beforeSetup, 1, 'initialized');
    file_put_contents($overview, $template);
    foreach (glob("$dir/.agents/context/*.md") as $file) {
        file_put_contents($file, str_replace('status: template', 'status: approved', file_get_contents($file)));
    }
    $settings = file_get_contents($overview);
    foreach (['Delivery mode' => 'on-demand', 'Planning source' => 'none', 'Planning agreement' => 'On request'] as $key => $value) {
        $settings = preg_replace("/^\\| $key \\| [^|]+ \\| [^|]+ \\|/m", "| $key | $value | Fixture |", $settings);
    }
    file_put_contents($overview, $settings);
    $write('docs/guide.md', '# Exports are unavailable');
    $write('CHANGELOG.md', '# No new features');
    $base = $save('Set up synthetic context and old guides');
    $write('docs/scope.md', '# Updated export scope and capability map');
    $save('Confirm scope after setup');
    $check(['--discovery', "--base=$templates"], $beforeSetup, 1, 'untouched');
    $check(['--discovery', "--base=$base"], $header.$scope.$capabilities.$context);
    $check(['--discovery', "--base=$base"], $beforeSetup, 1, 'overview');
    $plan = $header.$scope.$context
        ."| requirements | docs/scope.md | business-analyst | Updated | Export acceptance criteria |\n"
        ."| design | external:design-23 | software-architect | Updated | Approved sequence revision 2 |\n"
        ."| guide | docs/guide.md | technical-writer | Pending | T-3 document the download |\n"
        ."| changelog | CHANGELOG.md | technical-writer | Pending | T-4 add unreleased entry |\n";
    $check(['--plan'], $plan);
    $check(['--plan'], str_replace('docs/scope.md', 'docs/missing.md', $plan), 1, 'no regular document');
    $check(['--plan'], str_replace('Updated | Approved', 'Pending | T-5 preserve', $plan), 1, 'Preserve approved scope');
    $check(['--plan'], $plan."| design | docs/second-view.md | software-architect | Pending | T-7 deployment view |\n");
    $check(['--plan'], str_replace('docs/guide.md', '.diagram-previews/report.md', $plan), 1, 'destination');
    $check(['--plan'], str_replace('T-3 document the download', 'Assign later', $plan), 1, 'task reference');
    $check(['--plan'], str_replace('technical-writer', '', $plan), 1, 'owner');
    $check(['--plan'], str_replace('Pending', 'Blocked', $plan), 1, 'Blocked');
    $check(['--plan'], str_replace('docs/guide.md', '.agents/runtime/test/guide.md', $plan), 1, 'destination');
    $check(['--plan'], $plan.$plan, 1, 'one');
    $check(['--plan'], str_replace('T-3 document the download', '-', $plan), 1, 'evidence');

    $write('app/Modules/Exports/Download.php', '<?php class Download {}');
    $write('routes/web.php', "<?php Route::get('/orders/export', Download::class);");
    $stale = $save('Add feature without documenting it');
    $range = ['--feature', "--base=$base"];
    $check($range, $plan, 1, 'Pending');
    $report = str_replace('Pending', 'Updated', $plan)
        ."| api | docs/guide.md | backend-engineer | Updated | Download URL and response |\n";
    $result = $check($range, $report, 1, 'app/Modules/Exports/README.md');
    foreach (['domain-map.md', 'repository-map.md', 'decision-index.md', 'docs/guide.md', 'CHANGELOG.md'] as $expected) {
        if (!str_contains($result, $expected)) {
            throw new RuntimeException("Missed $expected\n$result");
        }
    }
    $write('docs/guide.md', '# Download orders via GET /orders/export');
    $write('CHANGELOG.md', '# Export orders');
    $write('app/Modules/Exports/README.md', '# Export orders via Download');
    $check($range, $report, 1, 'docs/guide.md'); // A working copy cannot repair a stale commit.
    $report .= "| module | app/Modules/Exports/README.md | software-architect | Updated | Export contract |\n";
    foreach (['domain' => 'domain-map', 'layout' => 'repository-map', 'decisions' => 'decision-index'] as $topic => $name) {
        $path = ".agents/context/$name.md";
        $report .= "| $topic | $path | software-architect | Updated | Exports module and ADR 42 |\n";
        file_put_contents("$dir/$path", "\nExports module and ADR 42\n", FILE_APPEND);
    }
    $good = $save('Publish module docs and context');
    $check($range, $report);
    $check([...$range, "--head=$stale"], $report, 1, 'docs/guide.md');
    $check($range, str_replace('Updated | Export contract', 'Unchanged | Export contract', $report), 1, 'README.md');
    $check($range, str_replace('docs/guide.md', 'routes/web.php', $report), 1, 'destination');
    $check($range, str_replace('external:design-23', '../design.md', $report), 1, 'destination');
    $check($range, $report, 0, $good);
    $write('docs/guide.md', '# Local edit');
    $check($range, $report);
    $write('docs/guide.md', '# Download orders via GET /orders/export');
    $check(['--feature', '--base=unknown'], $report, 2, 'base');
    $check(['--feature', "--base=$good"], $report, 2, 'comparison base');
    $check(['--feature', "--head=$base", "--base=$good"], $report, 2, 'ancestor');

    $write('routes/web.php', "<?php // Reformat the route\nRoute::get('/orders/export', Download::class);");
    $save('Internal cleanup');
    $exceptions = str_replace('Updated', 'Unchanged', $report);
    $check(['--feature', "--base=$good"], $exceptions);
    $check(['--feature', "--base=$good"], str_replace('Download URL and response', '', $exceptions), 1, 'evidence');
    unlink("$dir/docs/guide.md");
    $write('app/Policies/OrderPolicy.php', '<?php class OrderPolicy {}');
    $write('composer.json', '{}');
    $write('config/exports.php', '<?php return [];');
    $write('database/migrations/001.php', '<?php');
    $save('Remove guide and add new risks');
    $check(['--feature', "--base=$good"], $exceptions, 1, 'docs/guide.md');
    $list = run([...$script, '--feature', "--base=$good", '--list'], $dir);
    foreach (['stack', 'permissions', 'setup', 'data', 'api'] as $topic) {
        if (!str_contains($list, $topic)) {
            throw new RuntimeException("Missed $topic in $list");
        }
    }
    echo "Documentation checks passed for discovery, planning, missing updates, committed fixes and exceptions.\n";
} finally {
    removeFixture($dir);
}
