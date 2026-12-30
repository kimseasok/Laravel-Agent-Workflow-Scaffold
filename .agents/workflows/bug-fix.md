---
name: bug-fix
description: Fixes behaviour that differs from what was intended - reproduce and record the bug, define the intended behaviour if unclear, triage, write a failing regression test, fix, docs, review, verify in the app and release, through gates G3 to G6.
track: Bug
roles: [orchestrator, qa-engineer, business-analyst, ui-ux-designer, engineering-planner, test-engineer, database-engineer, backend-engineer, frontend-engineer, integration-engineer, ai-engineer, code-reviewer, security-reviewer, technical-writer, devops-engineer, release-manager]
---

# Bug fix

Fixes a defect with proof: a regression test that fails before the fix and passes after it (`testing.2`), and a check in the running app by the role that reported it. It is the Bug track in `.agents/roles/orchestrator.md`, step by step.

**Use for.** Behaviour that differs from what was intended.

**Not for.**

- An urgent fix to production that can't wait for the next release: [hotfix](hotfix.md), started with the ship-hotfix prompt.
- An outage, or a suspected breach, happening now: [incident-management](incident-management.md), started with the handle-incident prompt.
- A change to what was intended: [change-request](change-request.md), started with the request-change prompt.
- A small non-UI fix that meets its eligibility list: [small-change](small-change.md), started with the make-small-change prompt.

## Route

```text
intake → reproduce → (intended behaviour) → triage → failing regression test → fix → tests pass ∥ docs ........ G3
→ review ....................................................................................... G4
→ verify in the app ............................................................................ G5
→ merge → release .............................................................................. G6 (the user approves)
```

## Throughout

