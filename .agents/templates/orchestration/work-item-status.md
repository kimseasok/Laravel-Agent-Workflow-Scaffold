---
name: work-item-status
description: The work item's running record - request, track, workflow, current role, gates, open questions, assumptions, decisions and approvals, skipped roles, checklist results and the handoff log, so that any session can resume from it. Filled in as status.md.
filled_by: [orchestrator]
output: status.md
---

# Work item status

The record of a work item: what was asked, where it stands, what is waiting for the user, and everything that was handed over, decided or approved. Another session resumes from this file alone, so it is updated at every handoff, not at the end.

**When to use.** Every work item, on every track. The orchestrator creates it at intake, before any other file.

**Save as.** `status.md` in the work item folder, `.agents/runtime/<YYYYMMDD>-<slug>/`. A release that carries several work items gets its own folder and its own `status.md` ([orchestrator.md](../../roles/orchestrator.md), Work item folder, Releases).

**How to fill it in.**

- Copy the block below into the file named in **Save as**, and replace every `<placeholder>`.
- Keep every heading. A section with nothing in it yet says "None yet". The sections marked "Incident only" and "Release only" are deleted on other tracks.
- **Updated in place:** the header fields, the Status of each question and assumption, and the Gates table. Keep them current, so that the header alone says where the work stands, what happens next and what is waiting for the user.
- **Append-only:** Decisions, approvals and accepted risks; Checklist results; Timeline; Log. Write entries as they happen, newest last. Never rewrite or delete one: correct it with a new entry that says what changed.
- **Only the orchestrator writes this file.** Roles that run as separate agents return their questions and results, and the orchestrator records them (`AGENTS.md`, Working as a role agent).
- **Active session:** set it when a session starts work on this item, and set it back to "none" when the session stops. If it names another session that started less than a day ago, don't work on the item: ask the user. One session works on a work item at a time.
- **Agents running:** the role agents this session has started and not yet heard back from, each with the files it writes. A session that stops while agents run leaves them listed, so the next session knows to wait for them rather than start the same role again.
- The formats of questions, assumptions, decisions, approvals and handoffs are in [manage-work-item](../../skills/manage-work-item/SKILL.md). Approvals follow [request-approval](../../skills/request-approval/SKILL.md): the date, the action and its target, and the user's words.
- Before setting "Last gate passed", check the gate's conditions against the files ([orchestrator.md](../../roles/orchestrator.md), Gates). A gate the track doesn't use is recorded as "N/A on this track" ([Gates on each track](../../roles/orchestrator.md#gates-on-each-track)).
- Keep real personal data, secrets and tokens out of this file. Refer to tenants and users by ID.
- Until its fix is released, how to exploit a vulnerability in released code stays out of this file, the timeline included: write only where the details are held (`security.1`).

## Template

````markdown
# <title>

- Work item: <YYYYMMDD-slug>
- Track: Feature | Bug | Refactor / chore | Small change | Docs | Infra / CI | Setup | Spike | Incident | Release
- Workflow: <file in .agents/workflows/>
- Branch: <type>/<work-item-id>, or "none yet"
- Step: <step number and name in the workflow>
- Current role: <role>
- Next: <the next step, and who takes it>
- Waiting for user: <each open Q-n, each approval asked for with its action and target, and each gate the user decides>, or nothing
- Active session: <who, started YYYY-MM-DD HH:MM>, or none
- Agents running: <role, the files it writes, started YYYY-MM-DD HH:MM; one line each>, or none
- Last gate passed: <G1..G6, or none>
- Request: <one-paragraph restatement of what was asked, in the user's terms>
- Linked work items: <work item IDs and how they relate (shipped by, fixes, follows up, released in), or None>

## Gates
| Gate | Result | Date | Checked or approved by | Notes |
| --- | --- | --- | --- | --- |
| <G1 Scope> | Passed / Failed: <reason> | <date> | <the user, or orchestrator> | <files checked> |

## Open questions
- Q-1 (raised by <role>; settles <context file and row, or work item file and section>): <question>. Status: open | answered: <answer>, by <who>, <date>

## Assumptions
- <assumption>. Made by <role>. Confirmed by user: yes | no

## Decisions, approvals and accepted risks
- <date> <decision, approval of an action and its target, standing approval with its scope and end, or accepted finding ID>. By <who>. Reason or words: <why, or the user's words>

## Skipped roles
- <role>: <reason, allowed by the track>

## Checklist results
- <date> <checklist>: <a> yes, <b> N/A (items and reasons), <c> no (finding IDs)

## Timeline (Incident only)
| Time | Observation, decision or action | By |
| --- | --- | --- |
| <time, with timezone> | <what happened or was done> | <role, or the user> |

## Work items carried (Release only)
| Work item | Version | Status |
| --- | --- | --- |
| <YYYYMMDD-slug> | <version> | Included / Removed: <reason> / Closed |

## Log
- <YYYY-MM-DD HH:MM> step <n> <role>: <what was started, handed over or returned>
````

## Checks before handoff

The orchestrator checks these before each handoff, and when resuming:

- Every header field is up to date: Step, Current role, Next, Waiting for user, Active session, Agents running and Last gate passed.
- Every question raised by any role is listed, with its status.
- Every approval of an irreversible or outward-facing action is recorded with the user's words.
- Every gate result was checked against the files, not taken from a role's report.
- The Log names the last handoff, so that a new session knows the next step.

## Related

- Role: `.agents/roles/orchestrator.md`, Output: `status.md`
- Skills: [manage-work-item](../../skills/manage-work-item/SKILL.md), [request-approval](../../skills/request-approval/SKILL.md)
- Prompt: [resume-task](../../prompts/resume-task.md)
- Checklists: [definition-of-ready](../../checklists/definition-of-ready.md), [definition-of-done](../../checklists/definition-of-done.md)
