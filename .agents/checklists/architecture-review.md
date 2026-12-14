---
name: architecture-review
description: Checks that a design or change keeps the application's structure - modules and layers, thin entry points, actions, events, interfaces to external services, module boundaries and dependencies, ADRs for structural decisions, feature flags and Octane safety.
used_by: [software-architect, code-reviewer, devops-engineer, database-engineer]
used_in: architecture-design reviews; code-review of structural changes and refactors
---

# Architecture review

Checks that a design, or the code built from it, fits the structure in `architecture.md` and `domain-boundaries.md`. Use it on designs before they are accepted, and on code that adds or moves classes.

**When to use.**

- Reviewing an architecture design or technical design.
- Reviewing a refactor.
- Reviewing any change that adds modules, layers, dependencies or packages.

**How to use.**

- Mark every item Yes, No or N/A. An N/A needs a reason.
- Yes means you saw the evidence yourself: the code, the command output or the test. The author's report is not evidence.
- Every No is a finding (`CR-n` in code review, or a review finding for the architect in design review), with the severity of the rule it breaks.
- Record the result where the review is recorded (`code-review.md`, or the design's review notes): `architecture-review: <a> yes, <b> N/A (items and reasons), <c> no (finding IDs)`.

## Checklist

### Structure

- [ ] **1.** Every new class, table, route and resource belongs to one module from `domain-map.md`, or to the shared area (`architecture.1`, `domain-boundaries.1`). The shared area holds no business rules (`domain-boundaries.2`).
- [ ] **2.** Each class sits in a layer, and depends only on the layers allowed for it (`architecture.2`).
- [ ] **3.** Entry points only validate, authorize, call an action and shape the response (`architecture.3`).
- [ ] **4.** Each business operation is one action, unless `architecture-context.md` records another pattern (`architecture.4`).
- [ ] **5.** Actions, domain classes and jobs don't read request state (`architecture.5`).
  Check: search them for `request()`, `auth()`, `session()`, `Auth::`.
- [ ] **6.** Business rules are enforced in the action or the domain, not only in validation or the UI (`architecture.6`).
- [ ] **7.** Side effects that others react to are domain events, dispatched from actions, not from observers or `$dispatchesEvents` (`architecture.7`, `events.2`).
- [ ] **8.** External services and AI models are reached only through an interface bound in a service provider (`architecture.8`, `integrations.1`, `ai-safety.1`).
- [ ] **9.** Application and domain code get dependencies through the constructor, not from `app()` or `resolve()` (`architecture.9`).
- [ ] **10.** Slow work leaves the request path (`architecture.10`).

### Module boundaries

- [ ] **11.** No module writes to another module's tables (`domain-boundaries.5`).
- [ ] **12.** Reads across modules use the owning module's public API or DTOs (`domain-boundaries.6`), and data crosses boundaries as DTOs or identifiers (`domain-boundaries.11`).
- [ ] **13.** Every dependency between modules is listed in `domain-map.md`, and cross-module foreign keys follow those dependencies (`domain-boundaries.7`, `domain-boundaries.8`).
- [ ] **14.** Module dependencies have no cycles (`domain-boundaries.9`).
- [ ] **15.** A changed public API updates every dependent module in the same change, or is versioned (`domain-boundaries.14`). The module README declares the API (`domain-boundaries.4`).
- [ ] **16.** Names follow `domain-glossary.md` (`domain-boundaries.12`).

### Decisions

- [ ] **17.** Every new dependency has an ADR covering need, maintenance, licence and alternatives (`architecture.11`).
- [ ] **18.** Structural changes and module changes have an ADR, and `domain-map.md` and `decision-index.md` are updated (`architecture.12`, `domain-boundaries.13`).
- [ ] **19.** No accepted ADR was edited to reverse it (`architecture.13`).
- [ ] **20.** Risky or partly built features are behind a flag with an owner and a removal task (`architecture.14`).

### Runtime

- [ ] **21.** If the app runs on Octane: no request state in singletons, static properties or long-lived objects (`architecture.15`).
- [ ] **22.** Tenant models are classified and share one scoping mechanism (`tenancy.1`, `tenancy.21`). For the rest of tenancy, use [tenant-isolation.md](tenant-isolation.md).
- [ ] **23.** If the project uses Pest, the mechanically checkable rules are encoded as architecture tests, and they pass (`testing.12`).

### Module interaction and admin panels

- [ ] **24.** A module that needs another to react, without needing the result, publishes a domain event. When it needs the result, it calls the other module's public action (`domain-boundaries.10`). Cross-cutting concerns such as tenancy and authorization don't couple modules (`domain-boundaries.15`).
- [ ] **25.** Each Filament resource belongs to the module that owns its model (`filament.12`). A third-party Filament plugin has an ADR covering what it does, its maintenance, its support for the installed version and its security impact (`filament.16`).

## Related

- Rules: `architecture.md`, `domain-boundaries.md`
- Workflows: `.agents/workflows/architecture-design.md`, `.agents/workflows/refactoring.md`
- Template: `.agents/templates/architecture/adr.md`
