---
name: prd
description: Product requirements document - the problem, users, goals, success metrics, scope, plans and risks of a piece of work. Filled in as the work item's brief.md.
filled_by: [product-manager]
output: brief.md
---

# PRD

Says what problem the work solves, for whom, how success will be measured, and what is in and out of scope. You approve it at gate G1, together with the [feature specification](feature-specification.md).

**When to use.**

- Every Feature work item.
- Product discovery for a whole product or a new module. The accepted result is summarised in `.agents/context/product-context.md`.

**Save as.** `brief.md` in the work item folder. The orchestrator, the gates and the other roles look for that file name.

**How to fill it in.**

- Copy the block below into the file named in **Save as**, and replace every `<placeholder>`.
- Keep every heading. If a section does not apply, write "None" and say why.
- Don't guess. A fact you can't confirm from the request, the code, the work item or `.agents/context/` becomes a `Q-n` in `status.md`.
- Use the IDs and severity scale in `.agents/roles/orchestrator.md`, and cite rules by ID, for example `billing.7`.

## Template

````markdown
# PRD: <title>

- Work item: <YYYYMMDD-slug>
- Status: Draft | Ready for G1 | Approved at G1 by <user> on <date>
- Related: <earlier work items, tickets, research>

## Problem
<What is wrong or missing today, and for whom. Give the evidence: support tickets, usage data, user feedback. If there is none yet, say so.>

## Users and roles
| Role | Acts in a tenant, or central? | How this work affects them |
| --- | --- | --- |
| <role> | <tenant / central> | <effect> |

## Goals
- <outcome for users or the business, not a feature>

## Non-goals
- <what this work deliberately does not do>

## Success metrics
| Metric | Baseline | Target | How measured | When checked |
| --- | --- | --- | --- | --- |
| <metric> | <today's value, or "unknown: Q-n"> | <target> | <data source or event> | <date or period after release> |

## Scope
Business-analyst traces every user story to one of these items.

| Item | Priority | Traces to (goal or problem) | Notes |
| --- | --- | --- | --- |
| <item> | Must / Should / Could / Won't | <goal> | |

## Module scope diagrams
<For module planning, include the analyst’s permissions matrix, use case and activity views as applicable. Give the capability or decision, current or proposed status, editable source or reference, text explanation and local validation evidence, or specific exclusions. For ordinary feature planning, refer to requirements.md.>

## Plans and entitlements
<Which plans or entitlements give access, and any usage limits. Access is checked by entitlement, never by plan name (`billing.md`). Write "None" if the work is not gated.>

## Sensitive areas touched
Tick every area this work touches. The orchestrator uses this list to bring in security-reviewer, and software-architect to decide whether a threat model is needed (`security.23`).

- [ ] Authentication or sessions
- [ ] Authorization, roles or permissions
- [ ] Data from more than one tenant, or central data
- [ ] User input or file uploads
- [ ] Payments, billing or entitlements
- [ ] Personal data, or Confidential or Restricted data (`security.1`)
- [ ] Secrets or credentials
- [ ] Outbound HTTP, third-party providers or webhooks
- [ ] AI features
- [ ] Realtime updates
- [ ] A public API
- [ ] A new dependency

## Constraints
<Deadlines, regulations, contracts, brand or support constraints. Cite `.agents/context/known-constraints.md` where it applies.>

## Release and rollout
<Who gets it first (all tenants, beta tenants, internal), whether it ships behind a feature flag (`architecture.14`), and how users are told.>

## Risks
| Risk | Likelihood | Impact | Mitigation |
| --- | --- | --- | --- |
| <risk> | Low / Medium / High | Low / Medium / High | <mitigation> |

## Open questions
<Return each one to the orchestrator, which records it in `status.md` as a `Q-n`. List the IDs here once they are numbered.>
- Q-<n>: <question>
````

## Checks before handoff

- Every section is filled in, or says "None" and why.
- Every Must item traces back to a goal or the problem.
- Every success metric says how and when it will be measured.
- Every sensitive area the work touches is ticked.
- Every open question is in `status.md`.

## Related

- [Diagram review](../../checklists/diagram-review.md) for module scope.

- Role: `.agents/roles/product-manager.md`
- Next: [feature-specification.md](feature-specification.md), filled in by business-analyst
- Rules: `billing.md`, `ai-safety.md`, `security.md`
