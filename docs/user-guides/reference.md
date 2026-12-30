[Tutorial home](README.md)  /  Reference  /  [Troubleshooting](troubleshooting.md)

# Find a prompt or a project record

Open a link below, copy the complete **Prompt** block and replace its inputs. Paste it in the agent chat for your **installed project**. If you need an example, see [how to talk to your agent](01-getting-started.md#talk-to-your-agent).

## Choose the next action

| I want to… | Use this prompt |
| --- | --- |
| Explore an idea or narrow a long list | [discover-product](../../.agents/prompts/discover-product.md) |
| Set up an application or adopt an existing one | [initialize-project](../../.agents/prompts/initialize-project.md) |
| Continue after a pause or answer open questions | [resume-task](../../.agents/prompts/resume-task.md) |
| Decide a technical boundary or build a module skeleton | [design-architecture](../../.agents/prompts/design-architecture.md) · [implement-module](../../.agents/prompts/implement-module.md) |
| Set product goals or order the backlog | [plan-project](../../.agents/prompts/plan-project.md) · [refine-backlog](../../.agents/prompts/refine-backlog.md) |
| Forecast a sprint or coordinate active work | [plan-sprint](../../.agents/prompts/plan-sprint.md) · [coordinate-work](../../.agents/prompts/coordinate-work.md) |
| Inspect a sprint result or agree process improvements | [review-sprint](../../.agents/prompts/review-sprint.md) · [run-retrospective](../../.agents/prompts/run-retrospective.md) |
| See progress without making changes | [project-status](../../.agents/prompts/project-status.md) |
| Plan a feature through design or build an approved plan | [plan-feature](../../.agents/prompts/plan-feature.md) · [implement-feature](../../.agents/prompts/implement-feature.md) |
| Review a branch or inspect uncommitted edits | [review-changes](../../.agents/prompts/review-changes.md) · [audit-uncommitted-changes](../../.agents/prompts/audit-uncommitted-changes.md) |
| Check a completion claim or audit a wider area | [verify-implementation](../../.agents/prompts/verify-implementation.md) · [audit-module](../../.agents/prompts/audit-module.md) |
| Fix unintended behavior or revise agreed behavior | [fix-bug](../../.agents/prompts/fix-bug.md) · [request-change](../../.agents/prompts/request-change.md) |
| Make a small eligible edit or restructure without changing behavior | [make-small-change](../../.agents/prompts/make-small-change.md) · [refactor-code](../../.agents/prompts/refactor-code.md) |
| Change infrastructure or prepare a release | [change-infrastructure](../../.agents/prompts/change-infrastructure.md) · [prepare-release](../../.agents/prompts/prepare-release.md) |
| Respond to a production incident | Start with [handle-incident](../../.agents/prompts/handle-incident.md). Follow its handoff for a [hotfix](../../.agents/prompts/ship-hotfix.md), bug fix or [data repair](../../.agents/prompts/repair-data.md). |

Before setup, use discovery or initialization for new work. [AGENTS.md](../../AGENTS.md#start-here) lists the limited review, recovery and incident exceptions. For the exact stopping point of each prompt see the [prompt catalog](../../.agents/prompts/README.md).

## Set a goal for one session

For a multi-step request, open the [goal prompt](../../.agents/prompts/README.md#goal-prompt). Keep its instructions. Fill the four fields like this, then paste the full [plan-feature](../../.agents/prompts/plan-feature.md) prompt into the final slot using the [visibility request](07-planning-a-feature.md#give-the-agent-one-outcome).

```text
Goal: Give merchants control over publication so shoppers never see unfinished cards.
Success: Every criterion maps to a task with an owner. Cover both public
paths, denied changes, store boundaries and keeping details after hiding.
Constraints: Preserve the approved catalog decisions. Leave scheduling out.
Scope: Wait for my approval at G1. Finish planning at G2. Write no app code.
```

At handoff, ask for the work ID, evidence for each condition and any unresolved questions. Bring the same goal and any new decisions to [resume-task](13-resume-and-recovery.md) if interrupted.

## Where files live

These paths are relative to your project. See [recovery](13-resume-and-recovery.md) before changing folders or machines.

| Looking for | Open |
| --- | --- |
| Supported commands and instructions | `AGENTS.md` and `.agents/context/technology-stack.md` |
| Project decisions and document locations | `.agents/context/`, especially the [documentation index](../../.agents/context/documentation-index.md) and [repository map](../../.agents/context/repository-map.md) |
| Approved material the next teammate needs | The locations in the documentation index, often under `docs/` |
| Product and sprint backlogs | **Delivery planning** in `.agents/context/project-overview.md` identifies the [one source](06-backlog-and-sprints.md). On-demand work can have none. |
| A work item, its current writer and open questions | `status.md` in the selected store. The local default is `.agents/runtime/<date>-<slug>/`. |
| Acceptance criteria and tasks | `requirements.md` defines each `AC-n`. Follow its ID into `tasks.md`, `test-report.md` and `qa-report.md` in that work item. |
| GitLab issue and merge request evidence | [Team guide](11-gitlab-collaboration.md) and the approved project host |

## Who decides at each gate?

A gate is a checkpoint where work pauses until the evidence supports the next step. The orchestrator is the agent coordinating the work.

| Feature gate | Who checks or decides | What to look for |
| --- | --- | --- |
| G1 · Scope | You | Agreed boundaries, requirements and resolved questions |
| G2 · Design | Orchestrator | Reviewed design, [user visual approval in Figma modes](08-figma-before-development.md), diagrams, a task for each criterion and owners for pending documentation |
| G3 · Build | Orchestrator | Completed tasks, passing full suite and a test for each criterion |
| G4 · Review | Orchestrator | Independent reviews of code and documentation impact, resolved findings and passing continuous integration (CI) on the reviewed revision |
| G5 · Acceptance | Orchestrator | Independent quality assurance (QA) evidence for every criterion |
| G6 · Release | You | A recorded Go decision with the specific actions it authorizes |

Other workflows use [different checkpoints](../../.agents/roles/orchestrator.md#gates-on-each-track). You also decide changes to project decisions and acceptance of remaining risks. Check [approval scope](../../.agents/skills/request-approval/SKILL.md) before any outward action. Approval to plan a feature gives no permission to push, merge or deploy.

[Back to the tutorial](README.md) · [Diagnose a problem](troubleshooting.md)
