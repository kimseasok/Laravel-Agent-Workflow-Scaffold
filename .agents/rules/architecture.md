---
name: architecture
description: How the application is structured - layers, where business logic lives, which way dependencies point, and how architectural change is approved.
applies_to: [software-architect, engineering-planner, database-engineer, backend-engineer, frontend-engineer, integration-engineer, ai-engineer, code-reviewer]
---

# Architecture

How the application is structured: its layers, where business logic lives, which way dependencies point, and how the architecture is allowed to change.

**How to read these rules.**

- MUST and MUST NOT are mandatory; breaking one is a finding.
- SHOULD is the default; deviate only with a reason recorded in the work item's `status.md` or in an ADR.
- A rule with neither MUST nor SHOULD is a MUST.
- Cite a rule by its ID, for example `architecture.3`.
- These rules override the defaults in `.agents/roles/`.

**Severity of violations.** Medium by default. High when a violation bypasses authorization, tenancy or validation, or makes code impossible to run outside an HTTP request.

## Project decisions

Record these before starting work that depends on them. If one is missing, raise a `Q-n`; do not decide it in code.

| Decision | Record in |
| --- | --- |
| PHP and Laravel versions | `.agents/context/technology-stack.md` |
| Module directory layout and namespaces | `.agents/context/repository-map.md` |
| Pattern for business operations (the default below is action classes) | `.agents/context/architecture-context.md` |
| Feature-flag mechanism | `.agents/context/technology-stack.md` |
| Whether the app runs on Laravel Octane | `.agents/context/technology-stack.md` |

## Rules

### Structure

- **architecture.1** Code MUST be organised into the domain modules listed in `.agents/context/domain-map.md`. How modules may depend on each other is governed by `domain-boundaries.md`.
- **architecture.2** Within a module, every class MUST belong to one of these layers, and depend only on the layers allowed for it:

  | Layer | Contains | May depend on |
  | --- | --- | --- |
  | Entry points | Controllers, Form Requests, API Resources, Livewire components, Filament resources and pages, Artisan commands, queued jobs, event listeners, broadcast channel callbacks | Application, Domain |
  | Application | Actions: one business operation each | Domain, and the interfaces of Infrastructure services |
  | Domain | Eloquent models, enums, value objects, domain events, policies, domain exceptions | Domain only, plus the framework parts these need: `Illuminate\Database`, `Illuminate\Support`, `Illuminate\Auth\Access` (policy responses), `Illuminate\Notifications`, and `Illuminate\Foundation\Auth` for the user model. The user model may also use the traits and contracts its packages require, such as Sanctum's `HasApiTokens` and Filament's `FilamentUser` |
  | Infrastructure | Clients for external services, AI service implementations, storage adapters | Domain |

  The shared area (`domain-boundaries.2`) sits outside the modules and their layers: every layer may depend on it, and it depends on no module, except that its tenancy plumbing may use the tenant model and the user model, wherever they live, to verify membership (`tenancy.2`, `tenancy.3`). Its tenancy plumbing, the current-tenant context and the scoping mechanism (`tenancy.21`), is how Domain models read the current tenant (`architecture.5`).

- **architecture.3** Entry points MUST NOT contain business logic. An entry point validates input, authorizes, calls an action, and shapes the response.
- **architecture.4** Each business operation MUST be one action class with a single public method, unless `.agents/context/architecture-context.md` records a different pattern. Every entry point (web, API, Filament, job, command) calls the same action; logic is never duplicated per entry point.
- **architecture.5** Actions, domain classes and jobs MUST NOT read state from the current request: no `request()`, `auth()`, `session()` or `Auth::user()`. Pass the acting user and the input as arguments. Read the current tenant only through the mechanism in `tenancy.md`, which also works in jobs and commands. *(High: code that breaks this fails in queues, commands and tests.)*
- **architecture.6** Business rules (`BR-n`) MUST be enforced in the action or the domain, not only in validation or the UI. Validation checks the shape of input; the domain protects invariants.
- **architecture.7** Side effects that other code reacts to MUST be published as domain events from actions (`events.md`). They MUST NOT be hidden in model observers or `$dispatchesEvents`. Observers MAY handle purely technical concerns, such as generating identifiers.
- **architecture.8** External services and AI models MUST be reached only through an interface bound in a service provider (`integrations.md`, `ai-safety.md`). Application and Domain code depend on the interface, never on the SDK or HTTP client.
- **architecture.9** Classes you own SHOULD receive their dependencies through the constructor. Application and Domain code MUST NOT resolve services from the container inline (`app()`, `resolve()`). The one exception is the tenant scoping mechanism (`tenancy.21`): Laravel creates models, scopes and traits without constructor injection, so it MAY resolve the current-tenant context from the container, each time it is needed rather than once.
- **architecture.10** Slow work MUST leave the request path, as `queues.md` describes. Slow work includes external calls, bulk processing, AI calls, exports and sending mail.

### Dependencies and change

- **architecture.11** Prefer Laravel's first-party features, then packages already installed. A new runtime dependency (`require`, or `dependencies` in `package.json`) MUST have an ADR covering why it is needed, its maintenance status, its licence and the alternatives. A development-only tool needs a line in `technology-stack.md` (`documentation.8`), not an ADR.
- **architecture.12** Any change to this structure, the module list or the decisions above MUST be made through an ADR, and every accepted ADR MUST be listed in `.agents/context/decision-index.md`. A minor or patch update of PHP, Laravel or a package needs no ADR, only a line in `technology-stack.md`; a major version change needs one.
- **architecture.13** An accepted ADR MUST NOT be edited to reverse it. Supersede it with a new ADR that references the old one.
- **architecture.14** Risky or partially built features SHOULD ship behind a feature flag, using the recorded mechanism. Every flag has an owner and a removal task. A flag that differs per tenant is scoped to the tenant (with Pennant, `Feature::for($tenant)`), and a long-running worker doesn't carry one tenant's flag values into the next (`tenancy.24`).

### Octane

Applies only if `.agents/context/technology-stack.md` records that the app runs on Octane.

- **architecture.15** No request-specific state may live in singletons, static properties or other long-lived objects. Do not inject the request, the container or the config repository into a singleton's constructor; resolve them when they are needed. *(High.)*

## How to check

- Search the Application and Domain namespaces for `request()`, `auth()`, `session()`, `Auth::`, `app(` and `resolve(`. There should be no hits.
- If the project uses Pest, encode these rules as architecture tests. Use the namespaces recorded in `repository-map.md`, for example:

  ```php
  arch()->expect('App\Domain')->not->toUse('Illuminate\Http');
  arch()->expect(['dd', 'dump', 'ray'])->not->toBeUsed();
  ```

- Compare any new packages in the `composer.json` and `package.json` diff against the ADRs.

## Related

- [Visual modeling](visual-modeling.md) for diagram triggers and validation.

- Rules: `domain-boundaries.md`, `events.md`, `queues.md`, `integrations.md`, `ai-safety.md`
- Template: `.agents/templates/architecture/adr.md`
- Checklist: `.agents/checklists/architecture-review.md`
