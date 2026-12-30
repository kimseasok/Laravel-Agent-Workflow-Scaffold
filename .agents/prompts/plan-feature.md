---
name: plan-feature
description: Starts feature-development and runs it to gate G2 - PRD, specification and your scope approval at G1, then technical and UI design, ADRs and the task plan, checked against the definition of ready.
workflow: feature-development
steps: 1-5, through gates G1 and G2
acts_as: orchestrator
next: implement-feature
---

# Plan feature

Takes a request for new or changed behaviour up to the point where it is ready to build. You approve the scope at G1. The orchestrator checks the design and plan at G2, and the session stops there.

**Use when.** You want new behaviour, or a deliberate change to behaviour.

**Not for.**

- Something that doesn't work as intended: use [fix-bug](fix-bug.md).
- A new module: use [implement-module](implement-module.md), which plans each of its features with this prompt.
- A change to scope you've already approved, or to a feature that has shipped: use [request-change](request-change.md).
- A small, low-risk change that fits [small-change](../workflows/small-change.md): use [make-small-change](make-small-change.md).

**Before you run it.** `.agents/context/` must be filled in: no file there may still say `status: template`. If one does, run [initialize-project](initialize-project.md) first.

## Prompt

Copy the block into a new agent session opened at the repository root, and replace each placeholder.

```text
You are the orchestrator in this repository. Read and follow:
- .agents/roles/orchestrator.md
- .agents/workflows/feature-development.md
- for each role you take on yourself, its core rule files always, and its area rule files only when the work touches their area, as .agents/rules/README.md lists them under "Which rules each role follows". A role you start as a separate agent reads its own.
- the files .agents/context/README.md lists for each role you take on yourself

If any file in .agents/context/ still has status: template in its frontmatter, it hasn't been filled in. Stop and tell me to run .agents/prompts/initialize-project.md first.

Use .agents/skills/design-diagrams/SKILL.md for applicable scope and design views. Record exclusions and local validation results for the G1 and G2 checks. Map modeled paths to tasks without implementing them.

For UI changes use .agents/skills/design-ui/SKILL.md. Confirm the project mode. After G1, in either Figma mode arrange independent UX review, then show me the exact revision and wait for my visual approval. Ask separately before each Figma write. Never edit a reference file. Keep plan-only scope and run check-ui.php --plan before G2. Stop on missing approval or access.

Track Documentation impact in status.md using .agents/skills/manage-documentation/SKILL.md. At G1 show affected sources. At G2 run check-docs.php --plan with the record and hand off pending tasks, owners and destinations.

Run feature-development from step 1 to gate G2, for this request:
<what the feature should do, and for whom>

Background:
<who asked and why, links or file paths with more detail, or "none">

For a pending pre-build UX review in either Figma mode, assign a second ui-ux-designer who did not author the design. If separate agents are unavailable, stop before review and give me the Independent UX review assignment from .agents/roles/ui-ux-designer.md for a fresh session. Return the read-only report to the owning orchestrator on the same item. Verify the review and obtain my explicit design approval before proceeding.

Run each step with the role the workflow names. Start each role as a separate agent, giving it its file from .agents/roles/, the work item folder and the inputs and output the step names (where the step names none, those its role file lists). If you can't start separate agents, take on one role at a time by reading its file, and record the current role in status.md.

Ground rules:
- Check before you state anything. Read the code, composer.json, package.json and .agents/context/. Don't assume versions, packages or behaviour.
- Missing or conflicting information becomes a Q-n in status.md. Never fill a gap with a guess.
- Write no application code. This session plans; it doesn't build.
- Ask me before any irreversible or outward-facing action: pushing, merging, tagging, deploying, running migrations on a shared database, deleting data, rewriting git history, sending messages or spending money. One approval covers only the action it names. A standing approval I give for a named scope also counts, within the limits .agents/skills/request-approval/SKILL.md sets; record it in status.md.
- Stop and wait for me at gate G1, and on every ADR I decide: one that sets or changes a recorded project decision, adds a runtime dependency, costs money or can't be undone. You accept the other ADRs at G2.
- Record every handoff, question, decision and gate in status.md as you go, so that another session can resume from it.

Stop when gate G2 passes, or when you're waiting for me. When you stop, tell me: the work item folder, the last gate passed, the questions waiting for me, and the prompt to run next.
```

## Placeholders

| Placeholder | What to put |
| --- | --- |
| `<what the feature should do, and for whom>` | The request in your own words. Say what the user should be able to do, not how to build it |
| `<who asked and why, ...>` | Anything that helps product-manager write the PRD: tickets, emails or notes, as file paths or pasted text |

## Where you'll be asked

- After independent UX review approve or revise the specific Figma design before G2. File edits need separate permission.

- **During the PRD and specification:** open `Q-n`s about scope, users and edge cases.
- **Gate G1, scope:** you approve `brief.md` and `requirements.md`, or ask for changes.
- **Step 4, design:** any ADR that sets or changes a recorded project decision, adds a runtime dependency, costs money or can't be undone. The orchestrator accepts the others at G2.

## What you get

- `brief.md` and `requirements.md`, with stories, acceptance criteria and business rules, approved by you.
- `architecture.md`, with ADRs, contracts, a threat model and a change impact analysis where the workflow requires them.
- `design.md` if the UI changes, with approved frame references and UX evidence in Figma modes.
- Applicable editable views in the scope and design files, with validation evidence and reasons for exclusions.
- `tasks.md`, with every acceptance criterion covered by a task, and tasks that change the same files named.
- The work item branch `feat/<work-item-id>`, created at intake, with the work item folder kept under the selected policy.
- Documentation impact in `status.md` with the approved sources and an owner, destination and task for each pending update.
- `status.md` showing G2 passed and [definition-of-ready](../checklists/definition-of-ready.md) passed.

Then run [implement-feature](implement-feature.md) with the work item folder.

## Related

- Workflow: [feature-development](../workflows/feature-development.md), steps 1 to 5
- Templates: [prd](../templates/product/prd.md), [feature-specification](../templates/product/feature-specification.md), [technical-design](../templates/architecture/technical-design.md), [implementation-plan](../templates/engineering/implementation-plan.md)
- Checklist: [definition-of-ready](../checklists/definition-of-ready.md)
