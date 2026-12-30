---
name: code-review
description: The general code review list - scope and git hygiene, correctness, Laravel specifics, design and maintainability, coding standards and tests - with pointers to the area checklists for APIs, migrations, tenancy, UI and performance.
used_by: [code-reviewer]
used_in: Gate G4 on every track that changes code; code-review workflow, step 3
---

# Code review

The list code-reviewer works through for every change. It covers the code-reviewer role's "What to check" list, with the rule behind each item. Area checklists cover APIs, migrations, tenancy, UI and performance in more depth.

**When to use.** Every code review, as step 3 of `.agents/workflows/code-review.md`.

**How to use.**

- Mark every item Yes, No or N/A. An N/A needs a reason.
- Yes means you saw the evidence yourself: the code, the command output or the test. The author's report is not evidence.
- Every No is a `CR-n` finding, with the severity of the rule it breaks.
- Record the result in `code-review.md`: `code-review: <a> yes, <b> N/A (items and reasons), <c> no (finding IDs)`. Add one line for each area checklist used.

## Checklist

Check item 37, tenant isolation, first on every change. Items keep their numbers because other files cite them, so 37 sits at the end of the list. A path that lets one tenant reach another tenant's data is Critical.

### Scope and hygiene

- [ ] **1.** The change stays within its tasks, with no unrelated edits.
- [ ] **2.** The branch name follows `git.1`, and commits are logical changes (`git.3`). The pull request has the contents `git.8` lists. For GitLab check issue and task coverage, MR target, current head pipeline, independent reviews and any automatic issue closures.
- [ ] **3.** Nothing from `git.5` is committed: env files, credentials, `vendor/`, build output, dumps or real personal data.
- [ ] **4.** Dependency changes come with their lock files (`git.6`, `coding-standards.19`).

### Correctness

- [ ] **5.** Each AC works, including the edge cases in `requirements.md`.
- [ ] **6.** No logic errors: off-by-one, null handling, wrong comparisons, time zones: stored in UTC, shown and scheduled in the tenant's or user's zone (`database.11`, `database.25`), rounding and money (`database.10`, `billing.12`).
- [ ] **7.** Exceptions are not swallowed (`coding-standards.15`). Business failures use domain exceptions (`coding-standards.16`).
- [ ] **8.** Writes that must succeed together run in a transaction. Jobs, events and notifications that depend on them are dispatched after commit (`database.20`, `events.5`, `queues.12`).
- [ ] **9.** Concurrent requests can't corrupt data: locks or unique indexes where needed (`database.21`).

### Laravel specifics

- [ ] **10.** Input is validated in Form Requests, or the Livewire or Filament equivalent, and models are filled from validated data (`security.7`, `database.15`).
- [ ] **11.** Every entry point is authorized on the server: routes, Livewire actions, Filament actions, channels, downloads, jobs acting for a user (`authorization.1`, `authorization.5`).
- [ ] **12.** No `env()` outside `config/` (`coding-standards.9`).
- [ ] **13.** Queued jobs are idempotent, set tries, backoff and timeout (as properties or attributes, or through recorded worker defaults), and restore the tenant context (`queues.1`, `queues.3`, `queues.6`).
- [ ] **14.** Routes have the right middleware and names. New config and env vars are in `.env.example` (`deployment.4`).
- [ ] **15.** Business rules are enforced in the action or the domain (`architecture.6`).

### Design and maintainability

- [ ] **16.** The change follows `architecture.md` and existing patterns. There is no new pattern or runtime package without an ADR, and no major-version upgrade without one. A dev-only tool, or a minor or patch update, has a line in `technology-stack.md` instead (`architecture.11`, `architecture.12`). For structural changes, use [architecture-review.md](architecture-review.md).
- [ ] **17.** Parameters, return values and properties are typed (`coding-standards.5`). Fixed sets of values are enums (`coding-standards.6`). Time uses `now()` or Carbon (`coding-standards.10`).
- [ ] **18.** Names follow Laravel's conventions and the domain glossary (`coding-standards.13`, `coding-standards.14`).
- [ ] **19.** No debug calls, commented-out code, or `TODO` without a reference (`coding-standards.17`).
- [ ] **20.** Methods do one thing (`coding-standards.8`). Comments explain why (`coding-standards.18`). No duplication that will drift.
- [ ] **21.** The formatter, static analysis and frontend lint pass, with no new ignores lacking a reason (`coding-standards.1`, `coding-standards.2`, `coding-standards.3`).

