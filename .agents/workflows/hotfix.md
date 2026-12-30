---
name: hotfix
description: Ships an urgent fix to production ahead of the regular release - branch from the released commit, reproduce, failing regression test, smallest fix, records and full review, merge into the hotfix base, one staging check, the user's Go, deploy, then merge the fix back to the default branch.
track: Bug (expedited)
roles: [orchestrator, qa-engineer, business-analyst, ui-ux-designer, test-engineer, database-engineer, backend-engineer, frontend-engineer, integration-engineer, ai-engineer, code-reviewer, security-reviewer, technical-writer, devops-engineer, release-manager]
---

# Hotfix

Fixes production fast without skipping the checks. A hotfix shortens the waiting, not the proof: it still needs a regression test, a code review, a staging check, a rollback plan and the user's Go. Its gates are G3, G4, G5 and G6 ([orchestrator.md › Gates on each track](../roles/orchestrator.md#gates-on-each-track)).

**Use for.**

- A Critical or High bug in production that can't wait for the next regular release.
- The urgent fix that comes out of [incident-management](incident-management.md). The incident creates this work item's folder, and the hotfix continues in it.
- An urgent fix for a known vulnerability in a dependency, when the recorded time limit for its severity can't wait for the next release (`security.22`).

The user confirms that the fix is urgent enough to be a hotfix.

**Not for.** Anything that can wait: [bug-fix](bug-fix.md).

## Route

```text
intake (the user confirms urgency) → base and branch from the released commit → reproduce → failing regression test → smallest fix → tests (G3)
→ records, then review (G4) → merge into the base, one staging check (G5) → release (G6, the user decides) → merge back to the default branch
```

## Throughout

