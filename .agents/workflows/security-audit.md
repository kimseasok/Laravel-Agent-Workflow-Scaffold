---
name: security-audit
description: Audits a module, the whole application or its infrastructure for security outside a change - agreed scope and limits, threat model, entry-point inventory, dependency and configuration checks, manual review by area, evidenced findings, an audit report and remediation work items.
track: Spike
roles: [orchestrator, security-reviewer, software-architect, devops-engineer]
---

# Security audit

Looks for security weaknesses in what already exists, rather than in one change. Findings become remediation work items. Nothing is fixed inside the audit.

**Use for.**

- A periodic audit.
- Before a launch, or before taking on a new kind of data.
- After an incident.
- An audit the user asks for, of a module, the application or its infrastructure.

**Not for.**

- Reviewing a change: security-reviewer does that inside its track, at G4.
- A suspected breach happening now: [incident-management](incident-management.md), with the handle-incident prompt.

## Route

```text
scope and limits (the user agrees) → threat model and inventory → automated checks → manual review by area → findings → audit report → remediation work items
```

## Throughout

- The orchestrator runs this workflow. It records every handoff, question, decision and approval in `status.md`, and checks each output against the role's "Done when" list and the template's "Checks before handoff".
- Each role reads its core rule files always, and its area rule files only for the areas in scope, as step 4 lists them ([rules README](../rules/README.md#which-rules-each-role-follows)).
- Missing or conflicting information becomes a `Q-n`. Nobody fills the gap with a guess: a finding needs evidence.
- No active testing against production without the user's approval, and no destructive tests anywhere. Real personal data and secrets found during the audit are never copied into the report.
- The audit changes no code. Its durable repository changes, if any, go on a `docs/<work-item-id>` branch and are merged through a pull request, with the user's approval or a standing approval ([runtime README](../runtime/README.md#where-work-items-live)). A security finding is Restricted until its fix is released (`security.1`), so its exploit details stay out of the repository: in the committed records, from the first commit, its Evidence and Scenario say only where they are held, a place the user names with restricted access, such as a private security tracker. The work item that fixes it links back to the finding by its ID, so the audit's record isn't edited after it closes; the details stay where they are held. Nothing about an unfixed finding goes in a pull request description or comment.

## Steps

### 1. Scope and limits (orchestrator, with the user)

Create the work item folder and `status.md`, and the branch `docs/<work-item-id>`. Agree with the user and record in `status.md`:

- the target: a module, the application or the infrastructure;
- the environments that may be used;
- what is out of scope;
- the time box;
- where exploit details are held until each fix is released (`security.1`): the place recorded in `.agents/context/known-constraints.md`. If none is recorded, the user names one now, and it is recorded there.

### 2. Threat model and inventory (security-reviewer, software-architect)

- Read `security.1` (data classes), the data inventory (`security.2`), and existing threat models.
- Update `threat-model.md`, or write one, with `.agents/templates/architecture/threat-model.md`. The code is released, so a threat whose mitigation is Missing is Restricted like a finding: its row says only where the details are held (`security.1`).
- List the entry points:
  - routes (`php artisan route:list`);
  - Livewire and Filament actions;
  - API endpoints and webhooks;
  - broadcast channels;
  - jobs and scheduled tasks;
  - AI tools.

### 3. Automated checks (security-reviewer, devops-engineer)

- `composer audit`, and `npm audit` where Node is used (`security.22`).
- Production settings: `APP_DEBUG`, `APP_ENV`, cookie and session settings, CORS and trusted proxies, read from configuration, not from guesses.
- A search of the repository and its history for committed secrets (`git.5`).

### 4. Manual review by area (security-reviewer)

Work through `.agents/checklists/security-review.md` and `.agents/checklists/tenant-isolation.md`, and the rules for each area in scope:

| Area | Rules |
| --- | --- |
| Tenant isolation | `tenancy.md` |
| Sign-in, sessions, tokens | `authentication.md` |
| Permissions | `authorization.md`, `filament.md` |
| Input, output, HTTP, secrets, audit log | `security.md` |
| Outbound calls and webhooks | `integrations.md` |
| AI features | `ai-safety.md` |
| Payments and entitlements | `billing.md` |
| Realtime channels | `realtime.md` |

Mark each area checked or not checked, with the reason.

### 5. Findings (security-reviewer)

- Record each finding as `SEC-n`, with `.agents/templates/qa/audit-finding.md`: evidence, an exploit scenario, a severity and a fix.
- A Critical finding goes to the user at once, through the orchestrator.
- Signs that a weakness has already been exploited: stop, and start [incident-management](incident-management.md) (`security.24`).

### 6. Audit report (security-reviewer)

Write `audit-report.md` in the work item folder, from Part A of `.agents/templates/qa/audit-report.md`: the scope and limits, method, coverage, every `SEC-n` finding, accepted risks, recommendations, and the proposed remediation work items.

### 7. Remediation (orchestrator)

- Propose work items for the findings, alone or grouped. Each goes to the workflow that fits the fix, not the audit:

  | The fix | Workflow | Prompt |
  | --- | --- | --- |
  | Urgent: a Critical or High finding exploitable in production now | [hotfix](hotfix.md) | ship-hotfix |
  | Corrects behaviour that is wrong today, such as a missing check | [bug-fix](bug-fix.md) | fix-bug |
  | Adds behaviour, such as rate limiting, MFA or an audit log | [feature-development](feature-development.md) | plan-feature |
  | Changes structure without changing behaviour, or upgrades a dependency | [refactoring](refactoring.md) | refactor-code |
  | Changes servers, CI or environment settings | [infra-change](infra-change.md) | change-infrastructure |

- The user sets the priority. Each proposed work item names the `SEC-n` findings it fixes.
- Preserve required evidence in the approved store. For repository changes only, commit and open the pull request (see Throughout).
- security-reviewer verifies each fix with [independent-verification](independent-verification.md), inside the remediation work item.

## Done when

- Every area in scope is checked, or marked not checked with a reason.
- Every finding has evidence, an exploit scenario, a severity and a fix, held in the restricted place and named in the record by where it is held (`security.1`).
- Critical findings reached the user at once.
- `audit-report.md` is written, remediation work items are proposed, and any repository changes are merged.

## Related

- Role: `.agents/roles/security-reviewer.md`
- Templates: `.agents/templates/architecture/threat-model.md`, `.agents/templates/qa/audit-finding.md`, `.agents/templates/qa/audit-report.md`
- Rules: `security.md`, `security.24`, `tenancy.md`, `git.5`
- Checklists: `.agents/checklists/security-review.md`, `.agents/checklists/tenant-isolation.md`
- Prompt: `.agents/prompts/audit-module.md`. The prompts for remediation are in step 7.
