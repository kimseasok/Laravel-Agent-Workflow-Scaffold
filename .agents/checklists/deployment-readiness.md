---
name: deployment-readiness
description: Checks that a deploy can start safely - a written plan in the required order, the same artifact through staging, env vars and provider setup, safe and per-tenant migrations with backups, downtime handling, workers, scheduler, WebSockets and shared stores, monitoring, a tested rollback with triggers, post-deploy checks and the user's Go.
used_by: [devops-engineer, release-manager]
used_in: release-management, step 5 (hotfix, step 9), before the release's deploys; infra-change, step 4, for the plan
---

# Deployment readiness

Checks that everything a deploy needs is in place before it starts, so that nothing is decided under pressure halfway through. devops-engineer completes it, and release-manager checks it before asking for the Go.

**When to use.** At `.agents/workflows/release-management.md` step 5 (hotfix step 9): after the candidate's staging run in step 4 (hotfix step 8), which follows the `deployment.md` written in step 3, and before the release's deploys in step 7. In infra-change step 4, code-reviewer uses it on `infra-plan.md`, marking N/A what a plan without a release can't have. A work item's reviewed branch deployed to staging to test it follows the standard pipeline and the item's Deployment notes instead (`deployment.3`), and isn't checked with this list.

**How to use.**

- Mark every item Yes, No or N/A. An N/A needs a reason; for example, there are no migrations.
- Yes means you saw the evidence yourself: the plan, the secret store, the staging run, the config. The author's report is not evidence.
- Every No blocks the deploy until it is fixed, or until the user accepts it and the acceptance is recorded.
- Record the result in `release.md`: `deployment-readiness: <a> yes, <b> N/A (items and reasons), <c> no (what blocks)`.

## Checklist

### Plan

- [ ] **1.** `deployment.md` is written before the deploy, with exact steps, post-deploy checks and a rollback path. A release that needs nothing beyond the standard pipeline recorded in `technology-stack.md` (no new env vars, no risky migrations, no manual steps) may use the short form, naming the pipeline and listing only what goes beyond it (`deployment.3`).
- [ ] **2.** The steps follow the required order, adapted to the recorded platform (`deployment.6`).
- [ ] **3.** The same artifact passed staging, where a staging environment exists (`deployment.2`).

### Configuration

- [ ] **4.** Every new env var is in `.env.example`, set in each environment's secret store, and listed in `deployment.md` (`deployment.4`).
- [ ] **5.** Production has `APP_ENV=production` and `APP_DEBUG=false`. `APP_KEY` is unchanged (`deployment.5`, `security.4`, `security.5`).
- [ ] **6.** Provider setup is done in each environment: webhook URLs, keys, scopes. Sandbox and live credentials are kept apart (`integrations.8`, `billing.19`).

### Migrations

- [ ] **7.** Migrations work with the code still running, and large backfills run as jobs afterwards (`deployment.7`, `database.4`). [database-migration.md](database-migration.md) passed in review.
- [ ] **8.** For a database per tenant: tenant migrations run for every tenant, with per-tenant results recorded (`deployment.8`).
- [ ] **9.** A backup is planned before any migration flagged as risky (`deployment.6`, step 3; flagged under `database.5`).

### Downtime and runtime

- [ ] **10.** Zero-downtime deploys are used, or maintenance mode with a bypass secret, kept short and announced (`deployment.9`).
- [ ] **11.** Queue workers run under a supervisor, with recycling and timeouts shorter than `retry_after`, and restart on deploy (`deployment.10`, `queues.19`). Production doesn't use the `sync` driver (`queues.17`).
- [ ] **12.** Exactly one scheduler runs, or tasks use `onOneServer()` (`deployment.11`).
- [ ] **13.** The WebSocket server and Octane are restarted or reloaded, where used (`deployment.6`, step 8; `realtime.12`).
- [ ] **14.** With more than one app server, cache, session, queue and file storage are shared (`deployment.12`).
- [ ] **15.** Production optimisation is in the steps: framework caches, `--no-dev`, OPcache (`performance.12`).

### Monitoring

- [ ] **16.** The health endpoint works (`observability.8`). New alerts have an owner, a severity and a runbook (`observability.13`). New scheduled tasks are monitored (`queues.16`).

### Rollback

- [ ] **17.** `rollback-plan.md` gives a tested way back, or a written fix-forward plan. On the standard pipeline with no migrations and no data fixes, the short form is enough: "Standard pipeline; rollback: redeploy the previous release", plus anything beyond the standard, with the date its rollback was last tested in `technology-stack.md` (`deployment.13`).
- [ ] **18.** Measurable rollback triggers are written in `release.md` (`deployment.14`).
- [ ] **19.** Backups are taken on the recorded schedule, and the last restore test is within the recorded period (`deployment.16`).

### Approval

- [ ] **20.** The post-deploy checks are defined: health, smoke test, queues, scheduler, error rate and latency (`deployment.15`).
- [ ] **21.** Production is touched only after the user's Go is recorded in `release.md` (G6). Outside a release, as in an incident or an infrastructure change, each production action has the user's approval recorded in `status.md` (`deployment.1`).
- [ ] **22.** Destructive database commands (`migrate:fresh`, `migrate:refresh`, `migrate:reset`, `db:wipe`) are prohibited in production, and `migrate:rollback` too unless the rollback plan relies on it (`deployment.17`).
- [ ] **23.** With a shared database, a runbook restores one tenant's data from backup without touching other tenants, and it has been tested (`deployment.18`, `tenancy.27`).

## Related

- Rule: `deployment.md`
- Templates: `.agents/templates/release/deployment-plan.md`, `.agents/templates/release/rollback-plan.md`
- Checklist: [release-readiness.md](release-readiness.md)
