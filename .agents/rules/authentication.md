---
name: authentication
description: How users and API clients prove who they are - the auth stack, passwords, sessions, MFA, API tokens, SSO, impersonation and brute-force protection.
applies_to: [software-architect, backend-engineer, frontend-engineer, integration-engineer, test-engineer, code-reviewer, security-reviewer, qa-engineer]
---

# Authentication

How users and API clients prove who they are.

**How to read these rules.**

- MUST and MUST NOT are mandatory; breaking one is a finding.
- SHOULD is the default; deviate only with a reason recorded in the work item's `status.md` or in an ADR.
- A rule with neither MUST nor SHOULD is a MUST.
- Cite a rule by its ID, for example `authentication.4`.
- These rules override the defaults in `.agents/roles/`.

**Severity of violations.** High by default. Critical when authentication can be bypassed, or credentials or tokens are exposed.

## Project decisions

| Decision | Record in |
| --- | --- |
| Auth stack: Breeze, Jetstream, Fortify, Filament's panel auth, custom on Laravel's auth, or a combination per area | `.agents/context/technology-stack.md` |
| Guards and user types (for example tenant users and central admins), and whether they share a session | `.agents/context/architecture-context.md` |
| API authentication: Sanctum tokens, Sanctum SPA cookies, Passport (OAuth2), or none | `.agents/context/technology-stack.md` |
| MFA: which users must use it, and which methods are allowed | `.agents/context/known-constraints.md` |
| Minimum password length, and session lifetime | `.agents/context/known-constraints.md` |
| Whether email verification is required before using the app | `.agents/context/product-context.md` |
| SSO (Socialite or SAML) and whether a tenant can enforce it | `.agents/context/architecture-context.md` |
| Whether staff can impersonate users | `.agents/context/product-context.md` |
| How long an invitation stays valid (`authentication.21`) | `.agents/context/known-constraints.md` |
| Protection against automated sign-up and invitation abuse (`authentication.23`) | `.agents/context/technology-stack.md` |

## Rules

### Stack

- **authentication.1** Use the recorded auth stack. Never hand-roll password hashing, token generation, session handling, or reset and verification flows.

### Passwords

- **authentication.2** Hash passwords only through Laravel: the `hashed` cast or `Hash::make()`. Never store, log or email a plain-text password.
- **authentication.3** Define `Password::defaults()` once, in a service provider, and use it in every rule that sets a password. It MUST enforce the recorded minimum length, and SHOULD include `uncompromised()`. `uncompromised()` calls an outside service: it passes the password when that service can't be reached, and can add up to its timeout (30 seconds by default) to the request, so set a short timeout.
- **authentication.4** Changing or resetting a password MUST end the user's other sessions and revoke their remember-me tokens, and SHOULD revoke their API tokens unless the user chooses to keep them. Name the mechanism: Laravel's `auth.session` middleware, enabled with `$middleware->authenticateSessions()` (Laravel 11 and later), or deleting the user's rows when sessions are stored in the database.

### Brute force and enumeration

- **authentication.5** Login, registration, password reset, MFA verification and verification-email resend MUST be rate limited by two limiters: one keyed by the account identifier, which stops many addresses attacking one account, and one keyed by IP address, which stops one address trying many accounts. A single combined `email|ip` key does neither. Back off rather than lock the account out. The IP is only correct once trusted proxies are set (`security.26`).
- **authentication.6** Responses MUST NOT reveal whether an account exists. Login failures use one generic message, and reset requests say "If an account exists, we've sent an email." Laravel's default reset message (`passwords.user`) says the address wasn't found, so override it. Registration with an existing address sends that address an email instead of failing validation, or the exception is recorded as an accepted risk.
- **authentication.23** Sign-up, invitation and other endpoints that send email or create accounts SHOULD be protected against automated abuse with the recorded mechanism (for example a challenge, or limits per IP and per tenant), and trial sign-ups against repeat abuse.

### Sessions

