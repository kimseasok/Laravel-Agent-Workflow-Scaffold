---
name: filament
description: How Filament panels, resources, pages, actions, tables, uploads, imports/exports and plugins are built - version-matched APIs, panel access, policy-based authorization, tenant scoping and thin UI code.
applies_to: [software-architect, backend-engineer, frontend-engineer, test-engineer, code-reviewer, security-reviewer, qa-engineer, devops-engineer]
---

# Filament

How Filament panels and their resources, pages, actions and widgets are built.

**How to read these rules.**

- MUST and MUST NOT are mandatory; breaking one is a finding.
- SHOULD is the default; deviate only with a reason recorded in the work item's `status.md` or in an ADR.
- A rule with neither MUST nor SHOULD is a MUST.
- Cite a rule by its ID, for example `filament.4`.
- These rules override the defaults in `.agents/roles/`.

**Severity of violations.** Medium by default. High for missing authorization on a resource or action. Critical for tenant scoping gaps, and for a `canAccessPanel()` that lets the wrong users in.

## Project decisions

| Decision | Record in |
| --- | --- |
| Filament major version, read from `composer.lock` | `.agents/context/technology-stack.md` |
| The panels: their IDs and paths, who each is for (for example central admin, or a tenant app), and the guard each uses | `.agents/context/architecture-context.md` |
| Whether a panel uses Filament's tenancy, and its tenant model and ownership relationship | `.agents/context/architecture-context.md`; see `tenancy.md` |
| Approved third-party Filament plugins | `.agents/context/technology-stack.md` (one ADR each) |

## Rules

### Version

- **filament.1** Write code for the installed Filament major version, using that version's documentation. APIs and namespaces differ between major versions; never mix examples from different versions.
- **filament.2** After updating Filament, follow its upgrade guide, and run the upgrade steps it requires (for example `php artisan filament:upgrade`).

### Panel access

- **filament.3** The user model MUST implement `FilamentUser`. `canAccessPanel(Panel $panel)` MUST check the panel's ID against the user's rights, and MUST NOT return `true` for everyone. *(Critical.)*
- **filament.4** The central admin panel MUST NOT be reachable by tenant users, and a tenant panel MUST NOT expose central data (`tenancy.18`).

### Authorization

- **filament.5** Every resource's model MUST have a policy that implements every ability the resource uses (`authorization.3`). Do not rely on Filament's behaviour when a policy or a method is missing. If the installed version offers strict authorization, enable it.
- **filament.6** Custom actions, bulk actions, table actions and header actions MUST be authorized in a way Filament enforces when the action runs (for example `->authorize(...)`). `->visible()` and `->hidden()` only change what is shown.
- **filament.7** Custom pages and widgets MUST implement access checks (for example `canAccess()`), and their queries MUST be scoped like any other query.
- **filament.8** Global search MUST return only records the user may view. Searchable attributes MUST NOT include fields the user is not allowed to see.

### Tenancy

- **filament.9** Panel tenancy is not the only guard. The app's own tenant scoping (`tenancy.4`) MUST still apply to every tenant model.
- **filament.10** Panel scoping does not cover everything, so scope each of these to the current tenant yourself:
  - `unique` and `exists` validation;
  - `Select` and relationship options;
  - custom queries in tables, widgets and pages;
  - imports and exports;
  - bulk actions;
  - notifications.

  *(Critical.)*

### Thin UI code

- **filament.11** Form, table and action closures MUST call module actions for business operations (`architecture.3`). Closures may only build the UI and map data.
- **filament.12** Every resource belongs to the module that owns its model (`domain-boundaries.1`).

### Tables, uploads, imports and exports

- **filament.13** Tables MUST:
  - paginate;
  - eager-load the relationships their columns use (for example with `modifyQueryUsing()`);
  - search and sort only on indexed columns, or on columns where a full scan is acceptable at the expected data size.
- **filament.14** `FileUpload` fields MUST set the disk and visibility (private, unless the file is meant to be public), the accepted file types, the maximum size, and a tenant-specific directory (`tenancy.14`).
- **filament.15** Imports and exports MUST be authorized, scoped to the tenant, and queued when large.

### Plugins and theming

- **filament.16** A third-party plugin needs an ADR covering what it does, its maintenance, its support for the installed Filament version, and its security impact.
- **filament.17** Custom styling uses a Filament theme built with Vite, as the installed version's documentation describes. Do not override vendor CSS.

## How to check

- Every new resource has a policy that implements every ability the resource uses.
- Every custom action enforces authorization when it runs.
- Livewire tests for resource pages and actions cover:
  - an authorized user sees and does what they should;
  - an unauthorized user is denied;
  - a user from another tenant sees nothing of this tenant's data, including through select options and global search.
- Check `canAccessPanel()` with users of every type.

## Related

- Rules: `authorization.md`, `tenancy.md`, `frontend.md`, `architecture.md`, `performance.md`
- Checklists: `.agents/checklists/tenant-isolation.md`, `.agents/checklists/frontend-review.md`