### Events, jobs, integrations and observability

- [ ] **22.** Events are past-tense facts defined in the owning module, with immutable payloads and no secrets (`events.1`, `events.4`). A listener's failure doesn't fail the publishing action (`events.6`). Heavy listeners are queued and restore the tenant context (`events.8`).
- [ ] **23.** Jobs:
  - carry small payloads (`queues.2`);
  - implement `failed()` where a failure needs a reaction (`queues.4`);
  - are encrypted when they carry personal or secret data (`queues.5`);
  - never call `sleep()` (`queues.7`), and name their queue (`queues.8`);
  - are unique or don't overlap where copies would conflict (`queues.9`).

  Scheduled tasks use `withoutOverlapping()`, plus `onOneServer()` when more than one server runs the scheduler, and only dispatch heavy work (`queues.13`, `queues.14`).
- [ ] **24.** Outbound calls go through one client that maps responses to DTOs (`integrations.1`, `integrations.2`), and retry only safe errors, with backoff (`integrations.4`). Non-idempotent requests are never retried without an idempotency key (`integrations.5`). Bulk calls are queued and rate-limited (`integrations.6`). Webhooks respond quickly, and process the payload in a job (`integrations.12`).
- [ ] **25.** Billing:
  - subscription and payment state comes from the provider, through verified webhooks or server-side API calls (`billing.2`);
  - webhook side effects are idempotent (`billing.7`);
  - features are checked through the entitlement service, never by plan name (`billing.8`);
  - plan and price IDs live in config (`billing.9`).
- [ ] **26.** AI:
  - prompts are versioned (`ai-safety.2`);
  - model output isn't sent to anyone without the user's confirmation, unless the requirements allow it and security-reviewer approved (`ai-safety.13`);
  - every feature has timeouts, retries and a fallback (`ai-safety.18`);
  - every call is logged as `ai-safety.19` lists.
- [ ] **27.** Broadcast events are queued and have a stable name. Clients reload state on reconnect (`realtime.2`, `realtime.7`, `realtime.8`). Events broadcast to browsers follow `realtime.md`, and events sent to customers' webhook endpoints follow `integrations.md` (`events.13`).
- [ ] **28.** Logs carry request, tenant, user and job context (`observability.2`). Unhandled exceptions are reported once (`observability.6`). New scheduled tasks and queues are monitored (`observability.11`, `queues.18`).

### Tests

- [ ] **29.** Tests prove the ACs and could fail if the behaviour broke (`testing.10`). For coverage, use [test-coverage.md](test-coverage.md).
- [ ] **30.** Tests don't reach the network, depend on real time, or depend on run order (`testing.5`, `testing.6`, `testing.7`).

### Git, conventions, events and realtime

