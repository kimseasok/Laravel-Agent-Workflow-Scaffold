---
name: manage-backlog
description: Capture, deduplicate, order and refine product backlog items. Use for discovery follow-ups, feedback, defects and deferred work.
---

# Manage backlog

**Use when** working on refinement and delivery feedback.

**Not for** overriding the approved delivery mode or starting delivery without authorization.

## Source of truth

Follow [planning rules](../../rules/project-planning.md), [project management](../../workflows/project-management.md), the [project plan](../../templates/product/project-plan.md) and [planning checks](../../checklists/project-planning.md).

## Procedure

Start from the approved source, its ordering and the decision history. Compare the desired outcome with existing items, including cancelled or deferred ones. Preserve original requests, tracker keys and restricted evidence boundaries.

1. Link each distinct need to a goal and epic. Give it a stable product backlog ID, route and source. Separate an incident from the later work it generates. Route production incidents immediately.
2. Explain the value, urgency, risk reduction, dependencies and cost of delay. Propose a single order. Show competing priorities and who would wait. Get the user’s choice before reordering.
3. Split broad capabilities into independently testable results. Preserve parent and successor IDs. Define acceptance with the analyst. Resolve dependencies, ownership and material questions. Keep uncertain work as candidates. A ready item is eligible for planning only.
4. At authorized intake link the work item in both directions. Use scoped references such as `20261202-list-invoices/AC-1`. Return deferred scope and follow-ups with reasons. Keep history when superseding or cancelling an item.

For Kanban, propose the first eligible ready item when the work limit permits. Mark work active only after authorized intake. Show why any higher item was skipped. Include work blocked on review in the limit.

## Handoff check

Check ordering, duplicates and dependency cycles. Explain the recommended next item, what remains blocked, and which decision or evidence would unblock it.

## Related skills

- [manage-gitlab](../manage-gitlab/SKILL.md) for selected GitLab projects.
- [manage-project](../manage-project/SKILL.md)
- [estimate-work](../estimate-work/SKILL.md)
- [manage-sprint](../manage-sprint/SKILL.md)
- [report-progress](../report-progress/SKILL.md)
