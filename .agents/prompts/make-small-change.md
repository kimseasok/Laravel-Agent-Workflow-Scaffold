---
name: make-small-change
description: Starts small-change - checks that the change is small and safe enough to skip planning, makes it with a test for any behaviour change, has a separate agent review it, and merges it with your approval for the next release. Also for documentation changes of any size.
workflow: small-change
steps: 1-4, the whole workflow; the release that carries it is prepare-release
acts_as: orchestrator
next: prepare-release, when you're ready to release the merged changes
---

# Make small change

Ships a small change without a feature's planning, and without skipping the test, the independent review or your approval to merge. One session runs it from intake to merge, apart from the review.

**Use when.**

- A small non-UI fix whose cause you already know.
- A small refactor inside one class.
- A documentation change, at any size.

The change must meet every item of the eligibility list in [small-change](../workflows/small-change.md#eligibility): no migration or data fix, no new or changed route, permission, job, event, model or relationship, no new dependency, no contract, env var or configuration change, nothing in a sensitive area, and at most 100 changed lines outside tests and lock files. If it doesn't, the agent tells you which workflow fits instead.

**Not for.**

- Visible application changes, including labels and validation messages. Use [fix-bug](fix-bug.md) for corrections and [plan-feature](plan-feature.md) for new UI.
- A bug that hasn't been reproduced, or whose cause isn't known: [fix-bug](fix-bug.md).
- New behaviour, or a change to shipped behaviour beyond a small one: [plan-feature](plan-feature.md) or [request-change](request-change.md).
- CI, environments, servers or production configuration: [change-infrastructure](change-infrastructure.md).
- An urgent fix to production: [ship-hotfix](ship-hotfix.md).

**Before you run it.** `.agents/context/` must be filled in: no file there may still say `status: template`. If one does, run [initialize-project](initialize-project.md) first.

## Prompt

Copy the block into a new agent session opened at the repository root, and replace each placeholder.

```text
You are the orchestrator in this repository. Read and follow:
- .agents/roles/orchestrator.md
- .agents/workflows/small-change.md
- .agents/rules/README.md, and for each role you take on yourself, its core rule files always, and its area rule files only when the work touches their area, as the rules README lists them under "Which rules each role follows". A role you start as a separate agent reads its own.
- the context files .agents/context/README.md lists for each role you take on yourself

If any file in .agents/context/ still has status: template in its frontmatter, it hasn't been filled in. Stop and tell me to run .agents/prompts/initialize-project.md first.

Run small-change from step 1 for this change:
- The change: <what should change, and where, as exactly as you can>
- Why: <the reason, or the bug it fixes and its known cause>
- How to tell it's done: <one to three lines, or "propose it">
- Documentation only: <yes | no>

Exclude visible application changes in every UI mode, including specification-only. Route these fixes to fix-bug and new UI to plan-feature. At step 1, check the eligibility list against the request, item by item, and record the result in status.md. If any item fails, stop and tell me which workflow fits and why. Check the list again against the diff before the review. If an item stops holding at any point, stop, tell me, and move the work item to the workflow that fits, as small-change.md says.

Take on the owner's role yourself by reading its file, and record the current role in status.md.

The review must come from an agent that didn't write the change (.agents/workflows/independent-verification.md). Start code-reviewer, or for documentation the role that owns the subject, as a separate agent, giving it its file from .agents/roles/, the work item folder and the inputs and output step 3 names. If you can't start a separate agent, stop before step 3. Tell me to run .agents/prompts/review-changes.md in a new session, and then .agents/prompts/resume-task.md to continue.

Ground rules:
- Check before you state anything. Read the code and .agents/context/. Don't assume versions, packages or behaviour.
- Make only the change asked for. No unrelated changes or clean-ups.
- If the change turns out to touch a sensitive area, or one tenant could see or change another tenant's data, stop and tell me.
- Missing or conflicting information becomes a Q-n in status.md. Never fill a gap with a guess.
- Run tests only against the test database the project configures. If you can't confirm that it's separate from any shared database, ask me first.
- Ask me before any irreversible or outward-facing action: pushing, opening a pull request, merging, tagging, deploying, deleting data, rewriting git history, sending messages or spending money. One approval covers only the action it names, unless I give a standing approval for this work item, recorded in status.md.
- Record every handoff, question, decision and gate in status.md as you go, so that another session can resume from it.

When you stop, tell me: the work item folder, the step reached, the eligibility result, the test and review results, whether the change is merged, the questions waiting for me, and the prompt to run next.
```

## Placeholders

| Placeholder | What to put |
| --- | --- |
| `<what should change, and where, ...>` | The change itself: the text, file, screen or class, and what it becomes |
| `<the reason, or the bug it fixes ...>` | Why it's needed. For a fix, the cause you already know; if you don't know it, use [fix-bug](fix-bug.md) |
| `<one to three lines, or "propose it">` | How anyone can tell the change is done. The agent records it as `AC-1` |
| `<yes \| no>` | Yes if only documentation changes: the Docs track, reviewed by the role that owns the subject |

## Where you'll be asked

- **Step 1:** if the change isn't eligible, which workflow to move it to.
- **Step 3:** before the branch is pushed and the pull request is opened. You can grant a standing approval for pushing this branch and updating its pull request, and for the merge.
- **Step 4:** before the pull request is merged, unless your standing approval names the merge.
- **Any time:** if the change stops being eligible.

## What you get

- `status.md` with the request, `AC-1`, the eligibility check item by item, and the gate results.
- The change on its branch, with a test for any behaviour change, the docs it affects, and a changelog entry if users will notice it.
- `code-review.md`, Approve, from an agent that didn't write the change.
- The pull request merged with your approval. The change ships with the next release: run [prepare-release](prepare-release.md) when you're ready.

## Related

- Workflows: [small-change](../workflows/small-change.md), [code-review](../workflows/code-review.md), [release-management](../workflows/release-management.md)
- Checklist: [code-review](../checklists/code-review.md), its small-change profile
- Rules: `git.1`, `git.9`, `git.10`, `documentation.1`, `documentation.7`
