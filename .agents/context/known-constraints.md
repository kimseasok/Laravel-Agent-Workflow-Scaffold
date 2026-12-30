---
name: known-constraints
description: The limits and obligations the work must respect - scale and performance budgets, compliance, retention, the personal data inventory, data-subject rights, backups, MFA and sessions, AI data and cost limits, tax, browsers and accessibility, alerting, and testing budgets with the critical user journeys.
status: template
maintained_by: [software-architect, product-manager, devops-engineer]
last_updated: <YYYY-MM-DD>, <work-item>
---

# Known constraints

Budgets, thresholds, time limits and obligations that the rules refer to but can't fix for every project. A value here usually comes from the user, a contract or a regulation, not from the code.

## How to fill it in

- While `status` is `template`, nothing in this file is decided. Agents treat every entry as unknown, and raise a `Q-n` instead of choosing.
- [project-initialization](../workflows/project-initialization.md) fills this file in. Most entries need the user's decision. Where the code already enforces a value, for example a session lifetime in `config/session.php`, cite the file. Set `status` to `draft` when it is filled in, and to `approved` when the user approves it.
- Every value has a source: a file and line in the repository, a contract or regulation, a durable ADR link from [decision-index.md](decision-index.md), or the user's decision (`User, <YYYY-MM-DD>, <work-item>`).
- A value nobody has decided is `Open: <work-item>/Q-n`. A constraint that doesn't apply is `N/A: <reason>`, for example "N/A: no AI features". Never guess a value. Legal and compliance values in particular come from the user, never from an agent's reading of the law.
- Where a rule sets a default, the entry says so. The default holds until a different value is recorded here.
- The Rules column names the rule files that depend on each entry, in `.agents/rules/`.
- When a constraint, budget or obligation changes, update this file in the same change (`documentation.8`), and update `last_updated`.

## Scale and performance

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| Expected scale: tenants, users, and rows in the largest tables | <value> | <source> | `performance` |
| Performance budgets, for example p95 latency per type of endpoint, and page weight | <value> | <source> | `performance` |
| Per-tenant quotas: what is limited (for example API calls, exports, imports and other heavy work), and to how much (`performance.17`) | <value> | <source> | `performance` |

## Compliance and data

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| Compliance obligations (for example GDPR, SOC 2, sector rules) | <value> | <source> | `security` |
| Retention periods per type of data | <value> | <source> | `security`, `database` |
| Which data-subject rights are supported (export, deletion), and how | <value> | <source> | `security` |
| What a tenant export contains, and its format (`tenancy.27`) | <value> | <source> | `tenancy` |
| How production data is masked or anonymised before it is copied outside production (`security.28`) | <value> | <source> | `security` |
| How fast vulnerabilities must be fixed, by severity | <value> | <source> | `security` |
| Where exploit details of an unfixed vulnerability are held until its fix is released (`security.1`): a place outside the repository with restricted access, such as a private security tracker. Name the place, never the details | <value> | <source> | `security` |
| Incident and breach notification obligations: who must be told (customers, authorities), how, and how fast | <value> | <source> | Read by incident-management, step 5 |
| Backup schedule and retention, how often restores are tested, and the last successful restore test | <value> | <source> | `deployment` |

### Personal data inventory

Where personal data lives, so that it can be exported and deleted on request (`security.2`, `database.22`). Each type of data has a class (`security.1`). Add a row in the same change that adds the data ([database-change](../workflows/database-change.md)). Include the logs: every log entry carries the user ID and tenant ID (`observability.2`), so the logs hold personal data for their retention period.

| Data | Class | Where it lives: tables and columns, files, logs, third parties | Module | Retention | Export and deletion handled by | Source |
| --- | --- | --- | --- | --- | --- | --- |
| <for example "user email"> | <Public, Internal, Confidential or Restricted> | <value> | <module> | <period> | <action or job, or "not required"> | <source> |

## Sign-in and sessions

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| MFA: which users must use it, and which methods are allowed. Central admins must always use MFA (`authentication.10`) | <value> | <source> | `authentication` |
| Minimum password length, and session lifetime | <value> | <source> | `authentication` |
| How long an invitation stays valid (`authentication.21`) | <value> | <source> | `authentication` |

## AI

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| Which data classes (`security.1`) may be sent to each provider | <value> | <source> | `ai-safety` |
| Each provider's data retention and training terms, and the agreement in place | <value> | <source> | `ai-safety` |
| Cost and usage limits: token caps per request, per-user rate limits, budgets per tenant per period, and alert thresholds | <value> | <source> | `ai-safety` |
| Whether user prompts and outputs may be stored, and for how long | <value> | <source> | `ai-safety` |

## Billing

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| Tax handling (the provider's tax service, merchant of record, or other) and supported currencies | <value> | <source> | `billing` |

## Users' browsers and accessibility

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| Supported browsers and devices | <value> | <source> | `frontend` |
| Accessibility target. Default: WCAG 2.2 AA | <value> | <source> | `frontend` |

## Operations

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| Where alerts are sent, and who is on call. Name a channel or rota, not personal contact details | <value> | <source> | `observability` |
| Log retention per environment | <value> | <source> | `observability` |
| How long failed jobs are kept | <value> | <source> | `queues` |

## Testing

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| Coverage threshold for changed code | <value> | <source> | `testing` |
| CI time budget for the test suite | <value> | <source> | `testing` |
| Time limit for fixing or quarantining a flaky test | <value> | <source> | `testing` |

### Critical user journeys

Only these journeys get browser tests (`testing.4`). qa-engineer's regression check before a release covers them too.

| Journey | User type | Steps, in short | Source |
| --- | --- | --- | --- |
| <for example "sign up and create a tenant"> | <value> | <value> | <source> |