- **authentication.7** Regenerate the session on login. On logout, invalidate the session and regenerate the CSRF token.
- **authentication.8** In production, session cookies MUST be `secure` and `http_only`, with `same_site` set to `lax` or `strict`. Session lifetime follows the recorded value.
- **authentication.9** If email verification is required, every route that serves application data MUST use the `verified` middleware.
- **authentication.24** Every web route that serves application data or changes state MUST require authentication, with the `auth` middleware or the recorded guard. A route is public only by an explicit choice: login, registration, password reset, invitation acceptance, marketing pages, verified webhooks and signed links, kept in a route group or file a reviewer can list. A route is never public because a middleware was left off. *(High; Critical where it exposes tenant data.)*

### MFA

- **authentication.10** Accounts that can reach the central admin area, or more than one tenant's data in an administrative capacity, MUST use MFA. Other users follow the recorded MFA decision.
- **authentication.11** Recovery codes MUST be shown once, stored hashed or encrypted, and be single-use.

### API tokens

- **authentication.12** API tokens MUST:
  - have explicit abilities (scopes) and an expiry;
  - be shown to the user once, when created;
  - be stored hashed (Sanctum does this);
  - be revocable by their owner.
- **authentication.13** A token MUST be tied to both its user and its tenant. It MUST NOT grant access to another tenant, even if the user is a member there.
- **authentication.14** A browser SPA MUST use Sanctum cookie-based authentication with configured stateful domains, never tokens stored in `localStorage`.
- **authentication.20** Every token-authenticated endpoint MUST check the token's abilities, with the `abilities:` or `ability:` middleware, or `tokenCan()` in the policy. On every request, the token's tenant MUST equal the tenant being accessed (`authentication.13`). With Sanctum's cookie (SPA) authentication, `tokenCan()` returns true for every ability, so authorization MUST NOT rely on abilities alone there. Test it: a token without the ability gets 403; a token from another tenant gets 404.

### Invitations and email changes

- **authentication.21** Invitations to a tenant MUST be single-use, expire after the recorded time, and be bound to the invited email address. The address is verified when the invitation is accepted. Joining a tenant automatically by email domain is allowed only for domains the tenant has proven it owns, and only for verified addresses.
- **authentication.22** A new email address MUST take effect only once it is verified, and the old address MUST be told of the change.

### Separate user types

- **authentication.15** Central admins and tenant users MUST be kept apart as recorded: separate guards or panels, and no session that grants both.

### SSO

- **authentication.16** Link an SSO identity to an existing account only through an explicit linking flow by the logged-in user, or through an email address that is verified: by this app, or by an identity provider that asserts the email is verified and is authoritative for the email's domain. A tenant's own identity provider may sign in only users of that tenant, at domains the tenant has proven it owns. Key the link on the provider's subject identifier and issuer (`sub`, or the SAML `NameID`), never on a claim the user can change. The OAuth `state` parameter MUST be verified. *(Critical where a wrong link gives access to another tenant.)*
- **authentication.17** When a tenant enforces SSO, its users MUST NOT be able to log in with a password, except through recorded break-glass accounts.

### Impersonation

Applies only if impersonation is enabled.

- **authentication.18** Impersonation MUST:
  - be available only to authorized staff;
  - never let staff impersonate someone with greater privileges;
  - show a visible banner while active;
  - expire after a time limit;
  - be audited (start, end, the actor, and the user impersonated).

### Audit

- **authentication.19** These events MUST be written to the audit log with actor, tenant, IP and time (`security.md`):
  - logins and failed logins
  - lockouts
  - password and MFA changes
  - token creation and revocation
  - impersonation

## How to check

- Every route that serves data uses the right auth middleware, and every route without `auth` is in the public group (`authentication.24`): check `php artisan route:list`, or the route-list test (`testing.12`).
- Tests cover:
  - login success and failure
  - throttling
  - the reset flow, including other sessions ending
  - the verification gate
  - logout invalidating the session
  - token abilities, expiry and tenant binding: a token without the ability gets 403, a token from another tenant gets 404 (`authentication.20`)
  - invitation expiry, single use and email binding; email change needing verification (`authentication.21`, `authentication.22`)
  - SSO linking: an assertion for an email at a domain the tenant hasn't verified is refused (`authentication.16`)
  - MFA enforcement for admin accounts

## Related

- Rules: `authorization.md`, `tenancy.md`, `security.md`, `api.md`, `filament.md`
- Checklist: `.agents/checklists/security-review.md`
