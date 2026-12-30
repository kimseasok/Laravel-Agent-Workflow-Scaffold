---
name: implementation-plan
description: The ordered plan for building a work item - small tasks with one owner each, their dependencies and sizes, full acceptance-criteria coverage, deploy-affecting items and risks. Filled in as the work item's tasks.md.
filled_by: [engineering-planner]
output: tasks.md
---

# Implementation plan

Breaks the technical design into small tasks, each with one owner, so the build can be done in parallel where possible and checked task by task. The orchestrator checks it at gate G2.

**When to use.** Every Feature and Refactor work item. On the Bug track, the fix is one task in the bug's work item, and a plan is optional.

**Save as.** `tasks.md` in the work item folder. The orchestrator, the gates and the other roles look for that file name.

**How to fill it in.**

- Copy the block below into the file named in **Save as**, and replace every `<placeholder>`.
- Keep every heading. If a section does not apply, write "None" and say why.
- Don't guess. "Touches" lists files and areas you found in the code, not ones you expect to exist.
- For UI tasks give the screen, state and, in Figma modes, approved revision, frame IDs, viewport widths and expected visual checks.
- Write each task with [implementation-task.md](implementation-task.md).
- Sizes: S is a few lines in one area. M is several related files in one layer. L is a vertical slice across layers. Split anything larger.
- Put risky tasks first, so problems show up early.
- Use the IDs and severity scale in `.agents/roles/orchestrator.md`, and cite rules by ID, for example `database.4`.

## Template

````markdown
# Implementation plan: <title>

- Work item: <YYYYMMDD-slug>
- Inputs: requirements.md, architecture.md, design.md (if the UI changes)
- Branch: <type>/<work-item-id> (`git.1`)
- Status: Draft | Accepted at G2 on <date>

## Summary
| ID | Task | Owner | Size | Depends on | Parallel with | ACs | Status |
| --- | --- | --- | --- | --- | --- | --- | --- |
| T-<n> | <task> | <role> | S / M / L | <T-n, or none> | <T-n> | <AC-n> | To do / In progress / Done / Blocked |

## Order
<Order risky tasks first where dependencies allow. Name parallel groups, each owner’s files and the order of commits or checks that share mutable resources.>

## Tasks
<One block per task, from implementation-task.md.>

## AC coverage
| AC | Tasks |
| --- | --- |
| AC-<n> | T-<n> |

## Diagram coverage
<Map applicable view sections and important paths to AC or decision, task owner, task ID and expected test or manual check. If none apply, cite the exclusion.>

## Documentation tasks

- <impact topic and destination → task ID, owner and completion check for each pending change. For a finished update, cite the durable source>

## Deploy-affecting items
| Item | Task | Notes for devops-engineer and release-manager |
| --- | --- | --- |
| <migration, env var, new queue, scheduled task, provider setup, feature flag> | T-<n> | <notes> |

## Risks
| Risk | Task | Mitigation |
| --- | --- | --- |

## Open questions
- Q-<n>: <question>
````

## Checks before handoff

- Every AC appears in the coverage table with at least one task.
- Every task has exactly one owner, a size of L or smaller, and done criteria.
- The dependencies contain no cycles, and risky tasks come first.
- Deploy-affecting items are listed.

## Related

- [Diagram review](../../checklists/diagram-review.md) and [design diagrams](../../skills/design-diagrams/SKILL.md).

- Role: `.agents/roles/engineering-planner.md`
- Templates: [implementation-task.md](implementation-task.md), `.agents/templates/architecture/technical-design.md`
- Rules: `git.1`, `architecture.14`
