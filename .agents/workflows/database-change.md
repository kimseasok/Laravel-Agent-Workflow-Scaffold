---
name: database-change
description: Changes the schema or the data safely - ownership and tenancy, compatibility with running code (expand and contract), lock-free migrations, backfills as jobs, reviewed one-off data fixes, per-tenant migrations, deployment and rollback.
track: Feature, Bug or Refactor / chore (as part of them); Bug for a stand-alone data fix
roles: [orchestrator, software-architect, database-engineer, backend-engineer, test-engineer, code-reviewer, security-reviewer, qa-engineer, devops-engineer, release-manager]
---

# Database change

Covers the parts of any work item that change the schema or existing data, so that a deploy never breaks running code, locks a busy table or loses data. Use it inside [feature-development](feature-development.md), [bug-fix](bug-fix.md) or [refactoring](refactoring.md). Run it on its own to repair wrong data.

**Use for.**

- New or changed tables, columns, indexes and constraints.
- Backfills.
- Per-tenant migrations.
- One-off fixes to wrong data in a shared environment.

**Not for.** Changing which database engine or tenancy model is used: [architecture-design](architecture-design.md).

## Route

```text
design → compatibility plan → build and round trip → (data fix: count, command, dry run on a fixture) → tests → deployment notes → review → (data fix: staging run on a fixture) → the user's approval → deploy in a release → (later release: contract step)
```

## Throughout

