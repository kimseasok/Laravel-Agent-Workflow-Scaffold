---
name: independent-verification
description: A check, by someone who did not do the work, that claims about it are true - each claim with its source, the method used, the evidence and a result - ending in a verdict and any new findings.
filled_by: [code-reviewer, security-reviewer, qa-engineer, test-engineer]
output: verification.md
---

# Independent verification

Checks that what a role says it did is actually true: that an implementation meets its ACs, that a fix fixes the finding, that a test proves what it claims. The verifier relies on evidence they produce themselves, not on the author's report.

**When to use.**

- Verifying fixes to findings and bugs, by the role that raised them.
- Verifying an implementation against its acceptance criteria and claims, before a gate or on request.
- Verifying any other report when the orchestrator or the user asks.

**Save as.** `verification.md` in the work item folder. Add a new dated round for each verification; don't overwrite earlier rounds.

**How to fill it in.**

- Copy a round from the block below, and replace every `<placeholder>`.
- The verifier must not be the author of the work or of the claim.
- Don't guess, and don't take the author's word for it. Run the command, read the code, or reproduce the behaviour yourself, and record what you saw.
- "Could not verify" is a valid result. Say what stopped you. Never mark a claim verified without evidence.
- For a scenario Restricted by `security.1`, record that you repeated it and the result, not the steps.
- Use the IDs and severity scale in `.agents/roles/orchestrator.md`, and cite rules by ID, for example `testing.10`.

## Template

````markdown
# Independent verification: <title>

## Round <n>: <date>
- Verifier: <role>
- Author of the work: <role>
- Independent: <confirm the verifier did not write the work or the claims>
- Build: <branch and commit>
- Environment: <local, CI run, staging URL>

### Claims
| # | Claim | Source | Made by |
| --- | --- | --- | --- |
| 1 | <what is claimed> | <implementation.md, test-report.md, commit, CR-n / SEC-n / BUG-n> | <role> |

### Results
| # | Method | Evidence | Result |
| --- | --- | --- | --- |
| 1 | <command run / code read at file:line / reproduced in the app / compared with AC-n> | <output, screenshot path, excerpt> | Verified / Not verified / Could not verify: <why> |

### New findings
<CR-n, SEC-n or BUG-n raised during this round, using audit-finding.md or defect-report.md, or none.>

### Verdict
Verified | Verified with exceptions: <claim numbers> | Not verified
````

## Checks before handoff

- Every claim has a method, evidence and a result; a Restricted scenario's evidence says it was repeated, not how.
- The verifier is not the author.
- Every "Not verified" result has a new finding or bug, or a stated reason.
- The verdict follows from the results.

## Related

- Templates: [audit-finding.md](audit-finding.md), [defect-report.md](defect-report.md), `.agents/templates/engineering/implementation-report.md`
- Role: `.agents/roles/orchestrator.md` (loop back: the role that raised a finding verifies its fix)
