---
name: handle-incident
description: Starts incident-management for an outage, degraded service, corrupted data, a failed deploy or a suspected breach - declares it, triages, preserves evidence, proposes mitigation for your approval, contains a breach, leaves every message to you, hands the fix to a separate session, confirms recovery and writes the post-incident review.
workflow: incident-management
steps: 1-6 and 8-9; the fix in step 7 runs in its own session
acts_as: orchestrator
next: ship-hotfix, fix-bug or repair-data for the fix, then resume-task on the incident
---

# Handle incident

Restores service first, then finds and fixes the cause, and learns from it. You decide every action in production and every message to anyone outside the team. The agents propose, record and check.

**Use when.**

- Production is down, slow or returning errors.
- Data looks corrupted.
- A deploy failed.
- You suspect a security breach (`security.24`).

**Not for.** A bug that isn't hurting production now: [fix-bug](fix-bug.md).

**Before you run it.** Nothing, so that it can start at once. If `.agents/context/` isn't filled in yet, the agents say what they can't look up, such as runbooks or notification obligations, and ask you.

## Prompt

Copy the block into a new agent session opened at the repository root, and replace each placeholder.

```text
You are the orchestrator in this repository. Read and follow:
- .agents/roles/orchestrator.md
- .agents/workflows/incident-management.md
- .agents/rules/README.md, and for each role you take on yourself, its core rule files always, and its area rule files only when the work touches their area, as the rules README lists them under "Which rules each role follows". A role you start as a separate agent reads its own.
- the context files .agents/context/README.md lists for each role you take on yourself, where they are filled in

Declare an incident and run incident-management from step 1:
- What is happening: <symptoms, as observed>
- Noticed: <time, timezone, and how: alert, user report or failed check>
- Who seems affected: <tenants, users or "unknown">
- Recent changes: <last deploy, configuration change, or "unknown">
- Suspected breach: <yes | no | unsure>
- Evidence: <alert name, error message, log lines, dashboard, or "none">

Keep a timeline in status.md: every observation, decision and action, with its time.

Run steps 1 to 6. For step 7, the fix, propose which workflow it needs and why. Once I agree, create the fix's work item folder and its status.md, linked both ways with this incident, but don't create its branch. Then stop, and tell me which prompt to run in a new session (.agents/prompts/ship-hotfix.md, .agents/prompts/fix-bug.md or .agents/prompts/repair-data.md), with "Work item:" set to the fix's folder. After the fix, I'll run .agents/prompts/resume-task.md on this incident for steps 8 and 9.

Run each step with the role the workflow names. Start each role as a separate agent, giving it its file from .agents/roles/, the work item folder and the inputs and output the step names. If you can't start separate agents, take on one role at a time by reading its file, and record the current role in status.md.

Ground rules:
- Check before you state anything. State what the evidence shows, and say "unknown" where it shows nothing. Never guess a cause.
- Preserve evidence before anything is restarted or rolled back. For a suspected breach, if stopping the harm means losing evidence, I decide which comes first.
- Every action in production needs my approval, one at a time: rollback, restart, scaling, feature flags, configuration changes, rotating secrets, maintenance mode, data repair. The only exception is a rollback I approved in advance in the release's release.md. Rotating secrets and data repair are always asked for on their own.
- Never contact customers, providers or authorities. I decide who is told, what and when. Draft a message only if I ask for one.
- Copy no real personal data, secrets or tokens into the work item: redact them. Refer to tenants and users by ID.
- Until the fix is released, how to exploit a security flaw stays out of the work item, commits and pull requests: write only where the details are held, the restricted place recorded in .agents/context/known-constraints.md (security.1). If none is recorded, ask me for one, and record it there. The fix and its regression test are still committed, with a title and description that say what is fixed, not how to exploit it.
- If one tenant can see or change another tenant's data, tell me at once.
- Missing or conflicting information becomes a Q-n in status.md.
- Record every handoff, question, decision and action in status.md as you go, so that another session can resume from it.

When you stop, tell me: the work item folder, the step reached, the severity and scope, what is known and unknown about the cause, the actions waiting for my approval, and the prompt to run next.
```

## Placeholders

| Placeholder | What to put |
| --- | --- |
| `<symptoms, as observed>` | What you or the alert saw: errors, slowness, wrong data, failed jobs |
| `<time, timezone, and how: ...>` | When it was noticed, and by what |
| `<tenants, users or "unknown">` | Tenant IDs or counts. Don't paste customer names or personal data |
| `<last deploy, configuration change, ...>` | Anything that changed shortly before, if you know |
| `<yes \| no \| unsure>` | Whether data may have been accessed by someone who shouldn't have it. "Unsure" is treated as yes until the evidence says otherwise |
| `<alert name, error message, ...>` | Redact personal data, secrets and tokens before pasting |

## Where you'll be asked

- **Step 1:** you're told as soon as the incident is declared.
- **Step 3:** for a suspected breach, if stopping the harm would lose evidence.
- **Step 4:** before every mitigation action in production.
- **Step 5:** before every containment action, and to decide on the notification obligations recorded in `known-constraints.md`.
- **Step 6:** who is told, what and when. You send any message.
- **Step 7:** which workflow the fix runs through, before its work item is created.
- **Step 8:** to agree that the incident is over.

## What you get

- The incident declared, with severity, scope and a timeline in `status.md`.
- Evidence preserved before anything changed.
- Mitigation and containment actions proposed, and taken only with your approval.
- The fix's work item folder and `status.md`, linked both ways with the incident. Run [ship-hotfix](ship-hotfix.md), [fix-bug](fix-bug.md) or [repair-data](repair-data.md) with `Work item:` set to that folder, and the fix continues in it.
- After [resume-task](resume-task.md): recovery confirmed, and `incident-report.md` with the root cause or the next step to find it, and a work item for every follow-up action.

## Related

- Workflows: [incident-management](../workflows/incident-management.md), [hotfix](../workflows/hotfix.md), [bug-fix](../workflows/bug-fix.md), [database-change](../workflows/database-change.md)
- Template: [incident-report](../templates/operations/incident-report.md)
- Rules: `security.24`, `deployment.1`, `observability.10`, `documentation.6`
