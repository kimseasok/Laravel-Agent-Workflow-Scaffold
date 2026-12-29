---
name: defect-report
description: One defect (BUG-n) - severity, where it was found, steps to reproduce, expected against actual behaviour, evidence, the regression test and the status from open to verified.
filled_by: [qa-engineer, test-engineer]
output: a block in qa-report.md or test-report.md
---

# Defect report

Describes one bug well enough that the owner can reproduce and fix it without asking, and that the person who found it can verify the fix.

**When to use.** Every bug found by test-engineer or qa-engineer. On the Bug track, qa-engineer writes it first, to reproduce the reported problem.

**Save as.** A block under "Bugs" in the report of the role that found it: `qa-report.md` or `test-report.md`.

**How to fill it in.**

- Copy the block below and replace every `<placeholder>`.
- Don't guess. "Expected" cites an AC, a business rule or `design.md`. If the intended behaviour isn't defined anywhere, say so: business-analyst defines it.
- Name a suspected cause only if the evidence shows it.
- Evidence must not contain real personal data, secrets or tokens. Redact them.
- A bug that is an exploitable security flaw in released code is Restricted until its fix is released (`security.1`). From the first commit that holds the record, its Steps, Evidence and Suspected cause say only "Held at <restricted place>", the place recorded in `.agents/context/known-constraints.md`. Its title says what is wrong, not how to exploit it. The regression test is still committed with the fix.
- Take the severity from the rule the bug breaks first, where it marks one ([record-finding](../../skills/record-finding/SKILL.md)); otherwise rate it on the scale below. A bug that exposes one tenant's data to another is Critical (`tenancy.md`), and goes to security-reviewer too.

## Template

````markdown
### BUG-<n>: <short title>
- Severity: Critical | High | Medium | Low
- Found by: <role>, <date>
- Build: <branch and commit>
- Environment: <URL or branch, browser, role, tenant, data used>
- Area: <module, screen or endpoint>
- Steps:
  1. <step>
- Expected: <cite AC-n, BR-n or design.md>
- Actual: <what happened>
- Frequency: Always | Intermittent (<x> of <y> tries)
- Evidence: <screenshot path, log excerpt, request / response>
- Worked before?: <yes, in <commit or release> | no | unknown>
- Workaround: <or none>
- Suspected cause: <only if the evidence shows it>
- Regression test: <test that fails before the fix and passes after it (`testing.2`)>
- Fixed in: <commit, by role>
- Verified: <by the role that found it, date, how>
- Status: open | fixed | verified | accepted
````

## Severity

| Severity | Means |
| --- | --- |
| Critical | Data loss, a security breach (including cross-tenant access), or a core flow broken with no workaround |
| High | An acceptance criterion not met, an exploitable weakness, or a major flow broken. Blocks release |
| Medium | Wrong behaviour with a workaround, or likely to cause other defects. Fix verified by the role that found it before release, or risk accepted by the user |
| Low | Cosmetic. Fixing is optional |

**Status.** "fixed" is recorded with its commit by the orchestrator, from the owner's report, because the report belongs to the role that found the bug; "verified" is set by that role. A bug stays open until it is verified or accepted. Only the user can set "accepted"; record that in `status.md` under Decisions, approvals and accepted risks.

## Checks before handoff

- The steps reproduce the bug from a clean state, or, for a security flaw Restricted by `security.1`, the record says where the steps are held.
- Expected cites a source, and actual says what happened.
- There is evidence, and it holds no real personal data or secrets, or the record says where a Restricted flaw's evidence is held.

## Related

- Templates: [test-execution-report.md](test-execution-report.md), [independent-verification.md](independent-verification.md)
- Roles: `.agents/roles/qa-engineer.md`, `.agents/roles/test-engineer.md`
- Rules: `testing.2`, `testing.9`