- The orchestrator runs this workflow. It records every handoff, question, decision and gate in `status.md`, and checks each output against the role's "Done when" list and the template's "Checks before handoff". Checking a gate against the files is not reviewing the work.
- The gates are the Bug track's: G3, G4, G5 and G6, as `orchestrator.md` defines them under "Gates on each track". G1 and G2 are recorded as "N/A on this track".
- Each role reads its core rule files always, and its area rule files only when the fix touches their area ([rules README](../rules/README.md#which-rules-each-role-follows)).
- Missing or conflicting information becomes a `Q-n`. Nobody fills the gap with a guess, including about the cause of the bug.
- Ask the user before irreversible or outward-facing actions, using the [approval procedure](../skills/request-approval/SKILL.md#actions-that-need-approval).
- Keep working records in the selected store. Only `git` mode commits them on the work item's branch ([runtime README](../runtime/README.md#where-work-items-live)).
- Reviews and verification come from an agent that didn't write the work: a separate agent, or a new session that wrote none of it.

## Steps

### 1. Intake (orchestrator)

- Restate the report. Create the branch `fix/<work-item-id>` (orchestrator.md, Branches), the work item folder and `status.md`, with track Bug.
- If the work item already exists, because [incident-management](incident-management.md) created it for this fix, continue in that folder instead; the incident's `status.md` already links to it, so don't edit that file here. The incident didn't create its branch: create `fix/<work-item-id>` from the default branch, and commit the folder there only in `git` mode.

### 2. Reproduce (qa-engineer)

- Reproduce the bug on a non-production environment, with test data.
- Record it as `BUG-n` in `qa-report.md`, with `.agents/templates/qa/defect-report.md`. For an exploitable security flaw in released code, the steps and evidence are held in the restricted place until the fix is released (`security.1`), and the fix usually goes as a [hotfix](hotfix.md).
- If it can't be reproduced, record what was tried, and ask the user for more detail. Nothing is fixed until it is reproduced.
- Reproducing it against production needs the user's approval.

### 3. Intended behaviour (business-analyst, only if unclear)

If no AC, business rule or document says what should happen, business-analyst writes it down, using the sections of `.agents/templates/product/feature-specification.md` that apply. If the answer changes what was built, it goes to the user.

### 4. Triage (orchestrator)

| If | Then |
| --- | --- |
| The bug touches a sensitive area (`orchestrator.md`, Tracks) | security-reviewer reviews the fix |
| One tenant can see or change another tenant's data | Critical. Bring it to the user now, and follow [incident-management](incident-management.md) if production is affected |
| Production is badly affected and the fix can't wait | Switch to [hotfix](hotfix.md) |
| The fix changes the schema, or repairs data | Follow [database-change](database-change.md) for those parts |
| The fix changes what users see or do | ui-ux-designer updates `design.md` |

Record the intended behaviour, the severity and the triage result in `status.md`.

For visible fixes follow [design-ui](../skills/design-ui/SKILL.md#visual-approval) for affected screens. Use confirmed behavior and a regression criterion. Before fixing require `--plan` and, in both Figma modes, [independent UX review](../roles/orchestrator.md#independent-ux-review) and explicit user design approval. Record `UX-n` and `DEC-n` in `status.md` for Figma work. Recheck access and revision at implementation. A missing mode blocks planned UI work. Continue urgent incident handling under its own workflow.

### 5. Regression test (test-engineer)

Write a test that fails on the current code because of the bug (`testing.2`). Record it, and its failing output, in `test-report.md`.

### 6. Fix (owning engineer)

- Make the smallest change that fixes the cause. State the cause, with the evidence for it, in the owner's section of `implementation.md`. For a security flaw in released code, state what was wrong, and keep how to exploit it in the restricted place (`security.1`).
- Check the code for the same mistake elsewhere, and list what was found. Fix it here only if it is the same bug.

### 7. Tests pass (test-engineer) ∥ docs (technical-writer) ∥ deployment notes (devops-engineer)

- test-engineer: the regression test now passes, and so does the full suite. Update `test-report.md` using Part A of [.agents/templates/qa/test-execution-report.md](../templates/qa/test-execution-report.md).
- technical-writer: if users notice the change, add a changelog entry to the unreleased section (`documentation.7`), and update any documentation the fix affects. This is done on the branch, so that it is reviewed and merges with the fix (`documentation.1`).
- devops-engineer, when `tasks.md` or `implementation.md` lists deploy-affecting items (new env vars, migrations, data fixes, queues or scheduled tasks, runtime or service changes): writes the Deployment notes section of `implementation.md` for the fix. When nothing is listed, the owning engineer writes "None beyond the standard pipeline" there. release-management step 3 combines the notes of every work item in the release into its one `deployment.md` and `rollback-plan.md`.

**Gate G3. The orchestrator checks:** the regression test failed before the fix and passes after it, and the full suite passes (`test-report.md`).

### 8. Review (code-reviewer ∥ security-reviewer, if triage says so)

- Push the branch and open a pull request (`git.8`), with the user's approval or under a standing approval. Wait for CI on the pushed commit.
- For visible fixes require [check-ui.php](../scripts/README.md#check-uiphp) with `--review`. In Figma modes independently compare each frame on this head. Evidence gaps or mismatches block G4.
- Review that commit, docs included, with [code-review](code-review.md). Write `code-review.md` from [.agents/templates/qa/code-review-report.md](../templates/qa/code-review-report.md). Findings loop back to the owner, and the reviewer verifies each fix.

**Gate G4. The orchestrator checks,** as `orchestrator.md` defines G4: `code-review.md` is Approve on the head commit (record-only commits after it don't count, as `orchestrator.md`'s G4 says); no open Critical or High finding, in `security-review.md` too if triage asked for it; every Medium verified or accepted by the user; CI green on that commit.

### 9. Verify (qa-engineer)

- Check the fix in the running app, and the neighbouring features that share its code or data.
- Set the bug to "verified" in `qa-report.md`, using [independent-verification](independent-verification.md).

**Gate G5. The orchestrator checks:** every `BUG-n` of this work item is verified as fixed in `qa-report.md`.

### 10. Merge and release

- Record G5 in `status.md` in the selected store. Commit it only in `git` mode. Then merge the pull request, with the user's approval (`git.9`, `git.10`).
- release-manager follows [release-management](release-management.md). Durable repository updates from here on go in the release pull request or the close pull request ([runtime README](../runtime/README.md#where-work-items-live)).

**Gate G6. The user gives the Go** for the release that carries the fix (`deployment.1`).

## Loops and stops

| Situation | What happens |
| --- | --- |
| The bug can't be reproduced | Stop, and ask the user for details |
| The "bug" is a request for different behaviour | Stop, and follow [change-request](change-request.md) |
| The fix is larger than expected | engineering-planner splits it into tasks in `tasks.md` |
| A Critical finding or bug | The orchestrator brings it to the user at once |

## Done when

- The regression test failed before the fix and passes after it, and the full suite passes.
- Review is approved, and qa-engineer verified the fix in the app.
- The fix is released with the user's Go, or the user decided to hold it.

## Related

- Templates: `.agents/templates/qa/defect-report.md`, `.agents/templates/qa/test-execution-report.md`, `.agents/templates/qa/independent-verification.md`
- Rules: `testing.2`, `git.1`, `git.8`, `git.9`, `git.10`, `documentation.1`, `documentation.7`
- Prompt: `.agents/prompts/fix-bug.md`
