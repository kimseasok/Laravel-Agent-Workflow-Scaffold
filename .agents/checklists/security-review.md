---
name: security-review
description: The security review list - access control, injection, authentication and sessions, data protection, web protections, integrations, AI, billing, realtime, dependencies, infrastructure and threat-model follow-through - each item tied to its rule.
used_by: [security-reviewer]
used_in: Gate G4 when security-reviewer is engaged; security-audit, step 4
---

# Security review

The list security-reviewer works through for a change at G4, or for an area during a security audit. It covers the security-reviewer role's "What to check" list, with the rule behind each item.

**When to use.**

- Every change that touches a sensitive area (`.agents/roles/orchestrator.md`, Tracks).
- Every Feature at G4.
- Infra and CI changes.
- Each area in a security audit.

**How to use.**

- Mark every item Yes, No or N/A. An N/A needs a reason, for example "no uploads in this change".
- Yes means you saw the evidence yourself: the code, the config, the command output, or a request you sent. The author's report is not evidence.
- Every No is a `SEC-n` finding, with an exploit scenario and the severity of the rule it breaks. Raise a Critical finding with the orchestrator at once.
- Record the result in `security-review.md` or `audit-report.md`: `security-review: <a> yes, <b> N/A (items and reasons), <c> no (finding IDs)`.

## Checklist

### Access control

- [ ] **1.** Every route has the right middleware (`auth`, `verified`, `throttle`, `signed`), and nothing sensitive is reachable without authentication. Every route without `auth` is in the deliberate public group (`authentication.24`, `authentication.9`, `api.1`).
  Check: `php artisan route:list`.
- [ ] **2.** Every entry point is authorized on the server, through a policy or gate that matches the permissions matrix (`authorization.1`, `authorization.3`, `authorization.5`).
- [ ] **3.** No insecure direct object references: records load within the user's scope, and IDs in input are checked (`tenancy.8`, `authorization.10`).
  Check: change IDs in URLs and payloads to another user's and another tenant's records.
- [ ] **4.** [tenant-isolation.md](tenant-isolation.md) passes for the tenant-owned data the change touches.
- [ ] **5.** Livewire public methods and properties, and Inertia props, expose no actions or data the user shouldn't have (`frontend.12`, `frontend.13`).
- [ ] **6.** No mass assignment: no `$request->all()` into models, and privilege and ownership fields aren't fillable from input (`database.15`, `security.7`).
- [ ] **7.** Super-admin bypasses apply only to central admins, and are audited (`authorization.9`). `canAccessPanel()` checks the panel (`filament.3`).

### Injection

- [ ] **8.** Raw SQL uses bindings. Column and sort names from input are checked against an allowlist (`security.8`, `database.19`).
- [ ] **9.** Output is escaped. Every `{!! !!}`, `v-html`, `dangerouslySetInnerHTML` and rendered markdown is sanitised and commented (`frontend.9`). Markdown from users or a model is rendered with raw HTML stripped and unsafe links refused, and user URLs in `href` or `src` are limited to `http` and `https` (`security.9`). Data reaches JavaScript through `Js::from()` or `@js` (`frontend.10`).
- [ ] **10.** No shell commands or file paths built from input without strict validation, and no `unserialize()` on data users control (`security.10`).
  Check: search for `Process::`, `exec(`, `shell_exec(`, `unserialize(`.
- [ ] **11.** Server-side requests to user-supplied URLs pass the SSRF checks (`integrations.17`, `security.12`).
- [ ] **12.** Redirects to user-supplied URLs are validated against an allowlist (`security.9`).

### Authentication and sessions

