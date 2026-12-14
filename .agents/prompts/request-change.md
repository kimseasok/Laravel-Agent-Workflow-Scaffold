---
name: request-change
description: Starts change-request for a change to scope or behaviour you already approved, in a work item in progress or already shipped - analyses its product and technical impact, gets your decision, updates and re-approves the brief and specification, and re-enters feature development at the earliest affected step.
workflow: change-request
steps: 1-5; then feature-development steps 4-5, to G2, for shipped behaviour or when the design or plan changes
acts_as: orchestrator
next: implement-feature
---

# Request change

Changes something you already approved, without losing track of what was agreed or what it costs to change it. You see the impact first, and decide.

**Use when.**

- A work item has passed G1, and its scope or requirements need to change.
- Behaviour that has already shipped needs to work differently.

**Not for.**

- Behaviour that differs from what was intended: [fix-bug](fix-bug.md).
- A new capability: [plan-feature](plan-feature.md).
- A change to structure only, with no change to behaviour: [refactor-code](refactor-code.md).
- A small, low-risk change to shipped behaviour that fits [small-change](../workflows/small-change.md): [make-small-change](make-small-change.md).

**Before you run it.** `.agents/context/` must be filled in: no file there may still say `status: template`. If one does, run [initialize-project](initialize-project.md) first.

## Prompt

Copy the block into a new agent session opened at the repository root, and replace each placeholder.

```text
You are the orchestrator in this repository. Read and follow:
- .agents/roles/orchestrator.md
- .agents/workflows/change-request.md
- .agents/workflows/feature-development.md, for re-entry
- for each role you take on yourself, its core rule files always, and its area rule files only when the work touches their area, as .agents/rules/README.md lists them under "Which rules each role follows". A role you start as a separate agent reads its own.
- the files .agents/context/README.md lists for each role you take on yourself

If any file in .agents/context/ still has status: template in its frontmatter, it hasn't been filled in. Stop and tell me to run .agents/prompts/initialize-project.md first.

Run change-request from step 1 for this change:
- The change: <what should be different, from whose point of view>
- Why: <the reason, and any evidence: feedback, data, a new obligation>
- Applies to: <.agents/runtime/ folder of the work item in progress, or the shipped behaviour and the work item that shipped it, if known>
- Deadline or constraints: <date, or "none">

At step 3, present the product and technical impact, and wait for my decision. If I approve, run step 4 and stop for my approval at G1. Then follow the re-entry table in change-request step 5:
- for shipped behaviour, or a change that affects the architecture, UI design or plan, continue feature-development steps 4 and 5 in the work item the change uses, and stop at G2;
- if it affects only code inside the existing tasks of a work item in progress, stop, and tell me to run .agents/prompts/implement-feature.md.

Run each step with the role the workflow names. Start each role as a separate agent, giving it its file from .agents/roles/, the work item folder and the inputs and output the step names (where the step names none, those its role file lists). If you can't start separate agents, take on one role at a time by reading its file, and record the current role in status.md.

Ground rules:
- Check before you state anything. Read the work item's files, the code and .agents/context/. Don't assume what was agreed or what shipped.
- If the work item is in progress, pause the steps the change affects, and record that in its status.md.
- In a work item in progress, a changed AC keeps its ID with its new wording. A dropped AC keeps its ID and says "Removed:" with the reason. A new AC gets the next number.
- For shipped behaviour, create a new work item on its own feat/ branch, and never rewrite the files of a closed one. Its brief, requirements, architecture and tasks cover only what changes. New ACs get new IDs; one that replaces a shipped AC says which, for example "supersedes 20261102-invoice-export/AC-4", and a shipped AC that no longer holds is listed as "Withdrawn:".
- Never rewrite git history to undo work. Work that is no longer wanted is removed with new commits.
- For shipped behaviour, say which tenants, users and API consumers are affected, and whether data must change.
- Missing or conflicting information becomes a Q-n in status.md. Never fill a gap with a guess.
- Ask me before any irreversible or outward-facing action: pushing, opening a pull request, merging, tagging, deploying, running migrations on a shared database, deleting data, rewriting git history, sending messages or spending money. One approval covers only the action it names. A standing approval I give for a named scope also counts, within the limits .agents/skills/request-approval/SKILL.md sets; record it in status.md.
- Record every handoff, question, decision and gate in status.md as you go, so that another session can resume from it.

When you stop, tell me: the work item folder, the step reached, the impact in a few lines, my decisions so far, the questions waiting for me, and the prompt to run next.
```

## Placeholders

| Placeholder | What to put |
| --- | --- |
| `<what should be different, ...>` | The change, described as behaviour, not as code |
| `<the reason, and any evidence: ...>` | Why it matters, and what shows it |
| `<.agents/runtime/ folder of the work item ...>` | The work item in progress, or the behaviour that shipped. The agent finds the work item that shipped it if it can |
| `<date, or "none">` | Any deadline or limit on the change |

## Where you'll be asked

- **Step 3:** to approve, reject or defer the change, after seeing its impact.
- **Step 4, gate G1:** to approve the updated `brief.md` and `requirements.md`.
- **Feature-development step 4:** to decide any ADR that sets or changes a recorded project decision, adds a runtime dependency, costs money or can't be undone.

## What you get

- The product impact and `change-impact-analysis.md`, covering the affected ACs, design, tasks, completed work and tests, and for shipped behaviour the tenants, users, API consumers and data affected.
- Your decision, with its reason, in `status.md`.
- If approved, for a work item in progress: `brief.md` and `requirements.md` updated, with stable AC IDs, and re-approved at G1. If the design or plan changes, updated `architecture.md`, `design.md` and `tasks.md`, ready for G2, with tasks for undoing work that is no longer wanted.
- If approved, for shipped behaviour: a new work item linking the one that shipped it, with `brief.md`, `requirements.md`, `architecture.md` and `tasks.md` covering only what changes, approved at G1 and ready for G2.

Then run [implement-feature](implement-feature.md).

## Related

- Workflows: [change-request](../workflows/change-request.md), [feature-development](../workflows/feature-development.md)
- Template: [change-impact-analysis](../templates/engineering/change-impact-analysis.md)
- Rules: `api.11`, `events.12`, `git.7`
