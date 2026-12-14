---
name: integration-review
description: Checks a change to an external integration - provider clients, timeouts, retries and idempotency, credentials, inbound webhooks, outbound webhooks to customers, SSRF protection, data sent and logged, outage behaviour and tests that never reach the network.
used_by: [integration-engineer, code-reviewer, security-reviewer]
used_in: integration-engineer's own check before handover; code review of provider clients, webhooks and outbound calls; security review of webhooks, credentials and user-supplied URLs
---

# Integration review

Checks a change to how the app talks to another system: a provider's API, a webhook the provider sends, a webhook the app sends to customers, or any request to a URL a user supplied. A leaked credential or an SSRF path is Critical.

**When to use.**

- integration-engineer, before handing over any change to a provider client or webhook.
- code-reviewer, for every change that adds or changes an outbound call or a webhook.
- security-reviewer, for webhooks, credentials, and requests to user-supplied URLs.

**How to use.**

- Mark every item Yes, No or N/A. An N/A needs a reason; for example, the app sends no webhooks to customers.
- Yes means you saw the evidence yourself: the code, the config, `.env.example` or a test. The author's report is not evidence.
- Every No is a finding (`CR-n`, or `SEC-n` for security items), with the severity of the rule it breaks.
- Record the result in the review: `integration-review: <a> yes, <b> N/A (items and reasons), <c> no (finding IDs)`.

## Checklist

### Clients

- [ ] **1.** The provider is wrapped in one client class behind an interface, and no other code calls it directly (`integrations.1`).
- [ ] **2.** The client maps responses to the app's own DTOs, and turns provider errors into domain exceptions that carry the provider's request ID (`integrations.2`).
- [ ] **3.** Every outbound call sets a timeout and a connect timeout (`integrations.3`), and keeps TLS certificate verification on (`integrations.21`).
- [ ] **4.** Only errors that are safe to retry are retried (connection failures, 429, 5xx), with backoff, honouring `Retry-After` (`integrations.4`).
- [ ] **5.** A non-idempotent request isn't retried unless it carries an idempotency key the provider honours (`integrations.5`).
- [ ] **6.** Bulk and slow calls run in queued jobs, rate-limited to the provider's limits with the `RateLimited` middleware, and `ThrottlesExceptions` where the service fails intermittently (`integrations.6`, `queues.10`).

### Credentials

- [ ] **7.** Credentials come from config read from env, with placeholders in `.env.example`, and appear in no code, test, fixture or log (`integrations.7`).
- [ ] **8.** Sandbox and production credentials and base URLs are separate per environment (`integrations.8`).
- [ ] **9.** Credentials tenants provide, or get through OAuth, use the `encrypted` cast, are scoped to the tenant, request the minimum scopes, rotate refresh tokens, and are revoked when the tenant disconnects (`integrations.9`).

### Inbound webhooks

- [ ] **10.** The signature is verified before anything else, and stale timestamps are rejected (`integrations.10`).
- [ ] **11.** The route is excluded from CSRF protection with the project's mechanism, kept out of session authentication, and throttled (`integrations.11`).
- [ ] **12.** The endpoint responds with 2xx quickly, and processes the payload in a queued job (`integrations.12`).
- [ ] **13.** Processing is idempotent, keyed by the provider's event ID, and tolerates events that arrive out of order (`integrations.13`).
- [ ] **14.** The tenant is resolved from the verified payload or the webhook route, never from unverified fields (`integrations.14`).

### Outbound webhooks to customers

Only if the app sends them.

- [ ] **15.** Each payload is signed with a secret per endpoint. Deliveries are queued, retried with backoff and logged per attempt. An endpoint is disabled after repeated failures, and its owner is notified (`integrations.15`).
- [ ] **16.** Customer-supplied endpoint URLs pass the SSRF checks when saved and when called (`integrations.16`).
- [ ] **17.** Domain events sent to customers' endpoints follow these rules. Events broadcast to browsers follow the realtime rules instead (`events.13`).

### SSRF

- [ ] **18.** Before the server requests a URL a user supplied or influenced: only `https` is allowed (and `http` only if recorded), the host is resolved, private, loopback, link-local and metadata addresses are rejected, and redirects to them aren't followed (`integrations.17`).

### Data, monitoring and tests

- [ ] **19.** The provider gets only the data it needs. Logs hold the request ID, status, latency and outcome, never full payloads with personal data (`integrations.18`).
- [ ] **20.** The behaviour when the provider is down matches `requirements.md`, and the provider's error rate is alerted on (`integrations.19`).
- [ ] **21.** Tests never reach the network: `Http::preventStrayRequests()` in the base test case, and `Http::fake()` with responses from the provider's documentation. They cover success, timeout, 4xx, 5xx, 429, an invalid signature, a duplicate event and an out-of-order event (`integrations.20`, `testing.5`).

## Related

- Rules: `integrations.md`, `queues.md`, `security.md`
- Role: `.agents/roles/integration-engineer.md`
- Context: `.agents/context/technology-stack.md` (integrations), `.agents/context/architecture-context.md`
- Checklists: [security-review.md](security-review.md), [billing-review.md](billing-review.md), [observability-review.md](observability-review.md)
