---
name: architecture-design
description: System or module-level architecture - stack decisions, layers, modules and their boundaries, tenancy model, data, async, integrations, security, observability and deployment topology. Used when the application or a module is designed, or its structure changes.
filled_by: [software-architect]
output: architecture-design.md
---

# Architecture design

Describes the structure of the whole application, or of one module, and the decisions behind it. Feature work then fits into this structure through a [technical design](technical-design.md).

**When to use.**

- Initialising the project.
- Adding a module.
- Changing the structure, the module list or a cross-cutting decision (`architecture.12`).

For a change that fits the existing structure, use [technical-design.md](technical-design.md) instead.

**Save as.** `architecture-design.md` in the work item folder. Once accepted, update the context files listed in its last section (`documentation.8`).

**How to fill it in.**

- Copy the block below into the file named in **Save as**, and replace every `<placeholder>`.
- Keep every heading. If a section does not apply, write "None" and say why.
- Don't guess. Record what you find in the repository, with the file it comes from. A project decision that isn't recorded becomes a `Q-n` for the user; you don't make it here.
- Record as an ADR, with [adr.md](adr.md), each choice the rules mark "(ADR)" that applies, and any choice the user asks to compare options for ([rules README](../../rules/README.md#project-decisions)). Other choices are rows with their source.
- Use the IDs and severity scale in `.agents/roles/orchestrator.md`, and cite rules by ID, for example `domain-boundaries.5`.

## Template

````markdown
# Architecture design: <application or module name>

- Work item: <YYYYMMDD-slug>
- Scope: Whole application | Module <name> | Cross-cutting concern <name>
- Status: Draft | Accepted at G2 on <date> | Accepted by <user> on <date>

## Drivers
<The product goals, NFRs and constraints this structure must serve. Cite `product-context.md`, `known-constraints.md` and NFR-n.>

## Current state
<Add a row for every other kind of fact the survey finds, such as the database, Node version, tests, CI and environments. For a new app, one row: "No code yet". Name only sources that exist.>

| Item | Found | Source |
| --- | --- | --- |
| PHP version | <version> | composer.json |
| Laravel version | <version> | composer.lock |
| Key packages | <name and version> | composer.lock, and the Node lock file if there is one (package-lock.json, yarn.lock or pnpm-lock.yaml) |
| Existing patterns | <where business logic lives, how responses are shaped> | <files> |

## Stack decisions
Each row matches a Project decisions entry in a rule file. Leave none blank: give the choice with its source (its ADR where one is written), `N/A: not used yet`, or the open `Q-n`.

| Decision | Choice | ADR or Q-n | Recorded in |
| --- | --- | --- | --- |
| Tenancy model and package | | | technology-stack.md, architecture-context.md |
| Tenant identification (domain, subdomain, path, header) | | | architecture-context.md |
| Authentication stack, per user type | | | technology-stack.md |
| Roles and permissions mechanism | | | technology-stack.md |
| Frontend stack (Blade, Livewire, Inertia) | | | technology-stack.md |
| Filament version and panels | | | technology-stack.md |
| Queue driver, Horizon | | | technology-stack.md |
| Cache and session stores | | | technology-stack.md |
| Broadcasting driver | | | technology-stack.md |
| File storage | | | technology-stack.md |
| Billing provider | | | technology-stack.md |
| AI provider | | | technology-stack.md |
| Octane | | | technology-stack.md |
| Test framework | | | technology-stack.md |
| Hosting, environments and secret store | | | technology-stack.md |

## Layers and structure
<Where business logic lives (`architecture.4`), the namespaces and directories, and which way dependencies point. This becomes `repository-map.md`.>

## Modules
| Module | Owns (entities, tables) | Public API (actions, events, contracts) | Depends on |
| --- | --- | --- | --- |
| <module> | <entities> | <public API> | <modules> |

<Editable component view of module dependencies, including public interfaces. Check for cycles (`domain-boundaries.9`). Reuse a verified existing view if unchanged.>

## Architecture diagrams
<Link the component view above. Add affected class, sequence, state machine, ER and deployment views with the relevant decisions and boundaries. For each view, give a title, current or proposed status, editable source or stable reference, text explanation and local validation evidence with tool version and revision or digest. Group excluded views with reasons.>

## Tenancy
- Model: <single database with tenant column | database per tenant | schema per tenant>
- Central data: <entities shared by all tenants>
- Tenant-owned data: <entities, or "everything in modules X, Y">
- Tenant context in jobs, caches, files, broadcasts, search and AI: <how each one is scoped (`tenancy.md`)>

## Data
<Main entities and their owning modules, public identifier type, money and time conventions (`database.10`, `database.11`), retention and deletion.>

## Async work
<Queue connections and their purposes, Horizon, scheduled tasks, and how the tenant context is restored (`queues.md`).>

## Integrations and AI
| Provider | Purpose | Direction (outbound calls, inbound webhooks) | Credentials (per app or per tenant) |
| --- | --- | --- | --- |

## Realtime
<Driver, channel naming and authorization, or "None".>

## Security
- User types and how each authenticates: <tenant users, central admins, API clients>
- Authorization model: <policies, roles, super-admin handling>
- Data classes in use: <from `security.1`>
- Secrets: <store per environment>
- Threat model: <link, where `security.23` applies>

## Observability
<Logs and their context, error reporting, health checks, metrics and alerts (`observability.md`).>

## Deployment topology
<Environments, app servers, workers, scheduler, WebSocket server, shared stores (`deployment.12`).>

## Non-functional requirements
| NFR | How met |
| --- | --- |
| NFR-<n> | <approach> |

## Risks
| Risk | Mitigation |
| --- | --- |

## Decisions
<ADR-n entries, from adr.md.>

## Context updates after acceptance
- [ ] `.agents/context/architecture-context.md`
- [ ] `.agents/context/technology-stack.md`
- [ ] `.agents/context/domain-map.md`
- [ ] `.agents/context/repository-map.md`
- [ ] `.agents/context/decision-index.md`

## Open questions
- Q-<n>: <question>
````

## Checks before handoff

- Check the applicable views, traceability and specific exclusions against [visual modeling](../../rules/visual-modeling.md). Report missing syntax evidence.

- Every row in Stack decisions has a choice with its source, an ADR for each decision the rules mark "(ADR)" that applies, `N/A: not used yet`, or an open `Q-n`.
- Every module has an owner, a public API and its dependencies, and the dependencies have no cycles.
- Every entity is placed as tenant-owned or central.
- Every NFR has an approach.
- The context files to update are listed.

## Related

- [Diagram review](../../checklists/diagram-review.md) and [design diagrams](../../skills/design-diagrams/SKILL.md).

- Role: `.agents/roles/software-architect.md`
- Templates: [technical-design.md](technical-design.md), [adr.md](adr.md), [threat-model.md](threat-model.md)
- Rules: `architecture.md`, `domain-boundaries.md`, `tenancy.md`, `documentation.md`
