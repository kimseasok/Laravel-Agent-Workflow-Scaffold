---
name: verify-claim
description: Checks a claim about work - a task done, tests passing, a finding or bug fixed, behaviour matching an acceptance criterion, a recorded gate still holding - with evidence the verifier produces itself, and records Verified, Not verified or Could not verify in verification.md without changing anything. Use when verifying fixes, before a gate, and when resuming work another session claims is done.
---

# Verify a claim

"Done" and "fixed" are claims until someone who didn't do the work checks them. The author's report never counts as evidence.

**Use when.**

- You raised a finding or bug, and its owner marked it "fixed".
- A gate depends on claims in `tasks.md`, `implementation.md` or `test-report.md`.
- You resume work, and `status.md` says something is done.

**Not for.** Looking for new problems in code. That is a review ([run-checklist](../run-checklist/SKILL.md)), though a problem you notice while verifying still gets recorded ([record-finding](../record-finding/SKILL.md)).

## Source of truth

If this skill and these files disagree, the files win.

- [independent-verification](../../workflows/independent-verification.md): who verifies what, the methods, and the routing of failures
- [The verification template](../../templates/qa/independent-verification.md): the round written to `verification.md`

## Before you start

- **Be independent.** You must not have written the work or the claim. An agent counts as independent when it runs as a separate session or agent, starting from the claims and the repository, not from the author's notes. If you aren't independent, stop and say so.
- **Pin the build.** Record the branch and commit you verify against. If the working tree has uncommitted changes outside `.agents/runtime/`, or isn't at that commit, don't check anything out: report it, and stop. Work item files under `.agents/runtime/` change all the time, and don't count.
- **Change nothing.** Don't edit code, tests, data or other roles' files. You write only `verification.md`, and set "verified" on findings your own role raised. A reviewer re-checking fixes to its own findings writes its review file instead ([code-review](../../workflows/code-review.md), step 7). A command whose only writes are generated, git-ignored files, such as a frontend build, may be run for evidence; clear any cache a probe leaves (`testing.17`). Your verdicts go to the orchestrator, which records them in `status.md`; only an orchestrator verifying its own recorded state, as in resume-task, writes `status.md` itself.

## Steps

1. **List the claims,** each with its source and the role that made it.
2. **Check each one with direct evidence:**

   | Claim | Method |
   | --- | --- |
   | Tests pass | Run the exact command on the pinned commit, against the test database the project configures ([survey-laravel-project](../survey-laravel-project/SKILL.md)) |
   | A test proves an AC | Read the test, and check that it would fail if the behaviour broke (`testing.10`) |
   | Code does X | Read the code at `file:line` |
   | The app behaves as the AC says | Reproduce it in the running app, with test data, in an environment the work item names |
   | A finding is fixed | Check the fix and the code around it, and repeat the finding's scenario. For a scenario Restricted by `security.1`, record that you repeated it and the result, not the steps. |

3. **Give each claim a result:** Verified, Not verified, or Could not verify with the reason. Each result needs its evidence: the command and its output, the `file:line`, or the steps you reproduced. "Verified" without evidence isn't allowed.
4. **Record the round** in `verification.md`, from the template, with any new findings raised; a reviewer's re-review goes in its review file.
5. **Give a verdict:** Verified, Verified with exceptions (naming the claims), or Not verified.
6. **Route what failed.** Tell the orchestrator which claims failed, and who should act on each. Obstacles that only the user can remove, such as access or test data, go to the user.

## Handoff check

Compare the exact claim with the scope of the evidence. A filtered test run supports only the cases it exercised. Check for skips and stale revisions, and identify any unproven part before assigning the verdict.

## Related skills

- [record-finding](../record-finding/SKILL.md): status changes, and new findings found while verifying.
- [manage-work-item](../manage-work-item/SKILL.md): checking a recorded state when resuming.
