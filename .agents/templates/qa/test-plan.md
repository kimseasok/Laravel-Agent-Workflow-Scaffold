---
name: test-plan
description: How a work item will be tested - approach, levels and suites, a planned test for every acceptance criterion, the required test categories, permissions coverage, manual cases, regression scope, test data, environments and exit criteria.
filled_by: [test-engineer, qa-engineer]
output: test-plan.md
---

# Test plan

Decides, before the build is finished, how every acceptance criterion will be proved and who proves it. test-engineer plans the automated tests; qa-engineer plans the manual checks and regression scope.

**When to use.** Every Feature work item, after gate G2. On the Bug track, the regression test (`testing.2`) is the plan, and this template is optional.

**Save as.** `test-plan.md` in the work item folder.

**How to fill it in.**

- Copy the block below into the file named in **Save as**, and replace every `<placeholder>`.
- Keep every heading. If a section does not apply, write "None" and say why.
- Don't guess. Take the framework, test command, suites and CI setup from the repository (`composer.json`, `phpunit.xml`, `tests/Pest.php`, the CI files).
- Write manual cases with [test-case.md](test-case.md).
- Use the IDs and severity scale in `.agents/roles/orchestrator.md`, and cite rules by ID, for example `testing.3`.

## Template

````markdown
# Test plan: <title>

- Work item: <YYYYMMDD-slug>
- Inputs: requirements.md, architecture.md, design.md, tasks.md
- Status: Draft | Agreed

## Scope
- In scope: <stories, areas>
- Out of scope: <and why>

## Approach
- Framework and command: <found in the repository>
- Levels: unit for domain logic and actions; feature for endpoints, Livewire and Filament; browser only for the critical journeys in `known-constraints.md` (`testing.4`)
- Separate suites: <AI evals, billing test mode, or none (`testing.16`)>
- CI: <workflow that runs the suite>

## AC coverage
| AC | Level | Planned test | Owner | Manual check too? |
| --- | --- | --- | --- | --- |
| AC-<n> | Unit / Feature / Browser / Manual only (reason) | <test name describing the behaviour> | test-engineer | Yes (TC-n) / No |

## Diagram coverage
<Map relevant normal, denied, retry and invalid transition paths from each model to assertions or manual cases. If none apply, cite the exclusion.>

## Required categories
| Category (`testing.3`) | Applies? | Planned tests |
| --- | --- | --- |
| Authorization: allowed, denied and guest per matrix row | | |
| Tenant isolation: cross-tenant access and references | | |
| Validation: boundaries of each rule | | |
| Business rules: boundary values per BR-n | | |
| Side effects: jobs, events, mail, notifications, broadcasts | | |
| Failure paths: provider errors, timeouts, invalid model output | | |
| Idempotency: jobs, listeners and webhooks run twice | | |

## Permissions coverage
| Role | Action | Expected | Planned test |
| --- | --- | --- | --- |
| <role> | <action> | Allowed / Denied (403) / Not found (404) | <test> |

## Manual test cases
| ID | Title | ACs | Why manual |
| --- | --- | --- | --- |
| TC-<n> | <title> | AC-<n> | <visual, cross-browser, accessibility, exploratory> |

## Regression scope
<Neighbouring features that share code or data with the change, and how each is checked.>

## Test data
- Built with: <factories and states; no seeded data the tests depend on (`testing.7`)>
- Tenants: <at least two, for isolation tests>
- Users and roles: <one per matrix role>
- No real personal data or real credentials (`testing.9`).

## Environments
<Local, CI, staging. Never production without the user's approval.>

## Entry and exit criteria
- Automated testing starts when: <tasks done>
- G3 exit: every AC has a passing test or an open BUG-n; every permissions row is tested; the full suite passes.
- G5 exit: every AC passes in the running app; no open Critical or High BUG-n; every Medium is verified or accepted by the user.

## Risks and gaps
<What will not be tested, and why.>

## Open questions
- Q-<n>: <question>
````

## Checks before handoff

- Every AC has a planned test or a manual case with a reason.
- Every required category is planned, or marked not applicable with a reason.
- Every permissions-matrix row has a planned test.
- Test data uses at least two tenants and no real personal data.

## Related

- [Diagram review](../../checklists/diagram-review.md) and [design diagrams](../../skills/design-diagrams/SKILL.md).

- Roles: `.agents/roles/test-engineer.md`, `.agents/roles/qa-engineer.md`
- Templates: [test-case.md](test-case.md), [test-execution-report.md](test-execution-report.md)
- Rules: `testing.md`, `tenancy.20`, `authorization.13`
- Checklist: `.agents/checklists/test-coverage.md`