- The orchestrator runs this workflow. It records every handoff, question, decision and gate in `status.md`, and checks each output against the role's "Done when" list and the template's "Checks before handoff".
- Each role follows its role file, the core rule files listed for it in the [rules README](../rules/README.md#which-rules-each-role-follows) on every task, and its area rule files when the change touches their area, especially `database.md` and `tenancy.md`.
- Missing or conflicting information becomes a `Q-n`. Nobody fills the gap with a guess about table sizes, data volumes or what a `down()` method loses.
- Inside another workflow, its gates apply. A stand-alone data fix starts with the orchestrator's intake, which creates its work item, unless an incident already created it, and its branch, `fix/<work-item-id>`, which an incident never creates. It runs on the Bug track with the data-fix conditions for G3, G4, G5 and G6 in [orchestrator.md › Gates on each track](../roles/orchestrator.md#gates-on-each-track): G3 after step 5, G4 after step 7, G5 from step 8's staging run, and G6 the release.
- Running migrations or data fixes on a shared database, and deleting data, need the user's approval (`deployment.1`). The real run of a data fix in production is always asked for on its own, after the user has seen its dry-run output, whatever a Go or a standing approval covers.

## Steps

### 1. Design (software-architect, database-engineer)

Record in the Data model outline and Database changes sections of `architecture.md`:

- the owning module: only it creates migrations for its tables (`domain-boundaries.3`);
- whether each model is central or tenant-owned (`tenancy.1`), and which migration directory it goes in (`tenancy.22`);
- types: money as integer minor units (`database.10`), times in UTC (`database.11`);
- foreign keys and their delete behaviour (`database.7`);
- personal data, added to the data inventory (`database.22`), and retention with automatic pruning (`database.23`);
- for a data fix: the records affected, counted by tenant with read-only queries, each query run on a shared environment with the user's approval. Report the counts, which the orchestrator records in `status.md`: they are the baseline for step 8.

For changed schema or relationships, database-engineer supplies the ER view for the architect to include. Check the view against the [modeling rules](../rules/visual-modeling.md#rules) before build. Record a reason for data-only exclusions.

### 2. Compatibility plan (database-engineer)

- Decide whether each change works with the code still running during the deploy (`deployment.7`).
- If it doesn't, plan expand and contract across releases (`database.4`), and say which release carries each step:
  1. add the new structure;
  2. deploy code that uses both;
  3. backfill;
  4. switch reads over;
  5. remove the old structure in a later release.
- For large or busy tables, avoid long locks: nullable columns first, backfill in chunks from a job, constraints afterwards (`database.5`).
- Backfills run as jobs after the deploy, not inside migrations.

### 3. Build (database-engineer)

- Write the migrations, model changes and factories (`database.24`).
- Run the round trip locally: `migrate`, `migrate:rollback`, `migrate` (`database.6`).
- Test tenant migrations against a freshly created tenant database (`tenancy.22`).
- Record production notes in database-engineer's section of `implementation.md`: table sizes, lock risk, backfill order, irreversible steps.

### 4. Data fix (database-engineer, only for repairing data)

- Write the fix as a reviewed Artisan command or job, never as SQL typed into production. It:
  - is idempotent;
  - runs per tenant;
  - logs what it changed.
- Give it a dry-run mode that reports what it would change, with counts.
- Staging rarely holds the bad data, so a staging run on its own proves nothing. Write a fixture that reproduces the bad state counted in step 1, in shape if not in volume, with no real personal data. Run the dry run against it in the test database: its counts must match the fixture.
- The staging run comes after the review, in step 8.

### 5. Tests (test-engineer)

- Migrations and models: the new structure works, constraints hold, and tenant scoping applies (`tenancy.20`).
- Backfills and data fixes: running twice has no second effect.
- Expand and contract: the old code still works against the new schema.

### 6. Deployment notes (devops-engineer)

- In the Deployment notes section of `implementation.md` ([implementation-report](../templates/engineering/implementation-report.md)), fill in the Migrations line:
  - compatibility with the running code;
  - lock risk;
  - central or per tenant, with per-tenant results to be recorded at the deploy (`deployment.8`);
  - reversibility.
- Flag each risky migration for a backup before it runs.
- Under Rollback concerns, assess every `down()` method, and say what data it would lose.
- They are written before the review, so that they are reviewed with the code. release-management step 3 combines these notes into the release's one `deployment.md` and `rollback-plan.md`.

### 7. Review (code-reviewer; security-reviewer for personal or Restricted data)

Review with [code-review](code-review.md) and `.agents/checklists/database-migration.md`.

### 8. Staging run, the user's approval, and deploy (devops-engineer, database-engineer; qa-engineer checks a data fix)

- Migrations and data fixes on a shared database run only with the user's approval.
- **A data fix's staging run,** after the review. Each of these needs the user's approval, asked for on its own: deploying the reviewed branch to staging, following its Deployment notes and the standard pipeline (`deployment.3`); loading the fixture there; the real run; and the second run. The dry run needs none, because it changes nothing.
  - devops-engineer deploys and loads the fixture.
  - database-engineer runs the dry run, whose counts must match the fixture, then the real run, then the second run, which must change nothing. They report all three results, which the orchestrator records in `status.md`.
  - devops-engineer adds the results to the Data fixes line of the Deployment notes in `implementation.md`, in the selected work item store, so that release-management step 3 carries them into `deployment.md`.
  - qa-engineer checks the three results against the fixture, and records the check in `qa-report.md` with `.agents/templates/qa/test-execution-report.md`, Part B. G5 is checked against that file.
- In production, they run as part of a release the user gave a Go for (`deployment.1`). Follow [release-management](release-management.md).
- For a data fix, run the production dry run first, and compare its counts with the counts recorded in step 1. If they don't match, stop and bring both to the user: the data has changed, or the fix selects the wrong records.
- The user sees the dry-run output before approving the real run. That approval is always asked for on its own.

### 9. Contract step (orchestrator)

When expand and contract spans releases, create a follow-up work item for removing the old structure, and name the release it belongs in.

## Done when

- The round trip passes, and tenant migrations work on a fresh tenant database.
- The Deployment notes in `implementation.md` flag lock risk, backups and per-tenant runs, and assess every `down()`; the release's `deployment.md` and `rollback-plan.md` carry them.
- A data fix ran on a staging fixture of the bad state, then in production with the user's approval after a dry run whose counts matched step 1, and its results are recorded.
- Any contract step has a follow-up work item.

## Related

- Templates: `.agents/templates/architecture/technical-design.md`, `.agents/templates/release/deployment-plan.md`, `.agents/templates/release/rollback-plan.md`
- Rules: `database.md`, `tenancy.22`, `deployment.7`, `deployment.8`, `domain-boundaries.3`, `security.2`
- Checklist: `.agents/checklists/database-migration.md`
- Prompt: `.agents/prompts/repair-data.md`, for a data fix on its own
