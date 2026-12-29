---
name: project-planning
description: Delivery modes, product backlog, capacity, sprint decisions, project reporting and traceable outcomes.
applies_to: [orchestrator, product-manager, business-analyst, engineering-planner, technical-writer, code-reviewer, release-manager]
---

# Project planning

Use these rules when managing a plan or handing off work linked to one.

**How to read these rules.** Each numbered rule is mandatory. Apply sprint requirements only to sprint work. On-demand projects can work without a backlog.

**Severity of violations.** Medium for inconsistent planning or missing evidence. High for falsely asserting approval, acceptance or release. Apply higher severity when the underlying risk requires it.

## Project decisions

| Decision | Record in |
| --- | --- |
| Delivery mode | `.agents/context/project-overview.md` |
| Single authoritative planning source | `.agents/context/project-overview.md` |
| Planning owner, permissions, cadence and estimation agreement | `.agents/context/project-overview.md` |

## Rules

- **project-planning.1** Use the approved mode and one authoritative source. Check its freshness and writer before changing it. No shadow backlog, automatic publication or planning data that depends on ignored work folders. Redact restricted material. Get approval for external writes.
- **project-planning.2** Keep one ordered product backlog. Retain stable IDs through changes, deferrals and cancellations. Link items to outcomes, dependencies and the intended delivery workflow. The product manager proposes priorities. The user decides scope and priority changes. Respect existing approvals when refining.
- **project-planning.3** Before selecting work, confirm a testable result, owner, estimate and dependencies. Compare demand with actual availability after commitments and reserve. State units, source and uncertainty. Do not fabricate capacity, velocity, dates or conversions from task sizes. Enforce the agreed work in progress limit, counting blockers.
- **project-planning.4** Give each sprint a goal, dates, owner capacity, selected items and a delivery plan. Keep the original forecast and record authorized changes. A sprint decision never authorizes implementation, acceptance, merge, external actions or release.
- **project-planning.5** Link started items to their work item IDs. Keep actual delivery evidence distinct from forecasts. Verify acceptance, merge and deployment separately. Only report shipped work with the applicable Go, deployment and post-release evidence. A sprint ending cannot pass any delivery gate.
- **project-planning.6** At review reconcile every selection. Preserve evidence, feedback and deviations. Return unfinished work for fresh ordering and estimation before selecting it again. Record improvements with owners, follow-up dates and backlog links. Preserve closed history.
- **project-planning.7** Report an as-of date, evidence, goal progress, blockers, dependencies, risks, next actions and unknowns. Verify the current source before making claims. Read-only reports change no files, trackers, branches or work items.

## How to check

Run the [project planning checks](../checklists/project-planning.md) for the requested phase. Use [project-plan.php](../scripts/README.md#project-planphp) for repository plans. Inspect external records and actual evidence separately.

## Related

- [Workflow](../workflows/project-management.md), [project plan](../templates/product/project-plan.md), [sprint backlog](../templates/engineering/sprint-backlog.md)
- [Git](git.md), [documentation](documentation.md)
