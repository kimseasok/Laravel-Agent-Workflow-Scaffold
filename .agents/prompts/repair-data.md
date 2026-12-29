---
name: repair-data
description: Runs database-change on its own to repair wrong data in a shared environment - counts what is wrong by tenant, writes the fix as a reviewed, idempotent Artisan command or job with a dry run, tests and reviews it, runs it on a staging fixture of the bad state, and prepares the production run for a release you approve. Continues in the work item an incident created.
workflow: database-change
steps: 1 and 3-7 for a data fix, then the staging run in step 8; the production run in step 8 is prepare-release
acts_as: orchestrator
next: prepare-release
---

# Repair data

Fixes wrong data with the same care as code. The fix is a reviewed command that can run twice safely, shows what it would change before it changes anything, and runs in staging before production.

**Use when.** Data in a shared environment is wrong, for example after a bug, a failed import or a broken backfill, and needs repairing on its own. If [handle-incident](handle-incident.md) created the repair's work item, name it below, and the repair continues in it.

**Not for.**

- A schema change as part of a feature, bug fix or refactor. [plan-feature](plan-feature.md), [fix-bug](fix-bug.md) and [refactor-code](refactor-code.md) bring in [database-change](../workflows/database-change.md) themselves.
- Data corruption happening now, or a suspected breach: [handle-incident](handle-incident.md) first.
- The bug that caused the bad data. Fix it with [fix-bug](fix-bug.md), or the data goes wrong again.

**Before you run it.** `.agents/context/` must be filled in: no file there may still say `status: template`. The exception is a fix that comes from an incident: it may run before setup, and raises a question for each decision the context would hold.

## Prompt

Copy the block into a new agent session opened at the repository root, and replace each placeholder.

```text
You are the orchestrator in this repository. Read and follow:
- .agents/roles/orchestrator.md
- .agents/workflows/database-change.md
- .agents/rules/README.md, and for each role you take on yourself, its core rule files always, and its area rule files only when the work touches their area, as the rules README lists them under "Which rules each role follows", especially database.md and tenancy.md. A role you start as a separate agent reads its own.
- the context files .agents/context/README.md lists for each role you take on yourself

If any file in .agents/context/ still has status: template in its frontmatter, the project isn't set up. Continue only if this fix comes from an incident, with the incident's work item named below: then raise a Q-n for each decision those files would hold, and ask me. Otherwise stop and tell me to run .agents/prompts/initialize-project.md first.

Work item: <.agents/runtime/ folder the incident created for this repair, or "new">

If a work item folder is named above, continue in it: read its status.md, and don't create another. Otherwise create one with track Bug. Then, if the fix has no branch yet, create `fix/<work-item-id>` from the default branch and commit the work item folder on it only in git mode (.agents/roles/orchestrator.md, Branches).

Run database-change for a data fix:
- What is wrong: <the data that is wrong, described by table, column and condition>
- How it should be: <the correct state, and how to tell which records are affected>
- Where: <environments, and tenants or "all">
- Cause, if known: <bug, import, backfill, or "unknown">
- Linked work items: <bug fix or incident work items, or "none">

Run step 1 for the records affected, their tenancy and any personal data. Count them by tenant with read-only queries, and record the counts in status.md: they are the baseline the production dry run must match. Skip step 2 unless the fix changes the schema. Run steps 3 to 7. In step 4, write a fixture that reproduces the counted bad state, with no real personal data, and check the dry run's counts against it in the test database. After the review, run step 8's staging run: deploy the reviewed branch to staging, load the fixture, and check that the dry run's counts match it; then the real run, and a second run that changes nothing. Leave the production run to .agents/prompts/prepare-release.md.

Run each step with the role the workflow names. Start each role as a separate agent, giving it its file from .agents/roles/, the work item folder and the inputs and output the step names. If you can't start separate agents, take on one role at a time by reading its file, and record the current role in status.md.

Reviews must come from an agent that didn't write the fix (.agents/workflows/independent-verification.md). If you can't start separate agents for them, stop before step 7. Tell me to run .agents/prompts/review-changes.md in a new session, and then .agents/prompts/resume-task.md to continue.

Ground rules:
- Check before you state anything. Count the affected records with read-only queries before proposing a fix. Don't guess table sizes, volumes or what a down() method loses.
- Never type SQL into a shared database. The fix is an Artisan command or job that is idempotent, runs per tenant, logs what it changed, and has a dry-run mode that reports counts.
- Read-only queries on staging or production need my approval too, because they read real data. Copy no real personal data, secrets or tokens into the work item: report counts and IDs.
- If the cause is still producing bad data, stop and tell me: the bug needs fixing first.
- If one tenant's data was written into another tenant, stop and tell me at once.
- Missing or conflicting information becomes a Q-n in status.md. Never fill a gap with a guess.
- Run tests only against the test database the project configures. If you can't confirm that it's separate from any shared database, ask me first.
- Ask me before any irreversible or outward-facing action: pushing, opening a pull request, merging, running the fix or migrations on a shared database, deleting data, rewriting git history or sending messages. Show me the dry-run output before I approve a real run. One approval covers only the action it names. The production real run is always asked for on its own: no Go or standing approval covers it.
- Record every handoff, question, decision and gate in status.md as you go, so that another session can resume from it.

When you stop, tell me: the work item folder, the step reached, the records affected (counts, by tenant), the staging fixture, dry-run, run and second-run results, the questions waiting for me, and the prompt to run next.
```

## Placeholders

| Placeholder | What to put |
| --- | --- |
| `<.agents/runtime/ folder the incident created ...>` | The repair's work item from [handle-incident](handle-incident.md), step 7, or "new" |
| `<the data that is wrong, ...>` | Which records are wrong, in terms of tables, columns and conditions. No real personal data |
| `<the correct state, ...>` | What the data should be, and the rule that finds the affected records |
| `<environments, and tenants or "all">` | Where the data is wrong. Use tenant IDs |
| `<bug, import, backfill, or "unknown">` | What caused it, if you know |
| `<bug fix or incident work items, ...>` | Work items to link, such as the bug fix for the cause |

## Where you'll be asked

- **Step 1:** before any read-only query on staging or production.
- **If the cause is still producing bad data:** whether to fix the bug first.
- **Step 7:** before the branch is pushed and the pull request is opened.
- **Step 8:** before the reviewed branch is deployed to staging, before the fixture is loaded there, before the real run, after seeing its dry-run output against the fixture, and before the second run.
- **In prepare-release:** before the merge in its step 1, at G6, before the production dry run, and again before the real run, with the dry-run output and its comparison with the step-1 counts in front of you. If the counts don't match, the agent stops and asks you instead.

## What you get

- The affected records counted, by tenant, with the cause and its evidence: the baseline for the production dry run.
- An idempotent Artisan command or job with a dry-run mode, run per tenant and logging what it changed.
- Tests showing that a second run has no further effect.
- `code-review.md`, and `security-review.md` if personal or Restricted data is involved.
- The staging fixture, dry run, real run and second run, recorded.
- Deployment notes in `implementation.md`, which prepare-release combines into the release's `deployment.md` and `rollback-plan.md` for the production run.

Then run [prepare-release](prepare-release.md) for the production run.

## Related

- Workflow: [database-change](../workflows/database-change.md)
- Checklist: [database-migration](../checklists/database-migration.md)
- Templates: [deployment-plan](../templates/release/deployment-plan.md), [rollback-plan](../templates/release/rollback-plan.md)
- Rules: `database.md`, `tenancy.md`, `deployment.1`
