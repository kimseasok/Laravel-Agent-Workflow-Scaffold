---
name: deployment
description: How changes reach each environment - environment promotion, build-once artifacts, ordered deploy steps, safe migrations (including per-tenant databases), worker and websocket restarts, maintenance mode, backups, rollback, post-deploy checks and approvals.
applies_to: [devops-engineer, release-manager, database-engineer, backend-engineer, integration-engineer, security-reviewer, code-reviewer]
---

# Deployment

How changes reach each environment safely, and how they are rolled back.

**How to read these rules.**

- MUST and MUST NOT are mandatory; breaking one is a finding.
- SHOULD is the default; deviate only with a reason recorded in the work item's `status.md` or in an ADR.
- A rule with neither MUST nor SHOULD is a MUST.
- Cite a rule by its ID, for example `deployment.4`.
- These rules override the defaults in `.agents/roles/`.

**Severity of violations.** High by default. Critical for deploying to production without the user's approval, deploying without a rollback path, and `APP_DEBUG=true` in production.

## Project decisions

Never assume a platform. If these are not recorded, raise a `Q-n`.

| Decision | Record in |
| --- | --- |
| Environments (for example local, staging, production) and how changes are promoted between them | `.agents/context/technology-stack.md` |
| Hosting and deployment platform, and where its configuration lives | `.agents/context/technology-stack.md` |
| Zero-downtime deploys, or maintenance mode | `.agents/context/architecture-context.md` |
| Secret store per environment | `.agents/context/technology-stack.md` |
| Backup schedule, retention, and the last successful restore test | `.agents/context/known-constraints.md` |
| Deploy windows and freeze periods | `.agents/context/current-release.md` |
| The standard deploy pipeline, and its standard rollback (`deployment.3`, `deployment.13`) | `.agents/context/technology-stack.md` |

## Rules

### Approval and promotion

- **deployment.1** A production deploy MUST have the user's explicit Go in `release.md` (gate G6). Changing production configuration, rotating secrets, or running production migrations outside a release, as in an incident or an infrastructure change, needs the user's approval for that action, recorded in the work item's `status.md`. Agents never take any of these actions without one of these approvals. *(Critical.)*
- **deployment.2** Build once, deploy the same artifact everywhere. Changes reach production only after passing staging, where a staging environment exists.
- **deployment.3** Every deploy MUST have a written `deployment.md`, with its steps, post-deploy checks and rollback path, before it starts. A work item's reviewed branch deployed to staging to test it, before it is released, follows the standard pipeline and the item's Deployment notes instead. When a release needs nothing beyond the standard pipeline recorded in `technology-stack.md` (no new env vars, no risky migrations, no manual steps), `deployment.md` may say so in a few lines, naming the pipeline and its standard rollback.

### Configuration

- **deployment.4** Every env var MUST be in `.env.example`, set in each environment's secret store before the code that needs it is deployed, and listed in `deployment.md`.
- **deployment.5** Production uses `APP_ENV=production` and `APP_DEBUG=false` (`security.4`). `APP_KEY` is not changed during a deploy (`security.5`).

### Deploy steps

- **deployment.6** Adapt these steps to the recorded platform, keeping this order:
  1. `composer install --no-dev --optimize-autoloader`
  2. Build frontend assets (`npm ci && npm run build`), in CI or on the server.
  3. Take a backup, if any migration is flagged as risky (`database.5`).
  4. `php artisan migrate --force --isolated`, so that only one server runs migrations when several deploy at once.
  5. For database-per-tenant setups, run tenant migrations for every tenant (`deployment.8`).
  6. Cache framework files. `php artisan optimize` covers this in recent versions; on versions where it caches only config and routes, also run `view:cache` and `event:cache`.
  7. Run any steps the installed Filament version requires after an update (`filament.2`).
  8. Restart long-running processes:
     - `queue:restart`, or `horizon:terminate` if Horizon is used
     - `reverb:restart`, or the WebSocket server's equivalent
     - `octane:reload`, if Octane is used
  9. `php artisan storage:link` on the first deploy, and on every deploy where each release gets its own directory.

### Migrations

- **deployment.7** Migrations MUST be compatible with the code that is still running during the deploy (`database.4`). Large backfills run as jobs after the deploy, not inside migrations.
- **deployment.8** For database-per-tenant setups, tenant migrations run for every tenant. Progress and failures are recorded per tenant, and a failure in one tenant is reported, not ignored (`tenancy.22`).

### Downtime

- **deployment.9** Use zero-downtime deploys where the platform supports them. Otherwise use maintenance mode with a bypass secret, for as short a time as possible, and announce it as recorded.

### Runtime

- **deployment.10** Queue workers run under a supervisor, with recycling (`--max-jobs` or `--max-time`) and timeouts shorter than the connection's `retry_after` (`queues.3`, `queues.19`).
- **deployment.11** Exactly one scheduler runs per environment (or `onOneServer()` is used for each task), through `schedule:run` every minute or `schedule:work` (`queues.13`).
- **deployment.12** With more than one app server, cache, session, queue and file storage MUST be shared (for example Redis, the database, or object storage), not local files.

### Rollback

- **deployment.13** Every deploy MUST have a tested way back:
  - switch to the previous release; for the standard pipeline, this is its recorded rollback;
  - undo schema changes with a forward migration written before the deploy, or with `migrate:rollback --step=N` only when every `down()` involved is safe and the command isn't prohibited in production (`deployment.17`); or
  - a fix-forward plan, written down before the deploy.

  *(Critical without one.)*
- **deployment.14** The rollback triggers (for example an error-rate threshold, or a failed smoke test) are written in `release.md` before the deploy.
- **deployment.17** In production, `migrate:fresh`, `migrate:refresh`, `migrate:reset` and `db:wipe` MUST be prohibited, for example with `DB::prohibitDestructiveCommands(app()->isProduction())` in a service provider. That call also prohibits `migrate:rollback`; if the rollback plan relies on it, prohibit the other commands one by one instead (`FreshCommand::prohibit()` and the like).
- **deployment.18** With a shared database, restoring one tenant's data from a backup without overwriting other tenants' data MUST be possible, written as a runbook, and tested before it is needed (`tenancy.27`).

### After the deploy

- **deployment.15** Run the post-deploy checks:
  - the health endpoint;
  - a smoke test of the critical journeys;
  - queues processing and the scheduler running;
  - error rate and latency compared with before the deploy.

  Record the results in `release.md`.
- **deployment.16** Backups are taken on the recorded schedule, and restores are tested on the recorded schedule. A backup that has never been restored does not count.

## How to check

- Work through `.agents/checklists/deployment-readiness.md` and `.agents/checklists/release-readiness.md`.
- `deployment.md` lists every env var added in the release, and every migration flagged as risky.

## Related

- Rules: `database.md`, `tenancy.md`, `queues.md`, `security.md`, `observability.md`, `git.md`
- Templates: `.agents/templates/release/deployment-plan.md`, `.agents/templates/release/rollback-plan.md`
- Checklists: `.agents/checklists/deployment-readiness.md`, `.agents/checklists/release-readiness.md`
