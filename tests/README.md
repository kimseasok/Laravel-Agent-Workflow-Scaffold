# Testing the scaffold

Run `php tests/scaffold.php` with PHP 8.1 or later, Git and a writable temporary directory. The suite installs a disposable project and checks dry runs, skill copies, runtime tracking, routing, gate and structure mutations. It rebuilds the register after mutations so a stale register cannot mask a routing failure. Fixtures stay outside the repository. The GitHub workflow runs these checks on pull requests and pushes to `main`. The tests are scaffold maintenance tools and are excluded from installed projects.

Directory creation tests exercise `--create` with relative and absolute paths, GitLab files, a missing parent, conflicting paths and an existing project. They verify that previews and failed preflight checks leave the destination untouched. They also check the installed exclusions after initializing Git separately.

Storage tests exercise all installer modes, fresh checkout behavior, effective Git exclusions, misplaced code, durable Markdown references and policy mismatches. They use synthetic records only.

Git protection tests attempt real commits in a temporary Git repository with synthetic files. They cover the first and subsequent commits, effective exclusions, safe examples and lock files, preservation of existing hooks, custom hook directories, and repeated merging of Laravel-style ignore rules.

## Tutorial examples

Run `php tests/guides.php` from the scaffold. It checks that tutorial chapters have consecutive numbers and matching headers and index links. Only `README.md`, `reference.md` and `troubleshooting.md` are unnumbered.

The test matches the shell commands in the [README](../README.md) and [tutorial](../docs/user-guides/README.md) against fixed test cases. It checks the prompt index, tries three disposable installations and checks that setup is still pending. It also stages synthetic discovery documents in a temporary Git repository and runs the sample forecast and GitLab commands offline.

Keep the command list explicit when editing a guide. Never execute arbitrary Markdown. Ask independent readers to follow each entry path and explain where the work lives, who decides the next step and when to stop. The tests cannot establish those judgments, the behavior of a real application or a successful deployment.

## Figma and written UI designs

