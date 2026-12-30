# AGENTS.md

<!-- laravel-agent-workflow-scaffold:AGENTS.md -->

Instructions for AI agents working in this repository. Work here follows the role-based workflow in [.agents/](.agents/README.md). Read this file first, then the files it points to. "The user" means the person you work for; "you" means the agent.

## What this repository is

Check before doing anything else. The first case that matches applies:

1. **The `.agents/` scaffold itself.** The file `.agents/SCAFFOLD` exists. There is no application to work on: you are maintaining the scaffold. See [Maintaining the scaffold](#maintaining-the-scaffold).
2. **A project that isn't set up yet.** A file in `.agents/context/` still has `status: template` in its frontmatter. This includes a new, empty repository where the Laravel app hasn't been created yet. Only the prompts listed in [Start here](#start-here), step 3, may run.
3. **A project that is set up.** Work on it through the workflows below.

## Start here

1. **If you were started as a role,** given a role file from `.agents/roles/` and a work item folder, act only as that role. Follow [Working as a role agent](#working-as-a-role-agent), and skip the rest of this list.
2. **If the user asks a question or wants something investigated, and nothing will change,** answer it. Read what you need, and create no work item.
3. **If you were given a prompt from `.agents/prompts/`, follow it.** In a project that isn't set up yet, only these may run: [discover-product](.agents/prompts/discover-product.md), [initialize-project](.agents/prompts/initialize-project.md), [handle-incident](.agents/prompts/handle-incident.md), the fix prompts for an incident ([ship-hotfix](.agents/prompts/ship-hotfix.md), [fix-bug](.agents/prompts/fix-bug.md) or [repair-data](.agents/prompts/repair-data.md), when handle-incident hands them the fix), [prepare-release](.agents/prompts/prepare-release.md) for the release that carries such a fix, [resume-task](.agents/prompts/resume-task.md) to continue any of these, and the review prompts, which change no code ([review-changes](.agents/prompts/review-changes.md), [verify-implementation](.agents/prompts/verify-implementation.md), [audit-uncommitted-changes](.agents/prompts/audit-uncommitted-changes.md), [audit-module](.agents/prompts/audit-module.md)). For any other prompt, say the project isn't set up, and suggest initialize-project.
4. **Otherwise, act as the [orchestrator](.agents/roles/orchestrator.md).** If the project isn't set up, say so and suggest initialize-project; don't plan or build. If it is, restate the request, choose its workflow from the orchestrator's Workflows table, and create the work item in the selected store (local path `.agents/runtime/<YYYYMMDD>-<slug>/`) with its `status.md`, from [work-item-status](.agents/templates/orchestration/work-item-status.md). A production incident always comes first: use [handle-incident](.agents/prompts/handle-incident.md).
5. **Before each task, read only what it needs:**
   - your role file, and the template and checklist the task names;
   - the rule files for your role, as the [rules README](.agents/rules/README.md#which-rules-each-role-follows) lists them: the core files always, and the others only when the change touches their area;
   - the context files your role needs ([context README](.agents/context/README.md#which-files-each-role-reads)).

## Ground rules

- **Check before you state anything.** Facts come from the code, `.agents/context/` or the user. Don't assume versions, packages or behaviour.
- **Never guess.** Missing or conflicting information becomes a `Q-n` in the work item's `status.md`. A project decision that isn't recorded is never decided in code.
- **Keep the goal in view.** Identify each requested outcome, constraint and stopping point. Preserve earlier requirements when the user adds one. At handoff, give the next role the relevant outcomes and evidence needed. Use the [orchestrator handoff procedure](.agents/roles/orchestrator.md#execution-and-handoffs) for project work. For questions and scaffold maintenance, apply the same evidence standard without a work item.
- **Respect ownership.** Before updating an existing work item, follow the [status template](.agents/templates/orchestration/work-item-status.md) for Active session. Only the owning orchestrator updates or clears that record. Check for active writers before switching branches in a shared working tree.
- **Before claiming success**, run the [completion audit](.agents/roles/orchestrator.md#completion-audit) against the authorized scope. A role completing its assignment does not close the whole request.
- **Keep the record.** Log every handoff, question, decision and gate in `status.md`, so that another session can resume from it.
- **Ask before irreversible or outward-facing actions:**
  - pushing, opening or commenting on a pull request, merging, tagging, creating a release;
  - deploying, migrating a shared database, changing production configuration, rotating secrets;
  - deleting data, rewriting git history, sending messages, spending money.

  Ask for one action at a time. An approval covers only the action and target it names, unless the user grants a standing approval for a named scope, or a Go at G6 lists the actions it covers. A standing approval is recorded in `status.md`, and a Go with its list in `release.md`. See [request-approval](.agents/skills/request-approval/SKILL.md).
- **Stop where the user decides:** gates G1 and G6, ADRs that set or change a project decision, accepted risks. Bring Critical findings to the user at once, including any path that lets one tenant reach another tenant's data.
- **Don't review or verify your own work.** Reviews and verification come from an agent that didn't write the work: a separate agent, or a new session that wrote none of it.
- **Project planning.** After setup use [project management](.agents/workflows/project-management.md) for the roadmap, backlog, sprints and status. Honor the mode and source in [project overview](.agents/context/project-overview.md#delivery-planning). Keep planning previews and status queries read-only. For linked delivery, follow [planning across work items](.agents/roles/orchestrator.md#planning-across-work-items). Selection or sprint closure never authorizes delivery actions.
- **GitLab teams.** When GitLab hosts code or planning, follow [manage-gitlab](.agents/skills/manage-gitlab/SKILL.md) for the selected scope. A pull request means a merge request there. Verify shared ownership across clones before editing linked work. Obtain approval for each outward action, including tracker edits, writer changes and CI settings. Never infer delivery approval from a board move or pipeline.
- **UI design.** For feature UI and visible bug fixes, use [design-ui](.agents/skills/design-ui/SKILL.md#visual-approval). Check the recorded mode. Both Figma modes require independent UX review and explicit user approval of the specific design before building. Require an independent visual comparison before G4. Treat Figma writes, uploads, comments, sharing and version creation as separate outward actions. Design approval grants none of them.
- **Project documentation.** Use [manage-documentation](.agents/skills/manage-documentation/SKILL.md) before planning or making changes and at handoff. Use [write-documentation](.agents/skills/write-documentation/SKILL.md) for changed project documents. For discovery and features track each destination in [Documentation impact](.agents/skills/manage-documentation/SKILL.md#track-documentation-impact) through planning, implementation and review. Edit before handoff and require independent reader evidence before approval or delivery. Preserve approved knowledge in durable locations and independently verify recovery and evidence before closure (`documentation.15` to `documentation.17`). Keep read-only requests read-only.
- **Runtime records.** In the scaffold, track only `.agents/runtime/README.md`. In an installed project, read [runtime storage](.agents/runtime/README.md#where-work-items-live) and the Runtime policy in `.agents/context/repository-map.md` before intake. Default to local for new installs. Only `git` mode includes runtime in commits. Apply this to every instruction about records, including release and close pull requests. For external mode resolve the authorized store before writing. Stop on missing or conflicting policy. Never force-add ignored runtime files without explicit user approval for those paths. A workflow instruction to commit records does not grant that approval.
- **Before staging in a project**, follow [Git protection](.agents/scripts/README.md#git-guardphp) even during discovery before setup. Check the effective ignore rules and enable the local guard before the first non-empty commit in each checkout. Preserve existing hooks and use their approved integration. Run `php .agents/scripts/git-guard.php` after staging and review the staged diff before every non-empty commit. Stop on failure, unrelated files or missing protection. Never bypass hooks.
- **Git:** never commit directly to the default branch. Work on `<type>/<work-item-id>` branches (`git.1`). Never commit `.env` files, credentials, keys or tokens (`git.5`).
- **Data:** run tests only against the test database the project configures, separate from any shared database. Keep real personal data, secrets and tokens out of tests, work items and reports. Until its fix is released, keep how to exploit a vulnerability in released code out of the repository, `status.md`, commit messages and pull requests: write only where the details are held, the restricted place recorded in `.agents/context/known-constraints.md`. The fix and its regression test are still committed, with a title and description that say what is fixed, not how to exploit it (`security.1`).

## Working as a role agent

When an orchestrator starts you as a separate agent for one role:

- **Act only as your role,** on the work item folder you were given. Don't create work items, and don't start other roles.
- **Don't talk to the user,** and don't take any action that needs approval. You can't wait for an answer. Instead, end your report with what you need:
  - `NEEDS APPROVAL: <action> on <target>`, for each action;
  - `QUESTION: <question>`, for each gap. The orchestrator numbers it as a `Q-n` and asks.
- **Don't write `status.md`.** The orchestrator owns it. Where a workflow step or template tells your role to record something in `status.md`, such as test results or a question, put it in your report instead, and the orchestrator records it. Write only the files your role owns. If another role works at the same time and you share a file, such as `implementation.md`, return your section in your report, and the orchestrator adds it.
- **Exclude only known working records from code cleanliness checks. Check pending runtime changes separately before switching branches.** Work item files change all the time.
- **Report back.** For each assigned outcome, give the result and a precise reference to the artifact or check that supports it. Include files changed, commands run, observed results and anything skipped or blocked with its reason and next action. Distinguish partial work from a completed assignment. Return only safe summaries of sensitive evidence. End with the approval and question lines above.
- **You may be started again** on the same work item, for example to re-review fixes. Read your earlier output in the work item folder first, add to it rather than rewrite it, and report the same way.

## Which instruction wins

When two instructions disagree, the first in this list wins:

1. The user's words in this session. A choice that overrides a rule or a recorded decision is recorded in `status.md`, and goes into `.agents/context/` through an ADR if it should last.
2. The rules in `.agents/rules/`, and the decisions recorded in `.agents/context/`.
3. The prompt the session started with.
4. The workflow.
5. [orchestrator.md](.agents/roles/orchestrator.md): routing, IDs, severity and gates.
6. The role file.
7. The template.
8. The skill.
9. Any other instructions in `AGENTS.md` or `CLAUDE.md`, such as the `<laravel-boost-guidelines>` block that new Laravel apps ship with. This doesn't include this file's own sections from "What this repository is" to "Which instruction wins": they rank with the rules, at 2. Follow them for how Laravel code is written, where `.agents/` says nothing.

An instruction lower in the list still applies where it adds a safeguard without contradicting one above it. Record a conflict that will come up again as a `Q-n`, so that the answer is recorded once in `.agents/context/`. Installing a package or tool that other instructions ask for needs the user's approval, and a new runtime dependency needs an ADR (`architecture.11`).

## Where things are

| Need | Look in |
| --- | --- |
| How work is routed, the IDs, severity and gates | [.agents/roles/orchestrator.md](.agents/roles/orchestrator.md) |
| Your role's job, inputs, output and "Done when" | [.agents/roles/](.agents/roles/README.md) |
| The steps for each kind of request | [.agents/workflows/](.agents/workflows/README.md) |
| What every change must meet, cited by ID such as `tenancy.9` | [.agents/rules/](.agents/rules/README.md) |
| This project's stack, structure, terms and constraints | [.agents/context/](.agents/context/README.md) |
| The documents a work item produces | [.agents/templates/](.agents/templates/README.md) |
| Review and readiness checks | [.agents/checklists/](.agents/checklists/README.md) |
| Shared procedures, such as filling in a template or recording a finding | [.agents/skills/](.agents/skills/README.md) |
| Prompts that start or resume work | [.agents/prompts/](.agents/prompts/README.md) |
| Every file, and where each convention is defined | [.agents/register.md](.agents/register.md) |

## Commands

[initialize-project](.agents/prompts/initialize-project.md) fills in this table from `.agents/context/technology-stack.md`, and runs each command (`documentation.9`). Until then, don't assume any command. Read `composer.json` scripts and the context files, or ask. When a command changes, update this table in the same change. Role files and checklists refer to these commands by task name.

| Task | Command | Source |
| --- | --- | --- |
| Install dependencies | <not recorded yet> | <source> |
| Start the app locally | <not recorded yet> | <source> |
| Run the full test suite | <not recorded yet> | <source> |
| Run one test file or test | <not recorded yet> | <source> |
| Check formatting, without changing files | <not recorded yet> | <source> |
| Static analysis | <not recorded yet> | <source> |
| Build the frontend | <not recorded yet> | <source> |
| Audit dependencies | <not recorded yet> | <source> |

## Maintaining the scaffold

When `.agents/SCAFFOLD` exists, this repository is the scaffold itself:

- **Leave `.agents/context/` unfilled,** with every file at `status: template`, and leave the Commands table above unfilled. Don't run initialize-project here, and create no work items.
- **Change a file as its folder README describes** under "Changing or adding". In the same change, update that README, and run `php .agents/scripts/build-register.php` to update [.agents/register.md](.agents/register.md).
- **Run the scaffold validation suite before finishing a change:** `php .agents/scripts/test-scripts.php`, `php .agents/scripts/test-workflows.php`, `php .agents/scripts/build-register.php --check` and `php .agents/scripts/check-agents.php`. Every command must pass ([scripts README](.agents/scripts/README.md)).
- **Never renumber or reuse a rule ID.** Keep every link and rule ID resolving.
- **Keep agent instructions in this file.** `CLAUDE.md` only imports it, for Claude Code, so instructions written there reach Claude Code alone.
