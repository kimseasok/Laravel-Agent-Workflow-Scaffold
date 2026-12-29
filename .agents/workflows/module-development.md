---
name: module-development
description: Adds a new domain module - its product scope, an architecture design with ownership, public API, dependencies and tenancy, the user's approval of the module ADR, a skeleton with boundary tests released as the first slice, then its features through feature development.
track: Feature
roles: [orchestrator, product-manager, business-analyst, software-architect, engineering-planner, database-engineer, backend-engineer, test-engineer, code-reviewer, security-reviewer, qa-engineer, technical-writer, devops-engineer, release-manager]
---

# Module development

Adds a module to the modular monolith: a part of the application that owns its own data and rules, and talks to other modules only through a declared public API (`domain-boundaries.md`). The module is designed first, then built one feature at a time.

**Use for.** A new module.

**Not for.**

- Splitting, merging or renaming modules: [architecture-design](architecture-design.md), with the design-architecture prompt, then [refactoring](refactoring.md), with the refactor-code prompt.
- A feature inside an existing module: [feature-development](feature-development.md), with the plan-feature prompt.

## Route

```text
intake → product scope (G1) → module design → the user approves the module ADR → skeleton (feature-development from step 5, first slice, released) → further features (feature-development) → context updated
```

## Throughout

- The orchestrator runs this workflow. It records every handoff, question, decision and gate in `status.md`, and checks each output against the role's "Done when" list and the template's "Checks before handoff".
- Each role reads its core rule files always, and its area rule files only when the change touches their area ([rules README](../rules/README.md#which-rules-each-role-follows)).
- Missing or conflicting information becomes a `Q-n`. Nobody fills the gap with a guess.
- Ask the user before irreversible or outward-facing actions, using the [approval procedure](../skills/request-approval/SKILL.md#actions-that-need-approval).
- Keep working records in the selected store. Only `git` mode commits them on the work item's branch ([runtime README](../runtime/README.md#where-work-items-live)).

## Steps

### 1. Intake (orchestrator)

- Restate what the module is for. Create the branch `feat/<work-item-id>` (orchestrator.md, Branches), the work item folder and `status.md`, with track Feature.
- If the module's product scope isn't defined yet, run [product-discovery](product-discovery.md) first.

### 2. Product scope (product-manager, business-analyst)

- product-manager fills in `brief.md` from `.agents/templates/product/prd.md` for the module as a whole.
- business-analyst adds the module's domain terms to the glossary draft, and lists its capabilities in priority order.

The business analyst supplies applicable actor and activity views to the brief owner. The orchestrator runs [diagram-review](../checklists/diagram-review.md) on the scope before approval. The new module requires a component view at step 3.

**Gate G1 Scope. The user approves** the module's `brief.md` and its list of capabilities.

### 3. Module design (software-architect)

Follow [architecture-design](architecture-design.md) with scope "Module <name>". The design must state:

- the entities and tables the module owns; only it creates their migrations (`domain-boundaries.3`);
- its public API: actions, events and contracts other modules may use (`domain-boundaries.4`);
- the modules it depends on, with no cycles (`domain-boundaries.9`);
- whether each model is central or tenant-owned (`tenancy.1`);
- the events it publishes or consumes, each with an event contract (`events.11`);
- its roles and permissions, and any Filament panel or resources;
- an ADR for adding the module (`domain-boundaries.13`).

### 4. The user's approval

Adding a module changes the module list in `domain-map.md`, so the user decides the module ADR.

### 5. Skeleton (first feature-development slice)

Build the skeleton as the first slice, through [feature-development](feature-development.md) from step 5, Plan, on this work item's branch. Its design is the module design from step 3, and these are its acceptance criteria, which business-analyst writes into `requirements.md`:

- AC-1: the module's directories and namespaces exist, as `repository-map.md` records;
- AC-2: the module is registered in the application, as `architecture-context.md` records;
- AC-3: the module README declares its public API (`domain-boundaries.4`);
- AC-4: tests that enforce the module's boundaries pass: architecture tests with Pest (`testing.12`), or the tool `architecture-context.md` records.

engineering-planner writes `tasks.md` for them. The slice then passes G2 to G6 like any feature, and is released.

### 6. Features

Each capability goes through [feature-development](feature-development.md), as its own work item or as further slices of this one. Each one names this module in its technical design.

### 7. Record (software-architect, technical-writer)

Update `domain-map.md`, `repository-map.md`, `domain-glossary.md` and `decision-index.md` (`documentation.8`). Keep the module README's public API in step with the code.

For the skeleton, make these updates on the work item branch before its review (feature-development step 10), so that they are reviewed and merged with it. Each later feature updates them in its own work item.

## Done when

- The module ADR is accepted by the user, and listed in `decision-index.md`.
- The skeleton is released: README with the public API, boundary tests passing.
- `domain-map.md` and `repository-map.md` include the module.
- The capabilities the user chose are released, or listed as follow-up work items.

## Related

- Workflows: [architecture-design](architecture-design.md), [feature-development](feature-development.md)
- Templates: `.agents/templates/architecture/architecture-design.md`, `.agents/templates/architecture/event-contract.md`, `.agents/templates/architecture/adr.md`
- Rules: `domain-boundaries.md`, `tenancy.1`, `events.11`, `testing.12`, `documentation.8`
- Prompt: `.agents/prompts/implement-module.md`
