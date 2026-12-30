---
name: ship-hotfix
description: Starts hotfix - an urgent fix to production ahead of the regular release. Branches from the released commit, reproduces, writes a failing regression test, makes the smallest fix, reviews it, checks it once on staging, releases with your Go, and merges the fix back to the default branch. Continues in the work item an incident created, and may run during an incident before the project is set up.
workflow: hotfix
steps: 1-11, the whole workflow, including the release
acts_as: orchestrator
next: resume-task, if a session stops partway, or on the incident the hotfix came from
---

# Ship hotfix

Fixes production fast without skipping the proof. A hotfix shortens the waiting, not the checks: it still needs a reproduction, a regression test, a code review, a staging check, a rollback plan and your Go.

**Use when.**

- A Critical or High bug in production can't wait for the next regular release.
- An incident needs an urgent fix. [handle-incident](handle-incident.md) creates the fix's work item; name it below, and the hotfix continues in it.
- A known vulnerability in a dependency must be fixed sooner than the next release allows (`security.22`).

You confirm that it is urgent enough.

**Not for.**

- A bug that can wait for the next release: [fix-bug](fix-bug.md).
- Restoring service during an outage. Run [handle-incident](handle-incident.md) first. Its mitigation, such as a rollback or a feature flag, usually comes before the hotfix.

**Before you run it.** Production must be on a known commit: a release tag (`git.12`), or the production commit recorded in `.agents/context/current-release.md`. `.agents/context/` should be filled in. During an incident it may not be yet: the hotfix still runs, and each decision the context files would hold comes to you as a question.

## Prompt

Copy the block into a new agent session opened at the repository root, and replace each placeholder.

```text
You are the orchestrator in this repository. Read and follow:
- .agents/roles/orchestrator.md
- .agents/workflows/hotfix.md
- .agents/workflows/release-management.md, for its hotfix profile
- .agents/rules/README.md, and for each role you take on yourself, its core rule files always, and its area rule files only when the work touches their area, as the rules README lists them under "Which rules each role follows". A role you start as a separate agent reads its own.
- the context files .agents/context/README.md lists for each role you take on yourself, where they are filled in

If any file in .agents/context/ still has status: template in its frontmatter, the project isn't set up. Continue only if this hotfix comes from an incident, with the incident's work item named below: then raise a Q-n for each decision those files would hold, and ask me. Otherwise stop and tell me to run .agents/prompts/initialize-project.md first.

Work item: <.agents/runtime/ folder the incident created for this fix, or "new">

Run hotfix from step 1 for this problem:
- What is broken in production: <the actual behaviour, and its effect on users>
- What should happen: <the intended behaviour>
- Since when, and who is affected: <time, tenants or "all", user roles>
- Release in production: <version, tag or commit, or "find it">
- Incident work item: <.agents/runtime/ folder of the incident, or "none">
- Evidence: <error message, log lines, alert, or "none">

If a work item folder is named above, continue in it: read its status.md, and don't create another. Otherwise create one at step 1.

At step 1, show me why this needs a hotfix rather than a normal bug fix, and wait for me to confirm before creating the branches.

For a pending pre-build UX review in either Figma mode, assign a second ui-ux-designer who did not author the design. If separate agents are unavailable, stop before review and give me the Independent UX review assignment from .agents/roles/ui-ux-designer.md for a fresh session. Return the read-only report to the owning orchestrator on the same item. Verify the review and obtain my explicit design approval before proceeding.

Run each step with the role the workflow names. Start each role as a separate agent, giving it its file from .agents/roles/, the work item folder and the inputs and output the step names. If you can't start separate agents, take on one role at a time by reading its file, and record the current role in status.md.

Reviews and verification must come from an agent that didn't write the fix (.agents/workflows/independent-verification.md). If you can't start separate agents for them, stop before step 7's review. Tell me to run .agents/prompts/review-changes.md in a new session, and then .agents/prompts/resume-task.md to continue.

Ground rules:
- Check before you state anything. Read the code at the released commit, the logs I pointed to and .agents/context/. Don't assume versions, packages or behaviour.
- Time pressure doesn't replace evidence. Reproduce the bug on the released version outside production. If it can only be reproduced in production, stop and let me decide.
- Make the smallest change that fixes the cause. No refactoring, no unrelated changes, and no new dependency unless there is no alternative.
- Copy no real personal data, secrets or tokens into the work item: redact them.
- Until the fix is released, how to exploit a security flaw stays out of the work item, commits and pull requests: write only where the details are held, the restricted place recorded in .agents/context/known-constraints.md (security.1). If none is recorded, ask me for one, and record it there. The fix and its regression test are still committed, with a title and description that say what is fixed, not how to exploit it.
- If one tenant can see or change another tenant's data, stop and tell me at once.
- Missing or conflicting information becomes a Q-n in status.md. Never fill a gap with a guess.
- Run tests only against the test database the project configures. If you can't confirm that it's separate from any shared database, ask me first.
- Ask me before any irreversible or outward-facing action: pushing, opening a pull request, merging, tagging, deploying, running migrations on a shared database, deleting data, rewriting git history, sending messages or spending money. One approval covers only the action it names, unless I give a standing approval for the hotfix's branches, the merge-back branch included, recorded in status.md, or my Go at G6 lists the action. I give the Go myself.
- Record every handoff, question, decision and gate in status.md as you go, so that another session can resume from it.

When you stop, tell me: the work item folder, the step reached, the cause with its evidence, whether the fix is in production and merged back, the follow-up work items, the questions waiting for me, and the prompt to run next.
```

