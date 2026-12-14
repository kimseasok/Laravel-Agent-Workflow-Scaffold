---
name: api
description: How HTTP APIs are designed, versioned, secured and documented - routing, resources, errors, pagination, formats, idempotency and backward compatibility.
applies_to: [software-architect, backend-engineer, integration-engineer, test-engineer, code-reviewer, security-reviewer, technical-writer]
---

# API

How HTTP APIs are designed, versioned, secured and documented.

**How to read these rules.**

- MUST and MUST NOT are mandatory; breaking one is a finding.
- SHOULD is the default; deviate only with a reason recorded in the work item's `status.md` or in an ADR.
- A rule with neither MUST nor SHOULD is a MUST.
- Cite a rule by its ID, for example `api.4`.
- These rules override the defaults in `.agents/roles/`.

**Severity of violations.** Medium by default. High for missing authorization, rate limiting or validation, for returning models directly, and for breaking changes inside a version.

## Project decisions

| Decision | Record in |
| --- | --- |
| Who uses the API: the app's own SPA, mobile apps, third parties | `.agents/context/product-context.md` |
| How API clients authenticate | `authentication.md` decisions |
| Versioning scheme (for example a `/api/v1` prefix) | `.agents/context/architecture-context.md` (ADR) |
| JSON key casing (the default is snake_case, matching Eloquent attributes) | `.agents/context/architecture-context.md` |
| Error format for errors other than validation | `.agents/context/architecture-context.md` |
| Whether an OpenAPI spec is kept, and where | `.agents/context/documentation-index.md` |
| Pagination style per endpoint type (page-based or cursor) | `.agents/context/architecture-context.md` |
| How long idempotency keys are kept (`api.9`) | `.agents/context/architecture-context.md` |

## Rules

### Every endpoint

- **api.1** Every endpoint MUST have:
  - authentication middleware, unless it is deliberately public and recorded as such;
  - authorization (`authorization.md`);
  - a named rate limiter;
  - a Form Request for any input.
- **api.2** Responses MUST be shaped by API Resources. Returning an Eloquent model or collection directly is not allowed, because it leaks attributes and couples the contract to the schema. *(High.)*
- **api.3** The tenant MUST come from the authenticated context. A tenant ID supplied by the client is used only after membership is verified (`tenancy.2`).

### Contract

- **api.4** Routes live under the recorded version prefix. URIs use plural, kebab-case nouns. Route names are dot-separated.
- **api.5** Use status codes correctly:

  | Code | When |
  | --- | --- |
  | 200 | Success with a body |
  | 201 | Created (include the resource) |
  | 202 | Accepted for asynchronous processing |
  | 204 | Success with no body |
  | 401 | Not authenticated |
  | 403 | Authenticated but not allowed, within the tenant |
  | 404 | Not found, including records in other tenants |
  | 409 | Conflict with the current state |
  | 422 | Validation failed |
  | 429 | Rate limited |

- **api.6** Validation errors MUST keep Laravel's default shape: 422 with `message` and `errors`. Every other error uses the one recorded format, and never exposes stack traces, SQL or internal class names.
- **api.7** JSON keys use the recorded casing everywhere. Dates are ISO 8601 in UTC. Money is integer minor units plus a currency code, never a float. Identifiers follow the public-ID decision in `database.md`.
- **api.8** Collection endpoints MUST be paginated, with an enforced maximum page size. Filter and sort parameters MUST be checked against an allowlist.

### Safety

- **api.9** `POST` endpoints that create payments, orders or other effects that must not be duplicated SHOULD accept an `Idempotency-Key` header, and return the original result for a repeated key. Keys are stored per tenant, user, method and route, with a fingerprint of the request: the same key with a different payload gets 422. Keys expire after the recorded time.
- **api.10** CORS MUST allow only the recorded origins, never `*` together with credentials.

### Change

- **api.11** Within a version, changes MUST be backward compatible. These are all breaking changes:
  - removing or renaming a field
  - changing a field's type or meaning
  - making an optional input required
  - changing status codes or error codes
  - tightening validation on existing fields

  A breaking change needs a new version.
- **api.12** Deprecated endpoints and fields MUST be documented, and SHOULD send `Deprecation` and `Sunset` headers before they are removed.
- **api.13** New APIs MUST be designed with `.agents/templates/architecture/api-contract.md` before they are built. The OpenAPI spec, if the project keeps one, is updated in the same change as the code.

## How to check

- Feature tests for each endpoint assert the status code and JSON structure for success, 401, 403, 404 (including another tenant's record), 422 and 429.
- Search the diff for controllers that return a model or `->get()` result without a Resource.
- Compare the Resource diffs against the previous version, looking for breaking changes.
- Work through `.agents/checklists/api-review.md`.

## Related

- Rules: `authentication.md`, `authorization.md`, `tenancy.md`, `integrations.md`, `documentation.md`
- Template: `.agents/templates/architecture/api-contract.md`
- Checklist: `.agents/checklists/api-review.md`
