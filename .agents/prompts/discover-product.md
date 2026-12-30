---
name: discover-product
description: Starts product-discovery - turns an idea for a product, product area or module into a PRD you approve, with a capability map and a feasibility check, then records the result in the product context.
workflow: product-discovery
steps: 1-7 (the whole workflow)
acts_as: orchestrator
next: initialize-project, design-architecture, implement-module or plan-feature
---

# Discover product

Works out what to build, and why, before anyone designs or builds it. The result is a PRD you approve, a findings note, an updated product context, and a list of proposed next work items.

**Use when.**

- You have an idea for a new product, product area or module.
- A request is too vague to scope as one feature.

**Not for.**

- A feature whose problem and users are already clear: use [plan-feature](plan-feature.md).
- Choosing the stack or structure: use [design-architecture](design-architecture.md).

## Prompt

Copy the block into a new agent session opened at the repository root, and replace each placeholder.

```text
You are the orchestrator in this repository. Read and follow:
- .agents/roles/orchestrator.md
- .agents/workflows/product-discovery.md
- for each role you take on yourself, its core rule files always, and its area rule files only when the work touches their area, as .agents/rules/README.md lists them under "Which rules each role follows". A role you start as a separate agent reads its own.
- the files .agents/context/README.md lists for each role you take on yourself, if they are filled in

Track Documentation impact using .agents/skills/manage-documentation/SKILL.md. After approval preserve the PRD and capability map, update configured context or hand untouched templates to initialization. Require the --discovery check and independent Docs review.

Run product-discovery from step 1, for this idea:
<the idea, in a few sentences>

The question discovery must answer:
<the question, for example "Is there a module here worth building, and what is its first release?">

Evidence I have:
<research, interviews, support tickets, data or competitor notes, as file paths or pasted text, or "none">

Work on the work item's docs/ branch, created in step 1 and named as .agents/roles/orchestrator.md (Branches) says, and commit the work item folder there only in git mode.

Run each step with the role the workflow names. Start each role as a separate agent, giving it its file from .agents/roles/, the work item folder and the inputs and output the step names (where the step names none, those its role file lists). If you can't start separate agents, take on one role at a time by reading its file, and record the current role in status.md.

Ground rules:
- Use only the evidence I gave you, and what is in the repository. Where there is no evidence for a claim, say so in the PRD; don't invent users, numbers or market facts.
- Missing or conflicting information becomes a Q-n in status.md. Never fill a gap with a guess.
- Change no code. Update .agents/context/ only after I approve the PRD, in step 7, and only files that are already filled in. If they are still templates, leave them: initialize-project uses the approved brief.md and findings.md.
- Ask me before any irreversible or outward-facing action, such as pushing, opening or merging a pull request, sending messages or spending money. One approval covers only the action it names. A standing approval I give for a named scope also counts, within the limits .agents/skills/request-approval/SKILL.md sets; record it in status.md.
- Stop and wait for my approval in step 6.
- Record every handoff, question, decision and gate in status.md as you go, so that another session can resume from it.

When you stop, tell me: the work item folder, the step reached, the questions waiting for me, and the work items you propose next, with the prompt for each.
```

## Placeholders

| Placeholder | What to put |
| --- | --- |
| `<the idea, in a few sentences>` | What you have in mind, and for whom |
| `<the question, ...>` | The decision this discovery should let you make |
| `<research, interviews, ...>` | Paths to files in the repository, or text pasted in. "None" is a valid answer: the PRD will then mark its assumptions as unproven |

## Where you'll be asked

- **Any time:** open `Q-n`s about users, goals or constraints.
- **Step 6, your approval:** you approve the PRD, ask for changes, or stop the work.
- **Step 7:** before the records are pushed, and the pull request opened and merged, unless a standing approval covers them.

## What you get

- `brief.md`: the PRD, with the problem, users, goals, metrics and risks.
- A capability map from business-analyst, and a feasibility note from software-architect.
- `findings.md`: what discovery found, and what it couldn't settle.
- After approval, Documentation impact in `status.md` shows which facts changed in `project-overview.md`, `product-context.md` and `domain-glossary.md` and why others remain accurate. Before setup, these stay templates for [initialize-project](initialize-project.md).
- The approved PRD and context updates, merged through a pull request on `docs/<work-item-id>`.
- A list of proposed next work items. Each one is started with [initialize-project](initialize-project.md), [design-architecture](design-architecture.md), [implement-module](implement-module.md) or [plan-feature](plan-feature.md).

## Related

- Workflow: [product-discovery](../workflows/product-discovery.md)
- Roles: [product-manager](../roles/product-manager.md), [business-analyst](../roles/business-analyst.md), [software-architect](../roles/software-architect.md)
- Template: [prd](../templates/product/prd.md)
