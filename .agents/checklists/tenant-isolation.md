---
name: tenant-isolation
description: Checks that one tenant can never read, change, reference or infer another tenant's data - classification and context, automatic scoping, input IDs, schema, jobs, caches, files, schedules, mail, AI, channels, webhooks, Filament, tokens, central admin access, tenant lifecycle and cross-tenant tests.
used_by: [code-reviewer, security-reviewer, software-architect, test-engineer, qa-engineer]
used_in: Code review and security review of tenant-owned data; security-audit and qa-audit; threat models
---

# Tenant isolation

A tenant isolation failure is Critical (`tenancy.md`), so this list is checked for every change that touches tenant-owned data. Items marked "single database" or "database per tenant" apply only to that tenancy model, as recorded in `architecture-context.md`.

**When to use.**

- Code review and security review of any change touching tenant-owned data.
- Threat models.
- Security and QA audits.
- QA's tenant isolation test cases.

**How to use.**

- Mark every item Yes, No or N/A. An N/A needs a reason.
- Yes means you saw the evidence yourself. Where possible, try it with two tenants, A and B. The author's report is not evidence.
- Every No is a finding (`CR-n`, `SEC-n` or `BUG-n`). A path that lets one tenant read, change or infer another's data is Critical.
- Record the result in the review or report: `tenant-isolation: <a> yes, <b> N/A (items and reasons), <c> no (finding IDs)`.

## Checklist

### Classification and context

- [ ] **1.** Every new model is classified as central or tenant-owned (`tenancy.1`), and tenant models share the one scoping mechanism (`tenancy.21`).
- [ ] **2.** The tenant context is set once per entry point, by the recorded mechanism (`tenancy.2`). An API takes the tenant from the authenticated context (`api.3`).
- [ ] **3.** Membership is verified before a user acts in a tenant, and again on switching (`tenancy.3`). Roles and permissions are per tenant (`authorization.7`).
- [ ] **4.** The tenant context and connection are reset after every request and job, including failed jobs and Octane requests, and only once the work deferred past them has run: after-response jobs, `defer()` callbacks, and a queued job's own deferred work, on `JobAttempted` where the installed Laravel has it (`tenancy.24`).

### Data access

- [ ] **5.** Tenant-owned models are scoped automatically. A hand-written `where('tenant_id', …)` is never the only guard. With no tenant context, the scope fails closed: it throws or matches no rows, and never drops its constraint (`tenancy.4`).
- [ ] **6.** No scope bypass outside the bypass allowlist in `architecture-context.md`, and each one carries a comment pointing to its entry (`tenancy.5`).
  Check: search for `withoutGlobalScope`, `newQueryWithoutScope`, `newModelQuery(`, `getQuery(`, `DB::connection(`, and for `updateOrInsert`, `updateFrom`, `truncate` and `forceDelete` called on a query of a tenant model.
- [ ] **7.** Query-builder and raw queries on tenant tables add the tenant constraint (`tenancy.6`).
  Check: search for `DB::table(`, `DB::select(`, `whereRaw(`.
- [ ] **8.** `unique` and `exists` rules on tenant tables are scoped to the tenant (`tenancy.7`).
- [ ] **9.** Every ID in input that refers to tenant-owned data is checked to belong to the tenant: relationship IDs, bulk-action IDs, IDs nested in JSON (`tenancy.8`).
- [ ] **10.** Another tenant's record resolves as 404, not 403 (`tenancy.9`, `authorization.8`).
- [ ] **11.** New records take their tenant key from the context, never from input. Writes that skip model events (`insert*`, `fillAndInsert*`, `upsert`, `*Quietly`, `withoutEvents`, on a builder or statically on the model) set it explicitly, and an `upsert` includes it in its unique-by columns (`tenancy.10`).

### Schema

- [ ] **12.** Single database: every tenant table has a non-null, indexed tenant key with a foreign key, and every unique index includes it (`tenancy.11`, `database.8`).
- [ ] **13.** Database per tenant: central models are pinned to the central connection, and tenant models use the tenant connection. No database name is hard-coded (`tenancy.23`). Central and tenant migrations are in separate directories (`tenancy.22`).

