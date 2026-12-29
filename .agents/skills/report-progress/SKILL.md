---
name: report-progress
description: Answer project status questions with dated evidence, blockers, dependencies, risk owners and next decisions. Use read-only across delivery modes.
---

# Report progress

**Use when** working on status and sprint review.

**Not for** overriding the approved delivery mode or starting delivery without authorization.

## Source of truth

Follow [planning rules](../../rules/project-planning.md), [project management](../../workflows/project-management.md), the [project plan](../../templates/product/project-plan.md) and [planning checks](../../checklists/project-planning.md).

## Procedure

Use the selected source and its revision. For a repository plan run `php .agents/scripts/project-plan.php --report`. Read the result together with current, authorized work and release evidence. For an external source inspect the mapped native fields. For a GitLab backlog use the [read-only team report](../../scripts/README.md#gitlabphp) or connector. Reconcile its visible scope against the agreed filters and current evidence. If sources disagree show both states and the missing reconciliation.

- Lead with the goal, latest verified change and next decision. Distinguish targets from deadlines and actual results. State the as-of date and how fresh the data is.
- Show what can start next, what is blocked and why, each owner’s available capacity, dependency risks, missed milestones and who acts next. Give counts with a named population. Separate accepted, merged and released totals. They overlap.
- Verify delivery references against the work item, reviewer, tests and release outcome. Treat inaccessible evidence as unverified. Avoid false percentages, inferred velocity and predictions without a basis.
- For on-demand work without a tracker, summarize only accessible items. A missing local folder proves nothing about completion. Do not publish, reorder, update or create files for a status question.

## Handoff check

Cite the snapshot and evidence behind each claim. Distinguish unknown from zero. Name stale or inaccessible records and the smallest next check.

## Related skills

- [manage-gitlab](../manage-gitlab/SKILL.md) for selected GitLab projects.
- [manage-project](../manage-project/SKILL.md)
- [manage-backlog](../manage-backlog/SKILL.md)
- [estimate-work](../estimate-work/SKILL.md)
- [manage-sprint](../manage-sprint/SKILL.md)
