---
name: audit-finding
description: One review or audit finding (CR-n or SEC-n) - severity, rule broken, location, evidence, failure or exploit scenario, suggested fix, and its status through fix, verification or the user's acceptance.
filled_by: [code-reviewer, security-reviewer]
output: a block in code-review.md, security-review.md or an audit report
---

# Audit finding

Records one problem found by reviewing code, configuration or a running system, with enough evidence that the owner can fix it and the reviewer can verify the fix.

**When to use.**

- In a code review (`CR-n`) or a security review (`SEC-n`), when a finding needs more room than one row of the review's findings table.
- In an audit of a module, of uncommitted changes, or of the whole application. Every finding uses this block there.

Bugs found by testing use [defect-report.md](defect-report.md) instead.

**Save as.** A block under "Findings" in `code-review.md`, `security-review.md` or the audit's report. Keep the review's findings table too, with one row per finding.

**How to fill it in.**

- Copy the block below and replace every `<placeholder>`.
- Every security finding of an audit is in released code, so it is Restricted until its fix is released (`security.1`). From the first commit that holds the record, its Evidence and Scenario say only "Held at <restricted place the user names>". The work item that fixes it links back to the finding by its ID, so the audit's closed record is never edited; the details stay where they are held.
- Don't guess. A finding needs evidence: the code, the config or the output that shows it. If you suspect a problem but can't show it, write it as a question (`Q-n`), not a finding.
- Name the rule the finding breaks. A finding that breaks no rule is still allowed, but say why it matters.
- Take the severity from the broken rule. Its file's severity line sets the default, and a severity marked on the rule itself overrides it.
- Use the IDs and severity scale in `.agents/roles/orchestrator.md`.

## Template

````markdown
### <CR | SEC>-<n>: <short title>
- Severity: Critical | High | Medium | Low
- Raised by: <role>, <date>
- Linked to: <the other review's finding that describes the same defect, or none>
- Category: <correctness | tenancy | authorization | security | data | performance | maintainability | tests | docs>
- Rule broken: <rule ID, or "none: <why it matters>">
- Location: <file:line, route, config key or environment>
- Evidence: <code excerpt, command and output, request and response>
- Scenario: <how it fails, or how it is exploited, step by step>
- Impact: <who or what is affected, and how badly>
- Suggested fix: <the change, specific enough to act on>
- Status: open | fixed | verified | accepted
- Fixed in: <commit, by role>
- Verified: <by the role that raised it, date, how>
- Accepted: <by the user, date, reason; also recorded in status.md>
````

**Status.** This block and the finding's row in the report's Findings table always carry the same status: update both together. "fixed" is recorded by the orchestrator from the owner's report, with the commit. A finding stays open until it is verified or accepted. A linked finding takes the higher of the two severities. Only the role that raised the finding sets "verified", after checking the fix and the code around it. Only the user can set "accepted", and the acceptance is recorded in `status.md` under Decisions, approvals and accepted risks. Critical and High findings block release while they are open (`.agents/roles/orchestrator.md`, Severity).

## Checks before handoff

- The finding has a location, evidence, a severity and a suggested fix.
- The scenario shows how it fails or is exploited, or, for a Restricted security finding, says where that is held.
- The rule it breaks is named, or the reason it matters is given.

## Related

- Roles: `.agents/roles/code-reviewer.md`, `.agents/roles/security-reviewer.md`
- Templates: [defect-report.md](defect-report.md), [independent-verification.md](independent-verification.md)
- Checklists: `.agents/checklists/code-review.md`, `.agents/checklists/security-review.md`
