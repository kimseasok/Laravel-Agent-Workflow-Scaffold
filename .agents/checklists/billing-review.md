---
name: billing-review
description: Checks a billing change - the billable entity, the provider as source of truth, payment data kept off our servers, webhooks, one entitlement service, subscription states, downgrades, money and idempotent charges, usage billing, audited admin actions, tenant closure, and test-mode environments and tests.
used_by: [backend-engineer, integration-engineer, code-reviewer, security-reviewer]
used_in: The building engineer's own check before handover; code review and security review of anything that touches subscriptions, payments, entitlements or billing webhooks
---

# Billing review

Checks a change to subscriptions, payments, entitlements or billing webhooks. Granting access from a client redirect, card data on our servers, an unverified billing webhook, or a charge without an idempotency key is Critical.

**When to use.**

- backend-engineer or integration-engineer, before handing over any billing change.
- code-reviewer and security-reviewer, for every change that touches billing. Payments and entitlements are a sensitive area.

**How to use.**

- Mark every item Yes, No or N/A. An N/A needs a reason; for example, the app has no usage-based billing.
- Yes means you saw the evidence yourself: the code, the config or a test. The author's report is not evidence.
- Every No is a finding (`CR-n`, or `SEC-n` for security items), with the severity of the rule it breaks.
- Record the result in the review: `billing-review: <a> yes, <b> N/A (items and reasons), <c> no (finding IDs)`.

## Checklist

### Source of truth

- [ ] **1.** Billing state belongs to the recorded billable entity, everywhere, never to whichever user is acting (`billing.1`).
- [ ] **2.** Local subscription and payment state is updated only from verified webhooks, or from a server-side call to the provider (`billing.2`).
- [ ] **3.** No access is granted or removed because a client reached a success or cancel page (`billing.3`).

### Payment data

- [ ] **4.** Card and bank details never touch our servers: the provider's hosted checkout or client-side elements are used (`billing.4`).
- [ ] **5.** No payment details are logged beyond what the provider returns for display (`billing.5`).

### Webhooks

- [ ] **6.** Billing webhooks verify the provider's signature, and the webhook secret is configured in every environment that receives them (`billing.6`).
- [ ] **7.** Webhook handling and its side effects are idempotent, keyed by the provider's event ID (`billing.7`).

### Entitlements

- [ ] **8.** Features and limits are resolved through the one entitlement service, backed by config. No code compares plan names (`billing.8`).
- [ ] **9.** Plan and price identifiers live in config, per environment (`billing.9`).
- [ ] **10.** Every subscription state maps to a documented level of access, and unknown states deny paid features (`billing.10`).
- [ ] **11.** A downgrade or seat reduction checks current usage against the new limits first, and follows the recorded behaviour when usage exceeds them (`billing.11`).

### Money and charges

- [ ] **12.** Amounts are integer minor units with a currency code. No floats, and rounding follows the recorded business rules (`billing.12`, `database.10`).
- [ ] **13.** Taxes, invoices and receipts come from the provider or the recorded tax service, never from ad hoc code (`billing.13`).
- [ ] **14.** Every charge, usage report and refund our code starts sends an idempotency key (`billing.14`).
- [ ] **15.** Usage is recorded exactly once, reported idempotently, and reconciled against the provider on a schedule (`billing.15`).

### Administration, audit and lifecycle

- [ ] **16.** Refunds, credits, plan overrides and manual changes are authorized actions, restricted to the recorded roles, and audited (`billing.16`).
- [ ] **17.** Every billing state change is written to the audit log, with the tenant, the actor and the before and after state (`billing.17`).
- [ ] **18.** Closing or deleting a tenant handles its subscription as recorded, and keeps billing records for the legal retention period (`billing.18`).

### Environments and tests

- [ ] **19.** Test-mode keys are used everywhere except production. Live keys exist only in production's secret store (`billing.19`).
- [ ] **20.** The default test suite fakes the provider at the client boundary. Tests cover each subscription state's access, a duplicate webhook, a forged webhook, and a downgrade that exceeds the new limits (`billing.20`).

## Related

- Rules: `billing.md`, `integrations.md`, `security.md`, `database.10`
- Context: `.agents/context/product-context.md` (plans and entitlements), `.agents/context/technology-stack.md` (billing provider)
- Checklists: [integration-review.md](integration-review.md), [security-review.md](security-review.md), [tenant-isolation.md](tenant-isolation.md)
