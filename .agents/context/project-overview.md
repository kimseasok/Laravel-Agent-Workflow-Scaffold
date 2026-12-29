---
name: project-overview
description: What the product is, who it is for, where it stands, and who approves the work. The first file any agent reads.
status: template
maintained_by: [product-manager, software-architect, technical-writer]
last_updated: <YYYY-MM-DD>, <work-item>
---

# Project overview

The short version of this project, for any agent or person starting work on it. Details live in the other context files; this one points to them.

## How to fill it in

- While `status` is `template`, nothing in this file is decided. Agents treat every entry as unknown, and raise a `Q-n` instead of choosing.
- [project-initialization](../workflows/project-initialization.md) fills this file in, from the code and from an approved PRD if [product discovery](../workflows/product-discovery.md) was done. Set `status` to `draft` when it is filled in, and to `approved` when the user approves it in step 10.
- Every value has a source: a file in the repository, a durable PRD or ADR link with its work item ID, or the user's decision (`User, <YYYY-MM-DD>, <work-item>`).
- A value nobody has decided is `Open: <work-item>/Q-n`. Never guess a value.
- When a fact here changes, update this file in the same change (`documentation.8`), and update `last_updated`.

## The product

| Item | Value | Source |
| --- | --- | --- |
| Product name | <value> | <source> |
| What it is, in one paragraph | <value> | <source> |
| Who it is for | <value; details in product-context.md> | <source> |
| The problem it solves | <value> | <source> |
| Stage: idea, first release in progress, live, or other | <value> | <source> |

## The application

| Item | Value | Source |
| --- | --- | --- |
| Existing Laravel application, or new | <value> | <`composer.json`, or "no code yet"> |
| Repository | <host and name> | <source> |
| Live environments | <value; details in technology-stack.md> | <source> |

## Delivery planning

For a GitLab backlog set Planning source to `external`. Begin Planning agreement with `GitLab` followed by a space and the exact HTTPS project URL without a trailing slash. Record or link the owner, visible scope, feature checks, work limits, backlog order, sprint mapping and handoff agreement. If GitLab only hosts code keep the team's existing planning source. See [manage-gitlab](../skills/manage-gitlab/SKILL.md).
Confirm with the user during initialization. Keep the first two values as plain text. For simple work offer `on-demand` with `none`. Other modes require a source. For an external tracker include the approved locator and field mapping in the agreement. For a repository plan use a relative JSON path under `docs/`. The [planning workflow](../workflows/project-management.md) defines when to update it.

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| Delivery mode | <on-demand, kanban, sprint or hybrid> | <source> | `project-planning` |
| Planning source | <none, external or docs/project/plan.json> | <source> | `project-planning` |
| Planning agreement | <owner, access, cadence, team, units, reserve and work limits as applicable, or N/A with reason> | <source> | `project-planning` |

## Current goals

| Goal | Measure | Source |
| --- | --- | --- |
| <goal> | <how success is measured> | <source> |

Out of scope for now: <list, with source>

## Who approves

| Decision | Who | Source |
| --- | --- | --- |
| Scope (gate G1) and release (gate G6) | <name or team; the user, by default (`.agents/roles/orchestrator.md`)> | <source> |
| Accepting known risks | <name or team> | <source> |
| Spending money, and choosing paid services | <name or team> | <source> |

## Where to read next

| For | Read |
| --- | --- |
| Users, plans and product rules | [product-context.md](product-context.md) |
| Structure and conventions | [architecture-context.md](architecture-context.md) |
| Versions, packages and services | [technology-stack.md](technology-stack.md) |
| Domain terms | [domain-glossary.md](domain-glossary.md) |
| Modules and what they own | [domain-map.md](domain-map.md) |
| Directories, namespaces and git | [repository-map.md](repository-map.md) |
| Versions shipped and freeze periods | [current-release.md](current-release.md) |
| Budgets, limits and obligations | [known-constraints.md](known-constraints.md) |
| Accepted decisions | [decision-index.md](decision-index.md) |
| Where documents live | [documentation-index.md](documentation-index.md) |
| Brand, components and UI patterns | [design-system.md](design-system.md) |
