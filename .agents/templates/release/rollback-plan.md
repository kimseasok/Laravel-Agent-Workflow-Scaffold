---
name: rollback-plan
description: The tested way back from a deploy - strategy (previous release or fix forward), measurable triggers, who decides, migration and data considerations, irreversible side effects, exact steps and checks after rolling back.
filled_by: [devops-engineer]
output: rollback-plan.md
---

# Rollback plan

Says how to return to a working state if a deploy goes wrong, and when to do it. Every deploy needs one before it starts (`deployment.13`).

**When to use.** Every production deploy, and every staging deploy that runs migrations.

**Save as.** `rollback-plan.md` in the release's folder, next to `deployment.md`, and linked from it. Copy the triggers into the Rollback criteria section of `release.md` (`deployment.14`).

**Short form.** When `deployment.md` uses its short form (the standard pipeline, no migrations, no data fixes), the rollback is the standard one recorded in `.agents/context/technology-stack.md`: redeploy the previous release. That rollback counts as tested only if the date it was last tested is recorded there (`deployment.13`); otherwise use the full template. The short form still needs measurable triggers:

```markdown
# Rollback plan: <title>

- Release: <version and candidate commit>
- Previous release: <version, commit or artifact to return to>
- Strategy: Previous release, by the standard rollback recorded in technology-stack.md (last tested <date>)
- Triggers: <signal, threshold and where it is seen, for each>
- Who decides: the user, or the advance approval recorded in release.md
- Checks after rolling back: the post-deploy checks in deployment.md
```

**How to fill it in.**

- Copy the block below into the file named in **Save as**, and replace every `<placeholder>`.
- Keep every heading. If a section does not apply, write "None" and say why.
- Don't guess whether a `down()` method is safe. Read each one, and say what data it would lose.
- Triggers must be measurable. Take thresholds from `known-constraints.md` or the observability setup; if none are recorded, raise a `Q-n`.
- Use the IDs and severity scale in `.agents/roles/orchestrator.md`, and cite rules by ID, for example `deployment.13`.

## Template

````markdown
# Rollback plan: <title>

- Work item: <YYYYMMDD-slug>
- Release: <version and commit>
- Previous release: <version, commit or artifact to return to>
- Strategy: Previous release | Previous release plus migrate:rollback --step=<N> | Fix forward
- Why this strategy: <reason>

## Triggers
| Signal | Threshold | Where seen |
| --- | --- | --- |
| Error rate | <value> | <dashboard> |
| Failed smoke test | <journey> | <check> |
| Health endpoint | <failing for <duration>> | <monitor> |
| Queue backlog | <value> | <dashboard> |

## Who decides
<A rollback is itself a production deploy, so it needs the user's approval (`deployment.1`). If the user approved rolling back in advance when a trigger fires, record that in release.md and name it here.>

## Fastest safe option
<For example, turning off the feature flag, if that alone fixes the problem (`architecture.14`).>

## Migrations
| Migration | down() safe? | Data lost on rollback | Action |
| --- | --- | --- | --- |
| <file> | Yes / No | <data, or none> | Roll back / Leave in place (expand-contract) |

## Data and side effects
- Records written by the new code that the old code can't read: <and what to do>
- Backfills already run: <how to undo, or why they can stay>
- Side effects that can't be undone: <emails sent, charges made, webhooks delivered>, and the compensating action

## Steps
<Exact commands, in order.>
1. <switch to the previous release>
2. <roll back migrations, only if every down() involved is safe>
3. <rebuild caches for the old code: `php artisan optimize` or equivalent>
4. <restart queue workers, WebSocket server, Octane>

## After rolling back
Run the same post-deploy checks as in deployment.md, and record the results in release.md.

## Rehearsal
- Tested on: <environment, date>
- Result: <what happened, how long it took>

## Fix-forward plan
<Only for the fix-forward strategy: what will be changed, by whom, and how fast. Written before the deploy.>
````

## Checks before handoff

- The strategy is stated, and was rehearsed or has a written fix-forward plan.
- Every trigger is measurable.
- Every migration's `down()` was read and assessed.
- Irreversible side effects have a compensating action.
- The triggers are copied into `release.md`.
- The short form is used only with the short form of `deployment.md`, and only when the standard rollback has a recorded test date.

## Related

- Role: `.agents/roles/devops-engineer.md`
- Templates: [deployment-plan.md](deployment-plan.md), [go-no-go-report.md](go-no-go-report.md)
- Rules: `deployment.1`, `deployment.13`, `deployment.14`, `database.4`
- Workflows: `.agents/workflows/hotfix.md`, `.agents/workflows/incident-management.md`
