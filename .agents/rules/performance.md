---
name: performance
description: How the application stays fast as data and tenants grow - recorded budgets, query discipline, pagination, caching with tenant-safe keys, keeping slow work off the request path, production optimisation, Octane state rules and measuring before optimising.
applies_to: [business-analyst, software-architect, database-engineer, backend-engineer, frontend-engineer, integration-engineer, ai-engineer, code-reviewer, devops-engineer]
---

# Performance

How the application stays fast as data and the number of tenants grow.

**How to read these rules.**

- MUST and MUST NOT are mandatory; breaking one is a finding.
- SHOULD is the default; deviate only with a reason recorded in the work item's `status.md` or in an ADR.
- A rule with neither MUST nor SHOULD is a MUST.
- Cite a rule by its ID, for example `performance.4`.
- These rules override the defaults in `.agents/roles/`.

**Severity of violations.** Medium by default. High for N+1 queries or unbounded queries on growing tables, and for cache keys that could serve one user's or tenant's data to another. *(Critical if they actually do.)*

## Project decisions

| Decision | Record in |
| --- | --- |
| Performance budgets, for example p95 latency per type of endpoint, and page weight | `.agents/context/known-constraints.md` |
| Expected scale: tenants, users, and rows in the largest tables | `.agents/context/known-constraints.md` |
| Cache store, and whether it supports tags | `.agents/context/technology-stack.md` |
| Whether the app runs on Octane | `.agents/context/technology-stack.md` |
| CDN for assets, and whether load testing is required before major releases | `.agents/context/technology-stack.md` |
| Per-tenant quotas: what is limited, and to how much (`performance.17`) | `.agents/context/known-constraints.md` |

## Rules

### Budgets

- **performance.1** New features MUST meet the recorded budgets, and their non-functional requirements in `requirements.md`. Where no budget is recorded, raise a `Q-n` rather than invent one.

### Queries

- **performance.2** No N+1 queries. Eager-load relationships (`with()`, `load()`, `loadMissing()`), and keep strict mode on outside production (`database.14`). *(High.)*
- **performance.3** Lists MUST be paginated. Use cursor pagination for large or infinite lists. Never call `->get()` or `->all()` without limits on tables that grow.
- **performance.4** Process large datasets with `chunkById()`, `lazyById()` or `cursor()`, never by loading everything into memory.
- **performance.5** Use `withCount()`, `withSum()` and similar aggregates, instead of loading relationships just to count them.
- **performance.6** Select only the columns you need from wide tables. Index columns used to filter and sort (`database.9`).
- **performance.7** No queries inside Blade views, loops, accessors used in lists, or Filament column callbacks (`filament.13`).

### Caching

- **performance.8** Cache expensive reads with an explicit TTL. Invalidate the cache when the underlying data is written. Every cache entry has a clear owner, documented in the code that writes it.
- **performance.9** Cache keys MUST include the tenant ID (`tenancy.13`), and the user ID when the content depends on permissions. Never cache a response containing user-specific or permission-specific data under a shared key. *(Critical if data leaks.)*
- **performance.10** Use cache tags only if the recorded cache store supports them.

### The request path

- **performance.11** Slow work leaves the request path (`architecture.10`, `queues.md`). External calls that must stay in the request have tight timeouts (`integrations.3`).

### Production optimisation

- **performance.12** Production deploys MUST:
  - cache config, routes, views and events (`deployment.md`);
  - install with `--optimize-autoloader --no-dev`;
  - run with OPcache enabled.

### Frontend

- **performance.13** Follow the frontend performance rules (`frontend.15` to `frontend.17`). Heavy dashboard widgets and Livewire components SHOULD load lazily.

### Octane

Applies only if the app runs on Octane.

- **performance.14** Follow `architecture.15`, and test under Octane before release. Memory growth across requests is a defect.

### Measuring

- **performance.15** Measure before optimising: use `EXPLAIN`, query logs, Pulse or Telescope locally, or profiling. Record the before and after numbers in `implementation.md`.
- **performance.16** If the project requires it, load-test the critical paths before major releases, at the recorded scale.
- **performance.17** Per-tenant quotas SHOULD limit what one tenant can use at once, as recorded: API calls, exports, imports and other heavy work, so that one tenant can't slow the app for the others (`queues.20`).

## How to check

- Run the feature with realistic data volumes, with strict mode on, and confirm the query count does not grow with the number of rows.
- Check the diff's cache keys for tenant and user scoping.
- Work through `.agents/checklists/performance-review.md`.

## Related

- Rules: `database.md`, `queues.md`, `frontend.md`, `filament.md`, `tenancy.md`, `deployment.md`
- Checklist: `.agents/checklists/performance-review.md`
