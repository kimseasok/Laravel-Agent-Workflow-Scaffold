---
name: implement-feature
description: Continues a planned feature from gate G2 - test plan, build, automated tests (G3), docs and deployment notes, code and security review of the pushed commit with CI green and fixes verified (G4), QA acceptance (G5), and the merge with your approval.
workflow: feature-development
steps: 6-12, through gates G3, G4 and G5
acts_as: orchestrator
next: prepare-release
---

# Implement feature

Builds a feature that [plan-feature](plan-feature.md) took to gate G2. It runs the build and the tests, writes the docs and deployment notes, then runs both reviews and QA acceptance, and merges with your approval. The release itself is run by [prepare-release](prepare-release.md).

**Use when.** A work item's `status.md` shows gate G2 passed.

**Not for.**

- A work item that hasn't passed G2: use [plan-feature](plan-feature.md), or [resume-task](resume-task.md) if planning was interrupted.
- Picking up a build that stopped partway: use [resume-task](resume-task.md).

## Prompt

Copy the block into a new agent session opened at the repository root, and replace the placeholder.

```text
You are the orchestrator in this repository. Read and follow:
- .agents/roles/orchestrator.md
- .agents/workflows/feature-development.md
- for each role you take on yourself, its core rule files always, and its area rule files only when the work touches their area, as .agents/rules/README.md lists them under "Which rules each role follows". A role you start as a separate agent reads its own.
- the files .agents/context/README.md lists for each role you take on yourself

Locate <work-item> under the Runtime policy in .agents/context/repository-map.md. Follow the ownership, dirty tree and record collision checks in .agents/prompts/resume-task.md before switching branches. Read its status.md and every file in the folder. Follow the Active session instructions in .agents/templates/orchestration/work-item-status.md before writing. If another session owns the record and you cannot take over, stop and ask me without changing it.

Before you build anything, check out the work item branch, and check the conditions of gate G2 yourself against the files, rather than trusting status.md. If G2 hasn't passed, stop and tell me what is missing.

For UI work follow .agents/skills/design-ui/SKILL.md and repeat check-ui.php --plan before building. In Figma modes reopen the authorized source and compare the revision with the approval. Stop on drift, access failure or missing evidence. Require independent rendered comparisons and check-ui.php --review before G4.

Recheck Documentation impact from G2. Compare each row with the implementation, update the actual sources and require an independent check-docs.php --feature review before G4. Follow .agents/skills/manage-documentation/SKILL.md.

Then run feature-development from step 6 to the end of step 12.

Run each step with the role the workflow names. Start each role as a separate agent, giving it its file from .agents/roles/, the work item folder and the inputs and output the step names (where the step names none, those its role file lists). If you can't start separate agents, take on one role at a time by reading its file, and record the current role in status.md.

Reviews, QA acceptance and verification must come from an agent that didn't write the code: a separate agent, or a new session that wrote none of it. If you can't start separate agents for code-reviewer, security-reviewer and qa-engineer, stop before step 10, once the branch is pushed with my approval. Tell me to run .agents/prompts/review-changes.md in a new session, which can act as all three in turn, and then .agents/prompts/resume-task.md to continue to the merge.

Ground rules:
- Check before you state anything. Read the code, composer.json, package.json and .agents/context/. Don't assume versions, packages or behaviour.
- Build only what tasks.md and requirements.md say. Scope that grows beyond brief.md stops the work, and comes to me as a change request.
- Missing or conflicting information becomes a Q-n in status.md. Never fill a gap with a guess.
- Run tests only against the test database the project configures. If you can't confirm that it's separate from any shared database, ask me first.
- Ask me before any irreversible or outward-facing action: pushing, opening a pull request, merging, tagging, deploying, running migrations on a shared database, deleting data, rewriting git history, sending messages or spending money. One approval covers only the action it names. A standing approval I give for a named scope also counts, within the limits .agents/skills/request-approval/SKILL.md sets; record it in status.md.
- Bring me every Critical finding or bug at once, and every Medium finding you want me to accept rather than fix.
- Record every handoff, question, decision and gate in status.md as you go, so that another session can resume from it.

Stop after the merge in step 12, or when you're waiting for me. When you stop, clear Active session only if this session owns the record. Tell me: the work item folder, the last gate passed, the questions waiting for me, and the prompt to run next.
```

## Placeholders

| Placeholder | What to put |
| --- | --- |
| `<work-item>` | The work item folder name, `<YYYYMMDD>-<slug>`, as plan-feature reported it |

## Where you'll be asked

- If a design changed, stop for review and renewed approval before building.

- **Step 10:** before the branch is pushed and the pull request is opened. You can grant a standing approval to push to this branch and update its pull request, so that fixes don't need a new approval each time.
- **Step 10:** before the review verdict is posted on the pull request, unless a standing approval covers it. The git host's own approval comes from whoever `repository-map.md` names.
- **Gate G4:** any Medium finding the team proposes to leave unfixed, which needs your acceptance.
- **Any time:** a Critical finding or bug, which comes to you at once.
- **Step 12:** before the pull request is merged.

## What you get

- The code on the work item branch, with `implementation.md` filled in by each owner.
- `test-plan.md` and `test-report.md`, with every acceptance criterion mapped to a test, and the full suite passing (G3).
- The updated project docs and context, independently checked against the approved scope and committed changes. Expect `docs.md`, the changelog's unreleased section and draft release notes, written before the review so that it covers them.
- Deployment notes in `implementation.md`: env vars, migrations, data fixes, manual steps and rollback concerns, or "None beyond the standard pipeline". [prepare-release](prepare-release.md) combines them into the release's `deployment.md` and `rollback-plan.md`.
- `code-review.md` with an Approve verdict on the pushed head commit, with CI green on it (record-only commits after it don't count), and `security-review.md` with no open Critical or High finding. Each fix is verified by the reviewer who raised it (G4).
- `qa-report.md` passing every acceptance criterion (G5).
- The merged pull request.

Then run [prepare-release](prepare-release.md) to release it, alone or with other work items.

## Related

- Workflow: [feature-development](../workflows/feature-development.md), steps 6 to 12
- Templates: [test-plan](../templates/qa/test-plan.md), [implementation-report](../templates/engineering/implementation-report.md), [test-execution-report](../templates/qa/test-execution-report.md), [defect-report](../templates/qa/defect-report.md)
- Checklists: [code-review](../checklists/code-review.md), [security-review](../checklists/security-review.md), [test-coverage](../checklists/test-coverage.md)
