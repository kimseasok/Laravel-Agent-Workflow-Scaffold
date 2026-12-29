---
name: project-planning
description: Check the planning source, ordering, capacity, evidence, sprint review and reporting.
used_by: [orchestrator, engineering-planner, code-reviewer]
used_in: Planning updates, selection, review, retrospective and status reports
---

# Project planning review

**When to use.** At a planning handoff, after a scope change or before reporting progress. Use only the checks due for this mode and phase.

**How to use.**

- Mark each item Yes, No or N/A with the reason.
- Verify a Yes against the actual source and evidence yourself.
- Return each No to the owner as a gap or finding. Do not assert the affected outcome.
- Record `project-planning: <a> yes, <b> N/A (items and reasons), <c> no (gaps or findings)` in the work item or in the response for a read-only request.

## Checklist

- [ ] **1.** Confirm the mode, planning owner, current revision, access and authorized destination. A fresh reader can locate the agreed source without local runtime records (`project-planning.1`).
- [ ] **2.** Check the ordered backlog for duplicate ideas and IDs. For GitLab confirm visible scope, board order, shared writer and actual sprint membership including any rollover. Trace a goal through an epic to the proposed item and verify the priority decision (`project-planning.2`).
- [ ] **3.** Check readiness, dependency order and work limits. Recalculate each owner’s forecast with reserve, blocked work and shared reviewers included (`project-planning.3`).
- [ ] **4.** Confirm goal, dates, agreed selection, plan and scope changes. Selection grants no delivery permissions (`project-planning.4`).
- [ ] **5.** Trace current work through acceptance criteria, tasks and tests where applicable. Verify actual acceptance, merge and production references individually (`project-planning.5`).
- [ ] **6.** Compare each sprint result with evidence. Reconcile returned or removed work, review feedback and improvement owners. Check closed snapshots against the preceding version (`project-planning.6`).
- [ ] **7.** Confirm progress, risk owners, next actions and data gaps. A status query left files and external state unchanged (`project-planning.7`).

## Related

- [Project management](../workflows/project-management.md), [planning rules](../rules/project-planning.md)
