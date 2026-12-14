---
name: database-migration
description: Checks migrations, model changes and data changes - reversibility, one concern per migration, compatibility with running code, lock risk on large tables, keys and indexes, types, model safety, personal data, backfills and data fixes, per-tenant migrations and deployment notes.
used_by: [database-engineer, code-reviewer, devops-engineer, security-reviewer]
used_in: Code review of migrations and models; database-change workflow, steps 3 and 7
---

# Database migration

Checks that a schema or data change is correct, and safe to deploy while the old code is still running. database-engineer uses it before handing over. code-reviewer uses it in review.

**When to use.** Every change that adds or edits migrations, models, factories, seeders, backfills or data fixes.

**How to use.**

- Mark every item Yes, No or N/A. An N/A needs a reason.
- Yes means you saw the evidence yourself: the code, the command output or the test. The author's report is not evidence.
- Every No is a finding (`CR-n`, or `SEC-n` for personal or Restricted data), with the severity of the rule it breaks.
- Record the result in the review: `database-migration: <a> yes, <b> N/A (items and reasons), <c> no (finding IDs)`.

## Checklist

### Migration files

- [ ] **1.** Every migration has a working `down()`. A migration that destroys data is irreversible: its `down()` throws and says why, and `implementation.md` names its forward migration or restore (`database.1`).
- [ ] **2.** No migration that has run in a shared environment was edited (`database.2`).
- [ ] **3.** One concern per migration, with schema changes and data changes kept separate (`database.3`).
- [ ] **4.** The migration belongs to the module that owns the table (`domain-boundaries.3`). Central and tenant migrations are in their own directories (`tenancy.22`).
- [ ] **5.** The round trip passes: `migrate`, `migrate:rollback`, `migrate` (`database.6`).
  Check: run it, and record the output.

### Safety during deploy

- [ ] **6.** The change works with the code still running during the deploy. If not, it is split into expand and contract steps across releases (`database.4`, `deployment.7`).
- [ ] **7.** Large or busy tables avoid long locks, by the technique for the recorded engine: nullable columns first, a chunked backfill from a job after the deploy, constraints afterwards; indexes built without blocking writes; a lock or statement timeout. The migration is flagged for deployment (`database.5`, `deployment.7`).
- [ ] **8.** *(Retired: duplicate; see item 7.)*

### Keys, indexes and types

- [ ] **9.** Foreign keys are declared, with a deliberate delete behaviour and a recorded reason (`database.7`). Cross-module foreign keys follow listed dependencies (`domain-boundaries.7`).
- [ ] **10.** Business uniqueness rules have unique indexes, which include the tenant key on tenant tables (`database.8`, `tenancy.11`).
- [ ] **11.** Columns that growing tables filter, join or sort on are indexed, in the order the queries need (`database.9`).
- [ ] **12.** Single database: tenant tables have a non-null, indexed tenant key with a foreign key (`tenancy.11`).
- [ ] **13.** Types:
  - money is integer minor units plus a currency code, never a float (`database.10`);
  - times are UTC (`database.11`);
  - statuses are strings cast to enums (`database.12`);
  - JSON columns hold data the app filters, sorts or joins on only when that path is indexed (`database.13`).

### Models

- [ ] **14.** Writes use validated data, privilege and ownership fields aren't mass-assignable, and no model filled from input is unguarded (`#[Unguarded]`, `Model::unguard()`) (`database.15`).
- [ ] **15.** Relationships have return types and inverses (`database.16`).
- [ ] **16.** Secret or Restricted fields use the `encrypted` cast and are hidden (`database.17`).
- [ ] **17.** Soft deletes are used only where the policy requires them, and unique indexes still behave with them. Personal data in soft-deleted rows is hard-deleted or anonymised within the retention period (`database.18`).
- [ ] **18.** Every new model has a factory with states. Seeders hold only reference data (`database.24`).

### Data

- [ ] **19.** New personal data columns are in the data inventory (`database.22`, `security.2`). Data with a retention period is pruned automatically (`database.23`).
- [ ] **20.** Backfills and data fixes are reviewed commands or jobs that are idempotent, run per tenant, log what they change, and have a dry run (`.agents/workflows/database-change.md`).
- [ ] **21.** Tenant migrations were tested against a freshly created tenant database (`tenancy.22`).

### Deployment notes

- [ ] **22.** `implementation.md` records table sizes, lock risk, backfill order and irreversible steps.
- [ ] **23.** The Deployment notes in `implementation.md` list each migration with its compatibility, lock risk, per-tenant runs and reversibility (`deployment.8`), and flag a backup before risky migrations. At release, the combined `deployment.md` carries them.
- [ ] **24.** The Deployment notes' Rollback concerns say, for each `down()`, whether it is safe and what data it would lose (`deployment.13`). At release, `rollback-plan.md` carries them.

## Related

- Rules: `database.md`, `tenancy.md`, `deployment.md`
- Workflow: `.agents/workflows/database-change.md`
- Templates: `.agents/templates/release/deployment-plan.md`, `.agents/templates/release/rollback-plan.md`
