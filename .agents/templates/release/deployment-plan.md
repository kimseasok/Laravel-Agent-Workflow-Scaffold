---
name: deployment-plan
description: The exact plan for deploying a change - approval, artifact, pre-deploy steps, env vars, migrations (including per-tenant), ordered commands, process restarts, downtime handling, post-deploy checks and a link to the rollback plan. Filled in as the work item's deployment.md.
filled_by: [devops-engineer]
output: deployment.md
---

# Deployment plan

Lists every step needed to put a change into an environment, in order, before the deploy starts (`deployment.3`). release-manager uses it for the Go decision, and whoever deploys follows it exactly.

**When to use.** Every release, deployed to staging and then production, even when it needs nothing beyond the project's standard pipeline (`deployment.3`). A work item's reviewed branch deployed to staging to test it, before it is released, follows the standard pipeline and the item's Deployment notes instead, with no `deployment.md`.

**Save as.** `deployment.md` in the release's folder: the single work item's folder, or the release work item's folder when the release carries several ([release-management](../../workflows/release-management.md#where-the-release-is-recorded)). One plan per release, combining every carried work item's env vars, migrations, data fixes and manual steps. Write the rollback with [rollback-plan.md](rollback-plan.md), and link it.

**Short form.** The project's standard pipeline, and its default rollback, are recorded once in `.agents/context/technology-stack.md`. A release that needs nothing beyond that pipeline (no new env vars, no migrations, no data fixes, no manual steps, no runtime changes) may use the short form below instead of the full template. Anything beyond the standard pipeline needs the full template. If the standard pipeline isn't recorded, raise a `Q-n` and use the full template.

```markdown
# Deployment plan: <title>

- Work items: <YYYYMMDD-slug, ...>
- Artifact: <the build of the release candidate commit, SHA>
- Steps: Standard pipeline, as recorded in technology-stack.md. Nothing beyond it: no env vars, migrations, data fixes, manual steps or runtime changes.
- Rollback: redeploy the previous release, <version or commit> (rollback-plan.md, short form)
- Approval: production needs the user's Go in release.md (`deployment.1`). Go recorded: <yes, date | not yet>
- Post-deploy checks: as the standard pipeline records them

## Execution log
| Step | Environment | By | Time | Result |
| --- | --- | --- | --- | --- |
```

**How to fill it in.**

- Copy the block below into the file named in **Save as**, and replace every `<placeholder>`.
- Keep every heading. If a section does not apply, write "None" and say why.
- Don't guess the platform, the commands or the environments. Take them from the repository and `.agents/context/technology-stack.md`. If they aren't recorded, raise a `Q-n`.
- For a release that carries several work items, read each one's `implementation.md` and `architecture.md` for env vars, migrations, data fixes and manual steps, and list every one of them here, with the work item it comes from.
- Adapt the deploy steps to the platform, but keep their order (`deployment.6`).
- Use the IDs and severity scale in `.agents/roles/orchestrator.md`, and cite rules by ID, for example `deployment.7`.

## Template

````markdown
# Deployment plan: <title>

- Work items: <YYYYMMDD-slug, ... : every work item the release carries>
- Target environments: <staging, production>
- Platform: <as found in the repository or context>
- Artifact: <the build of the release candidate commit, SHA or build ID; the same artifact goes to every environment (`deployment.2`)>
- Approval: production needs the user's Go in release.md (`deployment.1`). Go recorded: <yes, date | not yet>
- Window: <date and time; check freeze periods in current-release.md>

## Pre-deploy
- [ ] Backup taken: <needed because <risky migration>, or not needed>
- [ ] Env vars set in each environment's secret store (see table below)
- [ ] Provider setup done: <webhook URLs, keys, scopes, per environment>
- [ ] Maintenance window announced: <if maintenance mode is used>

## Env vars added or changed
| Name | Work item | Purpose | Environments | Set by | In .env.example? |
| --- | --- | --- | --- | --- | --- |

## Migrations
| Migration | Compatible with the running code? (`deployment.7`) | Lock risk | Runs where | Reversible? |
| --- | --- | --- | --- | --- |
| <file> | Yes / No: <expand-contract plan> | <table size> | Central / every tenant (`deployment.8`) | Yes / No |

Backfills run as jobs after the deploy: <job and how it is started, or none>

## Data fixes
<One row per data fix from [database-change](../../workflows/database-change.md), steps 4 and 8, or "None".>

| Command | Counts at step 1 | Staging fixture | Staging dry run | Staging run, and second run | Production dry run shown to the user | Counts match step 1? | Real run approved by | Result per tenant |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |
| <artisan command, with options> | <counts by tenant> | <how the bad state was reproduced> | <counts> | <counts, date; second run: no changes> | <counts, date> | <Yes \| No: stopped and asked> | <the user, date> | <counts, or link to the log> |

## Deploy steps
<Exact commands, in this order, adapted to the platform.>
1. `composer install --no-dev --optimize-autoloader`
2. Build frontend assets: `npm ci && npm run build`
3. Back up, if a migration is flagged as risky
4. `php artisan migrate --force`
5. Tenant migrations for every tenant, with per-tenant results: <command, or not applicable>
   - Data fixes: run the dry run, check its counts against step 1, show its output to the user, and run the fix only after the user approves that run on its own: <command, or not applicable>
6. Cache framework files: <`php artisan optimize`, plus `view:cache` and `event:cache` where the version needs them>
7. Filament post-update steps: <command, or not applicable>
8. Restart long-running processes:
   - <`queue:restart` or `horizon:terminate`>
   - <`reverb:restart` or equivalent, or not applicable>
   - <`octane:reload`, or not applicable>
9. `php artisan storage:link`: <where the platform needs it: once, or on every release when each release has its own directory, or not applicable>

## Downtime
<Zero-downtime on <platform>, or maintenance mode with a bypass secret, and for how long (`deployment.9`).>

## Runtime changes
<New queues, worker counts and supervisor config, scheduler changes, new servers (`deployment.10`, `deployment.11`), or none.>

## Post-deploy checks
| Check | How | Expected |
| --- | --- | --- |
| Health endpoint | <URL> | <status> |
| Smoke test of critical journeys | <steps or command> | <result> |
| Queues processing | <command or dashboard> | <no growing backlog> |
| Scheduler running | <how> | <last run time> |
| Error rate and latency | <dashboard> | <no worse than before the deploy> |

## Rollback
- Plan: rollback-plan.md
- Trigger conditions: <summary; the full list is in release.md (`deployment.14`)>

## Execution log
| Step | Environment | By | Time | Result |
| --- | --- | --- | --- | --- |
````

## Checks before handoff

- The steps are exact and in the required order.
- Every new env var is listed with the environments that need it, and is in `.env.example`.
- Every migration says whether it is compatible with the running code, and per-tenant migrations are covered.
- Every data fix ran on a staging fixture of the bad state, and its production real run waits for the user's approval after a dry run whose counts match step 1.
- Every carried work item's env vars, migrations, data fixes and manual steps are in this one plan. Or the short form is used, and the release needs nothing beyond the standard pipeline.
- Post-deploy checks and a rollback plan exist.
- Production is not touched until the user's Go is recorded.

## Related

- Role: `.agents/roles/devops-engineer.md`
- Templates: [rollback-plan.md](rollback-plan.md), [go-no-go-report.md](go-no-go-report.md)
- Rules: `deployment.md`, `database.4`, `database.5`, `tenancy.22`
- Checklist: `.agents/checklists/deployment-readiness.md`