### Everything else that stores or sends data

- [ ] **14.** Jobs, queued listeners, notifications and broadcast events carry the tenant ID, and restore the context before the payload is unserialized, not in job middleware or `handle()`, on every way the app runs a job: worker, `sync`, after the response, and the `deferred` and `background` connections (`tenancy.12`, `queues.6`, `events.3`).
- [ ] **15.** These include the tenant ID (`tenancy.13`, `performance.9`):
  - cache keys;
  - rate-limiter keys;
  - job uniqueness, overlap and debounce keys, and lock keys;
  - idempotency keys;
  - file paths;
  - search indexes;
  - vector-store namespaces or filters;
  - broadcast channel names;
  - log context.
- [ ] **16.** Files are stored under a tenant path, and downloads check the tenant and the user's access (`tenancy.14`).
- [ ] **17.** Scheduled tasks loop over tenants, set the context for each, keep going when one fails, and log each tenant's outcome (`tenancy.15`, `queues.15`).
- [ ] **18.** Emails and notifications use only the current tenant's data, branding and recipients (`tenancy.16`).
- [ ] **19.** AI prompts, retrieval and tool calls use only the current tenant's data, filtered inside the query (`tenancy.17`, `ai-safety.5`, `ai-safety.6`).
- [ ] **20.** Broadcast channels include the tenant ID, and their callbacks check membership (`realtime.4`, `realtime.5`).
- [ ] **21.** Webhooks resolve the tenant from the verified payload or the route (`integrations.14`).
- [ ] **22.** API tokens are tied to one tenant (`authentication.13`). Tenant-provided credentials are scoped to the tenant (`integrations.9`).
- [ ] **23.** Filament keeps the app's own scoping (`filament.9`), and scopes everything `filament.10` lists:
  - `unique` and `exists` validation;
  - select and relationship options;
  - custom queries in tables, widgets and pages;
  - imports and exports;
  - bulk actions;
  - notifications.

  Global search returns only records the user may view (`filament.8`).

### Cross-tenant access and lifecycle

- [ ] **24.** Access across tenants happens only in the central admin area, which has its own panel or guard, its own authorization and an audit log, or in the tenancy plumbing on the bypass allowlist in `architecture-context.md` (`tenancy.18`, `tenancy.5`, `filament.4`).
- [ ] **25.** Tenant provisioning and deletion are actions. Deletion covers data, files, cache, search and vector entries, and the subscription (`tenancy.19`, `billing.18`).

### Tests

- [ ] **26.** Every tenant-owned resource has cross-tenant tests (`tenancy.20`):
  - a user in A cannot list, view, update or delete B's records (404);
  - a user in A cannot reference B's IDs;
  - a URL bound to B's record gives 404 (`tenancy.25`);
  - queued work restores the right tenant through a real queue worker, not the `sync` driver, and two jobs for different tenants in one worker don't share state.

### Identification, search and lifecycle

- [ ] **27.** Tenant identification runs before route-model binding and rate limiting, ahead of `ThrottleRequests` and `SubstituteBindings` in the middleware priority, and on every route that touches tenant data: `/broadcasting/auth`, Livewire update requests, Filament's tenant middleware, signed download routes and the API group (`tenancy.25`).
  Check: `php artisan route:list -v`, and a test that requests another tenant's record by URL.
- [ ] **28.** Search queries filter by tenant inside the search engine, through a filterable tenant ID on every indexed record or an index per tenant (`tenancy.26`).
- [ ] **29.** One tenant's data can be exported on its own, and restored on its own from backup without touching other tenants, by tested runbooks (`tenancy.27`, `deployment.18`).

## Related

- Rules: `tenancy.md`, `authorization.md`, `filament.md`, `realtime.md`, `ai-safety.md`
- Checklists: [security-review.md](security-review.md), [test-coverage.md](test-coverage.md)
- Template: `.agents/templates/architecture/threat-model.md`
