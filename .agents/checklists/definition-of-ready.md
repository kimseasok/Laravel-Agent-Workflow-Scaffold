---
name: definition-of-ready
description: Whether a work item is ready to build - approved scope, testable requirements, a complete design with its contracts and threat model, recorded decisions, and a plan in which every acceptance criterion has a task.
used_by: [orchestrator, engineering-planner]
used_in: Gate G2 in feature-development; the start of any build
---

# Definition of ready

Work starts only when the builders will not have to guess. The orchestrator runs this list at gate G2, before the first task goes to an owner.

**When to use.** At G2 on the Feature track, and before building on any track that has a plan (Refactor, module skeletons).

**How to use.**

- Mark every item Yes, No or N/A. An N/A needs a reason; for example, there is no UI change.
- Yes means you saw the evidence yourself, in the work item's files. A role's report that it is done is not evidence.
- Every No is a gap. Send it back to the role that owns it, and name the gap.
- Record the result in `status.md` with the gate: `definition-of-ready: <a> yes, <b> N/A (items and reasons), <c> no (gaps and owners)`.

## Checklist

### Scope

- [ ] **1.** `brief.md` and `requirements.md` were approved by the user at G1, and `status.md` records it.
- [ ] **2.** Every Must and Should scope item has at least one story, and every story has acceptance criteria with observable results.
- [ ] **3.** The permissions matrix covers every role and guests (`authorization.13`).
- [ ] **4.** Every data field has a class (`security.1`), and every entity is marked tenant-owned or central (`tenancy.1`).
- [ ] **5.** Every non-functional requirement has a measure. Performance budgets are recorded, or raised as a `Q-n` (`performance.1`).
- [ ] **6.** No open `Q-n` would change what gets built.

### Design

- [ ] **7.** `architecture.md` is complete, and every AC maps to a component or interface.
- [ ] **8.** Every significant choice has an ADR, and every ADR that needs the user is decided (`architecture.11`, `architecture.12`).
- [ ] **9.** A new or changed API has an API contract (`api.13`). Every event another module consumes has an event contract (`events.11`).
- [ ] **10.** A threat model exists and security-reviewer has reviewed it, where `security.23` applies.
- [ ] **11.** If the UI changes, `design.md` covers every screen, every state (`frontend.4`), all copy and accessibility notes. Verify [UI mode and approval](../skills/design-ui/SKILL.md#visual-approval) with `--plan`. In Figma modes require the reviewed revision, independent UX evidence and the user’s explicit approval (`frontend.18`).
- [ ] **12.** A change to shipped behaviour, data or contracts has a change impact analysis.
- [ ] **13.** Database changes have a compatibility plan: compatible with running code, or expand and contract across releases (`database.4`).
- [ ] **14.** Every project decision the work depends on is recorded in `.agents/context/`, not left as an assumption.

### Plan

- [ ] **15.** Every AC appears in the coverage table of `tasks.md` with at least one task.
- [ ] **16.** Every task has exactly one owner, a size of L or smaller, and done criteria.
- [ ] **17.** Task dependencies have no cycles, and risky tasks come first.
- [ ] **18.** Deploy-affecting items are listed.
- [ ] **19.** The branch name follows `git.1`.
- [ ] **20.** Applicable scope and design views passed [diagram-review](diagram-review.md), or their exclusions have specific reasons. Planned checks cover modeled behavior (`visual-modeling.6`).

- [ ] **21.** The team checked relevant project sources, identified the owner and destination for each planned documentation change and resolved blocking conflicts (`documentation.15`). For features verify the [impact table](../skills/manage-documentation/SKILL.md#track-documentation-impact), `--plan` result and task for each pending destination.

## Related

- Workflow: `.agents/workflows/feature-development.md` (gate G2)
- Templates: `.agents/templates/architecture/technical-design.md`, `.agents/templates/engineering/implementation-plan.md`
- Checklist: [definition-of-done.md](definition-of-done.md)
