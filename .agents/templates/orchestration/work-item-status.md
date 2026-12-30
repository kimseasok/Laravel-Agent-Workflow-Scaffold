---
name: work-item-status
description: The work item's running record - request, track, workflow, current role, gates, open questions, assumptions, decisions and approvals, skipped roles, checklist results and the handoff log, so that any session can resume from it. Filled in as status.md.
filled_by: [orchestrator]
output: status.md
---

# Work item status

The record of a work item: what was asked, where it stands, what is waiting for the user, and everything that was handed over, decided or approved. Another session uses this file to locate and check the evidence, so it is updated at every handoff, not at the end.

**When to use.** Every work item, on every track. The orchestrator creates it at intake, before any other file.

**Save as.** `status.md` in the work item’s [selected store](../../runtime/README.md#where-work-items-live). The local path is `.agents/runtime/<YYYYMMDD>-<slug>/`. A release that carries several work items gets its own folder and its own `status.md` ([orchestrator.md](../../roles/orchestrator.md), Work item folder, Releases).

**How to fill it in.**

- Copy the block below into the file named in **Save as**, and replace every `<placeholder>`.
- Keep every heading. A section with nothing in it yet says "None yet". The sections marked "Incident only" and "Release only" are deleted on other tracks.
- **Updated in place:** the header fields, the Status of each question and assumption, the Outcomes, Documentation impact and Gates tables. Log changes to scope or previously reported results. Keep them current, so that the header alone says where the work stands, what happens next and what is waiting for the user.
- **Append-only:** Decisions, approvals and accepted risks; Checklist results; Timeline; Log. Write entries as they happen, newest last. Never rewrite or delete one: correct it with a new entry that says what changed.
- **Only the orchestrator writes this file.** Roles that run as separate agents return their questions and results, and the orchestrator records them (`AGENTS.md`, Working as a role agent).
- **Active session:** only one session may own the record. If another session started less than a day ago, stop and ask the user. For older entries, confirm the previous writer stopped before taking over. If uncertain, ask. Set this field on acquisition. Only the owner may update the record and clear its own entry on exit. For a [GitLab transfer](../../skills/manage-gitlab/SKILL.md#share-ownership-and-resume), keep the shared writer slot until the cleared record is available to the recipient.
- **Agents running:** the role agents this session has started and not yet heard back from, each with the files it writes. A session that stops while agents run leaves them listed, so the next session can check their actual state before assigning overlapping work. Use a non-sensitive agent reference where available. Never store access tokens.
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
- Scope: <originating prompt or direct request, current authorized phase and stopping point>
- Branch: <type>/<work-item-id>, or "none yet"
- Step: <step number and name in the workflow>
- Current role: <role>
- Next: <the next step, and who takes it>
- Waiting for user: <each open Q-n, each approval asked for with its action and target, and each gate the user decides>, or nothing
- Active session: <who, started YYYY-MM-DD HH:MM>, or none
- Agents running: <role, safe agent reference if available, the files it writes, started YYYY-MM-DD HH:MM; one line each>, or none
- Last gate passed: <G1..G6, or none>
- Request: <one-paragraph restatement of what was asked, in the user's terms>
- Planning links: <source and revision, goal / epic / backlog and sprint IDs if applicable, evidence reported and pending sync, or None. For GitLab include safe project, issue, writer, checkpoint, recovery, MR and pipeline references when applicable>
- Linked work items: <work item IDs and how they relate (shipped by, fixes, follows up, released in), or None>

## Outcomes
| Requested result or constraint | Source or ID | Owner | How to check | State | Evidence or next action |
| --- | --- | --- | --- | --- | --- |
| <observable result> | <request, AC or decision> | <role> | <expected observation> | Pending / Running / Partial / Failed / Blocked / Verified / Completed / Deferred | <artifact and revision, result, blocker or user decision> |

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
- UX review: <UX-n> | <YYYY-MM-DD> | <Pass, Failed or Blocked> | <file alias> | <revision> | <digest> | <reviewer alias> | <safe review reference>
- UI decision: <DEC-n> | <YYYY-MM-DD> | <Approved, Rejected or Withdrawn> | <file alias> | <revision> | <digest> | <UX-n> | <user words or safe decision reference>

## Skipped roles
- <role>: <reason, allowed by the track>

## Documentation and recovery
- Policy and branch, owner, authorized recovery location and retention or unresolved question: <safe references>
- Existing sources checked, conflicts, planned changes and owners: <paths and outcome>
- Approved knowledge and required evidence: <source → durable destination or justified exclusion, access and restore checks, reviewer, date and pending follow-up>

## UI approval

- Design digest: <output of check-ui.php --fingerprint>
- UX reviewer: <safe independent reviewer alias>
- UX result: <Pass, Failed, Blocked or Pending>
- UX evidence: <latest UX-n>
- User decision: <Approved, Rejected, Withdrawn or Pending>
- Approval evidence: <latest DEC-n or Pending>

## Documentation impact

| Topic | Destination | Owner | Status | Evidence |
| --- | --- | --- | --- | --- |
| <topic> | <durable path, external ID or -> | <role> | <state> | <source and result, reason or task> |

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
- <YYYY-MM-DD HH:MM> step <n> <role>: <outcome or task, change of state, observed evidence, reason and next action>
````

## Checks before handoff

The orchestrator checks these before each handoff, and when resuming:

- Every header field is up to date: Scope, Step, Current role, Next, Waiting for user, Active session, Agents running and Last gate passed.
- Each requested outcome has an owner and a check. Use [Progress and recovery](../../roles/orchestrator.md#progress-and-recovery) for state changes. Run the [completion audit](../../roles/orchestrator.md#completion-audit) before declaring success. Deferred requires a recorded user decision. For unfinished outcomes, name the next action and any blocker.
- In Figma modes append [dated UX reviews and UI decisions](../../scripts/README.md#check-uiphp) under Decisions. Update UI approval in place. A new review resets the decision to Pending. Never edit earlier entries. Omit unused example lines. Reopen on changes as [design-ui](../../skills/design-ui/SKILL.md#visual-approval) requires. For other items use “Not applicable” with the reason.
- For discovery and features follow [Track documentation impact](../../skills/manage-documentation/SKILL.md#track-documentation-impact). Keep one table and log changes to its rows. Record check results and revisions in the Log. Other tracks may use the table or keep their existing documentation record.

- Every question raised by any role is listed, with its status.
- Every approval of an irreversible or outward-facing action is recorded with the user's words.
- Every gate result was checked against the files, not taken from a role's report.
- The Log names the last handoff, so that a new session knows the next step.

## Related

- [Diagram review](../../checklists/diagram-review.md) and [design diagrams](../../skills/design-diagrams/SKILL.md).

- Role: `.agents/roles/orchestrator.md`, Output: `status.md`
- Skills: [manage-work-item](../../skills/manage-work-item/SKILL.md), [request-approval](../../skills/request-approval/SKILL.md)
- Prompt: [resume-task](../../prompts/resume-task.md)
- Checklists: [definition-of-ready](../../checklists/definition-of-ready.md), [definition-of-done](../../checklists/definition-of-done.md)