- The orchestrator runs this workflow. It records every handoff, question, decision and gate in `status.md`, and checks each output against the role's "Done when" list and the template's "Checks before handoff".
- Each role follows its role file, the core rule files listed for it in the [rules README](../rules/README.md#which-rules-each-role-follows) on every task, and its area rule files when the change touches their area.
- Missing or conflicting information becomes a `Q-n`. Nobody fills the gap with a guess, even under time pressure. During an incident in a project that isn't set up yet, each decision the context files would hold becomes a `Q-n` too.
- Ask the user before irreversible or outward-facing actions, using the [approval procedure](../skills/request-approval/SKILL.md#actions-that-need-approval). A standing approval may cover pushes and pull requests for the hotfix branch. The G6 Go may list the tag, hosted release and deploy.
- The release follows the [hotfix profile](release-management.md#hotfix-profile) of release-management.

## What may be shortened, and what may not

| May be shortened | May not be skipped |
| --- | --- |
| No PRD or specification; business-analyst only if the intended behaviour is unclear | Reproducing the bug, or the user's approval to fix without reproducing it |
| Limit design to affected screens on visible fixes | A regression test that fails before the fix (`testing.2`) |
| Docs limited to the changelog entry | Code review, and security review for sensitive areas |
| One staging run for both the fix check and the regression check | A staging check, a deployment plan and a rollback plan |
| | The user's Go (`deployment.1`) |

## Steps

### 1. Intake (orchestrator)

- The user confirms the hotfix.
- If the incident created this work item's folder, continue in it. Otherwise create the folder and `status.md`, with track Bug and workflow `hotfix.md`, and link the incident if there is one.

### 2. Base and branch (owning engineer)

- Find the released commit: the tag of the release in production (`git.12`), or the production commit recorded in `current-release.md` when the project doesn't tag. Check it against what production reports, if the project shows its version.
- Create the base branch `hotfix/<version>-base` at that commit, and push it with the user's approval, or under a standing approval for the hotfix's branches. It is the target of this hotfix's pull request; nobody commits to it directly (`git.1`).
- Create the hotfix branch `hotfix/<work-item-id>` from the base, and commit the work item folder on it only in git mode.

### 3. Reproduce (qa-engineer)

- Reproduce the bug on the released version, outside production.
- Record `BUG-n` with `.agents/templates/qa/defect-report.md`. For an exploitable security flaw, its steps and evidence are held in the restricted place until the fix is released (`security.1`).
- If it can be reproduced only in production, the user decides whether to reproduce it there, or to fix it from the evidence.

### 4. Regression test (test-engineer)

Write a test that fails on the released commit because of the bug (`testing.2`).

### 5. Fix (owning engineer)

- If the fix changes what users see or do, ui-ux-designer follows [design-ui](../skills/design-ui/SKILL.md#visual-approval) for the affected screens and `BUG-n`. Require `--plan` before implementing a UI change. In Figma modes obtain [independent UX review](../roles/orchestrator.md#independent-ux-review) and explicit user approval first. Record `UX-n` and `DEC-n` in `status.md` for Figma work. If setup or access is missing, alert the user. Keep incident containment and authorized non-UI mitigation available while the UI decision is unresolved.
- Make the smallest change that fixes the cause: no refactoring, and no unrelated changes.
- A new dependency needs an ADR and security review, so avoid one unless there is no alternative. A patch release of an existing dependency, to fix a vulnerability, doesn't count as new.
- Fill in the owning engineer's section of `implementation.md`.
- Schema or data changes follow [database-change](database-change.md).

### 6. Tests (test-engineer)

The regression test passes, and so does the full suite on the hotfix branch. Record both in `test-report.md`.

**Gate G3 Build.** The regression test failed on the released commit and passes with the fix, and the full suite passes.

### 7. Records and review (technical-writer ∥ devops-engineer; code-reviewer; security-reviewer for sensitive areas or a security incident)

- release-manager chooses the version: the next patch version by the recorded scheme (`git.11`). technical-writer adds the changelog entry under that version's heading.
- devops-engineer writes `deployment.md` and `rollback-plan.md` in the selected store and adds durable, safe references in the release notes. The standard pipeline's short forms are enough when the fix needs nothing more.
- With the user's approval, or under a standing approval, push the branch and open a pull request against `hotfix/<version>-base` (`git.8`).
- Review with [code-review](code-review.md). The verdict rules are the same as for any change.

**Gate G4 Review.** For visible fixes require `--review` and independent visual evidence under `frontend.18`. As on every track ([orchestrator.md › Gates](../roles/orchestrator.md#gates)), with CI green on the reviewed commit.

### 8. Merge into the base, and check on staging (qa-engineer)

- With the user's approval, merge the pull request into the base. The merge commit is the release candidate.
- With the user's approval, or under a standing approval, deploy the build of the candidate to staging.
- On that one staging run, verify the fix with [independent-verification](independent-verification.md), and smoke-test the critical journeys. Record both in `qa-report.md`. This is also release-management's regression check.

**Gate G5 Acceptance.** qa-engineer has verified the `BUG-n` as fixed on staging, and the critical journeys pass.

### 9. Release (release-manager, devops-engineer)

Follow release-management's [hotfix profile](release-management.md#hotfix-profile), from its step 5:

- release-manager fills in `release.md` from [.agents/templates/release/go-no-go-report.md](../templates/release/go-no-go-report.md), and the user decides Go or No-go at G6. The Go may list the tag, the hosted release and the deploy.
- Tag the candidate commit, deploy its build to production, and run the post-release checks.
- **After a No-go,** nothing is tagged or deployed, so the version chosen in step 7 is kept.
  - **If the hotfix continues,** fix the blocking items on a new branch from the base, `hotfix/<work-item-id>-2` (then `-3`), through steps 5 to 8 again, with the same approvals: its merge into the base is the new candidate, and the No-go and its reasons stay in the selected store. `release.md` keeps the No-go block and adds a new one.
  - **If the user drops the hotfix,** retain the No-go and its reasons in the selected store. Preserve required evidence under `documentation.17` before closing. For repository records use `docs/<work-item-id>` from the default branch, carrying only safe records including the current folder in `git` mode. Protect pending changes before switching. Never merge the dropped fix. Obtain approval separately for push, pull request, merge and any branch deletion (`git.10`). Propose follow-up unless the user declines. A dropped hotfix adds no Release history row.

### 10. Merge back (owning engineer, with the user's approval)

- Create the merge-back branch `hotfix/<work-item-id>-merge-back` from the base, after the tag. Commit durable release updates there. Include later work item records only in `git` mode. Nobody commits to the base itself (`git.12`).
- Open a pull request from the merge-back branch into the default branch, carrying the fix, its regression test and the records.
- If the default branch has changed the same code, port the fix on the merge-back branch and run the regression test again. If the ported fix differs from the diffs reviewed in the hotfix's pull requests into the base, it needs a new code review; if it is the same, it doesn't (`git.9`).
- CI must pass on the default branch's side. Merge once step 11's records are on the branch, with the user's approval (`git.10`).

### 11. Close (orchestrator, release-manager)

On the merge-back branch, before it merges:

- the orchestrator records the outcome in `status.md`, and lists any deeper fixes the hotfix deliberately left out as follow-up work items;
- release-manager updates `current-release.md`: Now live, and the hotfix's row, with its outcome, in the Release history.

Then the merge in step 10 closes the work item.

## Done when

- The fix is in production with the user's Go, and the post-release checks are recorded.
- The fix and its regression test are merged back to the default branch, with CI green.
- Follow-up work items are listed.

## Related

- Workflows: [incident-management](incident-management.md), [bug-fix](bug-fix.md), [release-management](release-management.md)
- Templates: `.agents/templates/qa/defect-report.md`, `.agents/templates/release/deployment-plan.md`, `.agents/templates/release/rollback-plan.md`
- Rules: `git.1`, `git.8`, `git.12`, `testing.2`, `security.22`, `deployment.1`, `deployment.13`
- Prompt: `.agents/prompts/ship-hotfix.md`
