---
name: implement-module
description: Starts module-development - the module's product scope for your approval, its architecture design and module ADR for your decision, then the skeleton built as the first slice and merged, with its features proposed as work items.
workflow: module-development
steps: 1-5 and 7; step 6 is proposed as separate work items
acts_as: orchestrator
next: prepare-release for the skeleton; then plan-feature, once for each feature of the module
---

# Implement module

Adds a module to the application: a part that owns its own data and rules, and talks to other modules only through a declared public API. This prompt designs the module, builds and merges its skeleton, and records it. Each of its features is then planned and built as its own work item.

**Use when.** You want a new module.

**Not for.**

- A feature inside an existing module: use [plan-feature](plan-feature.md).
- Splitting, merging or renaming modules: use [design-architecture](design-architecture.md), then [refactor-code](refactor-code.md).

**Before you run it.**

- `.agents/context/` must be filled in: no file there may still say `status: template`. If one does, run [initialize-project](initialize-project.md) first.
- If the module's product scope isn't clear yet, run [discover-product](discover-product.md) first.

## Prompt

Copy the block into a new agent session opened at the repository root, and replace each placeholder.

```text
You are the orchestrator in this repository. Read and follow:
- .agents/roles/orchestrator.md
- .agents/workflows/module-development.md, and .agents/workflows/feature-development.md for the skeleton slice
- for each role you take on yourself, its core rule files always, and its area rule files only when the work touches their area, as .agents/rules/README.md lists them under "Which rules each role follows". A role you start as a separate agent reads its own.
- the files .agents/context/README.md lists for each role you take on yourself

If any file in .agents/context/ still has status: template in its frontmatter, it hasn't been filled in. Stop and tell me to run .agents/prompts/initialize-project.md first.

Run module-development for this module:
- Name: <module name>
- What it's for: <the part of the domain it owns, in a few sentences>
- Capabilities I have in mind, in priority order: <list, or "not decided">
- Product background: <a discovery work item folder, a PRD, other file paths, or "none">

If the module's product scope isn't defined well enough to write its brief, stop and tell me to run .agents/prompts/discover-product.md first.

Run steps 1 to 5. In step 5, build the skeleton as the first slice, following feature-development from step 5, Plan, to the merge in step 12. Do step 7 for the skeleton on the work item branch before its review, so that the records merge with it. For step 6, don't build the features: list each one as a proposed work item, in priority order.

Run each step with the role the workflow names. Start each role as a separate agent, giving it its file from .agents/roles/, the work item folder and the inputs and output the step names (where the step names none, those its role file lists). If you can't start separate agents, take on one role at a time by reading its file, and record the current role in status.md.

Reviews, QA acceptance and verification must come from an agent that didn't write the code: a separate agent, or a new session that wrote none of it. If you can't start separate agents for them, stop before the skeleton's review, once the branch is pushed with my approval. Tell me to run .agents/prompts/review-changes.md in a new session, and then .agents/prompts/resume-task.md to continue to the merge.

Ground rules:
- Check before you state anything. Read the code, composer.json, package.json and .agents/context/. Don't assume versions, packages or behaviour.
- The module owns its tables, and only it creates their migrations. Other modules use only its declared public API.
- Missing or conflicting information becomes a Q-n in status.md. Never fill a gap with a guess.
- Run tests only against the test database the project configures. If you can't confirm that it's separate from any shared database, ask me first.
- Ask me before any irreversible or outward-facing action: pushing, opening a pull request, merging, tagging, deploying, running migrations on a shared database, deleting data, rewriting git history, sending messages or spending money. One approval covers only the action it names. A standing approval I give for a named scope also counts, within the limits .agents/skills/request-approval/SKILL.md sets; record it in status.md.
- Stop and wait for me to approve the scope in step 2, and to decide the module ADR in step 4.
- Record every handoff, question, decision and gate in status.md as you go, so that another session can resume from it.

When you stop, tell me: the work item folder, the step reached, the questions waiting for me, and the features to plan next, each with .agents/prompts/plan-feature.md.
```

## Placeholders

| Placeholder | What to put |
| --- | --- |
| `<module name>` | A short domain name, for example `Invoicing` |
| `<the part of the domain it owns, ...>` | What the module is responsible for, and what it isn't |
| `<list, or "not decided">` | The capabilities you expect, most important first |
| `<a discovery work item folder, ...>` | Where product scope is already written down |

## Where you'll be asked

- **Step 2:** you approve the module's scope, as at gate G1.
- **Step 4:** you decide the module ADR, because adding a module changes the module list in `domain-map.md`.
- **Skeleton slice:** before pushing, opening the pull request and merging; and any Medium finding to accept rather than fix. Critical findings come to you at once.

## What you get

- `brief.md` for the module, and its capabilities in priority order.
- The module design: the tables it owns, its public API, its dependencies, whether each model is central or tenant-owned, its events, and its roles and permissions.
- The module ADR, decided by you.
- The merged skeleton:
  - directories and namespaces;
  - a module README declaring its public API;
  - registration in the application;
  - boundary tests, with Pest's architecture tests or the tool `architecture-context.md` records.
- Updated `domain-map.md`, `repository-map.md`, `domain-glossary.md` and `decision-index.md`.
- The features as proposed work items.

Then run [prepare-release](prepare-release.md) to release the skeleton, alone or with other work items. Start each feature with [plan-feature](plan-feature.md), naming the module in the request.

## Related

- Workflows: [module-development](../workflows/module-development.md), [feature-development](../workflows/feature-development.md)
- Rules: [domain-boundaries](../rules/domain-boundaries.md), [tenancy](../rules/tenancy.md)
- Templates: [prd](../templates/product/prd.md), [architecture-design](../templates/architecture/architecture-design.md), [adr](../templates/architecture/adr.md)
- Checklist: [architecture-review](../checklists/architecture-review.md)
