---
name: diagram-review
description: Checks diagram selection, source validation, cross-view consistency and evidence from the implementation.
used_by: [orchestrator, code-reviewer]
used_in: Scope and design checkpoints, then independent review of changes affecting modeled behavior
---

# Diagram review

**When to use.** Check scope views at G1, design views at G2 or the equivalent design review, and implementation at G4. Recheck changed views and exemptions. Only review what is due by this step.

**How to use.**

- Mark every item Yes, No or N/A with a reason. Group items outside the phase.
- Yes needs direct evidence. Name the diagram, revision and check.
- At planning, return a No to the owner before passing the affected checkpoint. In code review record a finding and apply the normal severity and verification rules.
- Record in `status.md` for planning or `code-review.md` for review: `diagram-review: <a> yes, <b> N/A (items and reasons), <c> no (gaps or finding IDs)`.

## Checklist

- [ ] **1.** Compare the actual scope with the trigger table. Are requests, changed behavior and specific exemptions accounted for (`visual-modeling.1`)?
- [ ] **2.** Does the right owner supply each required view in the right artifact, with the details listed for that view (`visual-modeling.2`)?
- [ ] **3.** Inspect the editable source. Is its notation suitable and labeled honestly (`visual-modeling.3`, `documentation.12`)?
- [ ] **4.** Check the text explanation, source IDs, current versus proposed state, consistent names and safe data (`visual-modeling.4`).
- [ ] **5.** Check local parser or renderer evidence against the exact source. Inspect labels, crossings, direction and readability (`visual-modeling.5`).
- [ ] **6.** Trace a normal and relevant exceptional path through the applicable views, permissions, contracts and acceptance criteria. Once a task plan is due, locate tasks and checks for them (`visual-modeling.6`).
- [ ] **7.** At implementation review, compare paths with actual policies, classes, events, migrations, routes, deployment files and tests as applicable. Check stale exemptions and rerun validation on changed sources (`visual-modeling.7`).

- [ ] **8.** Open the actual SVG and PNG links as delivered. Match each preview to its source digest and summary (`diagram-quality.1`).
- [ ] **9.** Inspect full size and intended width. Check text size, contrast, crossings, clipping and overlap. Verify that color alone carries no meaning (`diagram-quality.2`).
- [ ] **10.** Review long labels, dense graphs and large participant sets. Check the overview and detail links or the reason for retaining a larger view (`diagram-quality.3`).
- [ ] **11.** Resolve each geometry warning and compare the successful and exceptional paths with the contract. Repeat after corrections (`diagram-quality.4`).
- [ ] **12.** Confirm an independent reader recorded the preview, digest, viewing size and outcome. Recheck any source or style change (`diagram-quality.5`).

## Related

- [Visual modeling](../rules/visual-modeling.md), [design diagrams](../skills/design-diagrams/SKILL.md), [code review](../workflows/code-review.md)
