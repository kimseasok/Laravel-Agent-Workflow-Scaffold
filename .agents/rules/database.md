---
name: database
description: How the schema, migrations, Eloquent models and data are designed and changed - safe migrations, keys, types, money, time, strict mode, transactions and personal data.
applies_to: [software-architect, database-engineer, backend-engineer, test-engineer, code-reviewer, security-reviewer, devops-engineer, release-manager]
---

# Database

How the schema, migrations, models and data are designed and changed.

**How to read these rules.**

- MUST and MUST NOT are mandatory; breaking one is a finding.
- SHOULD is the default; deviate only with a reason recorded in the work item's `status.md` or in an ADR.
- A rule with neither MUST nor SHOULD is a MUST.
- Cite a rule by its ID, for example `database.4`.
- These rules override the defaults in `.agents/roles/`.

**Severity of violations.** Medium by default. High for unsafe production migrations, floats for money, and raw SQL with interpolated input. Critical for raw SQL with interpolated input on a path users can reach.

## Project decisions

| Decision | Record in |
| --- | --- |
| Database engine and version, in production and in tests | `.agents/context/technology-stack.md` |
| Tenancy model (affects keys, indexes and migrations) | `.agents/context/architecture-context.md`; see `tenancy.md` |
| Primary key type (auto-increment, ULID or UUID), and whether URLs and APIs expose a separate public ID | `.agents/context/architecture-context.md` (ADR) |
| Mass-assignment convention: `$fillable` or `$guarded` | `.agents/context/architecture-context.md` |
| Soft-delete policy: which data must be restorable | `.agents/context/architecture-context.md` |
| Data retention periods per type of data | `.agents/context/known-constraints.md` |
| Whether tenants and users have their own time zone, and where it is stored (`database.25`) | `.agents/context/product-context.md` |
| Whether read replicas are used (`database.26`) | `.agents/context/technology-stack.md` |
| Whether `automaticallyEagerLoadRelationships()` is used (`database.14`) | `.agents/context/architecture-context.md` |

## Rules

### Migrations

- **database.1** Every migration MUST have a working `down()`. A migration that destroys data, such as dropping a column or table or narrowing a type, is irreversible: its `down()` throws, and says why, because re-creating the column doesn't bring the data back. Its rollback is a forward migration or a restore (`deployment.13`).
- **database.2** A migration that has run in any shared environment MUST NOT be edited. Add a new one. One that has never run in a shared environment, including Laravel's default migrations before the first shared deploy, MAY be edited instead, which avoids an irreversible narrowing `down()`.
- **database.3** One concern per migration. Schema changes and data changes MUST be in separate migrations or commands.
- **database.4** Changes that would break the code still running during a deploy MUST use expand and contract across releases:
  1. add the new structure;
  2. deploy code that uses both;
  3. backfill;
  4. switch reads over;
  5. remove the old structure in a later release.

  *(High.)*
- **database.5** Migrations on large or busy tables MUST avoid long locks. Flag them for deployment (`deployment.md`). Choose the technique by the recorded database engine:
  - add columns as nullable, backfill in chunks (`chunkById()` or `lazyById()`) from a job or command, and add constraints afterwards;
  - create indexes without blocking writes: on PostgreSQL `CREATE INDEX CONCURRENTLY`, in a migration with `public $withinTransaction = false;`; on MySQL `ALGORITHM=INPLACE, LOCK=NONE`, or an online schema-change tool;
  - set a lock timeout or statement timeout, so that a migration that can't get its lock fails fast instead of blocking traffic;
  - run migrations once, on one server, with `migrate --isolated` (`deployment.6`).
- **database.6** Before a migration ships, it MUST pass a local round trip: `migrate`, then `migrate:rollback`, then `migrate` again. A migration whose `down()` throws by `database.1` is checked by running its `down()` and seeing it throw; the round trip covers the others.

### Keys, constraints and indexes

- **database.7** Foreign keys MUST be declared (`foreignId()->constrained()`), with a deliberate delete behaviour (`cascadeOnDelete()`, `restrictOnDelete()` or `nullOnDelete()`). A `cascadeOnDelete()` has a recorded reason.
- **database.8** Business uniqueness rules (`BR-n`) MUST be enforced by unique indexes, not only by validation. On tenant tables, the index includes the tenant key (`tenancy.11`).
- **database.9** Columns that growing tables filter, join or sort on MUST be indexed. Order composite indexes to match the queries.

