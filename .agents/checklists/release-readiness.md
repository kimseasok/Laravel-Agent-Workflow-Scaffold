---
name: release-readiness
description: Checks that a release can go to the user for a Go - every work item through its gates, no open blocking findings, accepted risks recorded, CI green on the release commit, version and freeze windows, deployment readiness, docs and notes, rollback criteria, approvals and post-release checks.
used_by: [release-manager]
used_in: release-management, step 5; the readiness section of release.md before gate G6
---

# Release readiness

Checks the evidence that a release is ready, before release-manager asks the user for a Go at gate G6. It expands the readiness checklist in `.agents/templates/release/go-no-go-report.md`.

**When to use.** Every release, including hotfixes, as step 5 of `.agents/workflows/release-management.md`.

**How to use.**

- Mark every item Yes, No or N/A. An N/A needs a reason; for example, a refactor has no QA step.
- Yes means you saw the evidence yourself, and linked it in `release.md`. A role's report is not evidence.
- Any No is either fixed before the release goes to the user, or shown to the user as an open item, with their Go or No-go decision recorded.
- Record the result in `release.md`: `release-readiness: <a> yes, <b> N/A (items and reasons), <c> no (open items)`.

## Checklist

### Contents

- [ ] **1.** The work items in the release are listed. Every commit in `<last release tag>..<candidate>` belongs to a carried work item, needs no release (the kinds release-management step 4 lists), or was held back with a revert pull request or by turning its feature flag off, with the user's agreement (`git.4`).
- [ ] **2.** Each carried work item passed every gate its track lists (`orchestrator.md`, Gates on each track), checked against its files, not its `status.md`. G6 is this release.
- [ ] **3.** The version follows the recorded scheme (`git.11`), and the deploy window avoids freeze periods (`current-release.md`).

### Quality

- [ ] **4.** G3 Build passed, for each item whose track lists it (`orchestrator.md`, Gates on each track), as that track defines it.
- [ ] **5.** G4 Review passed for every item that merged code, as its track defines it: Approve on the reviewed commit, no Critical or High finding open, and CI green on that commit (`git.9`).
- [ ] **6.** Every Medium finding and bug is verified by the role that raised it, or accepted by the user and recorded in `status.md`.
- [ ] **7.** G5 Acceptance passed, for each item whose track lists it. qa-engineer's regression check of the affected areas and the critical journeys passed on the release candidate commit (the release pull request's merge commit, or for a hotfix the merge of the hotfix into its base), deployed to staging.
- [ ] **8.** CI is green on the release candidate commit (`testing.13`), and lock files are committed (`git.6`).

### Deployment

- [ ] **9.** One combined `deployment.md` covers every carried work item (release-management, step 3), and [deployment-readiness.md](deployment-readiness.md) passed.
- [ ] **10.** Migrations were reviewed for production ([database-migration.md](database-migration.md)).
- [ ] **11.** Env vars and provider configuration are set in the target environment.
- [ ] **12.** Rollback criteria are in `release.md` (`deployment.14`), and `rollback-plan.md` exists (`deployment.13`).

### Docs

- [ ] **13.** Docs and the changelog are updated, and [documentation-review.md](documentation-review.md) passed.
- [ ] **14.** The release notes describe what actually ships, with no secrets or personal data.

### Risks and flags

- [ ] **15.** Accepted risks are listed in `release.md`, each with who accepted it and why.
- [ ] **16.** The state of every feature flag at release is stated, and each has an owner and a removal task (`architecture.14`).

### Approvals and after

Items 17 and 18 are checked after G6, before the tag in step 6. At step 5, before the Go, mark them N/A with the reason "after G6".

- [ ] **17.** The user's Go is recorded in `release.md`, in their words, with the date (`deployment.1`). Any advance approval to roll back is recorded too.
- [ ] **18.** The release pull request was merged with the user's approval, and tagging and creating the release have it too, or the Go lists them (`git.9`, `git.10`).
- [ ] **19.** The post-release checks are planned, with who runs them and when (`deployment.15`).

## Related

- Template: `.agents/templates/release/go-no-go-report.md`
- Workflow: `.agents/workflows/release-management.md`
- Checklists: [deployment-readiness.md](deployment-readiness.md), [definition-of-done.md](definition-of-done.md)
