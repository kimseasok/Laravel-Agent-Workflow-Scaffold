---
name: independent-verification
description: Checks that claims about work are true, using someone who did not do it - list the claims, assign an independent verifier, verify each claim with evidence, record results, route anything not verified back to its owner, and give a verdict.
track: Every track, wherever a fix or claim is checked; Spike when a verification is requested on its own
roles: [orchestrator, code-reviewer, security-reviewer, qa-engineer, test-engineer]
---

# Independent verification

Makes sure that "done" and "fixed" are true. A role that did not do the work checks each claim with evidence it produces itself: by running the command, reading the code or reproducing the behaviour. The author's report doesn't count as evidence.

**Use for.**

- Verifying fixes to findings and bugs. The role that raised each one verifies it (`.agents/roles/orchestrator.md`, Loop back).
- Checking a work item's claimed state before a gate, or when work is resumed from another session.
- A verification the user asks for: "verify this implementation".

**Not for.**

- Reviewing new code for problems: [code-review](code-review.md).
- Checking a gate's conditions. The orchestrator does that from the records; it isn't verification and needs no separate agent.

## Route

```text
list the claims → assign a verifier → verify each claim → record the results → route what failed → verdict
```

## Throughout

- The orchestrator runs this workflow. It records every handoff, question, decision and gate in `status.md`, and checks each output against the role's "Done when" list and the template's "Checks before handoff".
- Each verifier reads its core rule files always, and its area rule files only when the claims touch their area ([rules README](../rules/README.md#which-rules-each-role-follows)).
- Missing or conflicting information becomes a `Q-n`. Nobody fills the gap with a guess: "Could not verify" is a valid result, and "Verified" without evidence is not.
- The verifier changes nothing. It doesn't edit code, tests or other roles' artifacts, and runs formatters in check mode only. A command whose only writes are generated, git-ignored files, such as a frontend build, may be run for evidence; clear any cache a probe leaves (`testing.17`).
- When a claim depends on a clean working tree, leave `.agents/runtime/` out of the check: work item records change during every workflow.

## Steps

### 1. List the claims (orchestrator)

Collect the claims to check, with their sources:

- tasks marked done in `tasks.md`;
- what `implementation.md` says was built;
- results in `test-report.md`;
- findings and bugs marked "fixed".

### 2. Assign a verifier (orchestrator)

| Claim about | Verifier |
| --- | --- |
| A fix to a `CR-n` finding | code-reviewer |
| A fix to a `SEC-n` finding | security-reviewer |
| A fix to a `BUG-n`, or an AC in the running app | qa-engineer, or test-engineer for bugs it raised |
| Tests and test results | test-engineer, or code-reviewer if test-engineer wrote them |
| Code that does what `implementation.md` says | code-reviewer |

The verifier must not be the author of the work or of the claim. A verifier is independent when it is a separate agent, or a new session that did none of the work, and it starts from the claims and the repository, not from the author's working notes. Without separate agents, one such session may verify claims for several verifier roles in turn.

### 3. Verify each claim (verifier)

Start a new round in `verification.md`, with `.agents/templates/qa/independent-verification.md`. A reviewer re-checking fixes to its own findings records them in its own review file instead ([code-review](code-review.md), step 7). For each claim, use the method that gives direct evidence:

| Claim | Method |
| --- | --- |
| Tests pass | Run the exact command on the stated commit, against the test database the project configures |
| A test proves an AC | Read the test, and check that it would fail if the behaviour broke (`testing.10`) |
| Code does X | Read the code at file and line |
| The app behaves as the AC says | Reproduce it in the running app, with test data |
| A finding is fixed | Check the fix and the code around it, and repeat the finding's scenario. For a scenario Restricted by `security.1`, get it from where it is held or from the user, and record the result without the steps |

### 4. Record the results (verifier)

- Each claim gets Verified, Not verified, or Could not verify with the reason, and its evidence.
- A raiser who verified a fix to their own finding or bug sets its status to "verified".

### 5. Route what failed (orchestrator)

| Result | What happens |
| --- | --- |
| Not verified | A new or reopened finding or bug goes to the owner, and the claim is checked again after the fix |
| Could not verify | The orchestrator removes the obstacle, for example access or test data, or brings it to the user |

### 6. Verdict (verifier)

Verified, Verified with exceptions, or Not verified. The orchestrator uses it when deciding the gate.

## Done when

- Every claim has a result and evidence.
- The verifier was not the author.
- Every claim that was not verified is routed to its owner, or brought to the user.

## Related

- Template: `.agents/templates/qa/independent-verification.md`
- Roles: `.agents/roles/orchestrator.md`, `.agents/roles/code-reviewer.md`, `.agents/roles/security-reviewer.md`, `.agents/roles/qa-engineer.md`, `.agents/roles/test-engineer.md`
- Rules: `testing.10`
- Prompts: `.agents/prompts/verify-implementation.md`, `.agents/prompts/resume-task.md`
