---
name: refine-backlog
description: Prioritize and refine the product backlog.
workflow: project-management
steps: 2
acts_as: orchestrator
next: plan-sprint or coordinate-work
---

# Prioritize and refine the product backlog

**Use when** you want step 2 of project management. **Not for** authorizing a release or starting implementation. **Before you run it**, complete project initialization.

## Prompt

```text
Read AGENTS.md first. Check setup and act as .agents/roles/orchestrator.md.
Read .agents/context/project-overview.md, .agents/rules/project-planning.md and .agents/workflows/project-management.md.
Follow Throughout and only step 2 of that workflow.
Input: <request and evidence>
Scope: <proposal only or requested update>
For proposals only, answer in this session. Create no work item, branch or file. Do not write to a tracker or start role handoffs.
For updates only, follow the selected work item policy and role handoffs. Start each assigned role separately with its role file and work item. If unavailable perform one role at a time. Independent checks require someone who did not write the work. Stop for an independent session if needed.
Ask before priorities, selection or scope change. Obtain separate approval for each external or irreversible action. Keep status.md current for changes and respect session ownership.
Use verified facts. Never infer approval from a plan. Show the proposed order, dependencies and ready items. Do not select a sprint or start delivery.
Finish with the source revision, outcome, checks, unresolved gaps and next action.
For GitLab planning use .agents/skills/manage-gitlab/SKILL.md to check duplicates, board order and task-to-criterion coverage.
```

## Placeholders

| Placeholder | What to supply |
| --- | --- |
| `<request and evidence>` | Source items, new evidence and scope of refinement |
| `<proposal only or requested update>` | Specify preview or the exact authorized change. |

## Where you'll be asked

Stop for missing decisions, priority or scope approval, ownership conflicts, independent review and each outward action. Resume interrupted changes with [resume-task](resume-task.md).

## What you get

Show the proposed order, dependencies and ready items. Do not select a sprint or start delivery. Next, consider plan-sprint or coordinate-work.

## Related

- [Workflow](../workflows/project-management.md), [orchestrator](../roles/orchestrator.md), [plan](../templates/product/project-plan.md), [rules](../rules/project-planning.md), [checklist](../checklists/project-planning.md)
