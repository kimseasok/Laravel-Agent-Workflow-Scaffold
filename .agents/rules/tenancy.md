---
name: tenancy
description: Keeps each tenant's data, files, jobs, caches, messages and AI context separate from every other tenant's, for both single-database and database-per-tenant models.
applies_to: [software-architect, engineering-planner, database-engineer, backend-engineer, frontend-engineer, integration-engineer, ai-engineer, test-engineer, code-reviewer, security-reviewer, qa-engineer, devops-engineer]
---

# Tenancy

Rules that keep each tenant's data, files, jobs, caches, messages and AI context separate from every other tenant's.

**How to read these rules.**

- MUST and MUST NOT are mandatory; breaking one is a finding.
- SHOULD is the default; deviate only with a reason recorded in the work item's `status.md` or in an ADR.
- A rule with neither MUST nor SHOULD is a MUST.
- Cite a rule by its ID, for example `tenancy.4`.
- These rules override the defaults in `.agents/roles/`.

**Severity of violations.** Critical for any path that lets one tenant read, change or infer another tenant's data. High for anything else.

## Project decisions

These decide which of the model-specific sections below apply. If one is missing, raise a `Q-n`. Never pick a tenancy approach in code.

| Decision | Record in |
| --- | --- |
| Tenancy model: single database with a tenant key, or a database (or schema) per tenant | `.agents/context/architecture-context.md` (ADR) |
| Tenancy implementation: a package (name and version), Filament panel tenancy, custom code, or a combination | `.agents/context/technology-stack.md` |
| The tenant model's name (for example Team, Organization, Account) and its key column | `.agents/context/domain-glossary.md` |
| How a tenant is identified: subdomain, domain, path or the user's current tenant | `.agents/context/architecture-context.md` |
| Whether a user can belong to more than one tenant | `.agents/context/architecture-context.md` |
| Which models are central and which are tenant-owned | `.agents/context/domain-map.md` |
| The bypass allowlist: each path that may bypass tenant scoping, why, and the test that guards it (`tenancy.5`) | `.agents/context/architecture-context.md` |
| What a tenant export contains, and its format (`tenancy.27`) | `.agents/context/known-constraints.md` |

## Rules

### Classification and context

- **tenancy.1** Every model MUST be classified as central (shared by all tenants) or tenant-owned, as recorded in `domain-map.md` or marked in code (for example with a trait or interface). An unclassified model is a finding.
- **tenancy.2** The tenant context MUST be set once per entry point, by the recorded mechanism:
  - HTTP: middleware, which runs before route-model binding (`tenancy.25`)
  - queued work: restored from the job's payload
  - Artisan commands: an explicit tenant option, or a loop over tenants
  - scheduled tasks: a loop over tenants

  A tenant identifier taken from client input (a header, the body or the query string) MUST NOT be trusted until the user's membership has been verified.
