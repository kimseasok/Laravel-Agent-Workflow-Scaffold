---
name: incident-report
description: Blameless post-incident review - severity, times, tenants, users and data affected, the timeline, root cause or the next step to find it, what helped and what got in the way, communication and breach decisions, and follow-up actions each with a work item. Filled in as incident-report.md.
filled_by: [devops-engineer]
output: incident-report.md
---

# Incident report

Learns from an incident, so that it doesn't happen again or is shorter next time. It is blameless: it is about causes and fixes, not people.

**When to use.** Step 9 of [incident-management](../../workflows/incident-management.md), once the user agrees the incident is over. devops-engineer writes it, with every role involved. The role that found the cause writes the Root cause section.

**Save as.** `incident-report.md` in the incident's work item folder, `.agents/runtime/<YYYYMMDD>-incident-<slug>/`.

**How to fill it in.**

- Copy the block below into the file named in **Save as**, and replace every `<placeholder>`.
- Keep every heading. If a section does not apply, write "None" and say why.
- Build the timeline from the one in `status.md`. Give every time with its timezone.
- State what the evidence shows. Where it shows nothing, write "unknown", and the next step to find out. Don't guess a cause.
- Refer to tenants and users by ID. Never copy real personal data, secrets or tokens into the report.
- Every follow-up action gets a work item. The user sets its priority.

## Template

````markdown
# Incident: <title>

- Work item: <YYYYMMDD-incident-slug>
- Severity: Critical | High | Medium | Low
- Started: <time, timezone>
- Detected: <time>, by <alert, user report or failed check>
- Mitigated: <time>
- Resolved: <time, agreed by the user>
- Tenants and users affected: <IDs or counts, and how they were found (`observability.10`)>
- Data affected: <what, how much, whether it was lost, corrupted or exposed, or None>
- Suspected breach: Yes | No

## Summary
<Two or three sentences: what happened, what users saw, how it was resolved.>

## Timeline
| Time | Event or action | By |
| --- | --- | --- |
| <time> | <observation, decision or action, and its effect> | <role, or the user> |

## Root cause
<What the evidence shows, with the evidence. "Unknown" where it shows nothing, with the next step to find out. For a security flaw whose fix isn't released yet, say what was wrong and where the details are held, not how to exploit it (`security.1`).>

## Production actions taken
| Time | Action | Approved by | Effect |
| --- | --- | --- | --- |
| <time> | <for example roll back, flag off, restart workers> | <the user, or the advance approval in release.md> | <effect> |

## Breach handling (suspected breach only)
- Containment: <tokens revoked, secrets rotated, accounts disabled, path blocked>
- Notification obligations: <from known-constraints.md>
- The user's decision on notification: <decision and date>

## Communication
<Who was told what, and when, as the user decided. Agents never contact customers, providers or authorities.>

## What helped, and what got in the way
- Helped: <for example an alert that fired early, a tested rollback plan>
- Got in the way: <for example a missing runbook, no tenant filter on errors>

## Fixes
| Fix | Work item | Workflow |
| --- | --- | --- |
| <the fix> | <YYYYMMDD-slug> | hotfix / bug-fix / database-change |

## Follow-up
| Action | Prevents or shortens | Work item | Owner |
| --- | --- | --- | --- |
| <action> | <missing alert (`observability.13`), runbook (`documentation.6`), test (`testing.2`) or rollback step (`deployment.13`)> | <YYYYMMDD-slug> | <role> |
````

## Checks before handoff

- The timeline matches the one in `status.md`, with every production action and who approved it.
- The root cause is supported by evidence, or says "unknown" with the next step.
- Every follow-up action has a work item.
- For a suspected breach, containment is recorded, and so is the user's decision on notification.
- The report names no one as at fault, and contains no real personal data, secrets or tokens.

## Related

- Workflows: [incident-management](../../workflows/incident-management.md), [hotfix](../../workflows/hotfix.md)
- Role: `.agents/roles/devops-engineer.md`
- Templates: [rollback-plan.md](../release/rollback-plan.md), [deployment-plan.md](../release/deployment-plan.md)
- Rules: `security.24`, `deployment.1`, `observability.10`, `observability.13`, `documentation.6`
