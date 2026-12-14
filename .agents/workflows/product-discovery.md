---
name: product-discovery
description: Turns an idea for a product, product area or module into an approved PRD - the problem, users, goals, metrics, candidate capabilities, feasibility and risks - and records the result in the product context.
track: Spike
roles: [orchestrator, product-manager, business-analyst, software-architect]
---

# Product discovery

Works out what to build, and why, before anyone designs or builds it. The result is a PRD the user approves, a findings note, and updated product context that later work items start from.

**Use for.**

- A new product, or a new product area or module.
- A request too vague to scope as one feature.

**Not for.**

- A feature with a clear problem and users: use [feature-development](feature-development.md), with the plan-feature prompt.
- Choosing the stack or structure: use [architecture-design](architecture-design.md), with the design-architecture prompt.

## Route

```text
intake → gather what is known → PRD → capability map → feasibility → the user approves → context updated → records merged → next work items proposed
```

## Throughout

- The orchestrator runs this workflow. It records every handoff, question, decision and approval in `status.md`, and checks each output against the role's "Done when" list and the template's "Checks before handoff".
- Each role reads its core rule files always, and its area rule files only when the work touches their area ([rules README](../rules/README.md#which-rules-each-role-follows)).
- Missing or conflicting information becomes a `Q-n`. Nobody fills the gap with a guess: no invented users, numbers or market facts.
- Nothing in the application is changed. Outside the work item folder, only `.agents/context/` files change, and only after the user's approval.
- The work item folder and the context updates are committed on the branch `docs/<work-item-id>`, and merge through a pull request when the work closes ([runtime README](../runtime/README.md#where-work-items-live)). Pushing, opening the pull request and merging each need the user's approval, or a standing approval recorded in `status.md`.

## Steps

### 1. Intake (orchestrator)

- Restate the idea in one paragraph, and the question discovery must answer.
- Create the branch `docs/<work-item-id>` (orchestrator.md, Branches), the work item folder and `status.md`, with track Spike.

### 2. Gather what is known (product-manager)

- Read `.agents/context/project-overview.md`, `product-context.md` and `domain-glossary.md`, and any existing code, docs and earlier work items.
- List what is known, with its source, and what is not. Each unknown that matters becomes a `Q-n` for the user.

### 3. PRD (product-manager)

- Fill in `brief.md` from `.agents/templates/product/prd.md`, covering the whole product area.
- Use the evidence the user has given. Where there is none, say so.
- Tick the sensitive areas the product will touch. They decide later security review and threat models.

### 4. Capability map (business-analyst)

In `findings.md`, the Spike's findings note, filled in from `.agents/templates/orchestration/spike-findings.md`:

- the candidate capabilities, each with a priority, mapped to the PRD's scope items;
- the user roles, and a first outline of who may do what;
- the domain terms, and what each one means;
- the areas each capability touches: tenancy, billing and entitlements, AI, integrations, realtime, personal data.

Stories and acceptance criteria are not written here; each feature gets them later.

### 5. Feasibility (software-architect)

Add to `findings.md`:

- constraints and risks the product implies;
- the project decisions it will need, such as the tenancy model, billing provider or AI provider, each as a `Q-n` or a recommended [architecture-design](architecture-design.md) work item.

The architect does not make those decisions here.

### 6. The user's approval

- The orchestrator presents `brief.md` and `findings.md`, with every open `Q-n`.
- The user approves, asks for changes, or stops the work. Record the decision in `status.md`.

### 7. Record and propose (orchestrator)

- After the user's approval, product-manager and business-analyst update `.agents/context/project-overview.md`, `product-context.md` and `domain-glossary.md` (`documentation.8`). If the project isn't set up yet, those files are still templates: leave them, and project-initialization uses the approved `brief.md` and `findings.md` instead.
- The orchestrator proposes the next work items, for example [project-initialization](project-initialization.md), [architecture-design](architecture-design.md) or one [feature-development](feature-development.md) item per capability. The user chooses which to start.
- Commit the records, then push, open the pull request and merge it, each with the user's approval.

## Done when

- `brief.md` is approved by the user, or the user stopped the work.
- `findings.md` lists capabilities, roles, terms, feasibility notes and the decisions still needed.
- The context files are updated with what the user approved, where the project is set up.
- The proposed next work items are listed in `status.md`.
- The records are merged.

## Related

- Templates: `.agents/templates/product/prd.md`, `.agents/templates/orchestration/spike-findings.md`
- Roles: `.agents/roles/product-manager.md`, `.agents/roles/business-analyst.md`, `.agents/roles/software-architect.md`
- Rules: `documentation.8`, `security.23`
- Prompt: `.agents/prompts/discover-product.md`