- [ ] **13.** The recorded auth stack is used; nothing is hand-rolled (`authentication.1`). Passwords go through `Hash` and `Password::defaults()` (`authentication.2`, `authentication.3`).
- [ ] **14.** Login, registration, reset, MFA and verification resend are rate limited by two limiters, one keyed by account and one by IP, backing off rather than locking accounts out (`authentication.5`). So are other expensive endpoints (`security.17`).
- [ ] **15.** Responses don't reveal whether an account exists: the reset message (`passwords.user`) is overridden, and registration with an existing address doesn't fail validation (`authentication.6`).
- [ ] **16.** The session is regenerated on login and invalidated on logout (`authentication.7`). Production cookies are `secure`, `http_only` and `same_site` (`authentication.8`).
- [ ] **17.** API tokens have abilities and an expiry, are hashed and revocable, and are tied to one tenant (`authentication.12`, `authentication.13`). Browser SPAs use cookie authentication (`authentication.14`).
- [ ] **18.** Central admins use MFA (`authentication.10`). Impersonation, SSO and break-glass accounts follow `authentication.16` to `authentication.18`. SSO identities link on the provider's subject and issuer, and only at domains the tenant has proven it owns (`authentication.16`).

### Data protection

- [ ] **19.** New data has a class (`security.1`). Secrets and Restricted fields use the `encrypted` cast and are hidden from serialisation (`database.17`).
- [ ] **20.** No secrets in the repository, tests, fixtures, logs, error messages or frontend bundles (`security.3`, `frontend.11`, `git.5`).
- [ ] **21.** Logs and errors contain no secrets, tokens, passwords or Restricted data (`security.19`, `observability.5`). Production has `APP_DEBUG=false` (`security.4`).
- [ ] **22.** Uploads validate type and size, are stored privately under generated names, and are served through authorized routes or signed URLs, as attachments or from a cookieless domain. SVG and HTML are never served inline from the app's domain. Archives are extracted with path and size checks, image metadata is stripped, and temporary uploads are cleaned up (`security.11`, `tenancy.14`, `filament.14`).
- [ ] **23.** Personal data is in the data inventory, and pruned when its retention period ends, including soft-deleted rows (`security.2`, `security.21`, `database.18`, `database.22`, `database.23`). Export and deletion work where required, and cover backups and the audit log as `security.20` says (`security.20`).
- [ ] **24.** Security-relevant events are written to the audit log (`security.18`, `authentication.19`, `authorization.12`).

### Web protections

- [ ] **25.** CSRF covers every state-changing web route; only signed webhooks are excluded. No state changes on GET or HEAD, except through a signed, single-use, expiring link. With subdomain or custom-domain tenancy, same-site requests are never accepted without a token. Feature tests skip the CSRF check, so forms are checked by review or a browser test (`security.15`).
- [ ] **26.** CORS allows only the recorded origins, never `*` with credentials (`api.10`, `security.16`).
- [ ] **27.** HTTPS with HSTS, and the recorded security headers, are in place (`security.13`, `security.14`).
- [ ] **28.** Debug and inspection tools are unreachable in production without authorization (`security.6`, `observability.14`).

### Integrations, AI, billing and realtime

- [ ] **29.** Webhooks verify signatures before anything else, reject replays, are idempotent, and take the tenant only from verified data (`integrations.10`, `integrations.13`, `integrations.14`).
- [ ] **30.** Outbound calls set timeouts (`integrations.3`) and keep TLS certificate verification on (`integrations.21`).
  Check: search for `withoutVerifying(` and `'verify' => false`. Credentials come from config, and tenant credentials are encrypted and scoped (`integrations.7`, `integrations.9`).
- [ ] **31.** AI:
  - only allowed data reaches the provider (`ai-safety.4`, `ai-safety.5`);
  - user content is kept apart from instructions (`ai-safety.9`);
  - output is treated as untrusted (`ai-safety.11`, `ai-safety.12`);
  - tools are allowlisted, permission-checked, and confirmed before they change anything (`ai-safety.14`, `ai-safety.15`).
- [ ] **32.** Billing:
  - no card data on our servers (`billing.4`);
  - webhooks verified (`billing.6`);
  - no access granted from a redirect (`billing.3`);
  - idempotency keys on charges (`billing.14`).
