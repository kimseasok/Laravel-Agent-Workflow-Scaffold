---
name: review-changes
description: Starts code-review on committed changes - a branch, a pull request or a commit range - with the project's checks run, every changed line read against the rules and checklists, findings with severities, and a verdict. Also re-reviews fixes.
workflow: code-review
steps: 1-5; 7 when run again after fixes
acts_as: orchestrator
next: the fixes, then this prompt again; or resume-task for the work item
---

# Review changes

Reviews committed changes before they merge. code-reviewer runs the project's checks and reads every changed line against the requirements, the rules and the checklists, then gives a verdict. The reviewer never edits the code, which keeps the review independent.

**Use when.**

- Gate G4 of a work item, when the build session couldn't start a separate reviewer. The same session can then run QA acceptance for G5 as qa-engineer.
- You want a branch, a pull request or a commit range reviewed on its own.
- Fixes to earlier findings need re-reviewing.

**Not for.**

- Changes that aren't committed yet: use [audit-uncommitted-changes](audit-uncommitted-changes.md).
- A security or quality audit of a whole module: use [audit-module](audit-module.md).

**Run it in a new session.** The review must not come from the agent that wrote the code.

## Prompt

Copy the block into a new agent session opened at the repository root, and replace each placeholder.

```text
You are the orchestrator in this repository. Read and follow:
- .agents/roles/orchestrator.md
- .agents/workflows/code-review.md
- for each reviewing role you take on yourself, its core rule files always, and its area rule files only when the changes touch their area, as .agents/rules/README.md lists them under "Which rules each role follows"
- the files .agents/context/README.md lists for each role you take on yourself, if they are filled in

Review these changes: <commit range or pull request>

Work item: <.agents/runtime/<work-item>/, or "none">

If I named no work item, find out whether the changes belong to one: the branch is a work item's branch, or a folder in .agents/runtime/ on that branch is about them. If so, use that work item and don't create another. Otherwise create one with track Spike, as the workflow says; its folder is committed afterwards on a docs/ branch.

If there is a work item, read its status.md, requirements.md, architecture.md, tasks.md and implementation.md, and any earlier code-review.md. Follow the Active session instructions in .agents/templates/orchestration/work-item-status.md before writing. If another session owns the record and you cannot take over, stop and ask me without changing it. If code-review.md already has findings marked "fixed", this is a re-review: run step 7 for them, then review any new changes.

Start code-reviewer as a separate agent, giving it .agents/roles/code-reviewer.md, the work item folder and the scope above. If you can't start separate agents, take on the code-reviewer role yourself by reading its file. In either case, you must not have written any of the code under review; if you did, stop and tell me.

Also run security-reviewer, with .agents/roles/security-reviewer.md and .agents/checklists/security-review.md, when the work item's track always has a security review (Feature, Infra / CI, and Setup) or the changes touch a sensitive area listed in .agents/roles/orchestrator.md (Tracks): as a separate agent, or yourself once the code review is written.

On the Docs track, the review is by the role that owns the subject, not code-reviewer (.agents/workflows/small-change.md, step 3): take on that role instead, with the same independence rule.

On a delivery track, once gate G4 passes, the work item's QA acceptance step can run in this session too, as qa-engineer with .agents/roles/qa-engineer.md, for gate G5. Take on one role at a time, each writing its own report, and record each switch of role in status.md.

Ground rules:
- Record the exact scope first: the base and head commit hashes. On a delivery track, review the pushed head commit, and record whether CI has finished on it and its result; G4 needs it green.
- Don't edit, format, commit, push or merge anything. Run formatters and linters in check mode only.
- Run tests only against the test database the project configures. If you can't confirm that it's separate from any shared database, ask me before running them.
- Every finding names its location, the rule it breaks with its severity, and a suggested fix. A suspected problem without evidence is a Q-n, not a finding.
- If the files in .agents/context/ still have status: template, nothing in them is decided. Say so in code-review.md, and record each rule that needs a project decision as a Q-n.
- Posting the verdict on the pull request is outward-facing: post it as one comment, with my approval or under a standing approval recorded in status.md.
- Bring me any Critical finding at once.
- Record the review in code-review.md, and every handoff and question in status.md.

When you stop, clear Active session only if this session owns the record. Tell me: the work item folder, the verdict and the commit it applies to, the findings by severity, the questions waiting for me, and what should happen next.
For GitLab MRs check .agents/skills/manage-gitlab/SKILL.md for issue, branch, approvals, closure and pipeline evidence. Do not post.
```

## Placeholders

| Placeholder | What to put |
| --- | --- |
| `<commit range or pull request>` | A commit range such as `main..feat/20261211-invoice-export`, or a pull request number or URL |
| `<work-item>` | The work item folder name, if the changes belong to one. Otherwise "none" |

## Where you'll be asked

- **Any time:** a Critical finding, which comes to you at once.
- **Before the tests run:** if the test database can't be confirmed as separate.
- **Before the verdict is posted** on the pull request, unless a standing approval covers it.
- **Medium findings:** whether you accept any instead of having them fixed. This affects the verdict.

## What you get

- `code-review.md`, holding:
  - the exact scope, and the checks run with their results;
  - a `CR-n` finding for each problem, with its location, rule, severity and suggested fix;
  - one result line for each checklist used;
  - a verdict: Approve, or Changes requested.
- `security-review.md` too, on the Feature, Infra / CI and Setup tracks, or if the change touched a sensitive area.
- `qa-report.md`, if this session also ran QA acceptance for G5.

The owners fix the findings. Then run this prompt again with the same work item to re-review them. On a delivery track, continue the work item with [resume-task](resume-task.md).

## Related

- Workflow: [code-review](../workflows/code-review.md)
- Roles: [code-reviewer](../roles/code-reviewer.md), [security-reviewer](../roles/security-reviewer.md)
- Checklists: [code-review](../checklists/code-review.md) and the area checklists it lists
- Template: [audit-finding](../templates/qa/audit-finding.md), for findings that need more than a row
