---
name: performance-review
description: Checks that a change stays fast as data and tenants grow - recorded budgets, N+1 and unbounded queries, pagination, chunking, aggregates and indexes, tenant-safe caching, slow work off the request path, production optimisation, frontend weight, Octane memory and measured results.
used_by: [code-reviewer, software-architect, backend-engineer, database-engineer, frontend-engineer]
used_in: Code review of queries, caching and hot paths; design review against budgets
---

# Performance review

Checks a change for the problems that only show up with real data volumes and many tenants. Every judgement is backed by a measurement or a query plan, never a feeling.

**When to use.**

- Code review of changes to queries, lists, caching, jobs or pages that load a lot of data.
- Design review against the recorded budgets.

**How to use.**

- Mark every item Yes, No or N/A. An N/A needs a reason.
- Yes means you saw the evidence yourself: the code, the query log, `EXPLAIN` output or measurements. The author's report is not evidence.
- Every No is a finding (`CR-n`), with the severity of the rule it breaks. A cache key that could serve one tenant's data to another is at least High (`performance.md`).
- Record the result in the review: `performance-review: <a> yes, <b> N/A (items and reasons), <c> no (finding IDs)`.

## Checklist

### Budgets

- [ ] **1.** The change meets the recorded budgets and its NFRs. If no budget is recorded, a `Q-n` is raised; none is invented (`performance.1`).

### Queries

- [ ] **2.** No N+1 queries. Relationships are eager-loaded, and strict mode is on outside production (`performance.2`, `database.14`).
  Check: the query log for a list page with many rows.
- [ ] **3.** Lists are paginated, with cursor pagination for large or infinite lists. There is no `->get()` or `->all()` without limits on growing tables (`performance.3`, `api.8`).
- [ ] **4.** Large datasets are processed with `chunkById()`, `lazyById()` or `cursor()` (`performance.4`). Large jobs are split (`queues.11`).
- [ ] **5.** Counts and sums use aggregates such as `withCount()` and `withSum()` (`performance.5`).
- [ ] **6.** Wide tables are selected by column, and filter and sort columns are indexed (`performance.6`, `database.9`).
  Check: `EXPLAIN` for new queries on large tables.
- [ ] **7.** No queries inside views, loops, accessors used in lists, or Filament column callbacks (`performance.7`, `frontend.15`, `filament.13`).

### Caching

- [ ] **8.** Cached reads have an explicit TTL, are invalidated on write, and have a documented owner (`performance.8`).
- [ ] **9.** Cache keys include the tenant ID, and the user ID when content depends on permissions. No user-specific response is cached for others (`performance.9`, `tenancy.13`).
- [ ] **10.** Cache tags are used only if the recorded store supports them (`performance.10`).

### Request path

- [ ] **11.** Slow work is queued. External calls that must stay in the request have tight timeouts (`performance.11`, `architecture.10`, `integrations.3`).
- [ ] **12.** High-frequency broadcasts are throttled or combined (`realtime.10`). AI calls have token caps and per-tenant budgets (`ai-safety.17`).

### Production and runtime

- [ ] **13.** Production deploys cache config, routes, views and events, install with `--optimize-autoloader --no-dev`, and run with OPcache (`performance.12`).
- [ ] **14.** Frontend performance rules are met. Heavy widgets and components load lazily (`performance.13`).
- [ ] **15.** On Octane: no request state in long-lived objects, and memory doesn't grow across requests (`performance.14`, `architecture.15`).

### Measuring

- [ ] **16.** Any optimisation was measured, with the before and after numbers in `implementation.md` (`performance.15`).
- [ ] **17.** If the project requires it, the critical paths were load-tested at the recorded scale before a major release (`performance.16`).

### Shared capacity

- [ ] **18.** With read replicas, the connection is `sticky`, and reads that must see the latest data, such as balances and permissions, go to the primary (`database.26`).
- [ ] **19.** One tenant's bulk or long-running work can't hold up the others: it has its own queue or a per-tenant limit (`queues.20`), and per-tenant quotas apply as recorded (`performance.17`).

## Related

- Rules: `performance.md`, `database.md`, `queues.md`
- Checklists: [database-migration.md](database-migration.md), [frontend-review.md](frontend-review.md)