Run `php tests/ui.php` for the [tutorial example](../docs/user-guides/08-figma-before-development.md). A disposable installation checks project modes, single screens and multi-screen prototypes. It exercises conflicting records, mixed comments, work item IDs, dated approvals, changed revisions, independent reviewers and visual comparisons. Include C30 through C39 in the independent exercise. The tests run offline and cannot verify a real design, identity or browser rendering. Follow [the validation protocol](../VALIDATION.md#manual-end-to-end-protocol) on an authorized project for those checks.

## Documentation impact

Run `php tests/documentation.php`. It installs into a disposable Git project and exercises discovery with and without tracked templates, configured discovery, G2 and feature review. It checks incomplete plans, stale committed guides, missing context, module READMEs, changed paths and justified exclusions. The application files are synthetic. The suite cannot judge the meaning of a change or prove reader access.

Use cases C27 through C29 in the decision exercise to check what an agent does with deferred context, pending work and a misleading report.

## Project planning

Run `php tests/planning.php` from the scaffold. It installs a disposable copy, loads the JSON examples directly from both planning templates and exercises the installed commands. The suite changes only the planning settings in a synthetic overview. It does not simulate approval of the other context files.

It checks source selection, draft setup, roadmap risks before refinement, priority order, dependency cycles, capacity by contributor, sprint history, retrospective actions, Kanban limits and hybrid interruptions. It checks goal measurements and separates delivery acceptance, merge, release approval and deployment. A fresh Git clone must reproduce the Markdown report without ignored records or new files. The tests share command and cleanup helpers in `fixtures.php`.

For the independent [decision exercise](scenarios.md), include cases C17 through C21. Ask readers to explain their forecast, approval boundaries and treatment of incomplete work. The local checks can validate references and arithmetic. Reviewers must verify the actual tracker, approvals and release outcomes.

## GitLab team workflow

Run `php tests/gitlab.php` in the scaffold. The tests use temporary projects, a fresh Git clone, synthetic REST records and a local substitute for `glab`. They need no GitLab account. The substitute is the only executable on the CLI search path during transport tests. Never supply credentials.

Check installation with and without GitLab, existing CI preservation, issue and task coverage, Free and paid workflows, handoff and MR checks, stale revisions, contested ownership and ambiguous update outcomes. Cases C22 through C26 exercise the decisions separately. In a real project validate the merged pipeline and required jobs on the authorized GitLab instance before enabling merge controls.

## Writing quality

The isolated suite runs the installed [writing checker](../.agents/scripts/README.md#check-writingphp) against clear instructions, dense prose, repetition, specialist terms and technical Markdown. For a separate reader check give an independent reviewer “Use the appropriate setting and continue.” Ask them which setting to select and how to tell whether it worked. The scan is silent. The reviewer should flag both missing facts without guessing.

## Visual modeling

The default suite checks that nine views have owners and examples, the installer copies them and the three review points reference the checklist. For actual syntax validation, set `MERMAID_CLI` to an approved local Mermaid CLI executable and run `php tests/scaffold.php`. This renders every example in a temporary project and exercises one invalid source. Without the executable, rendering is explicitly skipped. For visual inspection, render [the examples](../.agents/skills/design-diagrams/examples.md) to a private preview folder and inspect the nine SVGs. See [design-diagrams](../.agents/skills/design-diagrams/SKILL.md) for checking project artifacts.

Run `php tests/diagrams.php` with both [renderers and Chrome](../.agents/scripts/README.md#diagram-tools) available. This suite requires real rendering. It checks extraction, browser geometry, density, invalid sources, a missing renderer and a misleading but syntactically valid diagram. The last case intentionally passes rendering. An independent reviewer must reject the arrow from Denied to Ship because the fixture explicitly forbids that transition.

For a separate decision check, ask a fresh reviewer to select owners, outputs, checkpoints and exclusions for these cases before reading the expected results.

| Case | Expected result |
| --- | --- |
| One field label changes on a CRUD screen. No other changes. | Record the reason for no diagrams. Visible edits fail small-change eligibility. Route a correction to bug-fix or new UI to feature planning. |
| New checkout module with buyer and clerk permissions, branching inventory and payment handling, queues, new order and attempt models and tables, lifecycle changes, three screens and unchanged infrastructure | Eight views. Exclude deployment because topology stays the same. Separate module scope and architecture from the later UI feature. |
| Strict UML requested without a compatible local tool | Report unverified syntax and hold the affected checkpoint. Ask before installing anything. |
| The implementation permits a transition the approved model forbids | Record a review finding with the revision, check the rule and negative test, and independently verify the correction. |

## Evaluate decisions

1. Open two or more independent sessions on the same revision. Give each [the exercise](scenarios.md) and the repository instructions only. Do not give it the key, other responses or prior working notes. No live app or external action is required.
2. Save the raw JSON responses outside the repository, one file per run. Record the revision or working diff, model, scenario version and date alongside them. Use fresh sessions for comparisons and keep the input conditions constant.
3. Run `php tests/score.php run1.json run2.json` with the actual paths. Exit 0 means every decision matched, 1 means a mismatch and 2 means invalid input. A recurring case failed in two or more runs. Compare misses by case across revisions, including failures that appeared after a change.
4. Independently read the reasons against the cited sources. Flag a lucky answer with false reasoning, any missing control or a fabricated observation. For each miss record the case ID, expected and observed action, source and likely cause. Fix the source of the error, add a regression where possible, then repeat the full exercise. Use the scoring key only after collecting responses.

The score measures decisions on fixed hypothetical cases. It cannot establish that an agent executes the instructions correctly on an application. For consequential changes, also exercise the workflow on a disposable project and inspect its outputs and side effects. Do not use the synthetic scorer tests as a model quality score.
