---
name: threat-model
description: Threat model for a feature that touches authentication, authorization, payments, files, external calls, AI or Restricted data - assets, actors, entry points, threats with mitigations, and residual risks - written before it is built.
filled_by: [software-architect, security-reviewer]
output: threat-model.md
---

# Threat model

Finds what could go wrong with a sensitive feature before it is built, and records how each threat is handled (`security.23`). software-architect writes it during design. security-reviewer reviews it before gate G2, and checks the mitigations at gate G4.

**When to use.** Before building any feature that touches authentication, authorization, payments, file handling, external calls, AI or Restricted data (`security.23`). Other features may use it too.

**Save as.** `threat-model.md` in the work item folder, linked from the Threat model section of `architecture.md`.

**How to fill it in.**

- Copy the block below into the file named in **Save as**, and replace every `<placeholder>`.
- Keep every heading. If a section does not apply, write "None" and say why.
- Don't guess about existing protections. Name the middleware, policy, test or config that provides each one, or treat it as missing.
- Rate each threat on the severity scale in `.agents/roles/orchestrator.md`: a severity marked on the rule itself first, then the severity line of the rule file it falls under.
- A threat that a row's mitigation doesn't fully cover leaves a residual risk. Put it in Residual risks, with its severity, for the user to accept or refuse; don't write it into the Mitigation cell. Only the user can accept a residual risk.
- A threat whose mitigation is Missing in code that is already released is a live flaw, Restricted until its fix is released (`security.1`). Its row keeps the category, the asset, the severity and the rule; its Threat and Mitigation columns say only "Held at <restricted place>", with the `SEC-n` that covers it; and a residual risk for it names only that `SEC-n`.

## Template

````markdown
# Threat model: <feature>

- Work item: <YYYYMMDD-slug>
- Why required: <authentication | authorization | payments | file handling | external calls | AI | Restricted data>
- Written by: software-architect, <date>
- Reviewed by: security-reviewer, <date>, <Pass | Changes needed>

## Assets
| Data or capability | Class (`security.1`) | Where stored or exposed | Who may access it |
| --- | --- | --- | --- |
| <asset> | Public / Internal / Confidential / Restricted | <tables, files, provider> | <roles> |

## Actors
| Actor | Trust | How they reach the feature |
| --- | --- | --- |
| Guest | Untrusted | <public routes> |
| Tenant user, by role | Trusted within their tenant and role | <routes, Livewire, API> |
| User of another tenant | Untrusted for this tenant's data | <same entry points> |
| Central admin or impersonator | Trusted, audited | <admin panel> |
| API client | Scoped by token abilities | <API> |
| Webhook sender | Untrusted until the signature is verified | <webhook route> |
| Model output | Untrusted input (`ai-safety.11`) | <AI features> |

## Entry points and trust boundaries
<Routes, Livewire actions, Filament actions, API endpoints, webhooks, jobs, uploads, broadcast channels, AI tools. Add a diagram if it helps.>

## Threats
| # | Category (STRIDE) | Threat: who could do what | Asset | Severity | Mitigation | Rule | Verified by (test, AC) | Status |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |
| 1 | <Spoofing / Tampering / Repudiation / Information disclosure / Denial of service / Elevation of privilege> | <threat> | <asset> | Critical / High / Medium / Low | <control> | <rule ID> | <test or AC-n> | Planned / In place / Missing |

## Standard threats
Mark each as covered (with its row number in Threats) or not applicable (with the reason).

- [ ] Cross-tenant read, write or reference (`tenancy.md`)
- [ ] Insecure direct object reference, and missing policy checks (`authorization.md`)
- [ ] Mass assignment
- [ ] SQL injection, XSS and other injection (`security.md`)
- [ ] CSRF on state-changing routes
- [ ] SSRF from URLs users control (`integrations.17`)
- [ ] File upload type, size, storage and serving
- [ ] Webhook spoofing and replay (`integrations.md`)
- [ ] Brute force, credential stuffing and account enumeration (`authentication.md`)
- [ ] Secrets or Restricted data in logs, errors or responses
- [ ] Privilege escalation through impersonation or role changes
- [ ] Broadcast channel leakage (`realtime.md`)
- [ ] Billing abuse: double charge, entitlement bypass, forged payment state (`billing.md`)
- [ ] Prompt injection, unsafe model output, tool misuse, data sent to the provider (`ai-safety.md`)
- [ ] Denial of service through missing rate limits or unbounded work (`api.md`, `performance.md`)

## Residual risks
| Risk | Severity | Accepted by (user only) | Date | Reason |
| --- | --- | --- | --- | --- |

## Open questions
- Q-<n>: <question>
````

## Checks before handoff

- Every entry point is listed.
- Every standard threat is covered or marked not applicable, with a reason.
- Every threat rated Medium or above has a mitigation and a planned test, or is a residual risk accepted by the user.
- No Mitigation cell describes a residual risk: each one is in Residual risks.
- security-reviewer has reviewed it before G2, or on the Setup track before project-initialization step 5.

## Related

- Roles: `.agents/roles/software-architect.md`, `.agents/roles/security-reviewer.md`
- Rules: `security.23`, `tenancy.md`, `authorization.md`, `integrations.md`, `ai-safety.md`, `billing.md`
- Checklists: `.agents/checklists/security-review.md`, `.agents/checklists/tenant-isolation.md`
