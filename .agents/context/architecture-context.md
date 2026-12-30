---
name: architecture-context
description: The project's structural decisions and conventions - business operation pattern, modules, events and queues, tenancy, identity and access, data, API conventions, admin panels, deploy mode and security headers.
status: template
maintained_by: [software-architect]
last_updated: <YYYY-MM-DD>, <work-item>
---

# Architecture context

How this application is structured, and the conventions every change follows. The rule files defer these choices to this file. Versions and packages are in [technology-stack.md](technology-stack.md); modules and their dependencies are in [domain-map.md](domain-map.md).

## How to fill it in

- While `status` is `template`, nothing in this file is decided. Agents treat every entry as unknown, and raise a `Q-n` instead of choosing.
- [project-initialization](../workflows/project-initialization.md) fills this file in from the code, and from the user's decisions. Decisions that need options compared go through [architecture-design](../workflows/architecture-design.md). Set `status` to `draft` when it is filled in, and to `approved` when the user approves it.
- Every value has a source: a file and line in the repository, a durable ADR link from [decision-index.md](decision-index.md), or the user's decision (`User, <YYYY-MM-DD>, <work-item>`).
- A value nobody has decided is `Open: <work-item>/Q-n`. A choice that doesn't apply is `N/A: <reason>`, for example "N/A: no Filament". Never guess a value.
- Where a rule sets a default, the entry says so. The default holds until a different value is recorded here.
- The Rules column names the rule files that depend on each entry, in `.agents/rules/`.
- A change to a recorded decision needs an ADR (`architecture.12`). Update this file in the same change (`documentation.8`), and update `last_updated`.

## Structure

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| Pattern for business operations. Default: one action class per operation (`architecture.4`) | <value> | <source> | `architecture` |
| How modules are implemented: plain namespaces under `app/`, or a modules package | <value> | <source> | `domain-boundaries` |
| How a module is registered in the application | <value> | <source> | `domain-boundaries` |
| Event transport. Default: Laravel's in-process events with queued listeners | <value> | <source> | `events` |
| Listener registration: automatic discovery or explicit | <value> | <source> | `events` |
| Whether a transactional outbox is used for events that must not be lost | <value> | <source> | `events` |

### Queues

| Queue | Priority | What goes on it | Source |
| --- | --- | --- | --- |
| <name> | <value> | <value> | <source> |

Rules: `queues`. A job names its queue unless it belongs on the default queue (`queues.8`).

## Tenancy

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| Tenancy model: single database with a tenant key, or a database (or schema) per tenant | <value> | <source> | `tenancy`, `database` |
| How a tenant is identified: subdomain, domain, path or the user's current tenant | <value> | <source> | `tenancy` |
| Whether a user can belong to more than one tenant | <value> | <source> | `tenancy` |
| How one tenant's bulk or long-running work is kept from holding up the others: its own queue, or per-tenant limits (`queues.20`) | <value> | <source> | `queues`, `performance` |

### Code allowed to bypass tenant scoping

Only the code listed here may bypass tenant scoping (`tenancy.5`): tenancy plumbing (identifying the tenant, finding the tenant for an inbound or billing webhook, provisioning and deleting tenants, pruning, and listing a user's tenants at login and in the tenant switcher) and the central admin area. Each occurrence in code carries a comment pointing to its entry here. Anything else that bypasses scoping is a Critical finding.

| Path or class | Why it needs to bypass scoping | Test that guards it | Source |
| --- | --- | --- | --- |
| <path> | <reason> | <test file and test name> | <source> |

## Identity and access

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| Guards and user types (for example tenant users and central admins), and whether they share a session | <value> | <source> | `authentication` |
| SSO (Socialite or SAML), and whether a tenant can enforce it | <value> | <source> | `authentication` |
| Permission naming convention | <value> | <source> | `authorization` |
| Who counts as a super admin, and where that bypass applies | <value> | <source> | `authorization` |
| Whether tenants connect their own accounts to integrations (per-tenant OAuth or API keys) | <value> | <source> | `integrations` |
| The billable entity: the tenant, or the user | <value> | <source> | `billing` |

## Data

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| Primary key type (auto-increment, ULID or UUID), and whether URLs and APIs expose a separate public ID | <value> | <source> | `database` |
| Mass-assignment convention: `$fillable` or `$guarded` | <value> | <source> | `database` |
| Soft-delete policy: which data must be restorable | <value> | <source> | `database` |
| Whether `Model::automaticallyEagerLoadRelationships()` is used, and where. Default: not used (`database.14`) | <value> | <source> | `database` |

## API conventions

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| Versioning scheme (for example a `/api/v1` prefix) | <value> | <source> | `api` |
| JSON key casing. Default: snake_case, matching Eloquent attributes | <value> | <source> | `api` |
| Error format for errors other than validation | <value> | <source> | `api` |
| Pagination style per endpoint type: page-based or cursor | <value> | <source> | `api` |
| How long idempotency keys are kept (`api.9`) | <value> | <source> | `api` |
| Allowed CORS origins, per environment. Never `*` together with credentials (`api.10`) | <value> | <`config/cors.php`, or the user's decision> | `api`, `security` |

How API clients authenticate is recorded in [technology-stack.md](technology-stack.md).

## Admin panels

One row for each Filament panel, or `N/A: no Filament`.

| Panel ID | Path | Who it is for | Guard | Filament tenancy: tenant model and ownership relationship, or none | Source |
| --- | --- | --- | --- | --- | --- |
| <id> | <path> | <for example central admins, or tenant users> | <guard> | <value> | <source> |

Rules: `filament`.

## Delivery and security

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| Zero-downtime deploys, or maintenance mode | <value> | <source> | `deployment` |
| Security-header policy (CSP and others), and where it is set: the app or the web server | <value> | <source> | `security` |
| The app's hosts per environment, how a tenant's custom domain is verified before it is trusted, and the trusted proxy addresses (`security.25`, `security.26`) | <value> | <source> | `security` |
