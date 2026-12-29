---
name: project-plan
description: One ordered product backlog with goals, roadmap, risks, dependencies and delivery evidence.
filled_by: [product-manager]
output: Approved repository JSON plan or equivalent fields in the selected tracker
---

# Project plan and product backlog

**When to use.** The user chooses a shared plan. Skip it for untracked on-demand work.

**Save as.** Use the single source in [project overview](../../context/project-overview.md). Keep repository plans in tracked documentation, for example `docs/project/plan.json`. For external trackers map the fields to native records and retain the native IDs. Do not create another editable backlog.

**How to fill it in.** Start with the confirmed mode and date. Replace the illustrative data below with verified facts. Start collections empty when necessary. Create sprints only in sprint or hybrid mode. The product manager owns changes to the shared record. Other roles return proposed updates and evidence.

## Template

This example shows a planned sprint. The next item depends on the first, so it stays in the product backlog. Names, dates, estimates and evidence references are illustrative.

```json
{
  "mode": "sprint",
  "asOf": "2026-12-01",
  "unit": "hours",
  "goals": [
    {"id": "GOAL-001", "outcome": "Reduce invoice support requests", "measure": "Monthly requests per 100 tenants"}
  ],
  "epics": [
    {"id": "EPIC-001", "goal": "GOAL-001", "title": "Self-service invoices"}
  ],
  "milestones": [
    {"id": "M-001", "epic": "EPIC-001", "owner": "Product", "target": "2026-12-18", "outcome": "Pilot tenants can download invoices"}
  ],
  "items": [
    {
      "id": "PBI-001", "epic": "EPIC-001", "title": "List invoices",
      "route": "feature-development", "state": "ready", "owner": "Backend",
      "acceptance": "A billing clerk sees only their tenant’s invoices.",
      "estimate": 6, "dependsOn": [], "work": []
    },
    {
      "id": "PBI-002", "epic": "EPIC-001", "title": "Download an invoice",
      "route": "feature-development", "state": "candidate",
      "dependsOn": ["PBI-001"], "work": []
    }
  ],
  "risks": [
    {"id": "RISK-001", "target": "PBI-002", "owner": "Product", "impact": "Pilot delay", "action": "Confirm export format", "due": "2026-12-03"}
  ],
  "sprints": [
    {
      "id": "SPRINT-001", "goal": "Let clerks find an invoice",
      "start": "2026-12-02", "end": "2026-12-08", "state": "planned",
      "approval": "Planning decision PD-12", "basis": "Team calendar, training excluded. Allow for review delays.",
      "capacity": [{"owner": "Backend", "available": 8, "reserve": 2}, {"owner": "QA", "available": 4, "reserve": 1}],
      "selection": [
        {"item": "PBI-001", "plan": "Build the list and verify tenant isolation", "allocation": {"Backend": 6, "QA": 2}}
      ]
    }
  ]
}
```

## Field guide

- `mode` matches the recorded mode. Use ISO dates (`YYYY-MM-DD`) and one positive whole-unit scale per plan. `asOf` is the latest verified snapshot date. For `kanban` and `hybrid` add `wipLimit` as a positive integer. Count active and blocked work once across all lanes. Keep `sprints` empty outside sprint and hybrid modes unless preserving closed history. Finish open sprints before switching to continuous flow.
- Order goals, epics and milestones as a roadmap. Array order in `items` sets priority. Use project-wide IDs with a prefix and digits. Never recycle them. Preserve the decision, rationale and date of priority changes in the tracked revision or tracker history. Add `source` for discovery inputs or feedback. Use role labels and omit personal data.
- When you have measured a goal, add an `observation`, for example `{"date":"2026-12-18","result":"4 requests per 100 tenants, down from 6","evidence":"Support report SR-18"}`. Use `achieved` on a milestone for evidence of its actual outcome. Omit both fields until the team has evidence. Preserve milestone evidence and keep the latest measurement with its date. Completing tasks alone cannot establish a business outcome.
- Each product backlog item needs an ID, epic, title, delivery workflow name without extension, state, dependency IDs and work item IDs. Keep `work` empty until intake. A candidate can lack details. For ready, active, blocked or done work include an owner and testable `acceptance`. Give selected work a positive `estimate` for the primary owner. Record other contributors in the sprint allocation. Do not equate a backlog estimate with `tasks.md` sizes.
- `ready` means eligible for planning. Start delivery only with authorization and the applicable workflow. For `active`, `blocked` and `done` give `work` IDs such as `20261202-list-invoices` and a durable `trace` to the delivery record with applicable story, acceptance, task and test IDs. For `blocked` add `blocker` and `next`. A cancelled item needs a `reason`. In sprint mode every active item must belong to the active sprint. Keep incomplete dependencies in `dependsOn` until resolved or explicitly revised.
- `done` means the agreed result was independently accepted for this track. Add `accepted` with the actual acceptance check. Record `merge` separately when merged. Record the G6 decision in `go` after merge. Add `release` only after deployment and post-release checks succeed. A Go alone leaves the release pending. Record a hold, No-go or rollback in `releaseNote` and cite the evidence. Keep that history as outcomes change. Never put a negative decision in `go` or a failed deployment in `release`. Totals count historical milestones, even if a later rollback changes what is live. These fields hold stable evidence references. Never infer workflow closure from a backlog state.
- Each risk needs an owner, impact, mitigation action, due date and `target`. Use an epic or milestone ID before refinement, or a backlog ID for item-specific risks. Keep resolved risks with `resolved` pointing to the evidence. Use `[]` for any empty collection. Report unknowns and open questions alongside the plan.

## Checks before handoff

Validate the source, compare the prior revision, review the [readable report](../../scripts/README.md#project-planphp) and verify actual evidence. Run [project planning review](../../checklists/project-planning.md).

## Related

- [Sprint backlog](../engineering/sprint-backlog.md), [planning workflow](../../workflows/project-management.md), [planning rules](../../rules/project-planning.md)
