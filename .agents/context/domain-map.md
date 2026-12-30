---
name: domain-map
description: The modules, what each owns, their public APIs, the allowed dependencies between them, the events that cross module boundaries, and whether each model is central or tenant-owned.
status: template
maintained_by: [software-architect]
last_updated: <YYYY-MM-DD>, <work-item>
---

# Domain map

The application's modules and how they relate. A class, table, route or resource belongs to one module here, or to the shared area (`architecture.1`, `domain-boundaries.1`). Directories and namespaces are in [repository-map.md](repository-map.md).

## How to fill it in

- While `status` is `template`, nothing in this file is decided. Agents treat every entry as unknown, and raise a `Q-n` instead of choosing.
- [project-initialization](../workflows/project-initialization.md) fills this file in from the code, and from the user's decisions. Set `status` to `draft` when it is filled in, and to `approved` when the user approves it.
- Every entry has a source: a file in the repository, a durable ADR link from [decision-index.md](decision-index.md), or the user's decision (`User, <YYYY-MM-DD>, <work-item>`).
- A value nobody has decided is `Open: <work-item>/Q-n`. Never guess.
- Adding, splitting, merging or renaming a module, or adding a dependency between modules, needs an ADR (`domain-boundaries.13`). Update this file in the same change (`documentation.8`), and update `last_updated`.

## Modules

| Module | What it owns: entities and tables | Public API: actions, events and contracts, as its README declares | Source |
| --- | --- | --- | --- |
| <module> | <value> | <value; see the module README> | <source> |
| Shared area | <cross-cutting code that belongs to no module; its location is in repository-map.md> | <value> | <source> |

Rules: `domain-boundaries`. Only the owning module creates migrations for its tables, and no other module writes to them (`domain-boundaries.3`, `domain-boundaries.5`).

## Allowed dependencies

Every dependency between modules is listed here, and they form no cycle (`domain-boundaries.8`, `domain-boundaries.9`). Cross-module foreign keys follow these dependencies only (`domain-boundaries.7`).

| From module | Depends on | What it uses | ADR | Source |
| --- | --- | --- | --- | --- |
| <module> | <module> | <public actions, queries or events> | <ADR ID and durable link> | <source> |

## Events between modules

Each event that another module consumes is a contract, documented with [event-contract](../templates/architecture/event-contract.md) (`events.11`).

| Event | Published by | Consumed by | Contract | Source |
| --- | --- | --- | --- | --- |
| <EventName> | <module> | <modules> | <durable link to the approved event contract> | <source> |

## Models: central or tenant-owned

Every model is classified, here or in code (`tenancy.1`). An unclassified model is a finding.

| Model | Module | Central or tenant-owned | How it is marked in code | Source |
| --- | --- | --- | --- | --- |
| <Model> | <module> | <value> | <for example a trait or interface, or "listed here only"> | <source> |

Rules: `tenancy`.
