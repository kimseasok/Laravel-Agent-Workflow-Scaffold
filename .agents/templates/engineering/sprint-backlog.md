---
name: sprint-backlog
description: Sprint goal, forecast, selected items, plan, changes, review and retrospective inside the project plan.
filled_by: [engineering-planner, product-manager]
output: One entry in the project plan sprints list or its external equivalent
---

# Sprint backlog

**When to use.** Planning, updating and closing a sprint in sprint or hybrid mode.

**Save as.** One entry in [the shared plan](../product/project-plan.md#template). The engineering planner prepares the forecast. The product manager integrates it after the user confirms scope. Avoid a second task list. The delivery work items own task detail.

## Template

Use the planned entry in the project plan example. Set the goal, inclusive dates, approval reference and capacity basis. For each contributor, subtract reserve from available units after other commitments. Include review and test time. Each selection names an item, its approach and allocations by owner. Order dependencies first. No owner can exceed net capacity. Use an unapproved draft outside the official selection while decisions are pending.

- `planned` holds the approved forecast. Use `active` when execution starts on or after the start date. One team can have one active sprint. Dates cannot overlap. A dependency must be done before starting dependent work.
- Keep the original selection. For later additions include `"added": {"date":"2026-12-03","reason":"Pilot scope expanded","decision":"PD-13"}` on the new selection. To remove a selection set `result` to `removed` with `reason` and `decision`. Retain any spent units in the capacity basis and reduce remaining availability before reallocating. Recheck the goal, work limits and capacity. Never silently change estimates to fit.
- For revisions to the goal, dates, basis, capacity, approach, acceptance criteria, dependencies, route, estimates or allocations, append an entry to `changes`. For example, `{"date":"2026-12-03","reason":"Support used two more hours","decision":"PD-14","prior":"Plan revision 23"}`. Preserve the original approval and prior forecast in the named revision. Keep the unit stable. Do not overwrite earlier changes. After returning or removing an item, refine its backlog details for future work. Keep the sprint’s original plan and allocations intact.
- At `reviewed`, each remaining row needs `result`. Use `done` with `evidence` for accepted work or `returned` with `reason` and the next decision for unfinished work. Return it to the ordered backlog as `candidate`, `ready` or `blocked` and preserve work links. Record the reason and outstanding decision in `reason`. A blocked item remains visible and counts toward work limits. A partial result earns no completed item. Later selection requires a new forecast. Add `review` with outcome, observed evidence and stakeholder feedback.
- At `closed` add `retro` with one or more improvements. Each gives an action, owner, due date and its own distinct follow-up backlog ID. If the team identifies no change, record its explicit rationale in `noActionReason` with an empty `retro`. Review the previous follow-up actions next time. Keep closed sprint snapshots immutable. Correct errors with a separate dated record.

The following fields illustrate a review and retrospective. Add them to the entry alongside the original plan. The example assumes the improvement is already in the product backlog.

```json
{
  "review": {
    "outcome": "Clerks located the right invoice in the pilot.",
    "evidence": "Demo record DR-12",
    "feedback": "Show the invoice date in search results."
  },
  "retro": [
    {"action": "Prepare tenant fixtures before the demo", "owner": "QA", "due": "2026-12-11", "followUp": "PBI-003"}
  ]
}
```

## Checks before handoff

Verify every selection against the current backlog and the original forecast. Reconcile open blockers, review decisions and follow-up ownership. A review or retrospective cannot approve a release.

## Related

- [Manage sprints](../../skills/manage-sprint/SKILL.md), [project planning review](../../checklists/project-planning.md)