## Placeholders

| Placeholder | What to put |
| --- | --- |
| `<.agents/runtime/ folder the incident created ...>` | The fix's work item from [handle-incident](handle-incident.md), step 7, or "new" |
| `<the actual behaviour, and its effect on users>` | What is going wrong, and what users can't do because of it |
| `<the intended behaviour>` | What should happen |
| `<time, tenants or "all", user roles>` | When it started, and who is affected. Use tenant IDs, not customer names |
| `<version, tag or commit, or "find it">` | The release running in production. The agent checks it against the tags and `current-release.md` |
| `<.agents/runtime/ folder of the incident, ...>` | The incident's work item, if one was declared, so the two are linked |
| `<error message, log lines, alert, ...>` | Redact personal data, secrets and tokens before pasting |

## Where you'll be asked

- For a visible fix in either Figma mode, approve the independently reviewed design before implementation. If setup or access is missing, consider an immediate non-UI mitigation separately.

- **Step 1:** to confirm that this is a hotfix.
- **Step 2:** before the base branch `hotfix/<version>-base` is pushed. You can grant a standing approval for pushing the hotfix branch and opening or updating its pull request.
- **Step 3:** if the bug can only be reproduced in production, whether to reproduce it there or fix it from the evidence.
- **Triage:** at once, if one tenant can see or change another tenant's data.
- **Step 7:** before the branch is pushed and the pull request against the base is opened, unless a standing approval covers it.
- **Step 8:** before the merge into the base, and before the staging deploy.
- **Step 9:** for the Go at G6. Your Go can list the tag, the hosted release and the production deploy; otherwise you're asked for each. After a No-go: whether the hotfix continues, then the same approvals as steps 7 and 8 for its next branch; or, if you drop it, before its `docs/` branch is pushed and its pull request opened and merged, and before the base and hotfix branches are deleted.
- **Step 10:** before the merge-back branch is pushed and its pull request opened, unless a standing approval covers them, and before the fix is merged back to the default branch.

## What you get

- The bug reproduced on the released version, recorded as `BUG-n`.
- A regression test that fails on the released commit and passes with the fix.
- The smallest fix, reviewed, with `code-review.md`, and `security-review.md` for sensitive areas.
- The changelog entry, `deployment.md` and `rollback-plan.md`, committed with the fix.
- The fix checked once on staging, with the critical journeys smoke-tested, in `qa-report.md`.
- `release.md`, and the fix in production after your Go.
- The fix, its regression test and the work item's records merged back to the default branch, with CI green.
- Follow-up work items for the deeper fixes the hotfix left out.

If the hotfix came from an incident, run [resume-task](resume-task.md) on the incident's work item to confirm recovery and write the review.

## Related

- Workflows: [hotfix](../workflows/hotfix.md), [release-management](../workflows/release-management.md), [incident-management](../workflows/incident-management.md)
- Templates: [defect-report](../templates/qa/defect-report.md), [deployment-plan](../templates/release/deployment-plan.md), [rollback-plan](../templates/release/rollback-plan.md)
- Rules: `git.12`, `testing.2`, `security.22`, `deployment.1`, `deployment.13`
