---
name: test-case
description: One manual test case (TC-n) - what it proves, who to log in as, preconditions, steps with expected results, and a log of each run.
filled_by: [qa-engineer]
output: a block in test-plan.md
---

# Test case

A check that a person runs in the app, step by step, because it can't be automated or needs human judgement: layout, accessibility, cross-browser behaviour, exploratory paths.

**When to use.** For every manual case listed in a [test plan](test-plan.md). An AC with an automated test needs a manual case only if the plan says so.

**Save as.** A block under "Manual test cases" in `test-plan.md`. Record each run in its Runs table, and the summary in `qa-report.md`.

**How to fill it in.**

- Copy the block below and replace every `<placeholder>`.
- Don't guess the expected result. Take it from the AC, the business rule or `design.md`, and cite it.
- Write steps that someone else can follow without asking you anything.
- Use factory or seeded test data, never real personal data (`testing.9`). Never run against production without the user's approval.

## Template

````markdown
#### TC-<n>: <title>

- Proves: <AC-n, BR-n, design.md screen>
- Type: Functional | Permission | Tenant isolation | Accessibility | Cross-browser | Regression | Exploratory
- Priority: High | Medium | Low
- Log in as: <role, in tenant <name>>
- Preconditions: <data and state, and how to create them>
- Why manual: <reason>

| Step | Action | Expected result |
| --- | --- | --- |
| 1 | <action> | <what the user should see> |
| 2 | | |

Runs:

| Date | Build (commit) | Environment and browser | Result | Bug | Evidence |
| --- | --- | --- | --- | --- | --- |
| <date> | <commit> | <env, browser> | Pass / Fail / Blocked | BUG-<n> | <screenshot path> |
````

## Checks before handoff

- The expected results cite an AC, a business rule or `design.md`.
- The steps can be followed by someone else.
- Every failed run links a `BUG-n`.

## Related

- Templates: [test-plan.md](test-plan.md), [defect-report.md](defect-report.md), `.agents/templates/product/acceptance-criteria.md`
- Role: `.agents/roles/qa-engineer.md`
- Checklists: `.agents/checklists/accessibility.md`, `.agents/checklists/frontend-review.md`
