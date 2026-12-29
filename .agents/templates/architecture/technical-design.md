---
name: technical-design
description: How one change fits into the existing application - components, data model, interfaces, async work, cross-cutting concerns, dependencies, rollout, risks and ADRs, with every acceptance criterion mapped. Filled in as the work item's architecture.md.
filled_by: [software-architect]
output: architecture.md
---

# Technical design

Shows how a change will be built inside the existing structure. engineering-planner turns it into tasks, and the orchestrator checks it at gate G2.

**When to use.** Every Feature work item, and Refactor work items that change structure. If the change alters the structure itself, also fill in an [architecture design](architecture-design.md).

**Save as.** `architecture.md` in the work item folder. The orchestrator, the gates and the other roles look for that file name.

**How to fill it in.**

- Copy the block below into the file named in **Save as**, and replace every `<placeholder>`.
- Keep every heading. If a section does not apply, write "None" and say why.
- Don't guess. Survey the code first, and name the files you found things in. A project decision that isn't recorded becomes a `Q-n`; you don't make it here.
- Use the IDs and severity scale in `.agents/roles/orchestrator.md`, and cite rules by ID, for example `events.5`.

## Template

````markdown
# Technical design: <title>

- Work item: <YYYYMMDD-slug>
- Inputs: brief.md, requirements.md, design.md (if the UI changes)
- Status: Draft | Accepted at G2 on <date>

## Current state
<PHP and Laravel versions, key packages, and the existing patterns this change must follow. Name the files.>

## Overview
<Summarize the design and the key decision each applicable diagram explains.>

## Design diagrams
<Class, sequence, state machine and component views as triggered. Include the deployment view for topology changes. Trace contracts, guards and failure behavior to ACs or decisions. For each view, give a title, current or proposed status, editable source or stable reference, text explanation and local validation evidence with tool version and revision or digest. Group excluded views with reasons.>

## Components
| Component | Type (action, model, policy, controller, Livewire, Filament resource, job, listener, client) | New / Changed | Module | Responsibility |
| --- | --- | --- | --- | --- |

## Data model outline
| Entity | Relationships | Owning module | Tenant-owned or central | Lifecycle (created, archived, deleted, retained) |
| --- | --- | --- | --- | --- |

<For schema changes, include the database engineer’s ER diagram with ownership, keys, deletion behavior and cardinality. Record its validation evidence.>

## Database changes
<Migrations needed, whether each one is compatible with the code still running during the deploy (`database.4`), lock risk on large tables (`database.5`), and backfills.>

## Interfaces
| Method | Route | Purpose | Request | Response | Errors |
| --- | --- | --- | --- | --- | --- |

<A new or changed API needs an API contract (`api.13`): link it here.>

## Events
| Event | Published by | Consumed by | Contract |
| --- | --- | --- | --- |

<An event consumed by another module needs an event contract (`events.11`): link it here.>

## Async work
| Job / listener / schedule | Trigger | Queue | Idempotent how | Tenant context restored how |
| --- | --- | --- | --- | --- |

## Cross-cutting concerns
- Authorization: <policies and abilities>
- Tenancy: <how each query, job, cache key, file and broadcast is scoped>
- Validation: <Form Requests and where business rules are enforced>
- Caching: <keys, including tenant, and invalidation>
- Logging and audit: <what is logged, and audit entries>
- Feature flag: <name, owner and removal task, or none (`architecture.14`)>

## Integrations and AI
<Providers, timeouts, retries, webhooks and failure behaviour. For AI: the service boundary, data sent, output validation and fallback.>

## Non-functional requirements
| NFR | How met |
| --- | --- |
| NFR-<n> | <approach> |

## Dependencies
| Package | Why | Maintenance | Licence | Alternatives | ADR |
| --- | --- | --- | --- | --- | --- |

## Threat model
<Link it if `security.23` applies; otherwise say why it doesn't.>

## Rollout
<Order of deploys, migrations and flags; backward compatibility; anything devops-engineer must prepare.>

## Risks
| Risk | Mitigation |
| --- | --- |

## AC coverage
| AC | Components or interfaces |
| --- | --- |
| AC-<n> | <component> |

## Decisions
<ADR-n entries, from adr.md.>

## Open questions
- Q-<n>: <question>
````

## Checks before handoff

- Check the applicable views, traceability and specific exclusions against [visual modeling](../../rules/visual-modeling.md). Report missing syntax evidence.

- Every AC is covered by a component or an interface.
- Every NFR has a stated approach.
- Every significant choice has an ADR that names at least one alternative.
- No new package appears without a recorded justification.
- A new or changed API has an API contract, and an event consumed by another module has an event contract.
- A threat model is linked, or the reason it isn't needed is given.

## Related

- [Diagram review](../../checklists/diagram-review.md) and [design diagrams](../../skills/design-diagrams/SKILL.md).

- Role: `.agents/roles/software-architect.md`
- Templates: [architecture-design.md](architecture-design.md), [adr.md](adr.md), [api-contract.md](api-contract.md), [event-contract.md](event-contract.md), [threat-model.md](threat-model.md)
- Rules: `architecture.md`, `domain-boundaries.md`, `tenancy.md`, `database.md`, `events.md`, `queues.md`, `security.md`