- [ ] **33.** Realtime:
  - private channels for user or tenant data (`realtime.3`);
  - the tenant ID in channel names (`realtime.4`);
  - channel callbacks check membership and the policy (`realtime.5`);
  - minimal payloads (`realtime.6`).

### Dependencies, infrastructure and design

- [ ] **34.** `composer audit`, and `npm audit` where Node is used, were run. Vulnerable packages and their fixed versions are recorded (`security.22`).
- [ ] **35.** New packages are maintained and come from a trustworthy source. A new runtime package has an ADR; a dev-only tool has a line in `technology-stack.md` (`architecture.11`).
- [ ] **36.** CI secrets live in the CI secret store and aren't exposed to pull requests from forks. Deploy credentials have least privilege and are rotated when someone with access leaves (`security.27`). Production installs exclude dev dependencies (`performance.12`).
- [ ] **37.** Where `security.23` applies, a threat model exists, and every mitigation it plans is in the code and tested. Every risk a mitigation leaves is in Residual risks, not in a Mitigation cell; one rated Medium or above that the user hasn't accepted is a finding at its severity.

### Accounts, admin panels and incidents

- [ ] **38.** Changing or resetting a password ends the user's other sessions and revokes their remember-me tokens (`authentication.4`). Recovery codes are shown once, stored hashed or encrypted, and single-use (`authentication.11`).
- [ ] **39.** Central admins and tenant users are kept apart as recorded, with no session that grants both (`authentication.15`). When a tenant enforces SSO, its users can't log in with a password, except through recorded break-glass accounts (`authentication.17`).
- [ ] **40.** Policy decisions consider tenant membership, the user's permission, and the state of the record where it matters (`authorization.4`).
- [ ] **41.** Every Filament resource's model has a policy that implements every ability the resource uses (`filament.5`). Filament imports and exports are authorized, scoped to the tenant, and queued when large (`filament.15`).
- [ ] **42.** *(Retired: duplicate; see item 23.)*
- [ ] **43.** *(Retired: a process step, not a property of the change; see definition-of-done, item 17.)*
- [ ] **44.** For AI features, webhooks, outbound calls or billing, the area checklist was also run: [ai-review.md](ai-review.md), [integration-review.md](integration-review.md) or [billing-review.md](billing-review.md).

### Tokens, accounts and email

- [ ] **45.** Token-authenticated endpoints check the token's abilities, and the token's tenant equals the tenant accessed, on every request. Authorization doesn't rely on abilities alone under cookie (SPA) authentication, where `tokenCan()` always returns true (`authentication.20`).
- [ ] **46.** Invitations are single-use, expire, and are bound to the invited address. Automatic joining by email domain happens only for domains the tenant has proven it owns, and only for verified addresses (`authentication.21`). A new email address takes effect only once verified, and the old address is told (`authentication.22`).
- [ ] **47.** Sign-up, invitation and other endpoints that send email or create accounts are protected against automated abuse, as recorded (`authentication.23`).
- [ ] **48.** Email is sent from domains with SPF, DKIM and DMARC. A tenant's sender domain is used only once verified. Bounces and complaints are processed, and non-transactional email has an unsubscribe link (`security.30`).

### Hosts, proxies, data copies and supply chain

- [ ] **49.** Trusted hosts are enabled with the app's domains and the tenants' verified custom domains (`security.25`). Trusted proxies name the real load balancer or proxy addresses, and `$request->ip()` returns the client's address in staging (`security.26`).
- [ ] **50.** No production data is copied outside production unless it is masked or anonymised first: staging, local databases, fixtures and support dumps (`security.28`).
- [ ] **51.** Composer plugins are allowed one by one, npm install scripts are disabled or reviewed, and dependency updates arrive as reviewed pull requests (`security.29`).

## Related

- Role: `.agents/roles/security-reviewer.md`
- Workflows: `.agents/workflows/security-audit.md`, `.agents/workflows/feature-development.md` (G4)
- Templates: `.agents/templates/architecture/threat-model.md`, `.agents/templates/qa/audit-finding.md`