- **tenancy.3** A user may act in a tenant only after their membership in that tenant is verified. Switching tenants verifies membership again.
- **tenancy.24** Tenant state MUST be set fresh at the start of every request and job, and cleared after it whatever the outcome, so that nothing leaks between tenants in long-running queue workers or Octane. This applies to both tenancy models. It covers the tenant context and connection, and any other per-tenant state the app sets at runtime: a static or singleton tenant holder, a permission package's current team, runtime `config()` changes such as the mail sender or filesystem root, `URL::defaults()`, the locale, and cached feature flags. Clear it once a job is over, after its deferred work: on `JobAttempted`, which the worker and the `sync` queue raise once per job whatever the outcome, after `JobProcessed`, `JobExceptionOccurred` and `JobFailed`. The framework runs a queued job's `defer()` callbacks in its own `JobAttempted` listener, which is registered before the app's, so clearing on the earlier events leaves that work with no tenant (checked in Laravel 13.46: `Queue\Worker::process()`, `FoundationServiceProvider::registerDeferHandler()`). If the installed Laravel has no `JobAttempted` event, clear on the other three. For requests, clear on Octane's `RequestTerminated`. Two cases in the request's own process need care: work deferred past the response, such as `dispatch()->afterResponse()` jobs and `defer()` callbacks, runs after the request ends, so the request's state is cleared only once that work has run; and a job run synchronously (`dispatch_sync()`, or the `sync` connection) fires the same job events, so it restores the tenant state it found when it ends rather than clearing it. Laravel's HTTP kernel runs middleware `terminate()` methods before the app's terminating callbacks, where after-response jobs run, so clearing in a middleware's `terminate()` is too early. In tests, the app keeps every terminating callback registered during the test and runs them all at the end of each request, until teardown (checked in Laravel 13.46: `Http\Kernel::terminate()`, `Application::terminate()`), so code that registers per-request terminating callbacks needs a test with two requests from users of different tenants. Laravel flushes its own `Context` for each job; the app's own state it doesn't. *(Critical.)*
- **tenancy.25** Tenant identification MUST run before route-model binding and before rate limiting, so that tenant-keyed limiters (`tenancy.13`) see the tenant, and on every route that touches tenant data, including routes that the framework or a package registers. *(Critical.)*
  - Put the identification middleware ahead of `SubstituteBindings` and `ThrottleRequests` in the middleware priority. In Laravel 11 and later: `$middleware->prependToPriorityList(ThrottleRequests::class, <IdentifyTenant>::class)` in `bootstrap/app.php`; Laravel's default priority puts `ThrottleRequests` ahead of `SubstituteBindings` (checked in Laravel 13.46), so this puts identification ahead of both. Otherwise a bound model is resolved before the tenant is known.
  - Cover `/broadcasting/auth`, which Laravel registers with only the `web` middleware: pass the tenant middleware in the broadcasting routes' attributes (`withBroadcasting()`, or `Broadcast::routes()`).
  - Cover Livewire's update requests, by registering the tenant middleware as persistent middleware (Livewire 3 and later), and Filament's tenant middleware, by marking it persistent.
  - Cover signed download routes and the API route group.

### Data access

- **tenancy.4** Tenant-owned models MUST be scoped to the current tenant automatically, by a global scope or by the tenant connection. A hand-written `where('tenant_id', …)` is never the only guard. The scope MUST fail closed: with no tenant context it throws, or matches no rows. It never skips its constraint because no tenant is set. Only the code on the allowlist in `tenancy.5` runs unscoped. *(Critical.)*
- **tenancy.5** Code that bypasses tenant scoping MUST appear only where the bypass allowlist in `architecture-context.md` allows it. The allowlist covers tenancy plumbing and the central admin area. Tenancy plumbing means tenant identification, finding the tenant for an inbound or billing webhook, provisioning and deleting tenants, pruning, and listing a user's tenants at login and in the tenant switcher. Each entry names the path, why it bypasses scoping, and the test that guards it, and each occurrence in code carries a comment pointing to its entry. Bypasses include: *(Critical.)*
  - `withoutGlobalScope()`, `withoutGlobalScopes()`, `newQueryWithoutScope()`, `newQueryWithoutScopes()` and `newModelQuery()`;
  - `getQuery()` on an Eloquent builder, which returns the base query without its scopes (`toBase()` applies them);
  - `forceDelete()` on an Eloquent builder (a query, not a loaded model), which deletes with no scopes;
  - any method the Eloquent builder neither defines nor passes through, which it sends to the base query with no scopes, such as `updateOrInsert()`, `updateFrom()` and `truncate()` (checked in Laravel 13.46: `Eloquent\Builder::__call()` and its `$passthru` list);
  - queries on the central connection, or through `DB::connection()`, that touch tenant data.

  These lists change between Laravel versions. At setup, and when the app moves to a new Laravel major version, test-engineer sweeps the installed framework's Eloquent builder, model and relation classes for every public method that drops global scopes or skips model events, records the list with the version, and builds the architecture checks from it, so the checks cover the kind and not only the cases found so far ([project-initialization](../workflows/project-initialization.md) step 7, [refactoring](../workflows/refactoring.md) step 6).
