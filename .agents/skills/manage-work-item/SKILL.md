---
name: manage-work-item
description: Creates and keeps a work item's folder and status.md - track, workflow, current role, last gate, open questions, assumptions, decisions and accepted risks, skipped roles and the handoff log - and numbers IDs the way the orchestrator defines. Use when starting a request, raising a question, handing work over, recording a gate or decision, or resuming another session's work.
---

# Manage a work item

**Before starting or resuming.** If `.agents/SCAFFOLD` exists, stop here. Follow [Maintaining the scaffold](../../../AGENTS.md#maintaining-the-scaffold). Do not create a project branch or create, resume or update a work item.

Keeps the record that lets any session, human or agent, see where a piece of work stands and carry on from there. The orchestrator owns `status.md`, and is the only one that writes it. Other roles raise their questions, approvals needed and handoffs in their reports, and the orchestrator records them ([AGENTS.md › Working as a role agent](../../../AGENTS.md#working-as-a-role-agent)).

**Use when.**

- A request arrives and needs a work item.
- You raise a question, make an assumption, or hand work over.
- A gate passes or fails, the user decides something, or a role is skipped.
- You pick up work that another session started.

**Not for.** Writing the role artifacts themselves, such as `brief.md` or `code-review.md`. Use [fill-template](../fill-template/SKILL.md) for those.

## Source of truth

If this skill and these files disagree, the files win.

- [AGENTS.md](../../../AGENTS.md#ground-rules) governs ignored runtime files.
- [orchestrator.md](../../roles/orchestrator.md): Work item folder, IDs, Workflows, Gates, Escalate to the user, and Output: `status.md`
- [The workflows README](../../workflows/README.md): which workflow a request follows

## Starting a work item

For delivery linked to a GitLab issue, verify the [shared writer](../manage-gitlab/SKILL.md#share-ownership-and-resume) before taking local ownership. Keep the shared slot until the cleared handoff record is available to the next writer.
1. **Restate the request** in one paragraph. Choose its workflow and track from the Workflows table in `orchestrator.md`. If you can't tell, ask the user.
2. **Create the folder** at the location in `.agents/context/repository-map.md`, defaulting to `.agents/runtime/<YYYYMMDD>-<slug>/`. Use today's date and a short kebab-case slug, for example `20261211-invoice-export`. A release that carries several work items gets its own folder, as `orchestrator.md` describes under "Releases".
3. **Create the branch** `<type>/<YYYYMMDD>-<slug>` from the default branch, with the type for the track ([orchestrator.md › Branches](../../roles/orchestrator.md#branches)). Follow the policy in `.agents/context/repository-map.md`. Never force-add ignored runtime files without explicit user approval for those paths.
4. **Create `status.md`** from [work-item-status](../../templates/orchestration/work-item-status.md). Fill in the work item, track, workflow, scope and stopping point, branch, step, current role, next, waiting for user, active session, "none" for the last gate, and the request. Populate Outcomes from the request and constraints, following [Execution and handoffs](../../roles/orchestrator.md#execution-and-handoffs).
5. Only in `git` mode, commit the folder on the work item branch ([runtime README](../../runtime/README.md#where-work-items-live)). Respect workflow-specific commit order and read-only stops.

For linked work follow [planning across work items](../../roles/orchestrator.md#planning-across-work-items). Record source, revision and stable project IDs. Backlog candidates and status questions alone need no work item.

## Keeping status.md current

Update it at every handoff, so that the next session can resume from it.

| Event | What to write |
| --- | --- |
| A question | `Q-n (raised by <role>; settles <file and row or section>): <question>. Status: open`. When it's answered, replace `open` with `answered: <answer>`, with who answered and the date, and add it to the Log. Add it to Waiting for user while it is open |
| An assumption | The assumption, who made it, and `Confirmed by user: yes \| no`. A gate it affects doesn't pass while it is unconfirmed |
| A decision, or an accepted risk | Date, the decision or finding ID, who decided, and the reason. Only the user can accept a risk |
| A skipped role | The role and the reason. Skip only where the track allows it |
| A handoff | `<YYYY-MM-DD HH:MM> step <n> <role>: <what was handed over or returned>` in the Log. Update Step and Next |
| A role starts | Set Current role. Use the [assignment message](../../roles/orchestrator.md#assignment-and-return) to hand over the relevant outcomes and checks |
| A result changes | Update Outcomes under [Progress and recovery](../../roles/orchestrator.md#progress-and-recovery). Log the observation, cause and next action. Retain an earlier result in the Log when it becomes stale |
| A session starts or stops | Follow the status template’s ownership check. Only the owner clears its own entry |
| A role agent starts or stops | Add its role, safe reference if available, files and start time to Agents running. Remove it after confirming it stopped and reconciling the delivered or partial work |
| An approval is asked for | Add it to Waiting for user, with the action and target. Record the answer under Decisions, and remove it from Waiting for user |
| A gate passes | Check its conditions against the files first ([orchestrator.md](../../roles/orchestrator.md#gates)). Then set Last gate passed and log the result |

## IDs

- **Only the orchestrator numbers IDs in `status.md`.** A role that runs as a separate agent returns `QUESTION:` lines, and the orchestrator numbers them. Roles number the IDs in their own documents, such as `AC-n` or `CR-n`.
- **Number IDs within the work item,** and never reuse them: `Q-n`, `US-n`, `AC-n`, `BR-n`, `NFR-n`, `ADR-n`, `T-n`, `TC-n`, `CR-n`, `SEC-n`, `BUG-n`. The table in `orchestrator.md`, IDs, says which role assigns each.
- **A dropped item keeps its ID,** marked "Removed:" with the reason.
- **Outside the work item,** prefix the folder name, for example `20261211-invoice-export/ADR-2`.

## When to bring something to the user

Bring it to the user, and stop, in the cases `orchestrator.md` lists under "Escalate to the user":

- a requirement that changes what gets built is missing, ambiguous or in conflict;
- scope grows beyond `brief.md`;
- an irreversible or outward-facing action is next ([request-approval](../request-approval/SKILL.md));
- a Critical finding is raised;
- an incident is declared, or a breach is suspected;
- the same gate fails twice for the same reason.

## Resuming

1. Read `status.md` and every file in the folder. Acquire ownership under the status template’s Active session instructions before writing. Apply new answers and decisions, retaining the recorded scope and stopping point unless the user changes them. For Agents running, follow [Resuming agents](../../roles/orchestrator.md#resuming-agents).
2. Don't trust the record. Check that the branch, commits and files it names exist. Check that the last gate's conditions still hold ([verify-claim](../verify-claim/SKILL.md)). If the working tree has uncommitted changes outside `.agents/runtime/` or a branch switch could overwrite any records including ignored ones, record `git status` in the Log, and ask the user before going on: a session may have stopped half way.
3. Record any mismatch as a `Q-n`, and bring it to the user before continuing.

## Handoff check

Compare Outcomes with the request and amendments at each handoff. Link each result to the artifact and check that support it. If evidence has gone stale, log the previous result, reopen the row and name the next check.

## Related skills

- [manage-gitlab](../manage-gitlab/SKILL.md) for selected GitLab projects.
- [manage-documentation](../manage-documentation/SKILL.md) for discovery and durable publication.

- [request-approval](../request-approval/SKILL.md): actions that need the user's approval.
- [fill-template](../fill-template/SKILL.md): the role artifacts in the folder.
- [verify-claim](../verify-claim/SKILL.md): checking a recorded state when resuming.
