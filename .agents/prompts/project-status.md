---
name: project-status
description: Report verified project progress without changing anything.
workflow: project-management
steps: 7
acts_as: orchestrator
next: the next decision or check
---

# Report verified project progress without changing anything

**Use when** you want step 7 of project management. **Not for** authorizing a release or starting implementation. **Before you run it**, complete project initialization.

## Prompt

```text
Read AGENTS.md first. Check setup and act as .agents/roles/orchestrator.md.
Read .agents/context/project-overview.md, .agents/rules/project-planning.md and .agents/workflows/project-management.md.
Follow Throughout and only step 7 of that workflow.
Input: <request and evidence>
Use .agents/skills/report-progress/SKILL.md. Distinguish tracker statements from independent evidence. If access is missing, give a partial report with the unresolved checks.
Use verified facts. Never infer approval from a plan. Report only. Never create a work item, switch branches, update a tracker, save files or post messages.
Finish with the source revision, outcome, checks, unresolved gaps and next action.
For GitLab planning use .agents/skills/manage-gitlab/SKILL.md in read-only mode. Report visible scope, unknowns and separate acceptance, merge and release evidence.
```

## Placeholders

| Placeholder | What to supply |
| --- | --- |
| `<request and evidence>` | Time period, milestones or items of interest |

## Where you'll be asked

Report missing evidence without modifying records. Ask for clarification only if the requested scope is unclear.

## What you get

A dated report of goal progress, accepted and released work, blockers, capacity, unknowns and the next decision.

## Related

- [Workflow](../workflows/project-management.md), [orchestrator](../roles/orchestrator.md), [plan](../templates/product/project-plan.md), [rules](../rules/project-planning.md), [checklist](../checklists/project-planning.md)
