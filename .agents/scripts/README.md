# Scripts

This folder holds the scripts that keep `.agents/` consistent and ready to use. Use PHP from the repository root or another directory with the correct path. The diagram commands additionally require local renderers and Chrome. Run `php .agents/scripts/<script>.php`, from the repository root or anywhere else.

Scripts write only the outputs described here. Diagram tools use temporary directories and invoke approved local programs. Never submit private diagrams to remote renderers. The script tests create and remove temporary fixtures.

## Scripts at a glance

| Script | What it does | Writes |
| --- | --- | --- |
| [check-agents.php](check-agents.php) | Checks links, headings, fences, comments, rule numbering, prompt/workflow references, role safety blocks, frontmatter, folder indexes the register, storage policy and documentation links | Nothing |
| [check-agents.php](check-agents.php) `--setup` | Reports what a project still needs before the agents can rely on it: context files not filled in or approved, open entries, unrecorded commands in `AGENTS.md`, and skill copies missing or out of date | Nothing |
| [install.php](install.php) | Installs the scaffold and preserves project instructions and records the upgrade baseline | The project directory with `--create`, plus `.gitignore`, `.agents/`, `AGENTS.md`, `CLAUDE.md`, skill copies and optional GitLab files |
| [upgrade.php](upgrade.php) | Compares the baseline, local files and incoming scaffold, then validates the upgrade before saving the new baseline | The named repository's `.agents/` only |
| [sync-skills.php](sync-skills.php) | Copies the skills to the folder an agent tool loads skills from: `.claude/skills/` for Claude Code, or another with `--target=<folder>` | The target folder only |
| [build-register.php](build-register.php) | Rebuilds the generated tables in [register.md](../register.md) from each file's frontmatter and its folder's README | `register.md`, between its "generated" markers |
| [test-scripts.php](test-scripts.php) | Runs integration tests for installation, instruction merging, generated skills, target containment and validation failures | Disposable repositories under the system temporary directory |
| [test-workflows.php](test-workflows.php) | Validates the golden prompt, workflow, gate and artifact routes in `fixtures/workflow-scenarios.json` | Nothing |
| [validate-diagrams.php](validate-diagrams.php) | Check actual Markdown and standalone diagrams using local renderers and Chrome | Temporary files only |
| [render-diagrams.php](render-diagrams.php) | Run the same checks and produce a gallery | A new folder containing index.html, SVG and PNG previews |
| [check-ui.php](check-ui.php) | Check UI mode, approved design fingerprint, frame coverage and visual review evidence | Nothing |
| [check-docs.php](check-docs.php) | Check discovery, planning and feature documentation against the selected record and Git revisions | Nothing |
| [check-writing.php](check-writing.php) | Flag English prose that merits a closer look | Nothing |
| [git-guard.php](git-guard.php) | Check the index before commits, enable a local hook or merge Laravel ignore rules | Read only by default. Explicit options write a new local pre-commit hook or append missing ignore rules |
| [project-plan.php](project-plan.php) | Check a repository plan or print the roadmap, backlog and sprint report | Nothing |
| [gitlab.php](gitlab.php) | Check GitLab issue, sprint, handoff and merge request evidence | Only an explicit live sync with a reviewed revision can edit one issue |
| [gitlab-api.php](gitlab-api.php) | Read local fixtures or use an authorized GitLab CLI for the helper | Only the issue update requested by gitlab.php |
| [lib.php](lib.php) | Helpers the other scripts share. Not run on its own | Nothing |

Each script exits with 0 when everything is in order. Checks and tests use 1 for a detected problem or unfinished setup. Invalid usage or an environment error uses 2.

## When to run them

