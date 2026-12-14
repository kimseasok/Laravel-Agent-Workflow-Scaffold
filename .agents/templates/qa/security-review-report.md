---
name: security-review-report
description: Security review of a change - the scope and sensitive areas reviewed, the dependency audits and checklist results, every SEC-n finding with its exploit scenario, severity and fix, accepted risks and the pass or fail result. Filled in as security-review.md.
filled_by: [security-reviewer]
output: security-review.md
---

# Security review report

Records what security-reviewer checked, what it found, and whether the change may go on. Gate G4 depends on its result, and release depends on every Critical and High finding being fixed.

**When to use.** A change that touches a sensitive area, as ticked in `brief.md` or found in triage or code review: authentication, authorization, tenant data, user input or files, payments, personal data, secrets, outbound calls and webhooks, AI features, realtime, a public API, or a new dependency. A full audit of existing code uses [audit-report](audit-report.md) instead.

**Save as.** `security-review.md` in the work item folder.

**How to fill it in.**

- Copy the block below into the file named in **Save as**, and replace every `<placeholder>`.
- Keep every heading. If a section does not apply, write "None" and say why.
- Run the [security-review checklist](../../checklists/security-review.md), plus [tenant-isolation](../../checklists/tenant-isolation.md) for tenant-owned data, and record their result lines.
- Every finding has an exploit scenario: who could do what, and what they would gain. Record it with [record-finding](../../skills/record-finding/SKILL.md).
- These findings' scenarios are Restricted from the first commit that holds this report, and say only "Held at <restricted place>", the place recorded in `.agents/context/known-constraints.md` (`security.1`):
  - a Medium or Low finding, because it may ship unfixed once accepted or left open;
  - any finding in code that is already released, whatever its severity, such as one a hotfix review notices outside its diff.

  A Critical or High finding in code not yet released blocks its release, so its scenario is written here.
- A Critical finding goes to the orchestrator at once, and from there to the user. That includes any path that lets one tenant reach another tenant's data.
- Never copy a working secret, token or real personal data into the report. Describe where it is.

## Template

````markdown
# Security review: <title>

- Work item: <YYYYMMDD-slug>
- Scope reviewed: <commit range, and the areas reviewed>
- Sensitive areas: <from brief.md, triage or code review>
- Threat model: <threat-model.md, or "not required" and the reason>
- Result: Pass | Fail

## Tools run
| Tool | Command | Result |
| --- | --- | --- |
| PHP dependency audit | <for example composer audit> | <result> |
| JavaScript dependency audit | <for example npm audit> | <result> |
| <other tool> | <command> | <result> |

## Checklists
- security-review: <a> yes, <b> N/A (items and reasons), <c> no (finding IDs)
- tenant-isolation: <result line, or "N/A: no tenant-owned data touched">

## Findings
| ID | Severity | Category | Location | Rule | Issue | Exploit scenario | Fix | Status |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |
| SEC-1 | Critical / High / Medium / Low | <for example authorization, injection, tenancy> | <path:line> | <rule ID> | <what is wrong> | <who could do what> | <fix> | open / fixed in <commit> / verified / accepted |

<A full audit-finding block for each finding that needs more than a row.>

## Accepted risks
| ID | Accepted by | Date | Reason |
| --- | --- | --- | --- |
| <SEC-n> | <the user> | <date> | <reason, as recorded in status.md> |

## Re-review
| Date | Range | Findings verified | Findings reopened | New findings | Result |
| --- | --- | --- | --- | --- | --- |
| <date> | <base>..<head commit> | <IDs> | <IDs> | <IDs, or none> | Pass / Fail |
````

## Checks before handoff

- Every applicable checklist section was checked, and every section that doesn't apply says why.
- The dependency audits were run, and their results recorded.
- Each finding's row and its block, if it has one, carry the same status.
- Every finding has a severity, a rule ID, an exploit scenario and a fix. The scenarios listed under Instructions as Restricted are in the restricted place, not here.
- The result follows the rule: Fail while any Critical or High finding is open, with linked findings at their higher severity. A finding marked "fixed" stays open until you verify it. A Medium finding is verified, or accepted by the user, before G4.

## Related

- Role: `.agents/roles/security-reviewer.md`
- Checklists: [security-review](../../checklists/security-review.md), [tenant-isolation](../../checklists/tenant-isolation.md)
- Templates: [audit-finding.md](audit-finding.md), [threat-model.md](../architecture/threat-model.md), [code-review-report.md](code-review-report.md)
- Rules: `security.md`, `tenancy.md`
