---
name: queues
description: How queued jobs and scheduled tasks are designed and run - idempotency, retries, timeouts, uniqueness, tenant context, failure handling, encryption and worker operation.
applies_to: [software-architect, backend-engineer, integration-engineer, ai-engineer, test-engineer, code-reviewer, devops-engineer]
---

# Queues and scheduled tasks

How background work is designed so that it survives retries, failures, deploys and multiple workers.

**How to read these rules.**

- MUST and MUST NOT are mandatory; breaking one is a finding.
- SHOULD is the default; deviate only with a reason recorded in the work item's `status.md` or in an ADR.
- A rule with neither MUST nor SHOULD is a MUST.
- Cite a rule by its ID, for example `queues.4`.
- These rules override the defaults in `.agents/roles/`.

**Severity of violations.** Medium by default. High for non-idempotent jobs that can be retried, jobs that lose the tenant context, and the `sync` driver in production.

## Project decisions

| Decision | Record in |
| --- | --- |
| Queue driver: Redis, database, SQS or other | `.agents/context/technology-stack.md` |
| Whether Horizon is used | `.agents/context/technology-stack.md` |
| Default tries, backoff and timeout for workers and Horizon (`queues.3`) | `.agents/context/technology-stack.md` |
| Queue names, their priorities, and what goes on each | `.agents/context/architecture-context.md` |
| Worker counts and timeouts per queue | `deployment.md` decisions |
| How long failed jobs are kept | `.agents/context/known-constraints.md` |
| How bulk work is kept fair between tenants: separate queues, or per-tenant limits (`queues.20`) | `.agents/context/architecture-context.md` |

## Rules

### Designing a job

- **queues.1** Every job MUST be idempotent: running it twice has the same effect as running it once. Use unique keys, state checks or stored provider event IDs. *(High.)*
- **queues.2** Payloads MUST be small: identifiers, enums and small DTOs. Models are passed with `SerializesModels`, which re-fetches them when the job runs. A model is re-fetched without its global scopes, and its relations are loaded under whatever tenant context is current, which `tenancy.12` sets first. Set `$deleteWhenMissingModels = true`, or the `#[DeleteWhenMissingModels]` attribute, where a deleted model means the job has nothing to do.
- **queues.3** Every job MUST set the following, as a property or the equivalent attribute where the installed Laravel version provides one (for example `#[Tries]`, `#[Backoff]`, `#[Timeout]`). A job may instead rely on worker or Horizon defaults that are recorded in `technology-stack.md`:
  - `$tries` or `retryUntil()`
  - `$backoff`, increasing for external calls
  - `$timeout`, which must be shorter than the connection's `retry_after`
- **queues.4** Every job MUST implement `failed()` where a failure needs a reaction: logging with context, notifying someone, or compensating.
- **queues.5** Jobs whose payload contains personal or secret data MUST implement `ShouldBeEncrypted`.
- **queues.6** Tenant jobs MUST carry the tenant ID and restore the tenant context before working (`tenancy.12`). *(High.)*
- **queues.7** A job MUST NOT call `sleep()`. To wait, release the job with a delay (`$this->release($seconds)`).
- **queues.8** A job MUST name its queue explicitly unless it belongs on the default queue.

### Concurrency and load

- **queues.9** Use `ShouldBeUnique`, or the `WithoutOverlapping` job middleware, where two copies of a job for the same resource would conflict. By default the unique key is the job class alone, so `uniqueId()`, and the `WithoutOverlapping` key, MUST include the tenant ID and the resource ID (`tenancy.13`). Otherwise one tenant's job silently suppresses another's.
- **queues.10** Use the `RateLimited` middleware for calls with provider rate limits, and `ThrottlesExceptions` for downstream services that fail intermittently.
- **queues.11** Large datasets MUST be split into many jobs (chunks, or `Bus::batch()` when progress or completion handling is needed), so that each job finishes well within its timeout.
- **queues.20** One tenant's work SHOULD NOT hold up the others. Bulk or long-running work for a tenant, such as imports and exports, goes on its own queue or is limited per tenant (for example the `RateLimited` job middleware keyed by tenant), as recorded.

### Dispatching

- **queues.12** Jobs that depend on data written in a transaction MUST be dispatched after the commit (`afterCommit()`, the `ShouldQueueAfterCommit` interface, or the connection's `after_commit` option). *(High.)*

### Scheduled tasks

- **queues.13** Scheduled tasks MUST use `withoutOverlapping()`, with an expiry a little longer than the task's longest run. The default expiry is 24 hours: a lock left behind by a killed process skips the task until it expires. They MUST use `onOneServer()` when more than one server runs the scheduler.
- **queues.14** A scheduled task that does heavy work MUST only dispatch jobs, not do the work itself.
- **queues.15** Tenant data in scheduled tasks is handled one tenant at a time (`tenancy.15`).
- **queues.16** Every scheduled task MUST be monitored, either with the scheduler's `pingOnSuccess()` and `pingOnFailure()` hooks or with the recorded monitoring (`observability.md`).

### Operations

- **queues.17** Production MUST NOT use the `sync` queue driver. *(High.)*
- **queues.18** Failed jobs MUST be monitored and alerted on (`observability.md`). Retry them with `queue:retry` only after the cause is fixed. Prune them on a schedule (`queue:prune-failed`).
- **queues.19** Workers MUST be restarted on every deploy, with `queue:restart` or `horizon:terminate` (`deployment.md`). Workers MUST be recycled with `--max-jobs` or `--max-time`.

## How to check

- For every new job, look for `$tries` or `retryUntil()`, `$backoff`, `$timeout` (or the `#[Tries]`, `#[Backoff]`, `#[Timeout]` and `#[RetryFor]` attributes), `failed()`, the tenant handling and the queue name.
- Check that `uniqueId()` and overlap keys include the tenant ID (`queues.9`).
- Tests:
  - `Queue::fake()` or `Bus::fake()` assert that the job is dispatched with the right payload, on the right queue;
  - `handle()` is tested directly, including a second run (idempotency) and failure paths.

## Related

- Rules: `tenancy.md`, `events.md`, `integrations.md`, `observability.md`, `deployment.md`, `performance.md`
