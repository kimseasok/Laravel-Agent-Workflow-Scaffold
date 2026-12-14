---
name: billing
description: How subscriptions, plans, entitlements, usage, payments, invoices and refunds are handled - the provider as source of truth, verified webhooks, no card data, entitlement checks instead of plan names, money safety and idempotency.
applies_to: [product-manager, business-analyst, software-architect, backend-engineer, integration-engineer, frontend-engineer, test-engineer, code-reviewer, security-reviewer, qa-engineer, devops-engineer, release-manager]
---

# Billing

How subscriptions, plans, entitlements, usage, payments and invoices are handled.

**How to read these rules.**

- MUST and MUST NOT are mandatory; breaking one is a finding.
- SHOULD is the default; deviate only with a reason recorded in the work item's `status.md` or in an ADR.
- A rule with neither MUST nor SHOULD is a MUST.
- Cite a rule by its ID, for example `billing.4`.
- These rules override the defaults in `.agents/roles/`.

**Severity of violations.** High by default. Critical when card data touches our servers, access is granted without a confirmed payment state, a customer can be charged twice, or unverified webhooks are processed.

## Project decisions

| Decision | Record in |
| --- | --- |
| Billing provider, and how it is integrated (for example Laravel Cashier for Stripe or Paddle, or a direct SDK) | `.agents/context/technology-stack.md` (ADR) |
| The billable entity (the tenant, or the user) | `.agents/context/architecture-context.md` |
| Plans, prices, trials, seats and usage metrics, and the entitlements of each plan | `.agents/context/product-context.md` |
| Proration, grace period, dunning steps, and what access remains while payment is past due | `.agents/context/product-context.md` |
| Tax handling (the provider's tax service, merchant of record, or other) and supported currencies | `.agents/context/known-constraints.md` |
| Who may issue refunds and credits | `.agents/context/product-context.md` |

## Rules

### Source of truth

- **billing.1** The billable entity MUST be the recorded one, everywhere. In a multi-tenant app, billing state belongs to that entity, never to whichever user happens to be acting.
- **billing.2** The provider is the source of truth for subscription and payment state. Local state is updated from verified webhooks, or from a server-side call to the provider's API.
- **billing.3** Access MUST NOT be granted or removed because a client was redirected to a success or cancel page. Wait for the webhook, or confirm the state with the provider from the server. *(Critical.)*

### Payment data

- **billing.4** Card and bank details MUST NOT touch our servers. Use the provider's hosted checkout, or its client-side elements. *(Critical.)*
- **billing.5** Payment details MUST NOT be logged, even partially, beyond what the provider returns for display (for example the card brand and last four digits).

### Webhooks

- **billing.6** Billing webhooks MUST verify the provider's signature (`integrations.10`). The webhook secret is configured in every environment that receives them. *(Critical.)*
- **billing.7** Webhook handling, and our own side effects from it (emails, provisioning, entitlement changes), MUST be idempotent, keyed by the provider's event ID (`integrations.13`).

### Entitlements

- **billing.8** Plan features and limits MUST be resolved through one entitlement service, backed by config. Code asks whether the tenant can use a feature, or how much of a limit remains. It never compares plan names (`if ($plan === 'pro')`).
- **billing.9** Plan and price identifiers MUST live in config, per environment. They are never hard-coded.
- **billing.10** Every subscription state (trialing, active, past due, in a grace period, cancelled, incomplete or paused, as the provider defines them) MUST map to a documented level of access. Unknown states deny paid features.
- **billing.11** A downgrade or seat reduction MUST check current usage against the new limits first, and follow the recorded behaviour when usage exceeds them.

### Money and charges

- **billing.12** Amounts are integer minor units with a currency code (`database.10`). Do not compute with floats. Rounding follows the recorded business rules.
- **billing.13** Taxes, invoices and receipts come from the provider, or the recorded tax service. They are never calculated ad hoc in code.
- **billing.14** Every charge, usage report and refund that our code starts MUST send an idempotency key. *(Critical.)*
- **billing.15** Usage-based billing MUST record each unit of usage exactly once, report it idempotently, and reconcile it against the provider on a schedule.

### Administration and audit

- **billing.16** Refunds, credits, plan overrides and manual changes MUST be authorized actions, restricted to the recorded roles, and audited (`security.md`).
- **billing.17** Every billing state change MUST be written to the audit log with the tenant, the actor (user, webhook or system), and the before and after state.

### Lifecycle

- **billing.18** Closing or deleting a tenant MUST handle its subscription as recorded (cancel immediately or at period end), and keep billing records for the legal retention period.

### Environments and tests

- **billing.19** Test-mode keys are used everywhere except production. Live keys exist only in production's secret store.
- **billing.20** The default test suite MUST NOT call the billing provider; fake it at the client boundary. Tests that call the provider run separately, in test mode. Tests cover each subscription state's access rules, a duplicate webhook, a forged webhook, and a downgrade that exceeds the new limits.

## How to check

- Search the diff for plan-name comparisons, hard-coded price IDs and float arithmetic on amounts.
- Every route that changes billing state is authorized and audited, and every webhook handler is idempotent.
- Run through `.agents/checklists/security-review.md` for every billing change.

## Related

- Rules: `integrations.md`, `security.md`, `tenancy.md`, `database.md`, `authorization.md`, `queues.md`
