---
name: authorization
description: How the application decides what an authenticated user may do - policies, default deny, tenant-scoped roles and permissions, super-admin handling and field-level access.
applies_to: [business-analyst, software-architect, backend-engineer, frontend-engineer, integration-engineer, ai-engineer, test-engineer, code-reviewer, security-reviewer, qa-engineer]
---

# Authorization

How the application decides what an authenticated user may do.

**How to read these rules.**

- MUST and MUST NOT are mandatory; breaking one is a finding.
- SHOULD is the default; deviate only with a reason recorded in the work item's `status.md` or in an ADR.
- A rule with neither MUST nor SHOULD is a MUST.
- Cite a rule by its ID, for example `authorization.4`.
- These rules override the defaults in `.agents/roles/`.

**Severity of violations.** High by default. Critical when a user can act outside their tenant, or gain privileges they were not given.

## Project decisions

| Decision | Record in |
| --- | --- |
| Roles and permissions mechanism: policies with simple roles, a permissions package (name and version), or a Filament plugin built on one | `.agents/context/technology-stack.md` |
| The role list, and whether roles are assigned per tenant | `.agents/context/domain-glossary.md` |
| Permission naming convention | `.agents/context/architecture-context.md` |
| Who counts as a super admin, and where that bypass applies | `.agents/context/architecture-context.md` (ADR) |

## Rules

### Default deny

- **authorization.1** Every one of these MUST be authorized on the server:
  - routes and API endpoints
  - Livewire actions
  - Filament resources, pages and actions
  - broadcast channels
  - file downloads
  - queued jobs and Artisan commands that act on a user's behalf

  An entry point with no authorization check is a finding.
- **authorization.2** Hiding a button, link or field in the UI is never authorization. The server MUST enforce the same rule.

### Policies

- **authorization.3** Every model that users can reach MUST have a policy, covering each ability that is used: `viewAny`, `view`, `create`, `update`, `delete`, `restore`, `forceDelete` and any custom ones.
- **authorization.4** A policy decision MUST consider:
  - tenant membership (`tenancy.md`);
  - the user's permission;
  - the state of the record, where it matters (for example, a paid invoice cannot be edited).
- **authorization.5** Enforce policies through Laravel's mechanisms: `Gate::authorize()`, `$this->authorize()`, `authorize()` in a Form Request, the `can` middleware, or Filament's policy integration. Do not write ad-hoc `if` checks in controllers.
- **authorization.6** Code SHOULD check abilities or permissions (`can('update', $invoice)`, `can('invoices.update')`), not role names (`hasRole('manager')`). This lets roles change without code changes.

### Tenant-scoped permissions

- **authorization.7** When users can belong to several tenants, roles and permissions MUST be assigned per tenant. A role in tenant A grants nothing in tenant B.
- **authorization.8** Records outside the current tenant are reported as not found (404) (`tenancy.9`). Within a tenant, a forbidden action returns 403. A policy can deny as not found with `Response::denyAsNotFound()` where revealing existence matters.

### Super admin

- **authorization.9** A super-admin bypass (for example `Gate::before`) MUST apply only to central admin users, as recorded, and MUST be audited. It MUST NOT be added to make tests or features pass.

### Lists and fields

- **authorization.10** List queries MUST return only records the user may view. Authorize `viewAny`, then scope the query. Do not load every record and filter afterwards.
- **authorization.11** Attributes that only some roles may see MUST be removed from responses for everyone else: in API Resources (for example with `when()`), in Inertia props, and in Filament columns and fields.

### Changes and caching

- **authorization.12** Changes to roles, permissions and memberships MUST be audited (`security.md`). Any permission cache MUST be cleared when they change.

### Source of truth and tests

- **authorization.13** The permissions matrix in `requirements.md` defines the expected behaviour. Each row MUST have tests for an allowed user, a denied user and a guest. Tenant-owned data also gets a user from another tenant (`tenancy.20`).

## How to check

- `php artisan route:list` shows auth middleware on every non-public route.
- Every controller method, Livewire action and Filament action in the diff leads to a policy or gate check.
- Search for `hasRole(`, `Gate::before` and `return true;` in policies. Justify each hit.
- The tests cover every row of the permissions matrix.

## Related

- Rules: `authentication.md`, `tenancy.md`, `filament.md`, `realtime.md`, `api.md`, `security.md`
- Checklist: `.agents/checklists/security-review.md`
