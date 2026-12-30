# Prompts

This folder holds the text you paste into a new agent session to start or continue work. Each prompt makes the agent act as the [orchestrator](../roles/orchestrator.md) and names the [workflow](../workflows/README.md) to run. It says which steps to cover and where to stop. The workflow, [roles](../roles/README.md), [rules](../rules/README.md), [templates](../templates/README.md) and [checklists](../checklists/README.md) do the rest.

A prompt adds no steps, rules or gates; those come from the workflow. It adds only a few safeguards for the session, listed under [Scaffold defaults](#scaffold-defaults). If a prompt and its workflow disagree, the prompt wins, and the agent records the mismatch as a `Q-n` so that it gets fixed ([AGENTS.md › Which instruction wins](../../AGENTS.md#which-instruction-wins)).

Use the existing prompts for GitLab teams. Include the project and issue or merge request reference, the requested phase and any limits on publication. See [manage-gitlab](../skills/manage-gitlab/SKILL.md).

## Goal prompt

Use this block with one complete prompt from the table. Paste it above the prompt and fill in the four fields and the final prompt slot. It gives that session a measurable goal while keeping its workflow, approvals and stopping point. For an interruption, use the original goal with resume-task and include any new decisions. A goal alone grants no permission to act externally.

```text
Goal: <who needs what result and why>
Success: <observable checks for each result, including important failure cases>
Constraints: <what to preserve or exclude, or none>
Scope: <phase to finish within the selected prompt, or its normal stopping point>

Read AGENTS.md first. Classify the repository before creating a branch or record.
Follow the project prompt below. Keep each outcome and constraint traceable to its source.
For planning or design, apply .agents/skills/design-diagrams/SKILL.md. Select views from changed behavior, cite exclusions, deliver readable SVG and PNG previews, obtain independent visual review and check drift against the implementation when due.
Use Execution and handoffs in .agents/roles/orchestrator.md. Give each role its inputs,
ownership, checks and stopping point. Use independent reviewers when required.
Inspect partial work before retrying. Continue authorized steps until the agreed boundary,
a mandatory stop or a concrete blocker. Preserve unfulfilled requirements on resume.
Run the completion audit before reporting success. State what was demonstrated, which
checks were skipped or failed, and what remains. Never infer approval from this goal.

<paste the selected project prompt here, with its own placeholders filled>
```

Example for plan-feature. The goal is to let a billing clerk export invoices. Success means the plan covers permitted exports, denied access and empty results with acceptance criteria and task owners. Preserve the existing export format. Stop at G2 before implementation.

## Prompts at a glance

| # | Prompt | Starts | Covers | Use when |
| --- | --- | --- | --- | --- |
| 1 | [initialize-project](initialize-project.md) | project-initialization | Stops before intake if `.agents/SCAFFOLD` exists. Otherwise runs through G1 and G4. It stops for your decisions, and resume-task continues it | You start using these agents on an existing Laravel app, or start a new one |
| 2 | [discover-product](discover-product.md) | product-discovery | The whole workflow | You have an idea for a product, product area or module, or a request too vague to scope |
| 3 | [design-architecture](design-architecture.md) | architecture-design | The whole workflow | A project decision is missing, or you want the structure designed or changed |
| 4 | [plan-feature](plan-feature.md) | feature-development | Steps 1–5, to G2 | You want new or changed behaviour |
| 5 | [implement-feature](implement-feature.md) | feature-development | Steps 6–12: build and tests (G3), docs and deployment notes, review (G4), acceptance (G5) and the merge | A work item has passed G2 |
| 6 | [implement-module](implement-module.md) | module-development | Steps 1–5 and 7, with the skeleton built through feature-development to its merge. Features become their own work items | You want a new module |
| 7 | [fix-bug](fix-bug.md) | bug-fix | Steps 1–10, up to the merge and docs | Something behaves differently from what was intended |
| 8 | [review-changes](review-changes.md) | code-review | Steps 1–5, and 7 when re-reviewing | Committed changes need a review: a branch, a pull request or a commit range |
| 9 | [audit-module](audit-module.md) | security-audit, qa-audit | Each audit, steps 1–7 | You want a security or QA audit of a module, an area, the app or its infrastructure |
| 10 | [audit-uncommitted-changes](audit-uncommitted-changes.md) | code-review | Steps 1–5, on the working tree | You want uncommitted work reviewed without anything in it being changed |
| 11 | [verify-implementation](verify-implementation.md) | independent-verification | The whole workflow | You want "done" and "fixed" claims checked with evidence |
| 12 | [prepare-release](prepare-release.md) | release-management | The whole workflow, through G6 | One or more work items are ready to ship |
| 13 | [resume-task](resume-task.md) | The workflow in the work item's `status.md` | Reconcile agents and evidence, then resume the first unfinished action | A session stopped partway, or you've answered its questions |
| 14 | [refactor-code](refactor-code.md) | refactoring | Steps 1–8, up to the merge | You want the structure changed, or a dependency upgraded, without changing behaviour |
| 15 | [request-change](request-change.md) | change-request | Steps 1–5, then feature-development steps 4–5 to G2, for shipped behaviour or when the design or plan changes | Scope or behaviour you already approved, or that has shipped, needs to change |
| 16 | [repair-data](repair-data.md) | database-change | Steps 1 and 3–7, with the staging run | Data in a shared environment is wrong and needs repairing |
| 17 | [ship-hotfix](ship-hotfix.md) | hotfix | The whole workflow, including the release | A Critical or High bug in production can't wait for the next release |
| 18 | [handle-incident](handle-incident.md) | incident-management | Steps 1–6 and 8–9; the fix runs in its own session | Production is down or degraded, data is corrupted, a deploy failed, or you suspect a breach |
| 19 | [make-small-change](make-small-change.md) | small-change | Steps 1–4, the whole workflow, up to the merge | An eligible non-UI fix, small refactor or documentation change |
| 20 | [change-infrastructure](change-infrastructure.md) | infra-change | Steps 1–8, the whole workflow, each apply with its own approval | CI, an environment, a server, the deploy pipeline or production configuration changes, or a secret needs rotating |
| 21 | [plan-project](plan-project.md) | project-management | Step 1 | Plan product goals, epics, milestones and risks |
| 22 | [refine-backlog](refine-backlog.md) | project-management | Step 2 | Prioritize and refine the product backlog |
| 23 | [plan-sprint](plan-sprint.md) | project-management | Step 3 | Forecast and select one sprint backlog |
| 24 | [coordinate-work](coordinate-work.md) | project-management | Step 4 | Coordinate sprint work or Kanban flow |
| 25 | [review-sprint](review-sprint.md) | project-management | Step 5 | Review an increment and reconcile unfinished work |
| 26 | [run-retrospective](run-retrospective.md) | project-management | Step 6 | Agree improvements and close a reviewed sprint |
| 27 | [project-status](project-status.md) | project-management | Step 7 | Report verified project progress without changing anything |

Keep Starts identical to the `workflow` field, including comma-separated routes. Resume resolves its workflow from the selected record. For a contiguous phase, start `steps` with the numbered range and use “through gates” for an explicit list of gates in those steps.

## How the prompts connect

```text
discover-product (if the product isn't clear yet)
  → initialize-project → resume-task, until the setup is approved
  → design-architecture (for decisions still open)

optional after setup:
  plan-project → refine-backlog → plan-sprint → coordinate-work
  review-sprint → run-retrospective → refine-backlog
  Kanban skips the sprint steps. project-status is read-only.

then, for each piece of work:
  plan-feature → implement-feature → prepare-release
  implement-module → prepare-release (the skeleton) → plan-feature, once for each feature
  make-small-change → prepare-release, with the next release
  change-infrastructure (applies its own change; prepare-release only if app code must ship with it)
  fix-bug → prepare-release
  refactor-code → prepare-release
  request-change → implement-feature → prepare-release
  repair-data → prepare-release
  audit-module → fix-bug, for each finding you prioritise

when production is hurting:
  handle-incident → ship-hotfix, fix-bug or repair-data → resume-task on the incident

in a separate session, at any point:  review-changes, audit-uncommitted-changes, verify-implementation
to pick up any stopped session:        resume-task
```

Every prompt ends by naming the prompt to run next.

Discovery, planning, implementation and resumption share [Documentation impact](../skills/manage-documentation/SKILL.md#track-documentation-impact). Inspect the durable destinations and pending tasks at each stop. Independent reviewers check for missing changes before approval.

For UI changes [plan-feature](plan-feature.md) includes [visual approval](../skills/design-ui/SKILL.md#visual-approval) before G2 when Figma applies. Use [implement-feature](implement-feature.md) only after planning. Visible fixes follow the same approval within [fix-bug](fix-bug.md).

For both Figma modes, a separate UI/UX Designer performs [read-only UX review](../roles/ui-ux-designer.md#independent-ux-review) before the user decides. When delegation is unavailable, use the assignment there in a fresh session and return the report to the orchestrator.

## Choosing a prompt

| If you want to | Use |
| --- | --- |
| Set up this repository for the agents | [initialize-project](initialize-project.md) |
| Work out what to build | [discover-product](discover-product.md) |
| Decide the stack, tenancy model or module structure | [design-architecture](design-architecture.md) |
| Add or change a feature | [plan-feature](plan-feature.md), then [implement-feature](implement-feature.md) |
| Make an eligible non-UI change or update documentation | [make-small-change](make-small-change.md) |
| Add a new module | [implement-module](implement-module.md) |
| Fix a bug | [fix-bug](fix-bug.md) |
| Fix production now | [ship-hotfix](ship-hotfix.md) |
| Respond to an outage or a suspected breach | [handle-incident](handle-incident.md) |
| Repair wrong data | [repair-data](repair-data.md) |
| Restructure code or upgrade a dependency | [refactor-code](refactor-code.md) |
| Change CI, servers, environments or production configuration, or rotate a secret | [change-infrastructure](change-infrastructure.md) |
| Change something already approved or shipped | [request-change](request-change.md) |
| Ship finished work | [prepare-release](prepare-release.md) |
| Get a branch or pull request reviewed | [review-changes](review-changes.md) |
| Get your uncommitted work reviewed | [audit-uncommitted-changes](audit-uncommitted-changes.md) |
| Check that a work item is really done | [verify-implementation](verify-implementation.md) |
| Audit security or quality | [audit-module](audit-module.md) |
| Plan product goals, epics, milestones and risks | [plan-project](plan-project.md) |
| Prioritize and refine the product backlog | [refine-backlog](refine-backlog.md) |
| Forecast and select one sprint backlog | [plan-sprint](plan-sprint.md) |
| Coordinate sprint work or Kanban flow | [coordinate-work](coordinate-work.md) |
| Review an increment and reconcile unfinished work | [review-sprint](review-sprint.md) |
| Agree improvements and close a reviewed sprint | [run-retrospective](run-retrospective.md) |
| Report verified project progress without changing anything | [project-status](project-status.md) |
| Continue where a session stopped | [resume-task](resume-task.md) |

Every workflow can be started by a prompt. [database-change](../workflows/database-change.md) runs inside the feature, bug and refactoring prompts when they change the schema; repair-data runs it on its own.

## How to run a prompt

1. **Open a new agent session at the repository root.** Use a new session for each prompt, so that reviews and verification come from an agent that didn't write the work.
2. **Copy the text block** from the prompt's Prompt section. Replace every `<placeholder>`, using the Placeholders table under it.
3. **Answer when the agent stops.** Each prompt lists where you'll be asked in "Where you'll be asked". Approve each irreversible or outward-facing action one at a time.
4. **Continue with the prompt it names.** If a session stops before its end, run [resume-task](resume-task.md) with the work item folder and your answers.

Read-only project-status and planning previews use no work item. Each session making changes works in one work item folder, `.agents/runtime/<YYYYMMDD>-<slug>/`, and records its progress in that folder's `status.md`. That record is what lets another session continue the work.

## What every prompt tells the agent

Read-only planning previews and status queries skip role launches and writes. Report questions and gaps in the response. For work items use the following process.

- **Read first.** Read the orchestrator, the workflow, the rules index and the context files before doing anything.
- **Run roles as the workflow says.** Start each role as a separate agent with its role file, if the tool can. If it can't, take on one role at a time and record the current role in `status.md`.
- **Keep reviews independent.** Reviews and verification come from an agent that didn't write the work. A session that can't start one stops, and names the prompt to run in a new session.
- **Don't guess.** Check versions, packages and behaviour in the code and context. Missing or conflicting information becomes a `Q-n`.
- **Ask before acting outward.** Use the complete action table in [request-approval](../skills/request-approval/SKILL.md#actions-that-need-approval). One-off approvals expire when their session ends. Follow the recorded exceptions in that procedure for standing approvals, a G6 Go, and advance rollback approval.
- **Stop at your decisions.** Decide scope at G1, visual approval in Figma modes, release at G6, applicable ADRs and accepted risks. Critical findings come to you at once.
- **Record and report.** Keep `status.md` current. On stopping, report the work item folder, the last gate passed, the questions for you and the prompt to run next.

Prompts that continue existing work check the recorded state against the files and the repository, rather than trusting `status.md`. These are implement-feature, prepare-release, verify-implementation and resume-task.

The procedures behind these instructions are written out as skills in [.agents/skills/](../skills/README.md). For example, manage-work-item covers `status.md`, request-approval covers outward actions, and verify-claim covers checking a recorded state. A tool that supports skills can load them by their descriptions, once they are in the folder it reads skills from.

## How a prompt file is laid out

| Part | What it holds |
| --- | --- |
| Frontmatter | `name` (matches the file name), `description`, `workflow`, `steps` (which steps it covers), `acts_as` (always orchestrator), `next` (the prompt or work that follows) |
| Title and purpose | What the prompt does, and where it stops |
| Use when, Not for, Before you run it | When to use it, what to use instead, and what must exist first |
| Prompt | The text to paste, in a `text` code block |
| Placeholders | What to put in place of each `<placeholder>` |
| Where you'll be asked | Each point where the agent stops for you |
| What you get | The files and results the session produces, and the prompt to run next |
| Related | The workflow, roles, templates, checklists and rules the prompt uses |

## Scaffold defaults

These conventions are part of the scaffold, and hold until a project records otherwise:

| Choice | Where |
| --- | --- |
| A role runs as a separate agent where the tool allows, otherwise one role at a time in the same session | Every prompt |
| A session that can't start an independent reviewer or verifier stops, and names the prompt for a new session | Every prompt that reaches a review or verification |
| A feature takes two sessions, split at G2. Releasing is always its own session, so one release can carry several work items | [plan-feature](plan-feature.md), [implement-feature](implement-feature.md), [fix-bug](fix-bug.md), [prepare-release](prepare-release.md) |
| Tests run only once the test database is confirmed separate from any shared database | Every prompt that runs tests |
| Reviewers run formatters and linters in check mode only. audit-uncommitted-changes leaves the working tree untouched | [review-changes](review-changes.md), [audit-uncommitted-changes](audit-uncommitted-changes.md) |
| Posting comments on a pull request needs your approval | [review-changes](review-changes.md) |
| An audit of type "both" runs as two work items, security first | [audit-module](audit-module.md) |
| implement-module builds and merges only the skeleton. Its features are proposed as separate work items | [implement-module](implement-module.md) |
| handle-incident starts even if `.agents/context/` isn't filled in, and hands the fix to a separate session | [handle-incident](handle-incident.md) |
| ship-hotfix runs the release in the same session, because a hotfix can't wait for a release that carries other work | [ship-hotfix](ship-hotfix.md) |
| Read-only queries against staging or production need your approval, because they read real data | [repair-data](repair-data.md) |
| request-change continues into feature-development to G2 for shipped behaviour, or when the design or plan changes, then hands over to implement-feature | [request-change](request-change.md) |
| A small change is merged on its own and ships with the next release | [make-small-change](make-small-change.md) |
| change-infrastructure runs the whole workflow, applies included: staging first, then production, with one approval for each apply | [change-infrastructure](change-infrastructure.md) |

The release folder for a release that carries several work items is defined in [orchestrator.md](../roles/orchestrator.md) (Work item folder, Releases).

## Session ownership

For an existing work item, follow the [status template](../templates/orchestration/work-item-status.md) before writing. A session that stops before acquiring ownership leaves the record untouched. Resume within the recorded phase. A separate review or verification does not extend the delivery scope.

## Working records

Check [Git protection](../scripts/README.md#git-guardphp) before the first project commit. Use [runtime storage](../runtime/README.md#where-work-items-live) even for discovery before initialization. A `docs/` branch names a branch, not a publication directory. Check [manage-documentation](../skills/manage-documentation/SKILL.md) for discovery and preservation.

## Changing or adding a prompt

1. **Start from a workflow.** A prompt starts or continues a workflow in `.agents/workflows/`. It doesn't define steps of its own. If a request needs a new route, add the workflow first.
2. **Keep the shared parts.** Keep the opening list of files to read, the paragraph on running roles, the independence paragraph where reviews happen, the ground rules, and the closing report.
3. **Say where it stops.** Name the steps it covers in `steps`, and the prompt or work that follows in `next`.
4. **Explain every placeholder** in the Placeholders table, and list every stop in "Where you'll be asked".
5. **Link it both ways.** Add the prompt to the Related section of its workflow, to the prompt table in [the workflows README](../workflows/README.md), and to the tables in this README.