| When | Run |
| --- | --- |
| To add `.agents/` to a project, from the scaffold | `php .agents/scripts/install.php <repository> --dry-run`, then without `--dry-run` |
| To create a missing project directory and install there | `php .agents/scripts/install.php ../my-project --create --dry-run`, then without `--dry-run` |
| To upgrade a manifest-based installation, from a newer scaffold | `php .agents/scripts/upgrade.php <repository> --dry-run`, resolve conflicts, then run without `--dry-run` |
| Before G2, UI implementation and G4 | [Check the design and visual review](#check-uiphp) with the selected work item files |
| Before feature G2 and at discovery or feature review | [Check the documentation impact table](#check-docsphp) with the selected work item record |
| After initialize-project, to see what is left | `php .agents/scripts/check-agents.php --setup` |
| After changing a skill in `.agents/skills/` | `php .agents/scripts/sync-skills.php` |
| After adding, renaming or removing any file in `.agents/` | `php .agents/scripts/build-register.php`, then `php .agents/scripts/check-agents.php` |
| In this scaffold's CI | `php .agents/scripts/test-scripts.php`, `php .agents/scripts/test-workflows.php`, `php .agents/scripts/check-agents.php` and `php .agents/scripts/build-register.php --check` |
| In installed project CI, to stop drift | `php .agents/scripts/check-agents.php`, `php .agents/scripts/build-register.php --check` and `php .agents/scripts/sync-skills.php --check` with its configured `--target` |

In the scaffold checkout, run `php tests/scaffold.php`, `php tests/documentation.php`, `php tests/ui.php`, `php tests/planning.php`, `php tests/gitlab.php` and `php tests/guides.php` after the consistency and register checks. They use temporary installed projects.

## Diagram tools

Run these from the repository root after reviewing inputs. With no input paths, the validator scans the repository including work items. Supply one or more files or folders to limit the scope or check external records. Explicit inputs must contain diagrams. The renderer takes a new destination directory first and never overwrites an existing folder.

```sh
php .agents/scripts/validate-diagrams.php
php .agents/scripts/render-diagrams.php .diagram-previews .agents/skills/design-diagrams/examples.md .agents/skills/design-diagrams/strict-uml.md
```

- Inputs include backtick or tilde fences labeled `mermaid`, `mmd`, `plantuml` or `puml` in Markdown and standalone files with those extensions. Put each diagram in its own top-level block. A named heading supplies the gallery title. The scan skips symbolic links and generated or dependency folders listed in `diagramSources`. Supply another input directly when a project keeps authored sources there.
- Set `MERMAID_CLI` to the absolute path of an approved Mermaid CLI (default `mmdc`). For PlantUML set `PLANTUML_JAR` to an absolute JAR path with Java available, or use `plantuml` on PATH. Use one `@startuml` block per view. Some layouts also need Graphviz. For browser measurements use `DIAGRAM_BROWSER`, then `PUPPETEER_EXECUTABLE_PATH`, then `google-chrome`. Set the Puppeteer variable to use the same Chrome for Mermaid. Ask before installing tools.
- Use trusted, self-contained sources and approved local executables. External resources, imports, configuration directives and output filenames are unsupported. Keep previews private. The gallery contains source paths and visible labels. Generated images may contain embedded source. Never publish automatically.
- Exit 1 means a renderer or browser failed, a diagram was invalid or text geometry failed. Exit 2 means an input or output error. Fix reported problems and render again into a new folder. Exit 0 still requires visual review. REVIEW flags are prompts for human judgment. The browser estimates overlaps and clipping from text rectangles at native SVG size. Counts depend on renderer markup. Inspect actual labels, connector crossings, contrast and meaning at delivery size, including for diagrams with no flags.
- Open `index.html`, review SVG and PNG and return working links to the recipient. Copy the reported digest, tool versions, warnings and inspection outcome into the normal review record. Retain the approved editable source. See [diagram quality](../rules/diagram-quality.md).
- In an installed project, run the validator in its own CI with approved tools and include the actual work item or documentation inputs. The scaffold's workflow stays in the scaffold repository.

## The scaffold marker

The file `.agents/SCAFFOLD` marks the scaffold itself. The scripts and `AGENTS.md` use it to tell the scaffold from a project's copy, including a new project whose Laravel app doesn't exist yet. `install.php` never copies it. Don't delete it from the scaffold, and don't add it to a project.

## check-agents.php

- Routing checks compare the prompt index, workflow names and paths, numbered workflow steps, prompt step ranges and explicit “through gates” lists. They also check phase stops, gate declarations, indexed locations and the orchestrator’s approvers. The two audit routes are checked separately. Resume uses the recorded workflow. Conditional handoffs and the meaning of prose still need review.
- Role files must contain Mission, Boundaries, Done when and Handoff sections. Skills must contain Source of truth, Handoff check and Related skills. The check detects missing or empty sections. Review the content against the actual workflow separately.
- **In the scaffold** (`.agents/SCAFFOLD` exists), every context file must still be at `status: template`.
- **In a project,** context files may be `template`, `draft` or `approved`.
- A link to `SCAFFOLD` is a problem, because `install.php` doesn't copy it, so the link would break in every project.
- Root Markdown is checked in the scaffold. In an installed project, pass `--project-markdown` to lint the host's root Markdown too. An installed copy checks `.agents/` and documentation under `docs/` by default. It still resolves links from scaffold files into the host.
- Rule IDs are unique and continuous. Prompt frontmatter names an existing workflow and every prompt keeps its required user-facing sections.
- Standard role Ground rules and separate-agent handoffs are compared with the canonical block in `roles/backend-engineer.md`, so intentional safety duplication cannot silently drift.
- In a scaffold Git checkout, `git ls-files` checks the index. Any tracked path under `.agents/runtime/` except `README.md` fails the check, even if ignored. Archives without `.git` skip this check. Installed projects check the Runtime policy row, tracked paths and Git ignore probes. Common application extensions and misplaced project directories in runtime fail even when ignored. This is a placement heuristic. Reviewers classify actual content.
- The checker inspects links, images and reference definitions in `docs/`, context and the root README when included. It flags missing paths, unresolved heading anchors and dependencies on working records or previews. Check custom locations, generated anchors, HTML, access permissions and remote links separately. A local file can exist without being committed. Verify delivery independently.
- `--setup` in the scaffold itself says that there is nothing to set up, and exits with 1. In a project with no Laravel app yet, it reports the rest, and lists creating the app as something to do.
- Both standard and setup checks inspect file paths in the Location column of `documentation-index.md`. Use relative Markdown links or root-relative paths in backticks. Check descriptions, directories, custom formats and remote references manually.
- `--setup` counts, for each context file, the table rows with an `Open:` entry and the `<placeholders>` left. It lists a file to fill in while placeholders are left, a file to get approved while it is a draft, and the open entries to answer.
- `--setup` checks the skill copies in `.claude/skills/` only when `.claude/` exists. Give `--skills-target=<folder>` to check another tool's skills folder.
- Paths with backslashes, from Windows, and files that start with a byte-order mark are handled.

## project-plan.php

Run from the repository root. The checker reads the [project overview](../context/project-overview.md#delivery-planning). An explicit JSON file checks a draft independently of configuration. For example:

```sh
php .agents/scripts/project-plan.php docs/project/plan.json
php .agents/scripts/project-plan.php --report
php .agents/scripts/project-plan.php --previous=/private/path/previous.json
```

The second command prints a Markdown snapshot to standard output. The third compares the configured plan with a prior authorized copy. Replace the sample path with a private temporary copy outside the repository. This catches lost IDs or work links, changed selections without a record, sprint regressions, missing forecast decisions and edits to reviewed or closed snapshots. Compare the underlying decisions, scope changes and evidence yourself.

`check-agents.php` includes structural checks for configured repository plans. The consistency check allows a draft to precede plan creation during setup. The standalone command and `--setup` require a configured repository plan to exist. Templates, on-demand projects without plans and external trackers have no local plan to check. The standalone command reports unavailable sources with a nonzero exit. Use plain relative paths under `docs/` with no hidden components or symlinks. In a Git repository the configured plan must be eligible for tracking. Confirm the actual file is in the reviewed revision. The repository plan checker never accesses a remote tracker, creates a plan, proves that approvals are genuine or runs delivery steps.

See the [project plan](../templates/product/project-plan.md) and [sprint backlog](../templates/engineering/sprint-backlog.md) for the data format. Check dates, IDs, routes, dependencies, estimates, allocations, review outcomes and delivery references before publishing. Diagnostics report the first invalid condition.

## check-ui.php

Run this local check for feature UI and visible fixes in addition to the documentation checks. Follow [design-ui](../skills/design-ui/SKILL.md#visual-approval). Set `design`, `status` and `report` to authorized readable paths for `design.md`, `status.md` and `code-review.md`. One path may be `-` for a private stream. Do not publish runtime files to run these checks.

Use the same `Work item` header in each Figma record. Place HTML comments on separate lines. A comment mixed with visible record text blocks the check. Close all comments and code fences.

1. Confirm the project mode and source in `design-system.md`. Use plain cells and field names from the templates. In `specification-only` mode run `php .agents/scripts/check-ui.php --plan --design="$design"` and repeat with `--review` before G4. These check mode and inventory. Review written requirements and behavior separately.
2. In both Figma modes mark the design `Ready for G2` or `Ready for fix` and run `php .agents/scripts/check-ui.php --fingerprint --design="$design"`. This checks frame coverage and prints the SHA-256 digest of the specification. It normalizes line endings and ignores the template's changing Status value. Freeze the reviewed copy. Follow the [decision log format](#ui-decision-log) below. Computing a digest grants no approval.
3. Reopen the correct file through the plugin. Set `current` to the independently observed current version or reproducible snapshot ID, never copied from the plan. Before G2 and again before building run `php .agents/scripts/check-ui.php --plan --design="$design" --status="$status" --current="$current"`.
4. Set `head` to the verified full source commit ID. After independent visual comparison run `php .agents/scripts/check-ui.php --review --design="$design" --status="$status" --current="$current" --report="$report" --head="$head"`. Repeat after changes.

Use a single safe file alias such as `external:merchant-ui` for the reviewed frame set. Keep its exact location in the authorized design documentation. Version IDs and aliases use letters, digits, periods, underscores or hyphens. Use numeric node IDs like `12:34` and one primary criterion per frame. Preserve other mappings in the screen notes. Give aliases for distinct people or sessions, not just roles.

Exit 1 signals a gap or inconsistent record. Exit 2 signals invalid arguments or unavailable inputs. Stop on either. A zero exit checks recorded evidence only. It cannot open Figma, authenticate users, inspect a browser, establish independence or grant approval. Verify those facts at each checkpoint.

### UI decision log

In `status.md` append one line under **Decisions, approvals and accepted risks** for each independent review, then each actual user decision. Follow the [status template](../templates/orchestration/work-item-status.md). This example abbreviates the digest. Substitute the full 64-character value on both lines.

```text
- UX review: UX-1 | 2026-12-29 | Pass | external:merchant-ui | v42 | <digest> | reader-a | private-review-2
- UI decision: DEC-1 | 2026-12-30 | Approved | external:merchant-ui | v42 | <digest> | UX-1 | user-confirmation-3
```

- Use a new ID for each entry and chronological dates. Keep eight plain fields per line. Use safe evidence references without pipes. Preserve the actual decision and reviewer observations at the referenced locations.
- Under **UI approval** record the current digest, reviewer alias, UX result and user decision. Set UX evidence to the latest review ID and Approval evidence to the latest decision ID. These must refer to the same reviewed design and match the last entries in the log.
- Record a refusal as `Rejected` and a withdrawal as `Withdrawn`. Append a new review for a change or recheck. Reset the user decision and approval evidence to `Pending` until the user decides again. Never copy an old decision to a new revision. Verify the actual evidence independently, including later messages or withdrawals.
- Without a prototype, one screen may use `single-screen`. Test the approved states directly. Every multi-screen journey requires a mapped start and a working prototype.

## check-docs.php

Run from the project root with PHP 8.1 or later. Use the [impact table](../skills/manage-documentation/SKILL.md#track-documentation-impact) in the selected store. Set `record` to its readable status file. For an authorized stream use `--record=-` and pipe only the table with its heading or the whole record. Keep private records out of CI logs and merge requests.

- At G2 run `php .agents/scripts/check-docs.php --plan --record="$record"`. This checks the table and existing local destinations without reading Git. Scope, requirements and design each need at least one preserved source. Pending work needs an owner, destination and task ID such as `T-3` in Evidence.
- For approval use the full commit IDs of the merge base with the actual target and the reviewed source head. Verify the target independently. For example, with the target ref in `target`, run `head=$(git rev-parse HEAD)` and `base=$(git merge-base "$target" "$head")`. Stop on errors or missing history.
- For approved discovery run `php .agents/scripts/check-docs.php --discovery --base="$base" --head="$head" --record="$record"`. Before setup, keep templates intact and hand their inputs to initialization. A first discovery commit can contain just the approved documents and ignore rules while the scaffold is still untracked.
- For feature review run `php .agents/scripts/check-docs.php --feature --base="$base" --head="$head" --record="$record"`. Use a base earlier than the reviewed head. Omitting `--head` uses the checkout’s HEAD. The check compares regular files at both commits. A local edit, rename away, symlink or mode change alone cannot prove an update.
- Substitute `--list` for `--record=…` to preview topics without reading the record. This cannot pass a gate. Exit 1 means missing or inconsistent evidence. Exit 2 means invalid inputs or unavailable history. Stop on either and repeat after correction.

Discovery requires `scope` and `capabilities`. Planning and feature review require `scope`, `requirements`, `design`, `guide` and `changelog`. All three assess `overview`, `product` and `terms`. Use the [context table](../context/README.md#keeping-them-current) for the file each topic names. Every changed context file needs a row. Also assess the documentation index when locations change.

| Feature changes detected | Additional topics |
| --- | --- |
| `app/Modules/<name>/` or `Modules/<name>/` | `module` for each surviving module README and `domain`. Adding or losing a README also prompts `layout` and `decisions` |
| Composer or package manifest or common lockfile | `stack` |
| Routes, HTTP controllers, requests or resources | `api` |
| Policies, permissions or authorization provider | `permissions` |
| Config, bootstrap, console commands or sample environment | `setup` |
| Jobs, console, deployment or infrastructure | `operations` |
| Events, listeners or database migrations | `events` or `data` |
| Views, client assets or Filament | `ui` |
| ADR under a conventional decisions directory | `decisions` |

These are prompts for review. Paths cannot establish behavior, approval, accurate content or external access. Inspect custom layouts and every planned destination independently. For example, an unchanged route contract needs a reason even for a formatting change. An actual new public endpoint needs updated API documentation. Run `check-agents.php` too. It checks links and concrete file locations in the documentation index. Neither check replaces the other or the independent reader.

## check-writing.php

Run `php .agents/scripts/check-writing.php` for the root README and Markdown under `docs/`. The standard consistency check includes the same advisory pass. For module guides, release notes and other locations, pass one or more actual filenames, for example `php .agents/scripts/check-writing.php README.md`. Invalid explicit inputs exit 2. Warnings identify the start of the paragraph and leave the exit code at zero. Document the disposition of relevant warnings.

The English heuristics flag sentences over 32 words, repeated words or neighboring sentences, common filler, jargon and selected specialist abbreviations without a preceding expansion. They skip fenced and indented code, inline code, pipe-led table rows and common technical identifiers. They cannot judge intent, domain familiarity, accuracy or other languages. Review all formats with [write-documentation](../skills/write-documentation/SKILL.md).

## gitlab.php

Use [manage-gitlab](../skills/manage-gitlab/SKILL.md) first. The helper needs PHP CLI 8.1 or later. It writes no local files. Choose one input explicitly.

- **Offline** use `--snapshot=/private/path/data.json`. No network or apply is possible. Supply an authorized, private JSON object with `asOf` in UTC such as `2026-12-29T09:00:00Z` and the GitLab REST `project` object. For reports add `issues` in ascending relative position filtered by `agent-delivery`, plus optional `boards`, `milestones` and `iterations` arrays. Omitted lists mean unknown. Other commands use `issue` and for trace also `mr`. For proposals include the relevant `labels`, active `milestones` or open `iterations` array. Use complete pages and real field types. A snapshot can test a proposal. Recheck live evidence before acting.
- **Live** use `--live` only in an installed project outside CI. Confirm the approved project overview names the exact external GitLab source. Prefer the authorized connector. For operations it cannot perform, the helper requires a separately approved, authenticated `glab` with [paginated NDJSON support](https://docs.gitlab.com/cli/api/). Verify its host, account, HTTPS endpoint and permissions. Never pass credentials on the command line or store responses in Git. Unsupported installations use the agreed manual checks.

Replace these example IDs, session alias, URL and file path. Use the issue and MR numbers within the project. Period IDs below are REST IDs.

```sh
project=https://gitlab.example.com/group/app
input=--snapshot=/private/path/data.json
php .agents/scripts/gitlab.php report "$project" "$input"
php .agents/scripts/gitlab.php sync "$project" 42 flow=ready "$input"
php .agents/scripts/gitlab.php sync "$project" 42 milestone=15 "$input"
php .agents/scripts/gitlab.php sync "$project" 42 sprint=11 "$input"
php .agents/scripts/gitlab.php sync "$project" 42 iteration=29 "$input" --verify
php .agents/scripts/gitlab.php sync "$project" 42 writer=none:session-j7 "$input"
php .agents/scripts/gitlab.php resume "$project" 42 session-j7 "$input"
php .agents/scripts/gitlab.php draft "$project" 42 "$input"
php .agents/scripts/gitlab.php trace "$project" 42 19 "$(git rev-parse HEAD)" main "$input"
```

For a first offline report use this synthetic file with the example URL. For `draft` the `issue` object needs the issue fields below, its real multiline description, `assignees` and `updated_at`. The full disposable example is in `tests/gitlab.php` in the scaffold.

```json
{
  "asOf": "2026-12-29T09:00:00Z",
  "project": {"id": 8, "path_with_namespace": "group/app", "web_url": "https://gitlab.example.com/group/app"},
  "issues": [
    {"id": 90, "iid": 42, "project_id": 8, "state": "opened", "confidential": false,
     "labels": ["agent-delivery", "flow-blocked"], "assignees": [{"id": 4}], "milestone": {"id": 15}}
  ]
}
```

### Reconcile a change

`report` prints a dated, restricted view of visible delivery cards. Check the filters, actual board order, period dates, goal, blockers, work limits and verified outcomes separately. Add a safe explanation for the team. An inaccessible feature proves nothing about the plan tier.

`sync` previews one change. Use `flow=candidate` to remove a flow label. Use `sprint=11` for an agreed `sprint-11` label when milestones represent releases. Use the connector for other conventions, including zero-padded numbers. Use `0` to unassign a period or remove the numbered sprint label. For a release use `writer=session-j7:none` only when this is your own slot. A matching value, alias or digest proves no ownership or approval. Use `--verify` to observe the target after a connector action. Iteration writes require the work item connector and separately resolved global IDs. Do not apply the CLI digest to the connector.

For a live CLI change, independently review the before and after values and the revision digest. Obtain the user's approval for that exact operation and target. Keep all other writers paused for the issue. Repeat the same `sync` command with `--live --apply=REVIEWED_DIGEST`, replacing the digest with the 64 characters from that live preview. The command rereads the issue and target before sending one narrow update and checking the result. Verify the audit event, actor and selection separately. Stop on stale or partial results. Reconcile a timeout before another proposal.

[GitLab issue locks](https://docs.gitlab.com/api/issues/#update-an-issue) guard title and description changes only. The helper requires a returned `lock_version` for writer changes. Without it, use the team's exclusive coordinator or shared store. Never emulate a lock with a comment or timestamp.

### Check the handoff and merge request

Use the [delivery template](../skills/manage-gitlab/assets/Delivery.md). Each `- T-1 [AC-1, AC-2]:` task must reference real criteria and together cover them all. `draft` prints the MR text to finish. At intake fill the work ID and branch on the issue. For a secondary branch keep the canonical `Work item: YYYYMMDD-gl42-slug` line on the issue and change only its Branch field. For Git runtime use a Recovery URL of `PROJECT/-/blob/FULL_SHA/.agents/runtime/WORK_ID/status.md`. Otherwise use a safe shared HTTPS reference or `store:handoffs/ID`. `resume` compares the checkout, full SHA and session alias. For Git runtime it also checks the committed work ID, branch and cleared Active session. Independently open and verify the shared records.

`trace` requires an open, ready same-project MR, matching criteria, exact target and a successful pipeline for the supplied source SHA. Check forks and merged-results pipelines separately. Inspect the independent review, actual jobs and approval state on every revision. CI checks alone cannot grant a gate.

`php .agents/scripts/gitlab.php ci` reads only GitLab MR variables. It checks the source branch and the `Issue`, `Work item`, `Criteria` and `Tests` lines in the [MR template](../skills/manage-gitlab/assets/Merge.md). Keep descriptions short enough to avoid truncation. For setup, multi-item releases or a different tracker use `Issue: N/A - reason` and link the approved source separately. Use `Criteria: N/A - reason` only when no criteria apply. Never use this exception to omit a linked GitLab issue.

## git-guard.php

Run `php .agents/scripts/check-agents.php` before staging and in CI. In a Git checkout this checks representative ignored and trackable paths and scans the entire index, including previously tracked files. Archives have no Git checks.

- Run `php .agents/scripts/git-guard.php --enable-hook` after Git initialization and before the first non-empty commit in each checkout. It creates an absent local pre-commit hook. It never replaces other hooks or changes Git configuration. For a managed hook, have its owner run `php .agents/scripts/git-guard.php` from the project root and propagate failures. For branches without the scaffold, coordinate with the hook owner before switching. Hooks stay local.
- Before every non-empty commit run `php .agents/scripts/git-guard.php` after staging. It requires the root ignore file in the index and checks for pending edits to tracked ignore files and the runtime policy. Inspect staged names and content for unrelated changes, secrets, custom output directories and personal data. Filename checks cannot identify every sensitive file. Stop on failure. Keep existing records and consult the owner about tracked violations.
- To merge the skeleton rules run `php .agents/scripts/git-guard.php --merge-ignore /path/to/skeleton/.gitignore` before moving the application. The command appends missing literal patterns, preserving existing lines. It repeats a matching exception when a new wildcard would cancel it. Review order-sensitive exceptions and the resulting diff. A failing check leaves additions for review. Never overwrite either file.

## install.php

- **Run it from the scaffold,** naming the repository: `php .agents/scripts/install.php <repository>`. `--dry-run` says what it would do and changes nothing.
- **Missing directory.** Check the path and add `--create` to create only the last directory. The parent must exist and allow directory creation. On Unix this requires write and search permissions. Combine the flag with `--gitlab`, `--runtime` or `--no-skills` as needed. A dry run previews the directory and files without creating them. A missing parent, conflicting file or broken link stops installation.
- **Existing directory.** With or without `--create`, the usual installation checks apply. The installer never initializes Git, creates a Laravel application or contacts a remote service. Continue in the project with [initialize-project](../prompts/initialize-project.md).
- **Optional GitLab files.** `--gitlab` adds three issue templates, an MR template and `.gitlab/ci/agents.yml`. It creates `.gitlab-ci.yml` only when absent. Conflicting template or job files and linked destination directories stop installation before writes. For an existing CI file review the [root example](../skills/manage-gitlab/assets/root.yml). Merge the local include and a [root merge request rule](https://docs.gitlab.com/ci/pipelines/merge_request_pipelines/) into current rules. Preserve existing jobs, stages, runner settings and deployment controls. If the pipeline lacks a `test` stage, add it or assign `agents:validate` to an existing validation stage. Confirm Git, grep, a POSIX shell and PHP CLI 8.1+ on the project runner. Check the merged configuration in CI Lint and test both MR and default branch paths before relying on it.
- **Baseline.** The installer appends missing project exclusions and the `.env.example` exception before initialization. Review the dry run and check the effective result in Git. Existing lines stay in order.
- **Storage.** `--runtime=local` (default) and `--runtime=external` append scoped runtime exclusions with a README exception. `--runtime=git` leaves runtime tracking to Git. All modes append a private preview exclusion to `.gitignore`, preserving existing content. Run the checker in the destination Git checkout before intake. Resolve conflicts with existing exclusions explicitly. See [runtime](../runtime/README.md).
- **Install from the scaffold** with the `SCAFFOLD` marker and blank context templates. The installer stops before writing if the project already has `.agents/` or has a `composer.json` without `laravel/framework`. A folder without `composer.json` counts as a new app.
- **`.agents/`** is copied whole, leaving out any work items in `runtime/` and the `SCAFFOLD` marker.
- **`AGENTS.md` and `CLAUDE.md`** are created if the repository has none. If it has them, everything in them is kept. The scaffold's text goes before a `<laravel-boost-guidelines>` block if there is one. Otherwise it goes at the end. Each scaffold file has an integration marker. The installer also recognizes older canonical imports. A casual mention of `.agents/README.md` or `@AGENTS.md` is not treated as an integration.
- **Skills** are copied to `.claude/skills/` by sync-skills.php, unless `--no-skills` is given.
- **Upgrade baseline.** A real install writes `.agents/scaffold-manifest.json` with SHA-256 hashes of scaffold-owned files. Root instructions are excluded because installation may merge them with project text.
- **Validation** runs after a real installation. If the installed consistency checker finds a problem, the installer exits with 2 and leaves the files in place for inspection. Dry runs skip this validation.
- **Laravel Boost.** New Laravel apps ship `AGENTS.md` and `CLAUDE.md` with a `<laravel-boost-guidelines>` block. `boost:install` rewrites only that block, so the scaffold's text stays; this was tested with Laravel 13 and Boost 2. Boost writes the Claude Code guidelines to `CLAUDE.md`, and writes `AGENTS.md` only for the other agents it supports, such as Codex, Cursor or Copilot. Because `CLAUDE.md` imports `AGENTS.md`, Claude Code reads both files, so until Boost rewrites `AGENTS.md`, Claude Code also sees its first-run text asking for Boost to be installed. If you use only Claude Code, delete that block from `AGENTS.md` after running `boost:install`. If you also use one of those agents, keep it: Claude Code then reads Boost's guidelines twice, which costs some context but conflicts with nothing. Boost's skills share `.claude/skills/`, and neither script deletes the other's.

## sync-skills.php

- The copies are generated. Each relative link is rewritten to point back into `.agents/`, or to the copy of another skill, so that every link still works from the new place. Each copied `SKILL.md` carries a comment naming its source and a hash of it. A manifest records every generated file in the skill folder.
- Edit the source in `.agents/skills/`, never the copy, then run the script again.
- A skill folder in the target that this script didn't create is never changed or deleted, even if it has the same name as one of these skills. The script says it was skipped.
- `--check` changes nothing, and exits with 1 if a copy is missing or out of date.
- `--prune` deletes copies whose skill no longer exists in `.agents/skills/`. Without it, they are only reported.
- When a file is removed from a source skill, sync removes its generated copy only when the manifest proves the script created it. Other files are preserved.
- Existing generated copies from an older scaffold have no manifest, so the first sync after this update adds one and reports the copy as updated.
- The target must be inside the repository, outside `.agents/`, and reached without passing through a symlink.

## test-scripts.php

- It exercises the installer and safe upgrader in dry-run and real modes, including existing instruction files, conflicts and legacy installations without a baseline.
- It distinguishes diagram arrows in fenced examples from unbalanced HTML comments in prose.
- It checks a completed installation and its default skill copies, rejects a skill target reached through a symlink, verifies stale generated files are removed, and proves unknown rule namespaces fail validation.
- Every fixture is created beneath one randomly named system temporary directory. A shutdown handler removes that directory on success or failure.
- It has no package dependencies and is the behavioural test command used by this scaffold's CI.

## upgrade.php

- Run it from a newer scaffold checkout, naming an installed project. Always preview with `--dry-run` first. Before applying, follow `UPGRADING.md` in that checkout to merge project-owned context fields, runtime policy, planning settings and ignore rules.
- It requires the baseline written by a current installer or earlier upgrade. A legacy installation without one is left unchanged for a manual first upgrade.
- Local edits survive when upstream left the same file alone. Files already matching the incoming version need no write. If local and upstream both changed a file differently, review the difference and pass `--keep=.agents/<path>` to accept the local resolution. Repeat the option for each resolved path. Unresolved conflicts stop the entire operation before it writes.
- Manifest entries must remain inside `.agents/`, and no target path may pass through a symlink. Invalid or unsafe entries stop before any write.
- Context, runtime work items and root `AGENTS.md`/`CLAUDE.md` are outside automatic upgrade ownership and are never overwritten. Review new context-template fields and root instruction changes manually.
- Files are replaced individually. The installed checker must pass before the new manifest is saved, and a detected failure restores applied file changes. After an interruption, review your diff and rerun the preview. Update generated skills separately with `sync-skills.php` for each target.

## test-workflows.php

- It validates the dependency-free golden scenarios in `fixtures/workflow-scenarios.json`.
- Each scenario checks prompt handoffs against `next`, gates against their ordered workflow steps, and step outputs against the named templates where applicable. The discovery and feature scenarios also check documentation steps and phase options. Feature and bug routes check UI design and review references. The root `VALIDATION.md` covers real agent behaviour.

## build-register.php

- It replaces only the text between `<!-- generated: totals -->` and `<!-- end generated: totals -->`, and between `<!-- generated: tables -->` and `<!-- end generated: tables -->`. The rest of the register is written by hand.
- The Roles table comes from the table in [roles/README.md](../roles/README.md). Every other table comes from the files' frontmatter.
- Work items in `runtime/` aren't counted, so that `--check` doesn't fail in CI every time a work item is added.
- `--check` changes nothing, and exits with 1 if the register is out of date.

## Changing or adding a script

1. Keep it in PHP with no dependencies, so that it runs in any Laravel project. Put shared helpers in `lib.php`.
2. Say at the top of the file what it does, what it writes, and its options.
3. A script that writes files says exactly where, and never touches anything outside that.
4. Add it to the tables above, and run `php .agents/scripts/build-register.php` so that the register's totals list it.
5. Add or update a case in `test-scripts.php` for every behaviour the script changes, including the failure path.