- **tenancy.6** Query-builder and raw queries (`DB::table()`, `DB::select()`, `DB::connection()`, `whereRaw()`, and a base query from `getQuery()`) do not apply Eloquent scopes. On tenant tables they MUST add the tenant constraint explicitly.
- **tenancy.7** `unique` and `exists` validation rules on tenant tables MUST be scoped to the current tenant, for example with `Rule::unique('invoices')->where('tenant_id', $tenantId)`.
- **tenancy.8** Any ID in input that refers to a tenant-owned record MUST be checked to belong to the current tenant before it is used. This includes relationship IDs, bulk-action IDs and IDs nested in JSON payloads. The same applies to central records acted on from a tenant context, such as users, memberships, invitations and roles: resolve them through the current tenant's relationship (for example `$tenant->members()->findOrFail($id)`) or scoped route bindings (`scopeBindings()`), never with an unscoped lookup such as `User::find($id)`. *(Critical.)*
- **tenancy.9** A record that belongs to another tenant MUST resolve as not found (404), never as forbidden (403), so that its existence is not revealed.
- **tenancy.10** New tenant-owned records MUST get their tenant key from the tenant context, never from request input. Writes that skip model events also skip a `creating` hook that sets the key: `insert()`, `insertGetId()`, `insertOrIgnore()`, `insertOrIgnoreReturning()`, `insertUsing()`, `insertOrIgnoreUsing()`, `fillAndInsert()`, `fillAndInsertOrIgnore()`, `fillAndInsertGetId()`, `upsert()`, `saveQuietly()`, `createQuietly()` and anything inside `withoutEvents()` MUST set the tenant key explicitly from the context, whether called on a builder or statically on the model. An `upsert()` includes the tenant key in its unique-by columns. A tenant model's own builder that refuses these writes, or sets the key itself, meets the rule.
- **tenancy.26** Every search query MUST filter by tenant inside the search engine's own query: a filterable tenant ID on every indexed record, or an index per tenant. Results, counts, facets and highlights come from the engine, so a global scope on the Eloquent model doesn't protect them. *(Critical.)*

### Schema (single database)

- **tenancy.11** Every tenant table MUST have a non-null, indexed tenant key with a foreign key to the tenants table. Every unique index includes the tenant key. Composite indexes lead with the tenant key when queries filter by tenant.

### Everything else that stores or sends data

- **tenancy.12** Queued jobs, queued listeners, notifications and broadcast events that touch tenant data MUST carry the tenant ID, and restore the tenant context before the job's payload is unserialized. Laravel unserializes a job, restoring its models and loading their relations, before job middleware or `handle()` runs, so restoring the context there is too late. Restore it in a `JobProcessing` listener that reads the tenant ID from the payload (added with `Queue::createPayloadUsing()`), or in a `Context::hydrated()` callback, which runs on `JobProcessing`. This covers every way a job runs: a queue worker, the `sync` connection and `dispatch_sync()`, `dispatch()->afterResponse()`, the `deferred` connection, which runs the job on the `sync` queue in a `defer()` callback after the response, and the `background` connection, which runs it on the `sync` queue in a separate PHP process through `Concurrency` (checked in Laravel 13.46: `DeferredQueue`, `BackgroundQueue`). Each way the app uses has a test. *(Critical.)*
- **tenancy.13** Everything below MUST include the tenant ID:
  - cache keys
  - rate-limiter keys
  - job uniqueness, overlap and debounce keys (`uniqueId()`, `WithoutOverlapping`, `#[DebounceFor]`), and atomic lock keys (`Cache::lock()`)
  - idempotency keys (`api.9`)
  - file paths
  - search indexes (`tenancy.26`)
  - vector-store namespaces or filters
  - broadcast channel names
  - log context
- **tenancy.14** Files MUST be stored under a tenant-specific path. A download route MUST check that the file belongs to the current tenant, and that the user may access it.
- **tenancy.15** A scheduled task that touches tenant data MUST loop over tenants explicitly, set the context for each one, keep going when one tenant fails, and log the tenant ID with each outcome.
- **tenancy.16** Emails and notifications MUST use only the current tenant's data, branding and recipients.
- **tenancy.17** AI prompts, retrieval results and tool calls MUST include only the current tenant's data (`ai-safety.md`). *(Critical.)*