- [ ] **31.** Commit messages follow the recorded convention, Conventional Commits by default (`git.4`). No shared history was rewritten (`git.7`). A hotfix branched from the released commit, targets its `hotfix/<version>-base` branch, and is merged back (`git.12`). *(Branch age moved to definition-of-done, item 18: a reviewer can't see it in the change.)*
- [ ] **32.** `strict_types` follows the recorded decision, the same in every new file (`coding-standards.4`). Data passed between layers is readonly value objects or DTOs, not loose arrays (`coding-standards.7`). New classes have the location, namespace, base class and methods their `make:*` generator produces, where one exists (`coding-standards.12`).
- [ ] **33.** Code checks abilities or permissions, not role names (`authorization.6`).
- [ ] **34.** Each listener does one thing, and doesn't depend on the order of the event's other listeners (`events.7`, `events.10`). A change that breaks a published event's payload is a new event, or updates every consumer in the same change (`events.12`).
- [ ] **35.** Live updates use Laravel broadcasting with the recorded driver and client (`realtime.1`). Client events (whispers) carry only short-lived UI signals, never state changes (`realtime.9`).
- [ ] **36.** After a Filament update, the steps its upgrade guide requires were run (`filament.2`).

### Tenant isolation (check first)

- [ ] **37.** Nothing the change adds or touches can reach another tenant's data:
  - tenant-owned queries stay under the automatic scope, which fails closed with no tenant context, and nothing bypasses it outside the allowlist (`tenancy.4`, `tenancy.5`, `tenancy.6`);
  - IDs from input and bound route models are checked to belong to the tenant, and another tenant's record gives 404, not 403 (`tenancy.8`, `tenancy.9`, `tenancy.25`);
  - new records take the tenant key from the context, including writes that skip model events (`tenancy.10`);
  - cache, lock, rate-limiter and idempotency keys, file paths and search queries include the tenant (`tenancy.13`, `tenancy.26`);
  - queued work carries the tenant and restores it before the payload is unserialized (`tenancy.12`).

  Where the change touches tenant-owned data, also run [tenant-isolation.md](tenant-isolation.md).

### Area checklists

Also work through each checklist whose area the change touches:

| The change touches | Checklist |
| --- | --- |
| API endpoints | [api-review.md](api-review.md) |
| Migrations, models or data | [database-migration.md](database-migration.md) |
| Tenant-owned data | [tenant-isolation.md](tenant-isolation.md) |
| UI | [frontend-review.md](frontend-review.md), [accessibility.md](accessibility.md) |
| Queries, caching or hot paths | [performance-review.md](performance-review.md) |
| Tests | [test-coverage.md](test-coverage.md) |
| Module structure, layers or dependencies, or a refactor | [architecture-review.md](architecture-review.md) |
| Docs changed or required, including all features and approved discovery | [documentation-review.md](documentation-review.md) |
| Changed diagrams or modeled behavior | [diagram-review.md](diagram-review.md) |
| A model call, prompt, retrieval or AI tool | [ai-review.md](ai-review.md) |
| A provider client, webhook, or request to a user-supplied URL | [integration-review.md](integration-review.md) |
| Subscriptions, payments, entitlements or billing webhooks | [billing-review.md](billing-review.md) |
| Logging, error handling, jobs, scheduled tasks or queues | [observability-review.md](observability-review.md) |
| A sensitive area | Tell the orchestrator, so that security-reviewer reviews it with [security-review.md](security-review.md) |
| Events or realtime, beyond the items above | The How to check section of that rule file in `.agents/rules/` |

## Small change profile

On the Small change track (`orchestrator.md`, Tracks), review against these items instead of the whole list. The eligibility list in `.agents/workflows/small-change.md` already rules out visible application UI changes, migrations, routes, permissions, jobs, events, models, dependencies beyond a patch release, contracts, env vars, configuration and sensitive areas.

| Section | Items | Note |
| --- | --- | --- |
| Tenant isolation | 37 | Always, first |
| Scope and hygiene | 1, 2, 3, 4 | Also confirm the eligibility list against the diff, including at most 100 changed lines outside tests and lock files |
| Correctness | 5, 6, 7, 8, 9 | 8 and 9 apply only where the change writes data |
| Laravel specifics | 10, 11, 12, 15 | 13 and 14 are N/A: jobs, routes and env vars are outside eligibility |
| Design and maintainability | 16 to 21 | |
| Events, jobs, integrations and observability | 22 to 28 | Usually N/A for the whole section, with one reason. If the change touches any of them beyond a log line, it isn't a small change |
| Tests | 29, 30 | Or the reason no test applies, as recorded in `status.md` |
| Git, conventions, events and realtime | 31, 32, 33 | 34 to 36 are N/A: events, realtime and Filament updates are outside eligibility |

- A whole section may be marked N/A with one reason, instead of a reason for each item.
- Area checklists are not used. If the change needs one beyond its own tests or documentation, it isn't a small change: tell the orchestrator.
- Record the result as usual, naming the profile: `code-review (small-change profile): <a> yes, <b> N/A (sections or items and reasons), <c> no (finding IDs)`.

## Related

- Role: `.agents/roles/code-reviewer.md`
- Workflow: `.agents/workflows/code-review.md`
- Template: `.agents/templates/qa/audit-finding.md`
