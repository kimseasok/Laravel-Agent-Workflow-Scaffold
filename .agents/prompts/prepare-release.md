---
name: prepare-release
description: Starts release-management for one or more finished work items - merge the carried items, release notes, one combined deployment and rollback plan, a release pull request that fixes the release candidate, a check that every commit is accounted for, a regression check on the candidate, the readiness report for your Go at G6, then tag, deploy, post-release checks and a close pull request, each with your approval or under the Go.
workflow: release-management
steps: 1-9 (the whole workflow)
acts_as: orchestrator
next: none; the work items are closed. If a rollback trigger fires, handle-incident
---

# Prepare release

Takes work that has passed its gates into production. It ends with your Go or No-go at gate G6, and a tested way back. Everything from the regression check to the deploy happens on one commit, the release candidate. Nothing is merged, tagged or deployed without your approval, or a Go that lists the action.

**Use when.** One or more work items have passed every gate their track lists (`.agents/roles/orchestrator.md`, Gates on each track), for example G5 for a feature, or a small change after G4.

**Not for.**

- Work that hasn't passed its gates: continue it with [resume-task](resume-task.md).
- An urgent fix to production that can't wait: [ship-hotfix](ship-hotfix.md), which uses this workflow's hotfix profile.
- A production failure happening now: [handle-incident](handle-incident.md).

## Prompt

Copy the block into a new agent session opened at the repository root, and replace each placeholder.

```text
You are the orchestrator in this repository. Read and follow:
- .agents/roles/orchestrator.md
- .agents/workflows/release-management.md
- .agents/rules/README.md, and for each role you take on yourself, its core rule files always, and its area rule files only when the work touches their area, as the rules README lists them under "Which rules each role follows". A role you start as a separate agent reads its own.
- the context files .agents/context/README.md lists for each role you take on yourself

If any file in .agents/context/ still has status: template in its frontmatter, the project isn't set up. Continue only if every work item to release is a fix that came from an incident: then raise a Q-n for each decision the release needs from those files, such as the version scheme, and ask me. Otherwise stop and tell me to run .agents/prompts/initialize-project.md first.

Release these work items:
<list of .agents/runtime/<work-item>/ folders>

Target: <staging only | staging, then production>
Timing: <the deploy window you want, and any freeze or constraint you know of, or "none known">

Where to record it: follow "Where the release is recorded" in release-management.md. With one work item, the release files go in its folder. With several, create the release work item, .agents/runtime/<YYYYMMDD>-release-<version>/, or <YYYYMMDD>-release-pending until the version is chosen in step 1.

Run release-management from step 1. In step 1, check each work item's gates yourself against its files, rather than trusting its status.md. Leave out any work item that hasn't passed, and tell me why. In step 4, account for every commit since the last release; if one belongs to no carried work item and doesn't need a release (the kinds release-management step 4 lists), stop and ask me whether to carry it or hold it back.

Run each step with the role the workflow names. Start each role as a separate agent, giving it its file from .agents/roles/, the work item folder and the inputs and output the step names. If you can't start separate agents, take on one role at a time by reading its file, and record the current role in status.md.

Ground rules:
- Check before you state anything. Tick a readiness item only when you have seen its evidence.
- Missing or conflicting information becomes a Q-n in status.md. Never fill a gap with a guess.
- Stop at gate G6 and wait for my Go or No-go. Record my words, the date and the actions my Go lists in release.md.
- Ask me before each merge, push, pull request, tag, release on the hosting service and deploy, unless my Go, or a standing approval recorded in status.md, lists it. If my Go doesn't cover a deploy, give me the steps to run. Deploy the build of the candidate commit to staging first, then production.
- Before a data fix's real run in production, show me its dry-run output, with its counts compared with the counts recorded when the fix was written, and ask me for that run on its own, whatever my Go lists.
- If a rollback trigger fires, roll back only with my approval, or under an advance approval recorded in release.md. Then tell me at once.
- Ask me before any other irreversible or outward-facing action: running migrations on a shared database, deleting data, rewriting git history, sending messages or spending money. One approval covers only the action it names.
- Record every handoff, question, decision and gate in status.md as you go, so that another session can resume from it.

When you stop, tell me: where release.md is, the step reached, the version, the candidate commit, what is waiting for me, and the result of the post-release checks.
```

## Placeholders

| Placeholder | What to put |
| --- | --- |
| `<list of .agents/runtime/<work-item>/ folders>` | Each work item to ship. One is fine |
| `<staging only \| staging, then production>` | How far this release goes |
| `<the deploy window you want, ...>` | When you want it live. Freeze periods recorded in `current-release.md` are checked as well |

## Where you'll be asked

- **Step 1:** whether to leave out a work item that hasn't passed its gates, and before merging any carried work item that isn't merged yet.
- **Step 4:** before pushing the release branch, opening its pull request and merging it; whether to carry or hold back a commit that belongs to no carried work item; and before deploying the candidate to staging for the regression check. A standing approval can cover the push, the pull request and the staging deploy.
- **Gate G6:** Go or No-go, after reading `release.md`. With a Go, you can list the actions it covers, such as the tag, the hosted release and the deploys, and approve rolling back in advance if a trigger fires.
- **Step 6:** before the tag and the hosted release, unless your Go lists them.
- **Step 7:** before each deploy, unless your Go lists it. Before a data fix's real run in production, after seeing its dry-run output, always.
- **Step 8:** before a rollback, unless you approved it in advance.
- **Step 9:** before pushing, opening and merging the close pull request, unless a standing approval covers it.

## What you get

- A release pull request, merged, whose merge commit is the release candidate, with the release notes, the changelog's version heading, and durable references to the deployment and rollback plans. Keep `deployment.md` and `rollback-plan.md` in the selected store.
- Every commit since the last release accounted for: carried, needing no release, or held back.
- `qa-report.md` with the regression check on a staging build of the candidate.
- `release.md`, holding:
  - the version and the candidate commit;
  - each carried work item's gate results, the open findings and accepted risks;
  - the readiness checklists with their evidence;
  - your decision, the date and the actions it covers;
  - the rollback triggers, and the post-release checks.
- After the deploy:
  - the tag on the candidate commit;
  - the post-release checks recorded;
  - `current-release.md` updated;
  - each work item closed against [definition-of-done](../checklists/definition-of-done.md);
  - a close pull request, merged, holding durable outcome updates and safe evidence references.

## Related

- Workflow: [release-management](../workflows/release-management.md)
- Roles: [release-manager](../roles/release-manager.md), [devops-engineer](../roles/devops-engineer.md), [technical-writer](../roles/technical-writer.md), [qa-engineer](../roles/qa-engineer.md)
- Templates: [go-no-go-report](../templates/release/go-no-go-report.md), [release-notes](../templates/release/release-notes.md), [deployment-plan](../templates/release/deployment-plan.md), [rollback-plan](../templates/release/rollback-plan.md)
- Checklists: [release-readiness](../checklists/release-readiness.md), [deployment-readiness](../checklists/deployment-readiness.md)