### Cross-tenant access

- **tenancy.18** Access across tenants MUST happen only in the central admin area, or in the tenancy plumbing on the allowlist (`tenancy.5`). The central admin area uses a separate Filament panel or guard, its own authorization (`authorization.md`), and an audit log (`security.md`).

### Lifecycle

- **tenancy.19** Provisioning and deleting a tenant MUST be actions. Deletion removes or anonymises all of the tenant's data, files, cache entries, search and vector entries, and handles its subscription (`billing.md`), all within the recorded retention rules. Backups and the audit log follow `security.20`.
- **tenancy.27** A tenant's data MUST be exportable on its own, in the recorded format, when the tenant leaves or asks for it, and restorable on its own from backup without touching other tenants' data (`deployment.18`). Both procedures are runbooks (`documentation.md`), tested before they are needed.

### Testing

- **tenancy.20** Every tenant-owned resource MUST have cross-tenant tests:
  - a user from tenant A cannot list, view, update or delete tenant B's records (expect 404);
  - a tenant A user requesting a URL bound to a tenant B record gets 404 (`tenancy.25`);
  - a user from tenant A cannot reference B's IDs in input, including central records such as members and invitations (`tenancy.8`);
  - queued work restores the correct tenant: dispatch under tenant A, clear the context or switch to tenant B, then process the job through a queue worker on a real connection (for example `queue:work --once`). The `sync` driver runs in the same process as the test, so it doesn't prove restoration;
  - two jobs for different tenants, run one after the other in the same worker, don't share tenant state (`tenancy.24`).

### Single database only

- **tenancy.21** All tenant models MUST share one scoping mechanism (the package's trait, or one app trait). Do not copy the scope into each model.

### Database (or schema) per tenant only

- **tenancy.22** Central and tenant migrations MUST live in separate directories. Tenant migrations run for every tenant on deploy (`deployment.md`), and are tested against a freshly created tenant database.
- **tenancy.23** Central models MUST be pinned to the central connection, and tenant models MUST use the tenant connection that the tenancy mechanism switches. Never hard-code a tenant database name.

## How to check

- Search the diff for `withoutGlobalScope`, `newQueryWithoutScope`, `newModelQuery`, `getQuery(`, `DB::table`, `DB::select`, `DB::connection(`, `whereRaw`, `Rule::unique`, `Rule::exists` and `exists:`/`unique:` strings. Check each hit against `tenancy.5` to `tenancy.7`.
- Search for `(->|::)(insert|fillAndInsert|upsert|updateOrInsert|updateFrom|truncate|forceDelete)`, `Quietly(` and `withoutEvents(` on tenant models, both on a builder and statically on the model. Check each write sets the tenant key (`tenancy.10`), and each scope bypass is on the allowlist (`tenancy.5`). `forceDelete()` on a loaded model is fine; on a query it is a bypass. Compare the architecture checks with the recorded sweep of the framework's methods (`tenancy.5`).
- Search for `::find(` and `findOrFail(` on users, memberships, invitations and roles in tenant-facing code (`tenancy.8`).
- Read the global scope: with no tenant set, does it throw or match nothing (`tenancy.4`)?
- Read `bootstrap/app.php`: does tenant identification come before `ThrottleRequests` and `SubstituteBindings`, and do broadcasting, Livewire and Filament routes get it (`tenancy.25`)?
- Find where the tenant context is restored for queued work: a `JobProcessing` listener or `Context::hydrated()`, not job middleware or `handle()` (`tenancy.12`). Find where it is cleared: on `JobAttempted` where the installed Laravel has it (`tenancy.24`).
- Check that every new tenant-owned resource has the cross-tenant tests from `tenancy.20`.
- Work through `.agents/checklists/tenant-isolation.md`.

## Related

- Rules: `authorization.md`, `database.md`, `queues.md`, `realtime.md`, `filament.md`, `ai-safety.md`, `billing.md`, `deployment.md`
- Checklist: `.agents/checklists/tenant-isolation.md`
