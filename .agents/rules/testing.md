---
name: testing
description: What must be tested and how - acceptance-criteria traceability, required test categories (authorization, tenant isolation, validation, failures), deterministic tests without network or real time, architecture tests, coverage, flaky tests and CI.
applies_to: [test-engineer, database-engineer, backend-engineer, frontend-engineer, integration-engineer, ai-engineer, code-reviewer, qa-engineer, devops-engineer]
---

# Testing

What must be tested, and how, so that a green suite means the software works.

**How to read these rules.**

- MUST and MUST NOT are mandatory; breaking one is a finding.
- SHOULD is the default; deviate only with a reason recorded in the work item's `status.md` or in an ADR.
- A rule with neither MUST nor SHOULD is a MUST.
- Cite a rule by its ID, for example `testing.4`.
- These rules override the defaults in `.agents/roles/`.

**Severity of violations.** Medium by default. High for a missing authorization or tenant-isolation test, a bug fix without a regression test, and tests that call the network.

## Project decisions

| Decision | Record in |
| --- | --- |
| Pest or PHPUnit | `.agents/context/technology-stack.md` |
| Test database engine, locally and in CI | `.agents/context/technology-stack.md` |
| Browser testing tool, if any (Dusk, a Pest browser plugin or other) | `.agents/context/technology-stack.md` |
| JavaScript test runner, if any | `.agents/context/technology-stack.md` |
| Coverage threshold for changed code | `.agents/context/known-constraints.md` |
| CI time budget for the test suite | `.agents/context/known-constraints.md` |
| Time limit for fixing or quarantining a flaky test | `.agents/context/known-constraints.md` |
| Critical user journeys that get browser tests | `.agents/context/known-constraints.md` |

## Rules

### What every change needs

- **testing.1** Every acceptance criterion MUST have at least one automated test, unless `test-report.md` explains why it cannot be automated.
- **testing.2** Every bug fix MUST include a regression test that fails before the fix and passes after it. *(High.)*
- **testing.3** Every change that adds or changes behaviour MUST include these tests, where they apply:

  | Category | Rule |
  | --- | --- |
  | Authorization | Allowed user, denied user (403) and guest, for each row of the permissions matrix (`authorization.13`). A user from another tenant gets 404, not 403 (`tenancy.9`) |
  | Tenant isolation | Cross-tenant access and references (`tenancy.20`) |
  | Validation | The boundaries of each rule |
  | Business rules | Unit tests with boundary values for each `BR-n` |
  | Side effects | Jobs, events, mail, notifications and broadcasts are asserted |
  | Failure paths | External failures, timeouts and invalid model output (`integrations.20`, `ai-safety.12`) |
  | Idempotency | Jobs, listeners and webhook handlers run twice (`queues.1`) |

### Levels

- **testing.4** Unit tests cover domain logic and actions. Feature tests cover HTTP endpoints, Livewire components and Filament resources. Browser tests cover only the critical user journeys recorded in `known-constraints.md`.

### Determinism

- **testing.5** Tests MUST NOT reach the network. Call `Http::preventStrayRequests()` in the base test case. SDKs that use their own HTTP clients (billing, AI) are faked at the client interface. *(High.)*
- **testing.6** Tests MUST NOT depend on the real time, or wait for it. Freeze or move time with `$this->travelTo()` or `Carbon::setTestNow()`. Never use `sleep()`.
- **testing.7** Tests MUST NOT depend on the order they run in, on seeded data, or on state left by another test. Build data with factories and states.
- **testing.8** The CI test database SHOULD use the production engine. Tests whose result depends on engine-specific behaviour (JSON queries, collation, locking) MUST run on the production engine.
- **testing.9** Test data MUST NOT contain real personal data or real credentials.
- **testing.17** Tests MUST NOT run with cached configuration. Cached config ignores the test environment's database settings, so `RefreshDatabase` would wipe whatever database the cache names. The base test case checks that the connection's database is the recorded test database before any test runs, and the test command clears the config cache first (`config:clear`). *(Critical.)*

### Quality

- **testing.10** A test MUST check behaviour that could actually fail. A test that only confirms a mock received what the test passed in is not a test.
- **testing.11** A test's name describes the behaviour, for example `it rejects an invoice total below zero`.
- **testing.12** The rules that can be checked mechanically SHOULD be checked by tools in CI, whatever the test framework: Pest architecture tests (`arch()`, with its presets), or PHPStan rules or a dependency checker with PHPUnit, or, with none of these, plain tests in the project's test framework that read the source files and the route list. At least:
  - `architecture.5`, `coding-standards.9`, `coding-standards.17` and `domain-boundaries.6`;
  - every tenant-owned model uses the shared scoping mechanism (`tenancy.1`, `tenancy.21`);
  - the `DB` facade isn't used in tenant modules outside the bypass allowlist (`tenancy.5`, `tenancy.6`);
  - every non-public route has authentication, rate-limit and tenant middleware: a test over the route list;
  - a cross-tenant test that walks every route binding a tenant-owned model, and expects 404 for a user of another tenant (`tenancy.20`, `tenancy.25`).

### Flaky tests and CI

- **testing.13** The full suite runs in CI on every change, and a failure blocks merging. CI MUST NOT retry failed tests until they pass.
- **testing.14** A flaky test is fixed or quarantined within the recorded time limit. A quarantined test names its issue and owner.
- **testing.15** Coverage of changed code is reported where a coverage driver is available, and meets the recorded threshold. Coverage is evidence, not the goal.

### Separate suites

- **testing.16** AI evals (`ai-safety.20`) and tests that call a billing provider in test mode (`billing.20`) run separately from the default suite.

## How to check

- `test-report.md` maps every AC and every permissions-matrix row to a test.
- Search the diff's tests for `sleep(`, real hostnames and hard-coded dates.
- Read the base test case for the test-database check and `Http::preventStrayRequests()` (`testing.17`, `testing.5`).
- Work through `.agents/checklists/test-coverage.md`.

## Related

- Rules: `tenancy.md`, `authorization.md`, `integrations.md`, `ai-safety.md`, `billing.md`, `coding-standards.md`
- Templates: `.agents/templates/qa/test-plan.md`, `.agents/templates/qa/test-case.md`
- Checklist: `.agents/checklists/test-coverage.md`
