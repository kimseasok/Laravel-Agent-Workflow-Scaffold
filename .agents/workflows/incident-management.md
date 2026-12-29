---
name: incident-management
description: Responds to a production incident or suspected security breach - declare, triage by severity and tenant, preserve evidence, mitigate with the user's approval for each production action, contain a breach, leave communication to the user, hand the fix to its own work item, confirm recovery and review afterwards.
track: Incident. Operational work, not a delivery track; its fixes run as their own work items, through hotfix, bug-fix or database-change
roles: [orchestrator, devops-engineer, security-reviewer, database-engineer, backend-engineer, frontend-engineer, integration-engineer, ai-engineer, release-manager, technical-writer]
---

# Incident management

Restores service first, then finds and fixes the cause, and learns from it. The user decides every action in production, and every message to customers or anyone outside the team. Mitigation has no gates. Apply Docs G4 before merging durable documentation after mitigation ([orchestrator.md › Gates on each track](../roles/orchestrator.md#gates-on-each-track)).

**Use for.**

- An outage, or degraded performance or errors in production.
- Corrupted data.
- A failed deploy.
- A suspected security breach (`security.24`).

**Not for.** A bug that isn't hurting production now: [bug-fix](bug-fix.md).

## Route

```text
declare → triage → preserve evidence → mitigate (the user approves each action) → (breach: contain) → communicate (the user decides) → fix, as its own work item → confirm recovery → post-incident review
```

## Throughout

- The orchestrator runs this workflow, and keeps a timeline in `status.md`: every observation, decision and action, with its time. Until its fix is released, how to exploit a security flaw stays out of the timeline and every record: write only where the details are held (`security.1`).
- Each role follows its role file, the core rule files listed for it in the [rules README](../rules/README.md#which-rules-each-role-follows) on every task, and its area rule files when the change touches their area.
- Missing or conflicting information becomes a `Q-n`. Nobody fills the gap with a guess: state what the evidence shows, and say "unknown" where it shows nothing.
- Every production action needs the user's approval, one at a time: rollback, restart, scaling, feature flags, configuration change, rotating secrets, maintenance mode, data repair (`deployment.1`). The one exception is a rollback the user approved in advance in the release's `release.md`, when one of its triggers fires (`deployment.14`). Rotating secrets and data repair are always asked for on their own. Agents never contact customers, providers or authorities.
- The incident's durable repository changes, if any, are committed on a `docs/<work-item-id>` branch, and merged when the incident closes ([runtime README](../runtime/README.md#where-work-items-live)). Nothing waits for that: mitigation comes first.

## Steps

### 1. Declare (orchestrator)

- Create the work item `<YYYYMMDD>-incident-<slug>`.
- Record the start time, the symptoms and how they were noticed: an alert, a user report or a failed check.
- Tell the user at once.

### 2. Triage (devops-engineer, owning engineers)

- Rate the severity on the scale in `orchestrator.md`. Data loss, a breach, or a core flow broken with no workaround is Critical.
- Find the scope:
  - which tenants, using the tenant filter on metrics and errors (`observability.10`);
  - which features;
  - since when.
- List recent changes: the last deploy, configuration changes, provider status pages.
- Follow the runbook of any alert that fired (`documentation.6`).

### 3. Preserve evidence (devops-engineer; security-reviewer for a suspected breach)

- Before anything is restarted or rolled back, save the logs, error reports and metric snapshots needed to find the cause.
- For a suspected breach, keep everything that could show what was accessed. If stopping the harm means losing evidence, the user decides which comes first.

### 4. Mitigate (devops-engineer, with the user's approval)

Propose the least risky action that restores service, and take it only after the user's approval:

| Option | When |
| --- | --- |
| Turn off a feature flag | The problem is in a flagged feature (`architecture.14`) |
| Roll back | It started with a release. Follow its `rollback-plan.md` |
| Restart or scale workers | Queues are stuck or overloaded |
| Switch or pause a provider integration | A provider is failing |
| Maintenance mode | Continuing would cause damage, for example data corruption |

Record each action, its time and its effect.

### 5. Contain a breach (security-reviewer, only for a suspected breach)

- Propose containment to the user: revoke tokens or sessions, rotate exposed secrets, disable affected accounts, block the attack path.
- Each step needs the user's approval, one at a time.
- Look up the notification obligations recorded in `known-constraints.md`, for example to customers or authorities. The user decides what to do about them.

### 6. Communicate (the user)

- The user decides who is told, what, and when.
- If the user asks for one, technical-writer drafts the message from the timeline. The user sends it.

### 7. Fix (orchestrator)

Propose the fix's workflow to the user:

| The fix is | Workflow | Prompt |
| --- | --- | --- |
| Urgent | [hotfix](hotfix.md) | [ship-hotfix](../prompts/ship-hotfix.md) |
| Not urgent once service is restored | [bug-fix](bug-fix.md) | [fix-bug](../prompts/fix-bug.md) |
| Repairing data | [database-change](database-change.md) | [repair-data](../prompts/repair-data.md) |

- Once the user agrees, create the fix's work item folder and its `status.md`, with its track and workflow, "Step: 1" and the incident in Linked work items. Link it from this incident's `status.md` too.
- Keep the incident and fix separate. The fix workflow creates its own branch from the correct commit. In `git` mode commit only each item's own folder on its respective branch.
- The fix runs in its own session: its prompt is given this folder as its work item, and continues in it.

### 8. Confirm recovery (release-manager, devops-engineer)

- Run the post-deploy checks from the last `deployment.md`, and watch the error rate and latency.
- Record the end time when the user agrees the incident is over.

### 9. Post-incident review (devops-engineer, with every role involved)

devops-engineer writes `incident-report.md` in the work item folder from `.agents/templates/operations/incident-report.md`, using the timeline in `status.md`. The role that found the cause writes the Root cause section. It is blameless: it is about causes and fixes, not people.

Follow-up covers what would have prevented or shortened the incident:

- missing alerts (`observability.13`) and runbooks (`documentation.6`);
- missing tests (`testing.2`);
- missing rollback steps (`deployment.13`).

## Done when

- Service is restored and confirmed, and the user agreed the incident is over.
- The timeline and `incident-report.md` are complete, with the root cause or the next step to find it.
- Every follow-up action has a work item. After mitigation report interrupted commitments and proposed backlog changes to the plan owner where applicable.
- Any durable repository changes for the incident are merged through its `docs/` pull request, with the user's approval.
- For a breach: containment is done, and the user has decided on notification.

## Related

- Workflows: [hotfix](hotfix.md), [bug-fix](bug-fix.md), [database-change](database-change.md), [security-audit](security-audit.md)
- Templates: `.agents/templates/operations/incident-report.md`, `.agents/templates/release/rollback-plan.md`
- Rules: `security.24`, `deployment.1`, `deployment.13`, `observability.10`, `observability.13`, `documentation.6`
- Prompt: `.agents/prompts/handle-incident.md`
