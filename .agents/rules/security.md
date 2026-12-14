---
name: security
description: The security baseline every change must meet - data classification, secrets, production settings, input and output handling, HTTP protections, encryption, audit logging, personal data, dependencies, threat modelling and vulnerability handling.
applies_to: [software-architect, database-engineer, backend-engineer, frontend-engineer, integration-engineer, ai-engineer, test-engineer, code-reviewer, security-reviewer, qa-engineer, devops-engineer, release-manager]
---

# Security

The security baseline that every change meets. The topic files add rules for their own areas: `tenancy.md`, `authentication.md`, `authorization.md`, `integrations.md`, `ai-safety.md` and `billing.md`.

**How to read these rules.**

- MUST and MUST NOT are mandatory; breaking one is a finding.
- SHOULD is the default; deviate only with a reason recorded in the work item's `status.md` or in an ADR.
- A rule with neither MUST nor SHOULD is a MUST.
- Cite a rule by its ID, for example `security.4`.
- These rules override the defaults in `.agents/roles/`.

**Severity of violations.** High by default. Critical for exposed secrets, injection that users can reach, and `APP_DEBUG=true` in production.

## Project decisions

| Decision | Record in |
| --- | --- |
| Compliance obligations (for example GDPR, SOC 2, sector rules) | `.agents/context/known-constraints.md` |
| Retention periods per type of data | `.agents/context/known-constraints.md` |
| Which data-subject rights are supported (export, deletion), and how | `.agents/context/known-constraints.md` |
| How fast vulnerabilities must be fixed, by severity | `.agents/context/known-constraints.md` |
| Where exploit details of an unfixed vulnerability are held until its fix is released (`security.1`) | `.agents/context/known-constraints.md` |
| Security-header policy (CSP and others), and where it is set (app or web server) | `.agents/context/architecture-context.md` |
| The app's hosts and trusted proxy addresses (`security.25`, `security.26`) | `.agents/context/architecture-context.md` |
| How production data is masked before it is used elsewhere (`security.28`) | `.agents/context/known-constraints.md` |
| Mail sending domains, and how bounces and complaints are handled (`security.30`) | `.agents/context/technology-stack.md` |

## Rules

### Data classification

- **security.1** Every type of data stored or processed MUST have a class. The default classes are:

  | Class | Examples | Minimum handling |
  | --- | --- | --- |
  | Public | Marketing content | None |
  | Internal | Configuration, aggregate metrics | Authenticated access only |
  | Confidential | Tenant business data, personal data, financial records such as invoice amounts | Tenant isolation, authorization, excluded from logs |
  | Restricted | Credentials, tokens, secrets, payment card and bank account numbers, government IDs, health records | Everything above, plus encryption at rest (`database.17`), no export without authorization, access audited |

  A session ID is a token, but it is also the session store's lookup key, so the store keeps it unencrypted. It is protected instead by being random and regenerated at sign-in, by encrypting the session payload (`SESSION_ENCRYPT` in Laravel's session config) where the store is a database or cache, and by restricting access to the store.

  Encrypted columns can't be searched, summed or sorted, so financial records that need querying stay Confidential and rely on storage-level encryption.

  The details of how to exploit a vulnerability in released code that isn't fixed yet are Restricted until the fix is released. They stay out of the repository, `status.md`, commit messages and pull requests; the committed record says only where they are held, the place with restricted access recorded in `.agents/context/known-constraints.md`. If none is recorded, the user names one, and the work item that asked records it there. An agent that can't write to that place gives the details to the user in the session, and a role agent gives them in its report to the orchestrator, never in a file; the user stores them. The work item that fixes the flaw gets them the same way, from that place or from the user. Fixing the flaw necessarily shows it, so the fix, its regression test, and a title and pull request description that say what is fixed but not how to exploit it are allowed. A `BUG-n` or `SEC-n` for the flaw keeps its steps and evidence in the restricted place until the fix is released, and the fix is released promptly, usually as a [hotfix](../workflows/hotfix.md).

