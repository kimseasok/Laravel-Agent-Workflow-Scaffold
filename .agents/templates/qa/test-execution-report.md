---
name: test-execution-report
description: Results of running tests against a build - the automated suite with AC and permissions coverage (test-report.md, test-engineer), or manual and exploratory checks with sign-off (qa-report.md, qa-engineer).
filled_by: [test-engineer, qa-engineer]
output: test-report.md or qa-report.md
---

# Test execution report

Records exactly what was run against which build, and what happened. The orchestrator uses it at gate G3 (automated) and gate G5 (manual).

**When to use.**

| Who | Fills in | Saves as | Gate |
| --- | --- | --- | --- |
| test-engineer | Header and Part A | `test-report.md` | G3 Build |
| qa-engineer | Header and Part B | `qa-report.md` | G5 Acceptance |

**Save as.** The file named in the table, in the work item folder.

**How to fill it in.**

- Copy the header and your part from the block below, and replace every `<placeholder>`.
- Keep every heading in your part. If a section does not apply, write "None" and say why.
- Don't guess. Record the exact command, the exact counts and the exact commit. Never report a result you didn't see.
- Write every bug with [defect-report.md](defect-report.md).
- Use the IDs and severity scale in `.agents/roles/orchestrator.md`, and cite rules by ID, for example `testing.13`.

## Template

````markdown
# <Test report | QA report>: <title>

- Work item: <YYYYMMDD-slug>
- Build tested: <branch and commit>
- Environment: <local, CI run link, staging URL>
- Run by: <role>, <date>
- Result: <Part A: passed, failed, skipped, of total | Part B sign-off: Pass | Fail>

## Part A: Automated suite (test-report.md)

- Framework and command:
- Result: <passed> passed, <failed> failed, <skipped> skipped, of <total>
- Coverage of changed files: <if a coverage driver is available, against the recorded threshold (`testing.15`)>
- Separate suites run: <AI evals, billing test mode: result, or not applicable (`testing.16`)>

### AC coverage
| AC | Test(s) | Result |
| --- | --- | --- |
| AC-<n> | <test name> | Pass / Fail (BUG-n) |

### Permissions coverage
| Role | Action | Expected | Test | Result |
| --- | --- | --- | --- | --- |

### Required categories
| Category (`testing.3`) | Tests | Result |
| --- | --- | --- |
| Authorization | | |
| Tenant isolation | | |
| Validation | | |
| Business rules | | |
| Side effects | | |
| Failure paths | | |
| Idempotency | | |

### Defects found
| ID | Severity | Test | Output | Suspected owner |
| --- | --- | --- | --- | --- |

### Not covered by automation
<Checks that qa-engineer should do by hand, and why they can't be automated.>

## Part B: Manual and exploratory (qa-report.md)

- Sign-off: Pass | Fail

### Acceptance criteria
| AC | Result (pass / fail) | Notes / BUG-n |
| --- | --- | --- |

### Test cases run
| TC | Result | BUG-n |
| --- | --- | --- |

### Roles tested
| Role | Flows checked | Result |
| --- | --- | --- |

### Regression
<Neighbouring features checked, and the result.>

### Accessibility and browsers
- <approved design revision and frames if applicable, tested sizes, prototype paths or single-screen state checks, observed behavior and defects>
<Keyboard, screen reader and browser checks done, and the result.>

### Exploratory notes

### Bugs
<BUG-n entries, from defect-report.md.>

### Data fix staging run
<Only for a data fix (database-change step 8); otherwise "N/A". For a stand-alone data fix, the Acceptance criteria, Test cases and Roles sections say "N/A: data fix".>
- Fixture: <records, by tenant>
- Dry run: <counts>; matches the fixture: yes / no
- Real run: <records changed>; matches the dry run: yes / no
- Second run: <records changed, which must be 0>
- Result: Pass | Fail
````

**Sign-off rule (Part B).** Pass when every AC passes, no Critical or High bug is open, and every Medium bug is verified by the role that raised it or accepted by the user.

## Checks before handoff

Part A:

- Every AC has at least one passing test, or an open `BUG-n` that explains why it fails.
- Every permissions-matrix row is tested.
- The full suite has been run, and the exact result is recorded.

Part B:

- Every AC has a pass or fail result, or, for a stand-alone data fix, the Data fix staging run section is complete instead.
- Every role in the matrix has been tested.
- Every bug has steps, expected and actual results, and evidence, or, for a security flaw Restricted by `security.1`, says where they are held.
- The sign-off follows the rule above.

## Related

- Roles: `.agents/roles/test-engineer.md`, `.agents/roles/qa-engineer.md`
- Templates: [test-plan.md](test-plan.md), [test-case.md](test-case.md), [defect-report.md](defect-report.md)
- Rules: `testing.md`
