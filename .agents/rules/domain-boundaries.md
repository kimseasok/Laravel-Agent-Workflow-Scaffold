---
name: domain-boundaries
description: How domain modules are defined, what each module exposes, and how modules may depend on and communicate with each other.
applies_to: [software-architect, engineering-planner, database-engineer, backend-engineer, frontend-engineer, integration-engineer, ai-engineer, code-reviewer]
---

# Domain boundaries

How modules are defined, what each one exposes, and how modules may depend on and talk to each other. The aim is that a module can be understood, changed and tested without reading the others.

**How to read these rules.**

- MUST and MUST NOT are mandatory; breaking one is a finding.
- SHOULD is the default; deviate only with a reason recorded in the work item's `status.md` or in an ADR.
- A rule with neither MUST nor SHOULD is a MUST.
- Cite a rule by its ID, for example `domain-boundaries.4`.
- These rules override the defaults in `.agents/roles/`.

**Severity of violations.** Medium by default. High for writing to another module's tables (`domain-boundaries.5`), and for dependency cycles (`domain-boundaries.9`).

## Project decisions

| Decision | Record in |
| --- | --- |
| The list of modules, what each owns, and the allowed dependencies between them | `.agents/context/domain-map.md` |
| Where modules live on disk, and their namespaces | `.agents/context/repository-map.md` |
| How modules are implemented: plain namespaces under `app/`, or a modules package | `.agents/context/architecture-context.md` (ADR) |
| Where shared, cross-cutting code lives | `.agents/context/repository-map.md` |
| The tool that enforces boundaries (Pest architecture tests, Deptrac or other) | `.agents/context/technology-stack.md` |

## Rules

### Ownership

- **domain-boundaries.1** Every class, table, route, Filament resource, event, job, config file and translation file MUST belong to exactly one module, or to the recorded shared area.
- **domain-boundaries.2** The shared area holds only cross-cutting technical code: base classes, helpers, tenancy plumbing. It MUST NOT contain business rules.
- **domain-boundaries.3** Each module owns its tables. Only the owning module creates migrations for them.

### Public API

- **domain-boundaries.4** Each module MUST declare its public API in its README (`documentation.md`):
  - the actions other modules may call
  - the events it publishes
  - the read-only query classes or DTOs it offers

  Everything else is internal.
- **domain-boundaries.5** A module MUST NOT write to another module's tables, whether through Eloquent, the query builder or raw SQL. It calls the owning module's action instead. *(High.)*
- **domain-boundaries.6** A module SHOULD NOT read another module's tables or internal classes directly. It uses that module's public query API or DTOs. Eloquent relationships to another module's models are allowed only where `domain-map.md` lists the dependency.
- **domain-boundaries.7** Database foreign keys that cross modules are allowed only along dependencies listed in `domain-map.md`.

### Dependencies and communication

- **domain-boundaries.8** Every dependency between modules MUST be listed in `domain-map.md`.
- **domain-boundaries.9** Module dependencies MUST NOT form a cycle. *(High.)*
- **domain-boundaries.10** When a module needs another module to react, and does not need the result, it SHOULD publish a domain event rather than call the other module (`events.md`). When it needs the result, it calls the other module's public action.
- **domain-boundaries.11** Data that crosses a boundary SHOULD be a DTO or a scalar identifier, not another module's Eloquent model, so that internal changes do not ripple outward.

### Language

- **domain-boundaries.12** Names inside a module MUST use the terms in `.agents/context/domain-glossary.md`. When two modules use the same word for different things, translate at the boundary. Do not share one class for both meanings.

### Change

- **domain-boundaries.13** Adding, splitting, merging or renaming a module, or adding a dependency between modules, MUST go through an ADR and an update to `domain-map.md`.
- **domain-boundaries.14** Changing a module's public API is a breaking change for the modules that depend on it. Update every dependent module in the same change, or version the API.
- **domain-boundaries.15** Tenancy, authorization, observability and similar cross-cutting concerns follow their own rule files. They are not a reason to couple modules.

## How to check

- Compare the imports in the diff with the allowed dependencies in `domain-map.md`.
- Enforce the boundaries automatically with the recorded tool. With Pest, using the namespaces from `repository-map.md`:

  ```php
  arch()->expect('Modules\Billing')->not->toUse('Modules\Crm\Models');
  ```

- Search new migrations for tables that belong to another module.

## Related

- Rules: `architecture.md`, `events.md`, `database.md`, `documentation.md`
- Context: `.agents/context/domain-map.md`, `.agents/context/domain-glossary.md`
- Checklist: `.agents/checklists/architecture-review.md`
