---
name: integrations
description: How the application talks to external systems - provider clients, timeouts and retries, idempotency, credentials (including per-tenant OAuth), inbound and outbound webhooks, SSRF protection and testing without the network.
applies_to: [software-architect, integration-engineer, backend-engineer, test-engineer, code-reviewer, security-reviewer, devops-engineer]
---

# Integrations

How the application talks to external systems, in both directions.

**How to read these rules.**

- MUST and MUST NOT are mandatory; breaking one is a finding.
- SHOULD is the default; deviate only with a reason recorded in the work item's `status.md` or in an ADR.
- A rule with neither MUST nor SHOULD is a MUST.
- Cite a rule by its ID, for example `integrations.4`.
- These rules override the defaults in `.agents/roles/`.

**Severity of violations.** Medium by default. High for missing timeouts, unverified webhooks and retried non-idempotent calls. Critical for credentials in code or logs, and for server-side requests to URLs users control without SSRF protection.

## Project decisions

| Decision | Record in |
| --- | --- |
| Each provider: what it is used for, its API version, and whether an official SDK or Laravel's HTTP client is used | `.agents/context/technology-stack.md` (one ADR per provider) |
| Whether tenants connect their own accounts (per-tenant OAuth or API keys) | `.agents/context/architecture-context.md` |
| Whether the app sends webhooks to customers | `.agents/context/product-context.md` |

## Rules

### Clients

- **integrations.1** Each provider MUST be wrapped in one client class behind an interface (`architecture.8`). No other code calls the provider directly.
- **integrations.2** A client MUST map provider responses to the app's own DTOs; provider field names stop at the client. It MUST turn provider errors into domain exceptions that carry the provider's request ID.
- **integrations.3** Every outbound call MUST set a timeout and a connect timeout. A call made while a request waits MUST use timeouts well below the HTTP client's defaults of 30 seconds, and 10 seconds to connect. *(High.)*
- **integrations.4** Retry only errors that are safe to retry (connection failures, 429, 5xx), with backoff, honouring `Retry-After`.
- **integrations.5** A non-idempotent request (for example a payment or a message send) MUST NOT be retried unless it carries an idempotency key the provider honours. *(High.)*
- **integrations.6** Bulk and slow calls MUST run in queued jobs (`queues.md`), rate-limited to the provider's limits.
- **integrations.21** TLS certificate verification MUST NOT be turned off (`withoutVerifying()`, `'verify' => false`), outside tests that never reach the network. *(High.)*

### Credentials

- **integrations.7** Credentials MUST come from config (`config/services.php` or a dedicated file) read from env, with placeholders in `.env.example`. They MUST NOT appear in code, tests, fixtures or logs. *(Critical.)*
- **integrations.8** Sandbox and production credentials, and base URLs, are separate per environment. Production credentials are never used outside production.
- **integrations.9** Credentials that tenants provide, or that are issued to them through OAuth, MUST:
  - be stored with the `encrypted` cast;
  - be scoped to the tenant (`tenancy.13`);
  - request the minimum scopes;
  - have their refresh tokens rotated as the provider allows;
  - be revoked at the provider when the tenant disconnects.

### Inbound webhooks

- **integrations.10** Verify the signature before doing anything else, and reject stale timestamps to stop replays. *(High.)*
- **integrations.11** Exclude the route from CSRF protection, using the project's mechanism, and keep it out of session authentication. Throttle it.
- **integrations.12** Respond with 2xx quickly. Process the payload in a queued job.
- **integrations.13** Processing MUST be idempotent: store the provider's event ID and skip repeats. It MUST tolerate events that arrive out of order.
- **integrations.14** Resolve the tenant from the verified payload, or from the webhook route, never from fields that have not been verified.

### Outbound webhooks to customers

Applies only if the app sends them.

- **integrations.15** Each payload MUST be signed (for example with an HMAC over the body and a timestamp) using a secret per endpoint. Deliveries are queued, retried with backoff, and logged per attempt. An endpoint is disabled after repeated failures, and its owner is notified.
- **integrations.16** Customer-supplied endpoint URLs MUST pass the SSRF checks in `integrations.17`, both when saved and when called.

### SSRF

- **integrations.17** Before the server requests a URL that a user supplied or influenced:
  - allow only `https` (and `http` only if recorded), and only ports 443 (and 80 if `http` is allowed);
  - resolve the host, and reject private, loopback, link-local and metadata addresses, in IPv4 and IPv6, including IPv4-mapped IPv6 (`::ffff:127.0.0.1`) and addresses written in decimal or octal;
  - connect to the address that was checked, so that a second DNS lookup can't point elsewhere: pin it (for example with cURL's `CURLOPT_RESOLVE`), or send the request through an egress proxy that enforces the same rules;
  - don't follow redirects automatically (`withoutRedirecting()`). Check each redirect's target as above before following it;
  - use a short timeout (`integrations.3`).

  *(Critical.)*

### Data and monitoring

- **integrations.18** Send a provider only the data it needs. Log the request ID, status, latency and outcome, never full payloads that contain personal data.
- **integrations.19** The behaviour when a provider is down MUST match `requirements.md`. Alert on the provider's error rate (`observability.md`).

### Tests

- **integrations.20** The test suite MUST NOT reach the network. Call `Http::preventStrayRequests()` in the base test case, and use `Http::fake()` with responses copied from the provider's documentation. Tests cover success, timeout, 4xx, 5xx, 429, an invalid signature, a duplicate event and an out-of-order event.

## How to check

- Every `Http::` call and SDK client in the diff has timeouts, and goes through a provider client.
- Search the diff for `withoutVerifying`, `'verify' => false` and `CURLOPT_SSL_VERIFY` (`integrations.21`).
- Every webhook route verifies signatures, and its tests include a forged request.
- Search the diff for keys, tokens or secrets in code, tests and fixtures.

## Related

- Rules: `architecture.md`, `queues.md`, `security.md`, `tenancy.md`, `billing.md`, `observability.md`
- Template: `.agents/templates/architecture/threat-model.md`
