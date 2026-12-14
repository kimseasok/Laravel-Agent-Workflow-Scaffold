---
name: test-coverage
description: Checks that the tests prove the change and can be trusted - traceability to acceptance criteria, regression tests, permissions, the required test categories, levels, determinism, test quality, CI behaviour, flaky tests, coverage and separate suites.
used_by: [test-engineer, code-reviewer, qa-engineer]
used_in: test-engineer before G3; code review of tests; qa-audit, step 3
---

# Test coverage

Checks two things: that every behaviour is tested, and that the tests are worth trusting. test-engineer uses it before G3. code-reviewer uses it in review. QA uses it to judge a suite during an audit.

**When to use.**

- Every change that adds or changes behaviour.
- Bug fixes.
- QA audits.

**How to use.**

- Mark every item Yes, No or N/A. An N/A needs a reason.
- Yes means you read the tests, or ran them, yourself. A coverage percentage or the author's report is not evidence that behaviour is tested.
- Every No is a finding (`CR-n` in review, `BUG-n` or a test gap in an audit), with the severity of the rule it breaks.
- Record the result in `test-report.md`, the review or the audit report: `test-coverage: <a> yes, <b> N/A (items and reasons), <c> no (finding IDs)`.

## Checklist

### Traceability

- [ ] **1.** Every AC has at least one automated test, or `test-report.md` says why it can't be automated (`testing.1`).
- [ ] **2.** A bug fix has a regression test that failed before the fix and passes after it (`testing.2`).
- [ ] **3.** Every row of the permissions matrix has tests for an allowed user, a denied user and a guest. Tenant-owned data also gets a user from another tenant, who gets 404, not 403 (`authorization.13`, `tenancy.9`, `testing.3`).

### Required categories (`testing.3`)

- [ ] **4.** *(Retired: duplicate; see item 3.)*
- [ ] **5.** Tenant isolation (`tenancy.20`):
  - list, view, update and delete across tenants return 404, not 403 (`tenancy.9`);
  - a URL that binds another tenant's record returns 404 (`tenancy.25`);
  - another tenant's IDs are rejected in input, including central records such as members and invitations (`tenancy.8`);
  - queued work restores the right tenant when processed by a real worker, not the `sync` driver, and two jobs for different tenants in one worker don't share state.
- [ ] **6.** Validation: each rule at its boundaries.
- [ ] **7.** Business rules: unit tests with the boundary values of each `BR-n`.
- [ ] **8.** Side effects: jobs, events, mail, notifications and broadcasts are asserted, including those that must not happen.
- [ ] **9.** Failure paths: provider errors, timeouts and invalid model output (`integrations.20`, `ai-safety.12`).
- [ ] **10.** Idempotency: jobs, listeners and webhook handlers run twice with no second effect (`queues.1`, `events.9`, `integrations.13`).

### Levels

- [ ] **11.** Unit tests cover domain logic and actions. Feature tests cover endpoints, Livewire components and Filament resources. Browser tests cover only the recorded critical journeys (`testing.4`).
- [ ] **12.** API endpoints assert the status and JSON structure for success, 401, 403, 404, 422 and 429 (`api.md`, How to check).

### Determinism

- [ ] **13.** No test reaches the network: `Http::preventStrayRequests()` is in the base test case, and SDKs are faked at the client interface (`testing.5`).
- [ ] **14.** No test depends on the real time or waits for it, and none uses `sleep()` (`testing.6`).
- [ ] **15.** No test depends on run order, seeded data, or state left by another test (`testing.7`).
- [ ] **16.** Tests that depend on engine-specific behaviour run on the production database engine (`testing.8`).
- [ ] **17.** No real personal data or real credentials in test data (`testing.9`).

### Quality

- [ ] **18.** Each test would fail if the behaviour broke. None only confirms that a mock received what the test passed in (`testing.10`).
  Check: for key tests, break the behaviour briefly, or reason it through, and confirm the test would fail.
- [ ] **19.** Test names describe the behaviour (`testing.11`).
- [ ] **20.** The mechanically checkable rules are checked by tools in CI, with Pest architecture tests or PHPStan rules: at least the tenancy checks, a test over the route list for authentication, rate-limit and tenant middleware, and a cross-tenant walk of every route that binds a tenant-owned model (`testing.12`).

### CI and suites

- [ ] **21.** The full suite runs in CI on every change, failures block merging, and CI doesn't retry failed tests until they pass (`testing.13`).
- [ ] **22.** *(Retired: a suite-wide process, not a property of the change; see definition-of-done, item 19.)*
- [ ] **23.** Coverage of changed code is reported against the recorded threshold, where a coverage driver is available (`testing.15`).
- [ ] **24.** AI evals and billing test-mode tests run separately from the default suite (`testing.16`, `ai-safety.20`, `billing.20`).
- [ ] **25.** Tests never run with cached configuration: the test command clears it first (`config:clear`), and the base test case checks that the connection's database is the recorded test database before any test runs (`testing.17`).

## Related

- Rule: `testing.md`
- Templates: `.agents/templates/qa/test-plan.md`, `.agents/templates/qa/test-execution-report.md`
- Checklists: [tenant-isolation.md](tenant-isolation.md), [code-review.md](code-review.md)
