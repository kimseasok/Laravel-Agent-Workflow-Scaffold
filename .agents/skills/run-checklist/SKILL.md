---
name: run-checklist
description: Works through a checklist from .agents/checklists/ - choosing the right lists for the change, marking every item Yes, No or N/A with evidence seen first-hand, turning each No into a finding, gap or blocker as that list says, and recording one result line. Use at the gates and in the reviews, audits and readiness checks that name a checklist.
---

# Run a checklist

A checklist covers what a reviewer must look at every time. A result only counts if each item was checked against evidence, not ticked from the author's report.

**Use when.**

- A gate, review, audit or readiness step names a checklist.
- A code review touches an area that has its own checklist.

**Not for.** Replacing the rules. Each rule file's How to check section covers what the checklists don't ([apply-rules](../apply-rules/SKILL.md)).

## Source of truth

If this skill and these files disagree, the files win.

- [The checklists README](../../checklists/README.md): when each checklist runs, what a No becomes in each, and where its result is recorded
- The checklist file itself, especially its When to use and How to use sections

## Choosing the checklists

- **The step you're on names them.** Check the workflow step, or the "When each checklist runs" table in the checklists README.
- **In a code review,** add a checklist for each area the change touches, from the Area checklists table in [code-review.md](../../checklists/code-review.md#area-checklists).
- **For an item that points to another checklist,** such as "tenant-isolation.md passes", run that one too, and record its own result line.

## Steps

1. **Mark every item** Yes, No or N/A. Don't skip any.
2. **Yes needs evidence you saw yourself:** the code, the config, command output, a test run, or a request you sent. Where an item has a `Check:` line, do what it says.
3. **N/A needs a reason,** for example "no uploads in this change". A whole section may be marked N/A with one reason, when nothing in it can apply. For a Small change, use the small-change profile the code-review checklist names.
4. **A No becomes what the checklist's How to use section says:**
   - in review checklists, a finding with the severity of the rule it cites ([record-finding](../record-finding/SKILL.md));
   - in definition-of-ready and definition-of-done, a gap sent back to the role that owns it;
   - in the readiness checklists, a blocker until it is fixed or the user accepts it.
5. **Raise a Critical at once.** Tell the orchestrator straight away rather than at the end. For example, a path that lets one tenant reach another's data is Critical.
6. **Record one result line** where the checklist says:
   `<checklist>: <a> yes, <b> N/A (items and reasons), <c> no (finding IDs)`

## Output

- One result line for each checklist run, in the review, report or `status.md` that the checklist names.
- A finding, gap or blocker for each No.

## Handoff check

Reconcile item numbers with the checklist, including any permitted profile or retired entries. Count each applicable answer once and report nested lists separately. Missing evidence cannot support Yes. Record the gap and route it under the checklist’s instructions.

## Related skills

- [Design diagrams](../design-diagrams/SKILL.md) for selecting and checking applicable visual models.

- [record-finding](../record-finding/SKILL.md): writing up each No.
- [apply-rules](../apply-rules/SKILL.md): the rules behind the items, and those no checklist covers.
- [verify-claim](../verify-claim/SKILL.md): when an item asks you to confirm someone else's claim.
- [design-ui](../design-ui/SKILL.md): the accessibility checklist as a pre-check of a design.