- **security.2** Keep a data inventory of where personal data lives (tables, columns, files, logs, third parties), so that the data can be exported and deleted on request (`database.22`). It is kept in `.agents/context/known-constraints.md`, Personal data inventory.

### Secrets and production settings

- **security.3** Secrets come only from the environment or the recorded secret store. They MUST NOT appear in the repository, tests, fixtures, logs, error messages or frontend bundles. A secret that has been exposed is rotated immediately. *(Critical.)*
- **security.4** Production MUST run with `APP_ENV=production` and `APP_DEBUG=false`. *(Critical.)*
- **security.5** `APP_KEY` stays the same across deploys. Rotating it requires a plan. `APP_PREVIOUS_KEYS` lets old values be decrypted, but doesn't re-encrypt them: re-encrypt stored values with a command before the old key is removed, or give encrypted columns their own key with `Model::encryptUsing()`.
- **security.6** Debug and inspection tools (Telescope, Debugbar, Horizon, Pulse, and their equivalents) MUST NOT be reachable in production without authorization (for example the `viewHorizon` and `viewPulse` gates). Debugbar is never enabled in production.
- **security.27** CI and deploy credentials MUST have the least privilege they need: deploy keys limited to their target, secrets in the CI's secret store, not exposed to pull requests from forks, and rotated when someone with access leaves.
- **security.28** Production data MUST NOT be copied outside production unless it is masked or anonymised first: staging, local databases, test fixtures and support dumps included. *(High; Critical for Restricted data.)*

### Input and output

- **security.7** All input MUST be validated in Form Requests, or the equivalent in Livewire and Filament. Models are filled only from validated data (`database.15`).
- **security.8** Raw SQL uses bindings. Sort and column names are checked against an allowlist (`database.19`). *(Critical when users can reach it.)*
- **security.9** Output is escaped (`frontend.9`). Redirects to user-supplied URLs are validated against an allowlist (no open redirects). Two cases escaping doesn't cover:
  - Markdown from users or from a model is rendered with raw HTML stripped and unsafe links refused, for example `Str::markdown($text, ['html_input' => 'strip', 'allow_unsafe_links' => false])`, or through a sanitiser. CommonMark's defaults allow both.
  - A URL from a user placed in `href` or `src` is limited to `http` and `https`. An escaped `javascript:` URL still runs.
- **security.10** Never call `unserialize()` on data users control. Never build shell commands or file paths from input without strict validation.
- **security.11** File uploads MUST:
  - validate the type (`mimes` or `mimetypes`) and the size;
  - be stored on a private disk, under generated names;
  - be served through authorized routes or temporary signed URLs, as a download (`Content-Disposition: attachment`) or from a separate domain without the app's cookies. SVG and HTML are never served inline from the app's own domain: the `image` rule allows SVG only with `allow_svg`, and `mimes:svg` lets it through.

  Archives and images are processed in queued jobs. Archives are extracted with checks on every path (no `../` or absolute paths) and limits on size and compression ratio. Image metadata that may hold personal data, such as location, is stripped. Temporary uploads, such as Livewire's, are cleaned up.
- **security.12** Server-side requests to URLs users supplied follow the SSRF rules in `integrations.17`.

### HTTP

- **security.13** Production is served over HTTPS only, with HSTS.
- **security.14** Security headers are set as recorded. At minimum: `X-Content-Type-Options: nosniff`, a `Referrer-Policy`, and clickjacking protection (`frame-ancestors` or `X-Frame-Options`).
- **security.15** CSRF protection covers every state-changing web route. The only exceptions are signed webhooks (`integrations.11`).
  - State never changes on a GET or HEAD request, except through a signed, single-use, expiring link.
  - With subdomain or custom-domain tenancy, the CSRF middleware never accepts same-site requests without a token: sibling subdomains are same-site, so one tenant's subdomain could forge requests to another's. In Laravel 13 this means never `preventRequestForgery(allowSameSite: true)`.
  - Laravel skips the CSRF check while unit tests run, so feature tests can't catch a missing token. Check forms by review, or with a browser test.
