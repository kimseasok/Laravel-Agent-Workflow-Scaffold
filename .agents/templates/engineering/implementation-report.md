---
name: implementation-report
description: What was actually built for a work item - task status, then one section per engineering role covering files changed, decisions, deviations, config, production notes, tests and how to verify, and devops-engineer's deployment notes for the release to combine. Filled in as the work item's implementation.md.
filled_by: [database-engineer, backend-engineer, frontend-engineer, integration-engineer, ai-engineer, devops-engineer]
output: implementation.md
---

# Implementation report

Records what each engineer built, how it differs from the plan, and how to check it. test-engineer, the reviewers, qa-engineer and devops-engineer all read it.

**When to use.** Every work item that changes code.

**Save as.** `implementation.md` in the work item folder. Each engineering role adds and owns its own section; nobody edits another role's section.

**How to fill it in.**

- Include documentation tasks in Task status. The orchestrator adds the results returned by the writer and context maintainers. Keep the full evidence in Documentation impact.
- Each owner returns diagram coverage with their task IDs. The designated writer combines these entries in the single Diagram coverage section. For parallel reports the orchestrator assembles the returned text.
- Copy the header and task table once, then add your role's section from the block below. Replace every `<placeholder>`.
- Keep every field in your section. If a field does not apply, write "None" and say why.
- Don't guess. Describe the code as it is now, and name the files. If something is unfinished, say so.
- "How to verify" must let someone who did not write the code check it: URLs, users and roles to log in as, commands to run.
- Use the IDs and severity scale in `.agents/roles/orchestrator.md`, and cite rules by ID, for example `queues.1`.

## Template

````markdown
# Implementation report: <title>

- Work item: <YYYYMMDD-slug>
- Branch: <branch>
- Commits: <base>..<head>

## Task status
| Task | Owner | Status | Notes |
| --- | --- | --- | --- |
| T-<n> | <role> | Done / Partly done / Blocked | <notes> |

## Database (T-n, ...)
- Files changed:
- Schema changes: <table, column / index / constraint, reason>
- Foreign key delete behaviour and why:
- Irreversible steps:
- Production notes: <table sizes, lock risk, backfill steps and order>
- Deviations from the plan:
- Tests added:
- How to verify:

## Backend (T-n, ...)
- Files changed:
- What was built: <per AC>
- Decisions and deviations from the plan:
- Env vars / config added:
- Production notes:
- Tests added:
- How to verify:

## Frontend (T-n, ...)
- Stack found: <Blade / Livewire vN / Inertia + Vue|React; bundler; CSS framework>
- Files changed:
- Screens and states built: <per screen in design.md, approved frame IDs and revision when applicable>
- Visual implementation: <token and component mapping, viewport, role, state, render evidence and limitations>
- Decisions and deviations from design.md:
- Tests added:
- How to verify: <URLs, users / roles to log in as>

## Integration (T-n, ...)
- Provider and API version:
- Files changed:
- What was built: <per AC>
- Env vars / config added:
- Provider-side setup: <webhook URLs, scopes, allowed IPs, per environment>
- Failure behaviour: <timeouts, retries, what users see when the provider is down>
- Sandbox check result:
- Tests added:
- How to verify:

## AI (T-n, ...)
- Provider / model / SDK:
- Files changed:
- Prompts: <file, version, purpose>
- Output validation and fallback:
- Data sent to the provider:
- Cost estimate: <per request, per month at expected volume>
- Eval results: <cases, pass rate, notable failures>
- Env vars / config added:
- Tests added:
- How to verify:

## Tooling and CI (devops-engineer)
<Only when the work item changes tooling or CI, as at setup; otherwise "N/A". Each tool or pipeline step: what it runs, its config file, and the command and result on this branch.>

## Deployment notes (devops-engineer)
<Written by devops-engineer before review, so that they are reviewed with the code. When `tasks.md` and the build list no deploy-affecting items, the owning engineer writes "None beyond the standard pipeline" instead. release-management step 3 combines these notes from every work item the release carries into the release's one `deployment.md` and `rollback-plan.md`.>
- Env vars and config: <name, purpose, environments, secret or not. Never a value>
- Migrations: <file; compatible with the code still running or not; lock risk; central or run per tenant; reversible or not (`deployment.8`)>
- Data fixes: <the work item that carries each one, or none. For each: the command, its expected production counts from database-change step 1, and after the staging run (step 8), its dry-run, real-run and second-run results>
- Manual steps: <what, before or after the deploy, in which environment, by whom>
- Runtime changes: <queues, scheduler, PHP extensions, services, storage, cache or session drivers>
- Order constraints: <for example expand and contract across two releases, or a flag to turn on after the deploy>
- Rollback concerns: <for each `down()`, whether it is safe and what data it would lose; side effects that can't be undone (`deployment.13`)>
- Post-deploy checks: <what to check for this work item>

## Diagram coverage
<Identify changed behavior and the model sections updated or rechecked, including validation evidence and outstanding differences. If none apply, cite the exclusion.>

## Questions and deviations raised
- Q-<n>: <question raised while building>
- <SHOULD rule not followed, the reason, and where it is recorded (status.md or an ADR)>
````

## Checks before handoff

- Every task assigned to the role is marked, and anything unfinished says why.
- Every env var and config value added is listed.
- Production risks (locks, backfills, provider setup) are written down.
- The Deployment notes section is filled in, or says "None beyond the standard pipeline".
- "How to verify" works for someone who did not write the code.

## Related

- [Diagram review](../../checklists/diagram-review.md) and [design diagrams](../../skills/design-diagrams/SKILL.md).

- Roles: `.agents/roles/database-engineer.md`, `.agents/roles/backend-engineer.md`, `.agents/roles/frontend-engineer.md`, `.agents/roles/integration-engineer.md`, `.agents/roles/ai-engineer.md`
- Templates: [implementation-plan.md](implementation-plan.md), `.agents/templates/qa/independent-verification.md`
