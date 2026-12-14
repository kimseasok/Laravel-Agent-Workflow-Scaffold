---
name: go-no-go-report
description: The release decision - the release candidate commit, each carried work item's gate results, the commits accounted for, open findings and accepted risks, readiness checklist, the user's Go or No-go and the actions it covers, release notes, rollback criteria, post-release checks and the outcome. Filled in as the work item's release.md.
filled_by: [release-manager]
output: release.md
---

# Go/no-go report

Collects the evidence that a release is ready, records the user's decision at gate G6, and then records what happened when it shipped.

**When to use.** Every release, on every track that ends with release-manager.

**Save as.** `release.md` in the work item folder: the single work item's folder, or the release work item's folder when the release carries several ([release-management](../../workflows/release-management.md#where-the-release-is-recorded)). The orchestrator, the gates and the other roles look for that file name.

**How to fill it in.**

- Copy the block below into the file named in **Save as**, and replace every `<placeholder>`.
- Keep every heading. If a section does not apply, write "None" and say why.
- Don't guess. Tick an item only when you have seen its evidence, and link it.
- The decision is the user's. Record their words and the date. Never record a Go they didn't give (`deployment.1`).
- Record the actions the Go covers only as the user listed them. The production real run of a data fix is never one of them.
- In the Gates table, give each carried work item one row, with the gates its track lists ([orchestrator.md › Gates on each track](../../roles/orchestrator.md#gates-on-each-track)). Write "N/A on this track" for a gate the track doesn't use.
- Agents don't push, merge, tag or create releases without the user's approval for that action (`git.10`).
- Use the IDs and severity scale in `.agents/roles/orchestrator.md`, and cite rules by ID, for example `deployment.15`.

## Template

````markdown
# Release: <title>

- Version: <chosen by release-manager, following the recorded scheme (`git.11`)>
- Release candidate commit: <SHA: the merge commit of the release pull request, or of the hotfix into its base>
- Previous release: <tag or commit>
- Decision: Go | No-go. After a No-go, a new attempt adds a new block from "Release candidate commit" to "Advance approval to roll back" below this one; earlier blocks are kept
- Approved by: <the user>
- Date:
- Actions this Go covers: <as the user listed them, for example "tag, hosted release, deploy to staging then production as deployment.md says"; or "none: ask for each">
- Advance approval to roll back: <yes, on the triggers below | no>
- Deploy window: <date and time; no freeze period (current-release.md)>

## Gates
One row per carried work item.

| Work item | Track | G1 | G2 | G3 | G4 | G5 | Evidence |
| --- | --- | --- | --- | --- | --- | --- | --- |
| <YYYYMMDD-slug> | <track> | <Passed, date \| N/A on this track> | <...> | <...> | <...> | <...> | <its status.md, and the files checked> |

## Commits accounted for
- Range: `<previous release>..<candidate>`

| Commit | Work item | Carried, needs no release, or held back |
| --- | --- | --- |
| <short SHA> | <YYYYMMDD-slug> | Carried \| Release: this release's own pull request \| Needs no release: <which kind, from release-management step 4> \| Held back: <revert pull request or feature flag, and the user's agreement> |

## Open findings and accepted risks
| ID | Severity | Status | Accepted by | Reason |
| --- | --- | --- | --- | --- |
| <CR / SEC / BUG-n> | <severity> | open / accepted | <user> | <reason> |

No Critical or High finding may be open.

## Readiness checklist
- [ ] Every carried work item passed every gate its track lists
- [ ] Every commit since the previous release is carried, needs no release, or is held back
- [ ] No open Critical or High finding; every Medium verified or accepted by the user
- [ ] Regression check passed on a staging build of the candidate commit
- [ ] CI green on the candidate commit
- [ ] Migrations reviewed for production
- [ ] Env vars and provider configuration set in the target environment
- [ ] One deployment.md for the release, combining every carried work item's steps, and rollback-plan.md
- [ ] Docs and changelog updated
- [ ] Lock files committed

## Release notes
<From release-notes.md. For a hotfix: "None: changelog entry only", with the version heading.>
### For users
### Internal

## Rollback criteria
<The triggers from rollback-plan.md, and whether the user approved rolling back in advance when one fires (`deployment.14`).>

## Post-release verification
| Check | Result | Time |
| --- | --- | --- |
| Health endpoint | | |
| Smoke test of critical journeys | | |
| Queues processing | | |
| Scheduler running | | |
| Error rate and latency compared with before | | |

## Outcome
<After a Go: the tag, what was deployed, when, and the result of the checks. After a No-go: the reasons, and the blocking items sent to their owners.>
````

## Checks before handoff

- `release.md` records the user's decision, the candidate commit it applies to, and the actions the Go covers.
- Every carried work item has a Gates row, and every commit since the previous release is accounted for.
- After a Go: the deployment is done, the post-release checks are recorded, and the outcome is written down.
- After a No-go: the reasons are recorded, and the blocking items have been sent to their owners.

## Related

- Role: `.agents/roles/release-manager.md`
- Templates: [release-notes.md](release-notes.md), [deployment-plan.md](deployment-plan.md), [rollback-plan.md](rollback-plan.md)
- Rules: `deployment.1`, `deployment.14`, `deployment.15`, `git.10`, `git.11`
- Checklist: `.agents/checklists/release-readiness.md`