- **security.16** CORS allows only the origins that need it (`api.10`).
- **security.17** Rate limits apply to authentication (`authentication.5`), to the API (`api.1`), and to every expensive or abusable endpoint, such as search, exports, invitations and AI features.
- **security.25** The app MUST accept only its own hosts: enable trusted hosts (`$middleware->trustHosts()` in Laravel 11 and later) with the app's domains, and the tenants' custom domains once their DNS ownership is verified. Links built from the request, such as password-reset links, otherwise use whatever `Host` header was sent.
- **security.26** Trusted proxies MUST be set to the real load balancer or proxy addresses (`$middleware->trustProxies(at: ...)`), never `*` unless the edge strips `X-Forwarded-*` headers sent by clients. Check in staging that `$request->ip()` returns the client's address: rate limits and the audit log depend on it.

### Audit

- **security.18** Security-relevant events MUST be written to an append-only audit log, separate from application logs, recording the actor, tenant, action, target, IP and time. These include:
  - authentication events (`authentication.19`)
  - permission and role changes
  - impersonation
  - data exports
  - tenant settings changes
  - billing changes
  - deletions of Confidential or Restricted data
- **security.19** Application logs MUST NOT contain secrets, tokens, passwords or Restricted data. Redact Confidential data unless it is needed for diagnosis and allowed by the retention rules.

### Personal data

- **security.20** If the recorded obligations require it, the app MUST support export and deletion of a person's data, across every location in the data inventory. Erasure also reaches:
  - backups, which expire within the recorded retention period; a restore re-applies the erasures made since the backup was taken;
  - the audit log, which refers to people by pseudonymous IDs, keeping any personal details it needs in a table that erasure can clear. Its own retention period is recorded.
- **security.21** Data past its retention period is pruned automatically (`database.23`).
- **security.30** Email SHOULD be sent from domains with SPF, DKIM and DMARC set up. A tenant's custom sender domain is used only once it is verified. Bounces and complaints are processed, and non-transactional email has an unsubscribe link.

### Dependencies

- **security.22** CI runs `composer audit`, and `npm audit` where Node is used. Known vulnerabilities are fixed within the recorded time limit for their severity. Lock files are committed. Abandoned packages are replaced.
- **security.29** The supply chain SHOULD be locked down: Composer plugins are allowed one by one (`allow-plugins`), npm install scripts are disabled or reviewed (`--ignore-scripts`), and dependency updates arrive as reviewed pull requests from an automated tool.

### Design and response

- **security.23** A feature that adds a trust boundary or entry point (an integration, a webhook, file handling, an AI feature), changes authentication or how authorization is decided, handles payments, or starts storing a new kind of Restricted data MUST have a threat model, using `.agents/templates/architecture/threat-model.md`, before it is built. A change inside an existing, modelled boundary updates that model only if it changes the threats.
- **security.24** Security findings use the severity scale in `.agents/roles/orchestrator.md`. Critical and High block release. A suspected breach follows `.agents/workflows/incident-management.md`.

## How to check

- Work through `.agents/checklists/security-review.md`.
- `composer audit` and `npm audit` are clean, or every finding is recorded with its fix date.
- Search the diff for secrets, `{!!`, `unserialize(`, `exec(`, `shell_exec(`, `Process::`, `redirect($request` and `->away(`, and check each hit.
- Search for `Str::markdown(`, `->markdown(`, `href="{{` and `src="{{`, and check each against `security.9`.
- Read `bootstrap/app.php` for `trustHosts`, `trustProxies` and the CSRF options (`security.15`, `security.25`, `security.26`).

## Related

- Rules: `tenancy.md`, `authentication.md`, `authorization.md`, `integrations.md`, `ai-safety.md`, `billing.md`, `observability.md`
- Template: `.agents/templates/architecture/threat-model.md`
- Checklist: `.agents/checklists/security-review.md`