### Types

- **database.10** Money MUST be stored as integer minor units with an ISO 4217 currency code alongside it, or as a `decimal` with explicit precision if an ADR says so. Never use float. *(High.)*
- **database.11** `config('app.timezone')` MUST be `UTC`, and stored times are UTC. Convert to the user's timezone only for display.
- **database.12** Status-like values MUST be string columns cast to PHP backed enums. Do not use database `ENUM` types.
- **database.13** JSON columns MUST NOT hold data the app filters, sorts or joins on, unless that path is indexed (a generated column, or a JSON index).
- **database.25** Times are stored in UTC (`database.11`), and shown, scheduled and compared in the recorded time zone of the tenant or user. Work that runs at a local time, such as "09:00 every day", and business-day logic use that time zone, and handle daylight-saving changes.

### Models

- **database.14** Enable strict mode outside production: `Model::shouldBeStrict(! app()->isProduction())` in a service provider. It catches lazy loading, silently discarded attributes and missing attributes. `Model::automaticallyEagerLoadRelationships()` loads relations before the lazy-loading check, so it hides N+1 queries: use it only where recorded as a project decision.
- **database.15** Follow the recorded mass-assignment convention, set as a property or with the `#[Fillable]` or `#[Guarded]` attribute. Every write from user input MUST use validated data (`$request->validated()`). Privilege and ownership fields, such as tenant key, role and `is_admin`, MUST NOT be mass-assignable from input. `#[Unguarded]` and `Model::unguard()` are never used on models filled from input.
- **database.16** Declare relationships with return types, and define the inverse.
- **database.17** Fields holding secrets or restricted data MUST use the `encrypted` cast and be hidden from serialisation (`$hidden`, or the `#[Hidden]` attribute). Encrypted columns cannot be searched; if one must be searched, an ADR must cover it. Key rotation follows `security.5`.
- **database.18** Use soft deletes only where the recorded policy requires them. Check that unique indexes still behave with soft-deleted rows. A soft-deleted row isn't erased: personal data in soft-deleted rows is hard-deleted or anonymised within the recorded retention period (`security.20`).

### Queries and writes

- **database.19** Raw SQL MUST use bindings. Column and direction names from user input MUST be checked against an allowlist. *(Critical on paths users can reach.)*
- **database.20** Writes that must succeed or fail together MUST run in `DB::transaction()`. Jobs, events and notifications that depend on those writes are dispatched after commit.
- **database.21** Use `lockForUpdate()`, unique indexes or atomic locks where concurrent requests could corrupt data, for example counters, balances and seat limits.
- **database.26** With read replicas, the connection uses the `sticky` option so that a request reads its own writes, and reads that must see the latest data, such as balances and permissions, go to the primary.

### Data lifecycle

- **database.22** Every column holding personal data MUST be listed in the data inventory (`security.md`), so that the data can be exported and deleted on request.
- **database.23** Data with a retention period MUST be pruned automatically, using the `Prunable` or `MassPrunable` traits with `model:prune` scheduled. Pruning tenant data runs per tenant, with the context set for each (`tenancy.15`), or is on the bypass allowlist (`tenancy.5`). A fail-closed scope prunes nothing without a tenant, and with a database per tenant `model:prune` reaches only the default connection.
- **database.24** Every new model MUST have a factory with states for its meaningful variants. Seeders hold only the reference data the app needs; demo data is kept separate.

## How to check

- The migration round trip from `database.6` passes. For risky migrations, `php artisan migrate --pretend` shows the SQL.
- Run `EXPLAIN` on new queries against realistic data volumes.
- Search the diff for `float(`, `->double(`, `DB::raw`, `whereRaw`, `orderByRaw`, `$request->all()`, `#[Unguarded]` and `unguard(`.
- For each new index on a large table, check how it is built (`database.5`).
- Work through `.agents/checklists/database-migration.md`.

## Related

- Rules: `tenancy.md`, `domain-boundaries.md`, `performance.md`, `security.md`, `deployment.md`
- Checklist: `.agents/checklists/database-migration.md`
