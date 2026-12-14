---
name: audit-uncommitted-changes
description: Starts code-review on the uncommitted changes in the working tree - staged, unstaged and untracked - recorded against the base commit at a stated time, without changing the working tree, with findings and a verdict.
workflow: code-review
steps: 1-5, scoped to uncommitted changes
acts_as: orchestrator
next: fix the findings, then commit; or review-changes once committed
---

# Audit uncommitted changes

Reviews work that hasn't been committed yet: yours, or another session's. The reviewer records exactly what was in the working tree and when, then reviews it like any change. Nothing in the working tree is changed, staged or committed.

**Use when.**

- You want a check before you commit.
- Another agent session left changes in the working tree, and you want to know whether they're sound.

**Not for.**

- Committed changes, a branch or a pull request: use [review-changes](review-changes.md).
- A security or quality audit of a whole module: use [audit-module](audit-module.md).

**Run it in a new session.** The review must not come from the agent that made the changes.

## Prompt

Copy the block into a new agent session opened at the repository root, and replace each placeholder.

```text
You are the orchestrator in this repository. Read and follow:
- .agents/roles/orchestrator.md
- .agents/workflows/code-review.md
- for each reviewing role you take on yourself, its core rule files always, and its area rule files only when the changes touch their area, as .agents/rules/README.md lists them under "Which rules each role follows"
- the files .agents/context/README.md lists for each role you take on yourself, if they are filled in

Review the uncommitted changes in this working tree.

What the changes are meant to do: <purpose, or "unknown">
Work item: <.agents/runtime/<work-item>/, or "none">

If I named no work item and the changes belong to one, because the current branch is that work item's branch, use it. Otherwise create one with track Spike, as the workflow says, without switching branches. Its folder is the only thing you add to the working tree: leave it uncommitted, and tell me where it is.

If there is a work item, read its status.md, requirements.md, architecture.md, tasks.md and implementation.md.

Start code-reviewer as a separate agent, giving it .agents/roles/code-reviewer.md, the work item folder and this scope. If you can't start separate agents, take on the code-reviewer role yourself by reading its file. In either case, you must not have made any of the changes under review; if you did, stop and tell me.

If the changes touch a sensitive area listed in .agents/roles/orchestrator.md (Tracks), also start security-reviewer with .agents/roles/security-reviewer.md and .agents/checklists/security-review.md. If you can't start it, tell me.

Scope, recorded in code-review.md before you review:
- the time, the current branch and the base commit (git rev-parse HEAD);
- git status;
- the staged diff (git diff --cached) and the unstaged diff (git diff);
- every untracked file, which you read in full. Skip only files that .gitignore covers.
Leave .agents/runtime/ out of the scope: it holds work item records, including the ones this review writes.

Ground rules:
- Leave the working tree exactly as you found it, apart from the work item files this review writes in .agents/runtime/. Don't stash, stage, commit, check out, reset, clean, or run anything that rewrites files, such as a formatter or linter in fix mode. Run them in check mode only.
- If the working tree changes while you review, record that, and review against what you recorded.
- Run tests only against the test database the project configures. If you can't confirm that it's separate from any shared database, ask me before running them.
- An untracked file that holds secrets, credentials or real personal data is a finding (git.5). Don't copy its contents into the work item.
- Every finding names its location, the rule it breaks with its severity, and a suggested fix. A suspected problem without evidence is a Q-n, not a finding.
- If the files in .agents/context/ still have status: template, nothing in them is decided. Say so in code-review.md, and record each rule that needs a project decision as a Q-n.
- Bring me any Critical finding at once.
- Record the review in code-review.md, and every handoff and question in status.md.

When you stop, tell me: the work item folder, the verdict, the findings by severity, the files you couldn't review and why, and the questions waiting for me.
```

## Placeholders

| Placeholder | What to put |
| --- | --- |
| `<purpose, or "unknown">` | What the changes should achieve. "Unknown" is fine: the review then checks correctness and the rules, and lists what it couldn't judge |
| `<work-item>` | The work item folder name, if the changes belong to one. Otherwise "none" |

## Where you'll be asked

- **Any time:** a Critical finding, which comes to you at once.
- **Before the tests run:** if the test database can't be confirmed as separate.

## What you get

- `code-review.md`, holding:
  - the recorded scope (base commit, status, diffs and untracked files, at a stated time);
  - the checks run with their results;
  - a `CR-n` finding for each problem;
  - a result line for each checklist used;
  - a verdict.
- `security-review.md` too, if the changes touched a sensitive area.
- Your working tree unchanged, apart from the review's work item files in `.agents/runtime/`, which are left uncommitted.

Fix the findings, commit, and review the commits with [review-changes](review-changes.md) if the work is going on to a pull request.

## Related

- Workflow: [code-review](../workflows/code-review.md), step 1 covers uncommitted changes
- Roles: [code-reviewer](../roles/code-reviewer.md), [security-reviewer](../roles/security-reviewer.md)
- Checklists: [code-review](../checklists/code-review.md) and the area checklists it lists
- Rule: `git.5`, what must never be committed
