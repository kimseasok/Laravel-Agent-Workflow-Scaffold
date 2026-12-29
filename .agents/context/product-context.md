---
name: product-context
description: Users, tenants, plans and entitlements, and the product rules and obligations the rule files leave to the product - verification, impersonation, API users, customer webhooks, live features, locales and AI features.
status: template
maintained_by: [product-manager, business-analyst]
last_updated: <YYYY-MM-DD>, <work-item>
---

# Product context

What the product promises its users, in the terms the rules need. product-manager and business-analyst read it before writing a PRD or a specification. Engineers read it when a rule defers to a product decision.

## How to fill it in

- While `status` is `template`, nothing in this file is decided. Agents treat every entry as unknown, and raise a `Q-n` instead of choosing.
- [project-initialization](../workflows/project-initialization.md) fills this file in, using the approved PRD from [product discovery](../workflows/product-discovery.md) where there is one. Set `status` to `draft` when it is filled in, and to `approved` when the user approves it.
- Every value has a source: a file in the repository, the durable PRD, capability map or ADR with its work item ID, or the user's decision (`User, <YYYY-MM-DD>, <work-item>`).
- A value nobody has decided is `Open: <work-item>/Q-n`. A choice that doesn't apply is `N/A: <reason>`, for example "N/A: no billing". Never guess a value.
- The Rules column names the rule files that depend on each entry, in `.agents/rules/`.
- When a fact here changes, update this file in the same change (`documentation.8`), and update `last_updated`.

## Users

| User type | Who they are | What they need from the product | Source |
| --- | --- | --- | --- |
| <for example tenant owner, member, central admin, API client> | <value> | <value> | <source> |

What a tenant is, in product terms: <for example "a customer company and its staff"; the model name is in domain-glossary.md> (Source: <source>)

## Plans and billing

| Plan | Price and interval | Trial | Seats or usage metrics | Entitlements | Source |
| --- | --- | --- | --- | --- | --- |
| <plan> | <value> | <value> | <value> | <features and limits> | <source> |

Rules: `billing`. Entitlements are checked through one entitlement service, never by plan name (`billing.8`).

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| Proration, grace period, dunning steps, and what access remains while payment is past due | <value> | <source> | `billing` |
| Who may issue refunds and credits | <value> | <source> | `billing` |

## Product rules

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| Whether email verification is required before using the app | <value> | <source> | `authentication` |
| Whether staff can impersonate users | <value> | <source> | `authentication` |
| Who uses the API: the app's own SPA, mobile apps, third parties | <value> | <source> | `api` |
| Whether the app sends webhooks to customers | <value> | <source> | `integrations` |
| Which features are live, and which use polling instead | <value> | <source> | `realtime` |
| Whether the UI is localised, and which locales | <value> | <source> | `frontend` |
| Whether tenants and users have their own time zone, where it is stored, and the default (`database.25`) | <value> | <source> | `database` |
| Which features use AI; whether tenants can opt out; whether AI output must be labelled | <value> | <source> | `ai-safety` |

## Obligations to customers

Commitments made to customers outside the code. Legal and compliance obligations belong in [known-constraints.md](known-constraints.md).

| Commitment | Value | Source |
| --- | --- | --- |
| Availability or uptime promised | <value> | <source> |
| Support hours and response times | <value> | <source> |
| Where customer data is stored, if promised | <value> | <source> |
| <other commitment> | <value> | <source> |
