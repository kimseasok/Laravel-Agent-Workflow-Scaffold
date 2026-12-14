---
name: api-review
description: Checks an HTTP API change against its contract and the API rules - authentication, authorization, rate limits, validation, tenant context, Resources, status codes, error format, data formats, pagination, idempotency, CORS, backward compatibility, deprecation and tests.
used_by: [code-reviewer, software-architect, backend-engineer, security-reviewer]
used_in: Code review of API endpoints; reviewing an API contract before it is built
---

# API review

Checks a new or changed API, first as a contract and then as code. Use the Contract section on the API contract before it is built. Use all of it on the code.

**When to use.**

- Reviewing an API contract.
- Code review of any change to API routes, controllers, Form Requests or Resources.

**How to use.**

- Mark every item Yes, No or N/A. An N/A needs a reason.
- Yes means you saw the evidence yourself: the code, the route list, a test or a request you sent. The author's report is not evidence.
- Every No is a finding (`CR-n`, or `SEC-n` for security items), with the severity of the rule it breaks.
- Record the result in the review: `api-review: <a> yes, <b> N/A (items and reasons), <c> no (finding IDs)`.

## Checklist

### Contract

- [ ] **1.** An API contract exists, and was agreed before the build (`api.13`).
- [ ] **2.** Routes use the recorded version prefix, plural kebab-case nouns, and dot-separated names (`api.4`).
- [ ] **3.** If the project keeps an OpenAPI spec, it is updated in the same change (`api.13`, `documentation.5`).

### Every endpoint

- [ ] **4.** Authentication middleware is applied, unless the endpoint is deliberately public and recorded as such (`api.1`).
- [ ] **5.** The action is authorized through a policy or gate (`api.1`, `authorization.1`).
- [ ] **6.** A named rate limiter is applied (`api.1`, `security.17`).
- [ ] **7.** Input is validated by a Form Request (`api.1`, `security.7`).
- [ ] **8.** The tenant comes from the authenticated context, and a client-supplied tenant ID is used only after membership is verified (`api.3`).

### Responses

- [ ] **9.** Responses use API Resources, never models or collections directly (`api.2`).
- [ ] **10.** Fields only some roles may see are removed for everyone else (`authorization.11`).
- [ ] **11.** Status codes follow `api.5`, including 404 for another tenant's record (`tenancy.9`) and 403 within the tenant.
- [ ] **12.** Validation errors keep Laravel's 422 shape. Other errors use the recorded format, with no stack traces, SQL or class names (`api.6`).
- [ ] **13.** JSON keys use the recorded casing. Dates are ISO 8601 in UTC. Money is integer minor units plus a currency code. Identifiers follow the public-ID decision (`api.7`).
- [ ] **14.** Collections are paginated, with an enforced maximum page size. Filters and sorts are allowlisted (`api.8`).

### Safety

- [ ] **15.** `POST` endpoints whose effects must not be duplicated accept an `Idempotency-Key` (`api.9`).
- [ ] **16.** CORS allows only the recorded origins, never `*` with credentials (`api.10`).

### Change

- [ ] **17.** Within the version, nothing breaks: no removed or renamed fields, changed types or meanings, newly required inputs, changed status or error codes, or tighter validation (`api.11`).
  Check: compare the Resource and Form Request diffs with the previous version.
- [ ] **18.** Deprecated endpoints and fields are documented, and send `Deprecation` and `Sunset` headers (`api.12`).

### Tests

- [ ] **19.** Each endpoint has feature tests asserting the status and JSON structure for success, 401, 403, 404 (including another tenant's record), 422 and 429.

## Related

- Rules: `api.md`, `authentication.md`, `authorization.md`, `tenancy.md`
- Template: `.agents/templates/architecture/api-contract.md`
- Checklists: [code-review.md](code-review.md), [security-review.md](security-review.md)
