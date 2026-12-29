---
name: qa-audit
description: Audits the quality of an existing module or the whole application - the health of the test suite, coverage of intended behaviour, permissions and tenant isolation, critical journeys, accessibility and exploratory testing - ending in bugs, test gaps, an audit report and remediation work items.
track: Spike
roles: [orchestrator, qa-engineer, test-engineer, business-analyst]
---

# QA audit

Checks how well an existing area works and how well it is tested, outside any one change. It finds bugs in the running app and gaps in the test suite. Fixes become remediation work items.

**Use for.**

- Before a launch, or before a large change to an area.
- After repeated bugs in one area.
- An audit the user asks for.

**Not for.** Accepting a change: qa-engineer does that at G5 in [feature-development](feature-development.md).

## Route

```text
scope (the user agrees) → sources of intended behaviour → suite health → test plan → manual and exploratory testing → bugs and test gaps → audit report → remediation work items
```

## Throughout

- The orchestrator runs this workflow. It records every handoff, question, decision and approval in `status.md`, and checks each output against the role's "Done when" list and the template's "Checks before handoff".
- Each role reads its core rule files always, and its area rule files only for the areas in scope ([rules README](../rules/README.md#which-rules-each-role-follows)).
- Missing or conflicting information becomes a `Q-n`. Nobody fills the gap with a guess: if the intended behaviour isn't written down, it is a question, not a bug.
- No testing against production without the user's approval, and never with real personal data. Tests run only against the test database the project configures.
- The audit changes no code. Its durable repository changes, if any, go on a `docs/<work-item-id>` branch and are merged through a pull request, with the user's approval or a standing approval ([runtime README](../runtime/README.md#where-work-items-live)).

## Steps

### 1. Scope (orchestrator, with the user)

Create the work item folder and `status.md`, and the branch `docs/<work-item-id>`. Agree with the user and record in `status.md` the area, the environments, the roles and journeys in scope, and the time box. If `.agents/context/known-constraints.md` records no place for the exploit details of security flaws (`security.1`), the user names one now, and it is recorded there.

### 2. Sources of intended behaviour (qa-engineer, business-analyst)

- List where intended behaviour is written down: past `requirements.md` files, docs, help pages.
- Where it isn't written down for something in scope, business-analyst records a `Q-n` for the user, or writes it down from the user's answer.

### 3. Suite health (test-engineer)

Fill in Part A of `.agents/templates/qa/test-execution-report.md` as `test-report.md`:

- run the full suite, and record the exact result and coverage;
- map intended behaviour to existing tests, and list what has none (`.agents/checklists/test-coverage.md`);
- check the categories in `testing.3`: authorization, tenant isolation, validation, business rules, side effects, failure paths, idempotency;
- look for tests that:
  - reach the network (`testing.5`);
  - depend on the real time or on `sleep()` (`testing.6`);
  - depend on run order or seeded data (`testing.7`);
  - are flaky or quarantined past their time limit (`testing.14`).

### 4. Test plan (qa-engineer)

Fill in `test-plan.md` from `.agents/templates/qa/test-plan.md`, with `test-case.md` blocks covering:

- the critical journeys;
- every role in scope, against what it should and shouldn't do;
- tenant isolation (`.agents/checklists/tenant-isolation.md`);
- accessibility (`.agents/checklists/accessibility.md`);
- the browsers the project supports.

### 5. Manual and exploratory testing (qa-engineer)

- Run the test cases, plus time-boxed exploratory sessions.
- Record the results in Part B of `test-execution-report.md`, as `qa-report.md`.
- Record each bug as `BUG-n`, with `.agents/templates/qa/defect-report.md`. An exploitable security flaw is in released code, so its steps and evidence are held in the restricted place from the first commit (`security.1`). A bug that exposes another tenant's data is Critical, and goes to the user at once, through the orchestrator.

### 6. Audit report (qa-engineer, test-engineer)

Write `audit-report.md` in the work item folder, from Part B of `.agents/templates/qa/audit-report.md`: the scope, suite and manual results, every `BUG-n`, test gaps, test suite problems, recommendations, and the proposed remediation work items.

### 7. Remediation (orchestrator)

- Propose work items, alone or grouped. Each goes to the workflow that fits the fix:

  | The fix | Workflow | Prompt |
  | --- | --- | --- |
  | Closes an exploitable security flaw in production now | [hotfix](hotfix.md) | ship-hotfix |
  | Corrects behaviour that is wrong today | [bug-fix](bug-fix.md) | fix-bug |
  | Adds behaviour nobody built, or that was never specified | [feature-development](feature-development.md) | plan-feature |
  | Adds missing tests, or fixes flaky or slow tests, without changing the app's behaviour | [refactoring](refactoring.md) | refactor-code |

- The user sets the priority. Each proposed work item names the `BUG-n` and test gaps it covers.
- Preserve required evidence in the approved store. For repository changes only, commit and open the pull request (see Throughout).
- qa-engineer verifies bug fixes with [independent-verification](independent-verification.md), inside the remediation work item.

## Done when

- The suite has been run, and its result and gaps are recorded.
- Every test case in the plan has a result, and every bug has steps, expected and actual results, and evidence, or, for a security flaw Restricted by `security.1`, says where they are held.
- `audit-report.md` is written, remediation work items are proposed, and any repository changes are merged.

## Related

- Roles: `.agents/roles/qa-engineer.md`, `.agents/roles/test-engineer.md`
- Templates: `.agents/templates/qa/test-plan.md`, `.agents/templates/qa/test-case.md`, `.agents/templates/qa/test-execution-report.md`, `.agents/templates/qa/defect-report.md`, `.agents/templates/qa/audit-report.md`
- Rules: `testing.md`, `tenancy.20`
- Checklists: `.agents/checklists/test-coverage.md`, `.agents/checklists/accessibility.md`, `.agents/checklists/tenant-isolation.md`
- Prompt: `.agents/prompts/audit-module.md`. The prompts for remediation are in step 7.
