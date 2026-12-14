---
name: audit-report
description: Report of an audit of existing code - Part A for a security audit (scope, method, coverage, SEC-n findings, accepted risks), Part B for a QA audit (suite and manual results, BUG-n bugs, test gaps, suite problems), each with recommendations and proposed remediation work items. Filled in as audit-report.md.
filled_by: [security-reviewer, qa-engineer, test-engineer]
output: audit-report.md
---

# Audit report

Records what an audit covered, what it found, and the work it proposes. An audit fixes nothing itself: each finding becomes a remediation work item, and the user sets the priority.

**When to use.**

- [security-audit](../../workflows/security-audit.md), step 6: security-reviewer fills in Part A.
- [qa-audit](../../workflows/qa-audit.md), step 6: qa-engineer and test-engineer fill in Part B.
- An audit of both kinds is two work items ([audit-module](../../prompts/audit-module.md)), each with its own report.

**Save as.** `audit-report.md` in the audit's work item folder. Keep only the part for this audit, and delete the other.

**How to fill it in.**

- Copy the block below into the file named in **Save as**, and replace every `<placeholder>`.
- Keep every heading of the part you use. If a section does not apply, write "None" and say why.
- Write a full [audit-finding](audit-finding.md) block for every `SEC-n`, and a [defect-report](defect-report.md) block for every `BUG-n` ([record-finding](../../skills/record-finding/SKILL.md)).
- Coverage says honestly what wasn't checked. An area left out is not an area that passed.
- A Critical finding goes to the user at once, including any path that lets one tenant reach another tenant's data. Signs that a weakness was already exploited stop the audit and start [incident-management](../../workflows/incident-management.md) (`security.24`).
- Never copy a working secret, token or real personal data into the report.

## Template

````markdown
# Part A. Security audit: <target>

- Work item: <YYYYMMDD-slug>
- Scope and limits: <as agreed with the user>
- Method: <threat model, tools run, areas reviewed, checklists>
- Result: <counts by severity: Critical n, High n, Medium n, Low n>

## Coverage
| Area | Checked? | Notes |
| --- | --- | --- |
| <for example authentication, authorization, tenancy, input and files, secrets, dependencies, infrastructure> | Yes / Partly / No | <how, or why not> |

## Findings
| ID | Severity | Title | Rule | Status |
| --- | --- | --- | --- | --- |
| SEC-1 | <severity> | <title> | <rule ID> | open / fixed / verified / accepted |

<One full SEC-n block per finding, from audit-finding.md.>

## Accepted risks
| ID | Accepted by | Date | Reason |
| --- | --- | --- | --- |
| <SEC-n> | <the user> | <date> | <reason, as recorded in status.md> |

## Recommendations
- <recommendation beyond individual findings>

## Proposed remediation
| Work item | Workflow | Findings | Suggested priority |
| --- | --- | --- | --- |
| <title> | hotfix / bug-fix / refactoring | <SEC-n list> | <for the user to set> |

# Part B. QA audit: <area>

- Work item: <YYYYMMDD-slug>
- Scope: <as agreed with the user>
- Suite: <command, result, coverage if measured>
- Manual testing: <cases run, sessions, result; details in qa-report.md>

## Bugs
| ID | Severity | Title | Status |
| --- | --- | --- | --- |
| BUG-1 | <severity> | <title> | open / fixed / verified / accepted |

<One full BUG-n block per bug, from defect-report.md.>

## Test gaps
| Area or behaviour | Missing tests | Rule | Suggested work item |
| --- | --- | --- | --- |
| <area> | <what isn't tested> | <rule ID> | <title> |

## Test suite problems
| Problem | Tests affected | Rule | Suggested fix |
| --- | --- | --- | --- |
| <for example flaky, slow, shares state> | <tests> | <rule ID> | <fix> |

## Recommendations
- <recommendation beyond individual bugs and gaps>

## Proposed remediation
| Work item | Workflow | Covers | Suggested priority |
| --- | --- | --- | --- |
| <title> | hotfix / bug-fix / feature-development / refactoring | <BUG-n, gaps, problems> | <for the user to set> |
````

## Checks before handoff

- The scope is the one agreed with the user, and Coverage marks what wasn't checked.
- Every finding and bug has its full block, a severity and a rule ID.
- Every Critical finding was brought to the user when it was found.
- Every finding, bug, gap and suite problem appears in a proposed remediation work item.

## Related

- Workflows: [security-audit](../../workflows/security-audit.md), [qa-audit](../../workflows/qa-audit.md)
- Prompt: [audit-module](../../prompts/audit-module.md)
- Templates: [audit-finding.md](audit-finding.md), [defect-report.md](defect-report.md), [test-execution-report.md](test-execution-report.md)
- Checklists: [security-review](../../checklists/security-review.md), [test-coverage](../../checklists/test-coverage.md)
