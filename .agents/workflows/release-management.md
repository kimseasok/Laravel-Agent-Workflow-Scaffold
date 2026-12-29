---
name: release-management
description: Ships finished work to production - assemble and merge the carried work items, release notes, one combined deployment and rollback plan, a release pull request that fixes the release candidate commit, a check that every commit belongs to a carried item, a regression check on that commit, the readiness report, the user's Go or No-go at G6, tag, deploy through staging, post-release checks and a close pull request.
track: The final stage of every track that ships code, hotfixes included
roles: [orchestrator, release-manager, devops-engineer, technical-writer, qa-engineer]
---

# Release management

Takes work that has passed its gates into production, with the user's decision at gate G6 and a tested way back. A release can carry one work item or several. Everything from the regression check to the deploy happens on one commit, the release candidate, so the commit that was checked is the commit that was approved, tagged and deployed.

**Use for.** Every release of code to production. A hotfix uses the [hotfix profile](#hotfix-profile) at the end of this file.

**Not for.**

- Deciding what to build: [feature-development](feature-development.md).
- Responding to a production failure: [incident-management](incident-management.md).

## Route

```text
assemble and merge the carried items → release notes ∥ combined deployment and rollback plans
→ release pull request (merged: the release candidate commit) → every commit since the last release belongs to a carried item → regression check on the candidate
→ readiness report → G6 (the user decides) → tag the candidate → deploy its build to staging, then production → post-release checks → close pull request
```

## Throughout

- The orchestrator runs this workflow. It records every handoff, question, decision and gate in `status.md`, and checks each output against the role's "Done when" list and the template's "Checks before handoff".
- Each role follows its role file, the core rule files listed for it in the [rules README](../rules/README.md#which-rules-each-role-follows) on every task, and its area rule files when the change touches their area.
- Missing or conflicting information becomes a `Q-n`. Nobody fills the gap with a guess: an item on the readiness checklist is ticked only when its evidence has been seen.
- Merging, tagging, creating releases and deploying each need the user's approval (`git.10`), asked for one action at a time. A standing approval recorded in `status.md`, or the actions the user's Go lists in `release.md`, cover the actions they name ([request-approval](../skills/request-approval/SKILL.md)). Production is deployed only after the user's Go (`deployment.1`).
- The real run of a data fix in production is never covered by a Go or a standing approval. It is always asked for on its own, after the user has seen the production dry-run output.

## Where the release is recorded

Read the [storage policy](../runtime/README.md#where-work-items-live) for all carried items. Verify authorized access to their approved decisions and test evidence before merging. Keep working files in the selected store. Publish durable release records at the indexed location, including safe references to restricted deployment, rollback, approval and regression evidence. Include runtime files in Git only in `git` mode.

- **One work item:** the release files go in that work item's folder. The release pull request uses the branch `chore/<work-item-id>`.
- **Several work items:** the release gets its own work item, `.agents/runtime/<YYYYMMDD>-release-<version>/`, with track Release and branch `chore/<YYYYMMDD>-release-<version>` ([orchestrator.md › Work item folder](../roles/orchestrator.md#work-item-folder), Releases). If the version isn't chosen yet at intake, the folder and branch start as `<YYYYMMDD>-release-pending`. Rename both when the version is chosen in step 1, before anything is pushed, and record the rename in the Log.
- **After the release pull request merges**, durable outcome and context updates go in the close pull request `chore/<release work item>-close`. Retain post-release evidence in the approved store.

## Steps

### 1. Assemble and merge (release-manager)

- List the carried work items. Check each one against its files, not its `status.md`: it has passed every gate its track lists ([orchestrator.md › Gates on each track](../roles/orchestrator.md#gates-on-each-track)). Leave out any that hasn't, and tell the user why.
- Merge each carried work item that isn't merged yet, such as a data fix from [repair-data](../prompts/repair-data.md), each with the user's approval or under a standing approval (`git.9`).
- Choose the version, following the recorded scheme (`git.11`, `current-release.md`).
- Check for freeze periods.

### 2. Release notes (technical-writer)

Start `release.md` from `.agents/templates/release/go-no-go-report.md`, and draft its Release notes section from the code as shipped, with `.agents/templates/release/release-notes.md`. Add the changelog's version heading (`documentation.7`). release-manager checks them against the carried work items. The rest of `release.md` is filled in at step 5.

### 3. Deployment and rollback plans (devops-engineer)

- Write one `deployment.md` for the release with `.agents/templates/release/deployment-plan.md`. It combines every carried work item's env vars, migrations, data fixes and manual steps. A release that needs nothing beyond the project's standard pipeline uses the template's short form.
- Write `rollback-plan.md` with `.agents/templates/release/rollback-plan.md`, rehearsed or with a written fix-forward plan (`deployment.13`). A release on the standard pipeline with no migrations and no data fixes uses its short form: redeploy the previous release.

### 4. Release candidate and regression check (release-manager, qa-engineer)

- **Release pull request.** On the release work item's branch (`chore/...`), commit durable release notes, the changelog version heading, safe deployment and rollback references, and a row in the Release history of `current-release.md` with the outcome "pending". Push the branch, open the pull request and merge it, each with the user's approval or under a standing approval. Its merge commit is the release candidate. Report its SHA, which the orchestrator records in `status.md`.
- **Every commit is accounted for.** List the commits from the last release to the candidate: `git log --oneline <last release tag>..<candidate>`, or from the commit recorded as live in `current-release.md`. Each commit must belong to a carried work item, by the work item ID in its message (`git.4`) or by its pull request. Some commits need no release, because they ship nothing new: a records-only `docs/` pull request (a Spike, an audit or an incident), a close pull request, a Docs-track change closed at its merge, an infra-change pull request that changes no application code, and a hotfix's merge-back pull request, whose fix shipped in the hotfix's own release. List each in `release.md` as "Needs no release", with its work item. The release pull request's own commits, and its merge commit, belong to the release work item. For any other commit:
  - carry its work item, if it has passed its gates; or
  - hold it back, with a revert pull request or by turning its feature flag off, recorded in `status.md` with the user's agreement. A revert makes a new candidate: list the commits again.

  The release is blocked until every commit is carried, needs no release, or is held back. A first release, with no earlier release, carries every merged work item.
- **Regression check (qa-engineer).** Deploy the build of the candidate commit to staging, with the user's approval or under a standing approval. Check the affected areas and the critical journeys, and record the results in `qa-report.md`.

### 5. Readiness report (release-manager)

- Fill in `release.md` from `.agents/templates/release/go-no-go-report.md`, using `.agents/checklists/release-readiness.md` and `.agents/checklists/deployment-readiness.md`. Its Gates table has one row for each carried work item.
- Record the rollback triggers before the deploy (`deployment.14`).

**Gate G6 Release. The user decides.** Go or No-go, recorded in `release.md` with the user's words and the date.

- A Go may list the actions it covers, for example "tag the candidate, create the hosted release, and deploy to staging and then production as `deployment.md` says". Record the list in `release.md`. The production real run of a data fix is never on that list.
- With a Go, the user can also approve rolling back in advance when a trigger fires. Record it in `release.md`.
- After a No-go: record the reasons, and send the blocking items to their owners. Then close this attempt as step 9 does: keep `release.md` and the regression results in the selected store. Commit a durable No-go summary, safe evidence references and the updated Release history row in the close pull request. A fix merges as its own work item, and the release starts again from step 1 with a new candidate, in the same work item. Nothing was tagged, so the version and the changelog's version heading can be reused. The new attempt adds its own Decision block to `release.md`, below the No-go, and updates the existing Release history row back to "pending" instead of adding another.

### 6. Tag (release-manager)

With the user's approval, or where the Go lists it:

- tag the candidate commit with the version (`git.11`), and no other commit;
- create the release on the hosting service, if the project uses one.

### 7. Deploy (devops-engineer, or whoever the user names)

- Deploy the build of the candidate commit to staging, then production (`deployment.2`), following `deployment.md` exactly. Log each step in its execution log.
- Agents deploy only where the Go lists the deploy, or with the user's approval for it. Otherwise the user runs the steps.
- A data fix in `deployment.md` runs its dry run first. The user sees the output, and the real run waits for the user's approval, whatever the Go lists ([database-change](database-change.md), step 8).

### 8. Post-release checks (release-manager)

- Run the checks in `deployment.md` (`deployment.15`), and record them in `release.md`:
  - the health endpoint;
  - a smoke test of the critical journeys;
  - queues and the scheduler;
  - error rate and latency compared with before.
- If a rollback trigger fires, roll back with `rollback-plan.md`: with the user's approval, or under the advance approval recorded in `release.md`. Then follow [incident-management](incident-management.md).

### 9. Close (release-manager, orchestrator)

- Write the outcome in `release.md`. For each linked backlog item send the plan owner safe references for the actual outcome, including holds and rollbacks. Confirm production and post-release checks before reporting shipped. Never infer this from a sprint review.
- In `current-release.md`, update Now live, and set the release's outcome in the Release history.
- Preserve the outcome and safe evidence references at the indexed destination. Verify each carried item against `documentation.17`.
- Commit the durable updates on the close branch, `chore/<release work item>-close`. Push it, open the pull request and merge it, each with the user's approval or under a standing approval. It changes no code, so it needs no release. Close each carried item only after verifying its preserved records and the merge.

## Done when

- `release.md` records the user's decision, and the candidate commit it applies to.
- Every commit since the last release belongs to a carried work item, needs no release (the kinds release-management step 4 lists), or was held back with a record.
- After a Go: the tag is on the candidate commit, the deploy is done, the post-release checks are recorded, and the close pull request is merged.
- After a No-go: the reasons are recorded, the blocking items are with their owners, and the close pull request holding the No-go is merged.

## Hotfix profile

A [hotfix](hotfix.md) uses this workflow with these differences:

- **The base.** The hotfix branch starts from the released commit: the release tag, or the production commit recorded in `current-release.md` when the project doesn't tag. A base branch at that commit, `hotfix/<version>-base`, is the target of the hotfix's pull request.
- **The version** is chosen in hotfix step 7, as the next patch version by the recorded scheme (`git.11`), because the changelog entry needs it.
- **No release pull request.** The versioned changelog entry and safe references to the deployment and rollback plans are committed in the hotfix's own pull request. Merging it into the base gives the candidate commit. Only the hotfix's commits sit on top of the released commit, so there is nothing else to account for.
- **One staging run.** Hotfix step 8 deploys the candidate to staging once. That run is both qa-engineer's check of the fix and this workflow's regression check.
- **The Go** may list the tag, the hosted release and the deploy.
- **After a No-go,** nothing is tagged. The hotfix continues with a new candidate, or the user drops it (hotfix step 9).
- **Durable updates after the hotfix merges into the base,** the close included, go in the merge-back pull request (hotfix steps 10 and 11), not a separate close pull request. For a dropped hotfix follow hotfix step 9, using a `docs/<work-item-id>` pull request only for repository changes.

## Related

- Role: `.agents/roles/release-manager.md`
- Templates: `.agents/templates/release/go-no-go-report.md`, `.agents/templates/release/release-notes.md`, `.agents/templates/release/deployment-plan.md`, `.agents/templates/release/rollback-plan.md`
- Rules: `deployment.md`, `git.4`, `git.9`, `git.10`, `git.11`, `documentation.7`
- Checklists: `.agents/checklists/release-readiness.md`, `.agents/checklists/deployment-readiness.md`
- Prompt: `.agents/prompts/prepare-release.md`
