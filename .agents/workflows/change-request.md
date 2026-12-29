---
name: change-request
description: Handles a change to scope or behaviour the user already approved - in a work item in progress or already shipped - by analysing its impact, getting the user's decision, updating or writing the brief and specification, and re-entering feature development at the earliest affected step.
track: Feature
roles: [orchestrator, product-manager, business-analyst, software-architect, engineering-planner]
---

# Change request

Changes something the user already approved, without losing track of what was agreed and what it costs to change it. The change is analysed first, the user decides, and the work re-enters [feature-development](feature-development.md) where the change starts to matter.

**Use for.**

- A change to the scope or requirements of a work item after G1.
- A change to behaviour that has already shipped.

**Not for.**

- Behaviour that differs from what was intended: [bug-fix](bug-fix.md), with the fix-bug prompt.
- A new capability: [feature-development](feature-development.md), with the plan-feature prompt.
- A change to shipped behaviour small enough for [small-change](small-change.md), such as a label or a message: use the make-small-change prompt.

## Route

```text
intake → impact (product and technical) → the user decides → brief and specification updated, or written as a delta → G1 again → re-enter feature-development at the earliest affected step
```

## Throughout

- The orchestrator runs this workflow. It records every handoff, question, decision and gate in `status.md`, and checks each output against the role's "Done when" list and the template's "Checks before handoff".
- Each role reads its core rule files always, and its area rule files only when the change touches their area ([rules README](../rules/README.md#which-rules-each-role-follows)).
- A closed work item is never rewritten ([runtime README](../runtime/README.md)). A change to shipped behaviour gets its own work item, which links back.
- Missing or conflicting information becomes a `Q-n`. Nobody fills the gap with a guess.
- History is never rewritten to undo work (`git.7`). Work that is no longer wanted is removed with new commits.

## Steps

### 1. Intake (orchestrator)

- Restate the requested change.
- If it concerns a work item in progress, record it in that item's `status.md`, and pause the steps it affects.
- If it concerns shipped behaviour, create a new work item, on its own `feat/<work-item-id>` branch, that links the work item that shipped it. If the old work item can't be found, record what the code and docs say the behaviour is now, as the baseline.

### 2. Impact (product-manager; software-architect or engineering-planner)

- product-manager states the effect on goals, scope items, success metrics, plans and users.
- For the technical impact, fill in `change-impact-analysis.md` from `.agents/templates/engineering/change-impact-analysis.md`:
  - the affected ACs, design, tasks, completed work and tests;
  - for shipped behaviour: the tenants, users and API consumers affected, data that must change, and compatibility (`api.11`, `events.12`).

### 3. The user decides

Include affected backlog links, sprint goal, dependencies, revised capacity and displaced work when applicable. Preserve the previous forecast. Send approved changes and deferrals to the plan owner.

The orchestrator presents the impact, and the user approves, rejects or defers the change. Record the decision, with the reason, in `status.md` under Decisions.

### 4. Update the brief and specification (product-manager, business-analyst)

**A work item in progress:**

- Update its `brief.md` and `requirements.md`.
- A changed AC keeps its ID, with its new wording. A dropped AC keeps its ID and says "Removed:" with the reason. A new AC gets the next number.

**Shipped behaviour, in the new work item:**

- Write `brief.md` and `requirements.md` from their templates, as a delta: only what changes, with a link to the shipped work item for the rest.
- Every AC here gets a new ID in this work item. An AC that replaces a shipped one says so: "AC-2 (supersedes `20261102-invoice-export/AC-4`): ...". A shipped AC that no longer holds is listed as "Withdrawn: `<old work item>/AC-n`", with the reason.

Refresh affected scope diagrams and exclusions. The orchestrator repeats [diagram-review](../checklists/diagram-review.md) before G1 and reopens affected design checks on re-entry.

**Gate G1 Scope, again. The user approves** the updated or new `brief.md` and `requirements.md`.

### 5. Re-enter feature development (orchestrator)

Continue [feature-development](feature-development.md) from the earliest step the change affects:

| The change | Re-enter at |
| --- | --- |
| Concerns shipped behaviour | Step 4, Design, always. software-architect writes a short `architecture.md` that covers only what changes, and engineering-planner writes `tasks.md` for it. G2 and every later gate are passed in the new work item |
| Affects the architecture, UI design or plan of a work item in progress | Step 4, Design. G2 and every later gate are passed again |
| Only changes code inside the existing tasks of a work item in progress | Step 7, Build. G3 and every later gate are passed again |

engineering-planner marks tasks the change makes unnecessary as "Removed", and adds tasks for undoing work that is no longer wanted.

## Done when

- The user's decision is recorded.
- If the user approved: the brief and specification are updated, or written as a delta, and approved at G1, and the work has re-entered feature development.
- If the user rejected or deferred it: the work item continues as before, and a deferred change is listed in `status.md`.

## Related

- Workflow: [feature-development](feature-development.md)
- Template: `.agents/templates/engineering/change-impact-analysis.md`
- Rules: `api.11`, `events.12`, `git.7`
- Prompt: `.agents/prompts/request-change.md`
