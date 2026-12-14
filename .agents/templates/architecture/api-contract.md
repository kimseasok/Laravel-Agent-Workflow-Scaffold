---
name: api-contract
description: The contract for a new or changed HTTP API - endpoints, authentication, authorization, rate limits, request and response shapes, errors, idempotency, versioning and deprecation - agreed before it is built.
filled_by: [software-architect, backend-engineer]
output: api-contract.md
---

# API contract

Defines an API before it is built (`api.13`), so that backend, frontend, integration and test work can proceed against the same agreement.

**When to use.** Every new API, and every change to an existing one. Internal endpoints used only by the app's own pages follow the same rules, but need a contract only if the technical design says so.

**Save as.** `api-contract.md` in the work item folder, linked from the Interfaces section of `architecture.md`. If the project keeps an OpenAPI spec, update it in the same change as the code (`.agents/context/documentation-index.md` says where it is).

**How to fill it in.**

- Copy the block below into the file named in **Save as**, and replace every `<placeholder>`.
- Keep every heading. If a section does not apply, write "None" and say why.
- Don't guess. Casing, error format, pagination style and identifier type come from `.agents/context/architecture-context.md`. If they aren't recorded, raise a `Q-n`.
- Use the IDs and severity scale in `.agents/roles/orchestrator.md`, and cite rules by ID, for example `api.11`.

## Template

````markdown
# API contract: <API name>

- Work item: <YYYYMMDD-slug>
- Version prefix: </api/v<n>>
- Consumers: <the app's own frontend, mobile app, third parties>
- Authentication: <recorded mechanism, per consumer>
- Status: Draft | Agreed | Implemented | Deprecated (sunset <date>)

## Conventions
<Link the recorded conventions. Note anything this API does differently, and its ADR.>
- JSON key casing: <recorded casing>
- Error format: <recorded format; validation errors keep Laravel's 422 shape (`api.6`)>
- Dates: ISO 8601 in UTC
- Money: integer minor units plus currency code
- Identifiers: <recorded public ID type>
- Pagination: <page-based or cursor; maximum page size>

## Endpoints

### <METHOD> <path>
- Route name: <dot.separated.name>
- Purpose: <one sentence>
- ACs: <AC-n>
- Authentication: Required | Public, because <reason>
- Authorization: <policy and ability>
- Tenant: from the authenticated context (`api.3`)
- Rate limiter: <name and limit>
- Idempotency: <Idempotency-Key supported and for how long, or not needed because <reason> (`api.9`)>

Path and query parameters:

| Name | In | Type | Required | Rules | Example |
| --- | --- | --- | --- | --- | --- |
| <name> | path / query | <type> | Yes / No | <validation, allowed filters and sorts> | <example> |

Request body:

| Field | Type | Required | Rules | Example |
| --- | --- | --- | --- | --- |
| <field> | <type> | Yes / No | <validation> | <example> |

Success response: <status>, <API Resource name>

| Field | Type | Nullable | Meaning | Example |
| --- | --- | --- | --- | --- |
| <field> | <type> | Yes / No | <meaning> | <example> |

```json
<example response>
```

Errors:

| Status | When | Error code |
| --- | --- | --- |
| 401 | Not authenticated | |
| 403 | Authenticated, but not allowed within the tenant | |
| 404 | Not found, including another tenant's record | |
| 409 | <conflict with current state, if any> | |
| 422 | Validation failed | |
| 429 | Rate limited | |

Side effects: <events, jobs, emails, webhooks, or none>

## Compatibility
- Breaking changes in this version: <none, or the list; any breaking change needs a new version (`api.11`)>
- Deprecations: <endpoints or fields, with the Deprecation and Sunset headers and dates (`api.12`)>

## Tests required
Feature tests per endpoint assert the status code and JSON structure for success, 401, 403, 404 (including another tenant's record), 422 and 429.

## Open questions
- Q-<n>: <question>
````

## Checks before handoff

- Every endpoint has authentication, authorization, a named rate limiter, and validation for any input (`api.1`).
- Every response is described as an API Resource, never a model (`api.2`).
- Every collection is paginated, with a maximum page size and allowlisted filters and sorts (`api.8`).
- Every endpoint lists its 401, 403, 404, 422 and 429 behaviour.
- Breaking changes have a new version, and deprecations have dates.

## Related

- Template: [technical-design.md](technical-design.md)
- Rules: `api.md`, `authentication.md`, `authorization.md`, `tenancy.md`
- Checklist: `.agents/checklists/api-review.md`
