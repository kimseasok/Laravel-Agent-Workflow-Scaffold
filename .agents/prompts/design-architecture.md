---
name: design-architecture
description: Starts architecture-design - makes and records a structural decision (stack choice, tenancy model, module structure or cross-cutting concern) with options compared, ADRs, reviews, your decision where required, and updated context.
workflow: architecture-design
steps: 1-8 (the whole workflow)
acts_as: orchestrator
next: the follow-up work items you choose in step 8
---

# Design architecture

Decides how the application, or one module, is structured, and records each decision so that later work follows it. Decisions that fill in or change a project decision in `.agents/context/` are yours.

**Use when.**

- A Project decisions entry in a rule file has no value yet, for example the tenancy model, the billing provider or the frontend stack.
- You want the structure of the whole application, or of a new module, designed.
- You want to change the structure, the module list or a recorded decision.

**Not for.** A change that fits the existing structure. Its technical design is part of [plan-feature](plan-feature.md).

## Prompt

Copy the block into a new agent session opened at the repository root, and replace each placeholder.

```text
You are the orchestrator in this repository. Read and follow:
- .agents/roles/orchestrator.md
- .agents/workflows/architecture-design.md
- for each role you take on yourself, its core rule files always, and its area rule files only when the work touches their area, as .agents/rules/README.md lists them under "Which rules each role follows". A role you start as a separate agent reads its own.
- the files .agents/context/README.md lists for each role you take on yourself, if they are filled in

Run architecture-design from step 1. The decision or design needed:
<the question, for example "Choose the tenancy model and package">

Scope: <whole application | module <name> | one concern>

What I already know or require:
<constraints, preferences, budgets or deadlines, or "nothing yet">

Work on the work item's docs/ branch, created in step 1 and named as .agents/roles/orchestrator.md (Branches) says, and commit the work item folder there only in git mode. In step 8, push, open the pull request and merge it, each with my approval or under a standing approval.

Run each step with the role the workflow names. Start each role as a separate agent, giving it its file from .agents/roles/, the work item folder and the inputs and output the step names (where the step names none, those its role file lists). If you can't start separate agents, take on one role at a time by reading its file, and record the current role in status.md.

The reviews in step 5 must come from agents other than the author of the design: separate agents, or a new session that wrote none of it. If you can't start separate agents for them, stop before step 5, and tell me to have them done in a new session, then to continue with .agents/prompts/resume-task.md.

Ground rules:
- Check before you state anything. Read the code, composer.json, package.json and .agents/context/. Don't assume versions, packages or behaviour. Check package and provider facts, such as supported versions, against their own documentation, and cite where you checked.
- Compare real options. Give each one its costs, risks and how hard it is to reverse, and name each source you used, with the date you checked it. A claim you can't check becomes a Q-n.
- Missing or conflicting information becomes a Q-n in status.md. Never fill a gap with a guess.
- Change no application code. Install no packages.
- Ask me before any irreversible or outward-facing action, such as pushing, opening or merging a pull request, sending messages or spending money. One approval covers only the action it names. A standing approval I give for a named scope also counts, within the limits .agents/skills/request-approval/SKILL.md sets; record it in status.md.
- Stop and wait for me on every ADR that makes or changes a Project decisions entry, adds a runtime dependency, costs money, or can't be undone.
- Record every handoff, question, decision and gate in status.md as you go, so that another session can resume from it.

When you stop, tell me: the work item folder, the step reached, the decisions waiting for me with the recommended option for each, and the follow-up work items you propose.
```

## Placeholders

| Placeholder | What to put |
| --- | --- |
| `<the question, ...>` | One decision or design question. For several unrelated decisions, run the prompt once for each |
| `<whole application \| module <name> \| one concern>` | How far the design reaches |
| `<constraints, preferences, ...>` | Anything that rules options in or out, such as hosting you already pay for, or a data residency obligation |

## Where you'll be asked

- **Step 6, decisions:** each ADR that makes or changes a Project decisions entry, adds a runtime dependency, costs money, or can't be undone. software-architect gives a recommendation; you decide.
- **Step 8, follow-up:** which of the proposed work items to start, and in what order; and before the records are pushed, and the pull request opened and merged, unless a standing approval covers them.

## What you get

- `architecture-design.md`, with the current state, the options compared and the chosen design.
- An ADR for each decision, reviewed by the roles step 5 names.
- After your decisions: updated context files and `decision-index.md`, merged through a pull request on `docs/<work-item-id>`.
- Proposed follow-up work items, such as a refactoring, a module or a database change.

## Related

- Workflow: [architecture-design](../workflows/architecture-design.md)
- Roles: [software-architect](../roles/software-architect.md), [security-reviewer](../roles/security-reviewer.md), [devops-engineer](../roles/devops-engineer.md), [database-engineer](../roles/database-engineer.md)
- Templates: [architecture-design](../templates/architecture/architecture-design.md), [adr](../templates/architecture/adr.md)
- Checklist: [architecture-review](../checklists/architecture-review.md)
