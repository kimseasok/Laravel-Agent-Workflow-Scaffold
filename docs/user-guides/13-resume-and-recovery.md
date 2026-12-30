[Tutorial home](README.md)  /  Chapter 13  /  [Troubleshooting](troubleshooting.md)

# Resume after a restart or transfer work

Use this chapter if the agent stopped, you answered a question later, or a teammate is taking over. Start in the installed project. A branch name alone cannot tell you whether a session is still writing.

## Find the work item

Read the **Runtime policy** row in `.agents/context/repository-map.md`. It determines where to look, including during discovery.

| Policy | Same checkout | Different checkout |
| --- | --- | --- |
| `local`, the default | Look under `.agents/runtime/`. The ignored records persist across normal branch changes. | Obtain an authorized recovery copy and the matching commit. Git alone cannot restore ignored files. |
| `git` | Inspect records on the work branch and pending changes before switching. | Locate the shared commit containing the final records. Check the branch and commit. |
| `external` | Verify access to the approved store. | Use that same store and verify the code checkpoint separately. |

If the ID is unknown, use the full [resume prompt](../../.agents/prompts/resume-task.md) with the `<work-item>` placeholder left in place. The agent should offer accessible items for selection. Ask for the branch, workflow, last gate, next action and open questions. Missing records mean recovery is unresolved.

## Continue the same request

Replace the example ID and answer with the real values. Use `none` for answers if there are no new decisions. Include the original goal and stopping point.

**Agent message** · [Resume task](../../.agents/prompts/resume-task.md)

```text
Read AGENTS.md. Follow the full Prompt in .agents/prompts/resume-task.md.
The work item is .agents/runtime/20261229-product-visibility/.
My answers since the last session: Q-2: Hiding must retain the original price.
The original request was planning only through G2. Verify the store, active
session, branch, files, open questions and evidence before continuing.
If anything disagrees, show the discrepancy and stop. Do not start coding.
```

> **Agent** — The last session marked G2 complete, but the tasks file is missing.
>
> **You** — Stop. Locate the reviewed plan or identify the last supported step before moving forward.

Check `status.md` against the actual artifacts. If another session started less than a day ago, the agent must stop and ask you. For an older entry, confirm the prior writer stopped. Elapsed time, an empty folder or a timeout cannot prove that. Only the owner clears its active session. Ask for help when ownership is uncertain. Preserve unrelated edits and ignored records before any checkout change.

## Hand off across clones

For [GitLab-linked delivery](../../.agents/skills/manage-gitlab/SKILL.md#share-ownership-and-resume), coordinate the issue’s shared **Writer** as well as the work item’s **Active session**. The assignee is accountable, while the writer identifies one editing session.

1. **Outgoing writer** — Keep the shared slot, reconcile active workers and record the transfer. Clear your own Active session as the last edit and preserve that exact record in the approved store.
2. **Both readers** — With approval, share safe references to the branch, full commit, recovery location, last gate, open decisions and next action. Verify the recipient can retrieve the commit and the cleared records before release.
3. **Outgoing writer** — Release your own shared slot as a separate authorized action. If publication or release is uncertain, pause both sessions and reconcile the actual state.
4. **Incoming writer** — Verify the handoff, claim a fresh slot with approval and confirm the audit event. Check the branch and commit safely. Follow the [resume checks](../../.agents/scripts/README.md#check-the-handoff-and-merge-request) and resume prompt before editing.

If conditional updates are unavailable, use an agreed coordinator or shared store that guarantees exclusive access. Without one, stop. Keep local runtime paths, secrets and private evidence out of issues. If another host stores Git records, compare the commit, branch, status header, writer and gates manually. The helper expects records in the same GitLab project.

**Next** · Return to the first unfinished authorized step. If the requested phase was already complete, choose the [next prompt](reference.md) separately.
