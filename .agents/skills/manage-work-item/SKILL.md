---
name: manage-work-item
description: Creates and keeps a work item's folder and status.md - track, workflow, current role, last gate, open questions, assumptions, decisions and accepted risks, skipped roles and the handoff log - and numbers IDs the way the orchestrator defines. Use when starting a request, raising a question, handing work over, recording a gate or decision, or resuming another session's work.
---

# Manage a work item

Keeps the record that lets any session, human or agent, see where a piece of work stands and carry on from there. The orchestrator owns `status.md`, and is the only one that writes it. Other roles raise their questions, approvals needed and handoffs in their reports, and the orchestrator records them ([AGENTS.md › Working as a role agent](../../../AGENTS.md#working-as-a-role-agent)).

**Use when.**

- A request arrives and needs a work item.
- You raise a question, make an assumption, or hand work over.
- A gate passes or fails, the user decides something, or a role is skipped.
- You pick up work that another session started.

**Not for.** Writing the role artifacts themselves, such as `brief.md` or `code-review.md`. Use [fill-template](../fill-template/SKILL.md) for those.

## Source of truth

If this skill and these files disagree, the files win.

- [orchestrator.md](../../roles/orchestrator.md): Work item folder, IDs, Workflows, Gates, Escalate to the user, and Output: `status.md`
- [The workflows README](../../workflows/README.md): which workflow a request follows

## Starting a work item

1. **Restate the request** in one paragraph. Choose its workflow and track from the Workflows table in `orchestrator.md`. If you can't tell, ask the user.
2. **Create the folder** `.agents/runtime/<YYYYMMDD>-<slug>/`. Use today's date and a short kebab-case slug, for example `20261211-invoice-export`. A release that carries several work items gets its own folder, as `orchestrator.md` describes under "Releases".
3. **Create the branch** `<type>/<YYYYMMDD>-<slug>` from the default branch, with the type for the track ([orchestrator.md › Branches](../../roles/orchestrator.md#branches)). The work item folder is committed on it ([runtime README](../../runtime/README.md#where-work-items-live)).
4. **Create `status.md`** from [work-item-status](../../templates/orchestration/work-item-status.md). Fill in the work item, track, workflow, branch, step, current role, next, waiting for user, active session, "none" for the last gate, and the request.

## Keeping status.md current

Update it at every handoff, so that the next session can resume from it.

| Event | What to write |
| --- | --- |
| A question | `Q-n (raised by <role>; settles <file and row or section>): <question>. Status: open`. When it's answered, replace `open` with `answered: <answer>`, with who answered and the date, and add it to the Log. Add it to Waiting for user while it is open |
| An assumption | The assumption, who made it, and `Confirmed by user: yes \| no`. A gate it affects doesn't pass while it is unconfirmed |
| A decision, or an accepted risk | Date, the decision or finding ID, who decided, and the reason. Only the user can accept a risk |
| A skipped role | The role and the reason. Skip only where the track allows it |
| A handoff | `<YYYY-MM-DD HH:MM> step <n> <role>: <what was handed over or returned>` in the Log. Update Step and Next |
| A role starts | Set Current role |
| A session starts or stops | Set Active session, or set it back to "none" |
| A role agent is started, or reports back | Add it to Agents running, with the files it writes and the time, or remove it |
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

1. Read `status.md` and every file in the folder. If Active session names another session that started less than a day ago, stop and ask the user. Otherwise, set Active session to this one. If Agents running lists agents, they may still be working: while `git status` shows their files changing, don't start a role that writes the same files, and ask the user whether they have stopped before starting one again.
2. Don't trust the record. Check that the branch, commits and files it names exist. Check that the last gate's conditions still hold ([verify-claim](../verify-claim/SKILL.md)). If the working tree has uncommitted changes outside `.agents/runtime/`, record `git status` in the Log, and ask the user before going on: a session may have stopped half way.
3. Record any mismatch as a `Q-n`, and bring it to the user before continuing.

## Related skills

- [request-approval](../request-approval/SKILL.md): actions that need the user's approval.
- [fill-template](../fill-template/SKILL.md): the role artifacts in the folder.
- [verify-claim](../verify-claim/SKILL.md): checking a recorded state when resuming.
