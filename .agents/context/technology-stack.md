---
name: technology-stack
description: Versions, packages, drivers, services and tools - runtime, application packages, frontend, code quality and tests, environments and operations, integrations, and every installed package with the ADR that approved it.
status: template
maintained_by: [software-architect, devops-engineer]
last_updated: <YYYY-MM-DD>, <work-item>
---

# Technology stack

What this application runs on and is built with. Agents read versions and packages here instead of assuming them, and check them against `composer.lock` and `package-lock.json` when it matters.

## How to fill it in

- While `status` is `template`, nothing in this file is decided. Agents treat every entry as unknown, and raise a `Q-n` instead of choosing.
- [project-initialization](../workflows/project-initialization.md) fills this file in. For an existing app, read each value from the code: `composer.json`, `composer.lock`, `package.json`, `config/` and the CI files. For a new app, the values come from the user's decisions. Set `status` to `draft` when it is filled in, and to `approved` when the user approves it.
- Every value has a source: a file and line in the repository, a durable ADR link from [decision-index.md](decision-index.md), or the user's decision (`User, <YYYY-MM-DD>, <work-item>`).
- A value nobody has decided is `Open: <work-item>/Q-n`. A choice that doesn't apply is `N/A: <reason>`, for example "N/A: no realtime features". Never guess a value.
- The Rules column names the rule files that depend on each entry, in `.agents/rules/`.
- When a package, version, driver or tool changes, update this file in the same change (`documentation.8`), and update `last_updated`.

## Runtime

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| PHP version | <value> | <source> | `architecture`, `coding-standards` |
| Laravel version | <value> | <source> | `architecture` |
| Whether the app runs on Laravel Octane | <value> | <source> | `architecture`, `performance` |
| Database engine and version in production | <value> | <source> | `database` |
| Whether read replicas are used (`database.26`) | <value> | <source> | `database` |
| Cache store, and whether it supports tags | <value> | <source> | `performance` |
| Session store: database, Redis, cookie or other | <value> | <source> | `authentication`, `performance` |
| File storage disks: which disk holds user uploads, whether it is private, and how files are served | <value> | <source> | `security`, `tenancy` |
| Queue driver: Redis, database, SQS or other | <value> | <source> | `queues` |
| Whether Horizon is used | <value> | <source> | `queues` |
| Default tries, backoff and timeout for queue workers and Horizon, which a job may rely on instead of setting its own (`queues.3`) | <value> | <source> | `queues` |
| Broadcasting driver: Reverb, Pusher, Ably or other | <value> | <source> | `realtime` |

## Application packages

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| Tenancy implementation: a package (name and version), Filament panel tenancy, custom code, or a combination | <value> | <source> | `tenancy` |
| Auth stack: Breeze, Jetstream, Fortify, Filament's panel auth, custom on Laravel's auth, or a combination per area | <value> | <source> | `authentication` |
| API authentication: Sanctum tokens, Sanctum SPA cookies, Passport (OAuth2), or none | <value> | <source> | `authentication`, `api` |
| Roles and permissions mechanism: policies with simple roles, a permissions package (name and version), or a Filament plugin built on one | <value> | <source> | `authorization` |
| Feature-flag mechanism | <value> | <source> | `architecture` |
| Protection against automated sign-up and invitation abuse: a challenge, limits per IP and per tenant, or other (`authentication.23`) | <value> | <source> | `authentication` |
| Billing provider, and how it is integrated (for example Laravel Cashier, or a direct SDK) | <value> | <source> | `billing` |
| AI providers and models, and the SDK or package used | <value> | <source> | `ai-safety` |

## Frontend

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| Customer-facing stack: Blade, Livewire (version), or Inertia with Vue or React | <value> | <source> | `frontend` |
| CSS framework and version; component library or design system, and where it lives. What the design system contains is in design-system.md | <value> | <source> | `frontend` |
| Whether the UI is localised. The locales are in product-context.md | <value> | <source> | `coding-standards`, `frontend` |
| Filament major version, read from `composer.lock` | <value> | <source> | `filament` |
| Approved third-party Filament plugins | <value> | <source> | `filament` |
| Realtime client library (for example Laravel Echo) | <value> | <source> | `realtime` |
| JavaScript or TypeScript; ESLint and Prettier configuration | <value> | <source> | `coding-standards` |
| CDN for assets | <value> | <source> | `performance` |

## Code quality and tests

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| Formatter, and where its configuration lives (for example Pint with `pint.json`) | <value> | <source> | `coding-standards` |
| Whether files declare `strict_types=1` | <value> | <source> | `coding-standards` |
| Static analysis tool and level (for example Larastan level N) | <value> | <source> | `coding-standards` |
| The tool that enforces module boundaries (Pest architecture tests, Deptrac or other) | <value> | <source> | `domain-boundaries` |
| Pest or PHPUnit | <value> | <source> | `testing` |
| Test database engine, locally and in CI | <value> | <source> | `testing` |
| Browser testing tool, if any (Dusk, a Pest browser plugin or other) | <value> | <source> | `testing` |
| JavaScript test runner, if any | <value> | <source> | `testing` |
| Whether load testing is required before major releases | <value> | <source> | `performance` |

## Environments and operations

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| Environments (for example local, staging, production), and how changes are promoted between them | <value> | <source> | `deployment` |
| Hosting and deployment platform, and where its configuration lives, including worker counts and timeouts per queue, and how the WebSocket server is hosted | <value> | <source> | `deployment`, `queues`, `realtime` |
| Secret store per environment | <value> | <source> | `deployment` |
| Where logs go, and in what format, per environment | <value> | <source> | `observability` |
| Error-tracking service, if any | <value> | <source> | `observability` |
| Mail sending domains with SPF, DKIM and DMARC, and how bounces and complaints are processed (`security.30`) | <value> | <source> | `security` |
| Metrics, APM and uptime tooling (for example Pulse, or an external service) | <value> | <source> | `observability` |

## Delivery

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| CI service, and where its pipeline configuration lives | <value> | <source> | `deployment`, `git` |
| Standard deploy pipeline: the steps every deploy runs, and its default rollback, with the date the rollback was last tested. A release's `deployment.md` names only what goes beyond it | <value> | <source> | `deployment` |

## Integrations

One row for each external provider, or `N/A: no integrations`.

| Provider | Used for | API version | Client: official SDK, or Laravel's HTTP client | Source |
| --- | --- | --- | --- | --- |
| <provider> | <value> | <value> | <value> | <source> |

Rules: `integrations`.

## Installed packages

Every direct Composer and npm dependency. A dependency added after initialization needs an accepted ADR (`architecture.11`); for one that was already installed when this file was first filled in, write "existing".

| Package | Version constraint | Why it is used | ADR | Source |
| --- | --- | --- | --- | --- |
| <vendor/package> | <constraint> | <value> | <ADR ID and durable link, or "existing"> | <`composer.json` or `package.json`> |
