---
name: feature-specification
description: The detailed, testable specification of a feature - user stories, acceptance criteria, business rules, permissions, data, edge cases, non-functional requirements and notifications. Filled in as the work item's requirements.md.
filled_by: [business-analyst]
output: requirements.md
---

# Feature specification

Turns the approved scope in `brief.md` into requirements that engineers can build and testers can check. You approve it at gate G1, together with the [PRD](prd.md).

**When to use.** Every Feature work item. On the Bug track, when the intended behaviour is unclear, fill in only the sections that define it.

**Save as.** `requirements.md` in the work item folder.

**How to fill it in.**

- Copy the block below into the file named in **Save as**, and replace every `<placeholder>`.
- Keep every heading. If a section does not apply, write "None" and say why.
- Don't guess. A fact you can't confirm from `brief.md`, the code, the work item or `.agents/context/` becomes a `Q-n` in `status.md`.
- Use the IDs and severity scale in `.agents/roles/orchestrator.md`, and cite rules by ID, for example `authorization.13`.
- Write each story with [user-story.md](user-story.md), each criterion with [acceptance-criteria.md](acceptance-criteria.md), and each rule with [business-rule.md](business-rule.md).
- Number `US-n`, `AC-n`, `BR-n` and `NFR-n` across the whole work item. Never reuse a number. If an item is dropped, keep its ID and write "Removed:" and the reason.

## Template

````markdown
# Feature specification: <title>

- Work item: <YYYYMMDD-slug>
- Brief: brief.md
- Status: Draft | Ready for G1 | Approved at G1 by <user> on <date>

## Scope traceability
| Scope item (brief.md) | Priority | User stories |
| --- | --- | --- |
| <item> | Must / Should / Could | US-<n> |

## User stories
<One block per story, from user-story.md, each with its acceptance criteria.>

## Business rules
<One row per rule. Use the full block from business-rule.md for any rule with numbers, money, time, exceptions or more than one example.>

| ID | Rule | Example | ACs |
| --- | --- | --- | --- |
| BR-<n> | <rule> | <example> | AC-<n> |

## Scope diagrams
<Use case for distinct permissions and activity for business branches. Cite US, BR and AC IDs and describe denial and recovery. For each view, give a title, current or proposed status, editable source or stable reference, text explanation and local validation evidence with tool version and revision or digest. Group excluded views with reasons.>

## Permissions
Every role from brief.md, plus guests. Add a column for central or super admins if they can reach this feature (`authorization.md`).

| Action | <role> | <role> | Guest |
| --- | --- | --- | --- |
| <action> | Allowed / Denied / Own records only | | Denied |

Records in another tenant are never visible to anyone in this tenant (`tenancy.9`).

## Data
| Entity | Field | Meaning | Required | Format / allowed values | Limits | Unique | Tenant-owned or central | Class | Retention |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| <entity> | <field> | <meaning> | Yes / No | <format> | <min, max, length> | <scope of uniqueness> | <tenant-owned / central> (`tenancy.1`) | Public / Internal / Confidential / Restricted (`security.1`) | <how long, and what happens after> |

## Edge cases and errors
| Situation | Expected behaviour | AC |
| --- | --- | --- |
| <situation> | <what the user sees, what is stored> | AC-<n> |

## Non-functional requirements
| ID | Requirement | Measure |
| --- | --- | --- |
| NFR-<n> | <performance, availability, accessibility, security, limits> | <how it is measured, with numbers> |

## Notifications
| Trigger | Recipient | Channel | Content | Respects user preferences? |
| --- | --- | --- | --- | --- |
| <event> | <role> | Mail / database / broadcast / SMS | <summary> | Yes / No |

## Billing and entitlements
<For each capability: the entitlement that gates it, any usage that is metered, and what the user sees at the limit. "None" if not gated.>

## AI behaviour
<Only if the feature uses a model:
- what the model does;
- what data it may see (`ai-safety.md`);
- which outputs a person must approve before they take effect;
- what users see when the model fails or is unavailable;
- how AI content is labelled.>

## Glossary
| Term | Meaning |
| --- | --- |
| <term> | <meaning; reuse `.agents/context/domain-glossary.md` terms> |

## Open questions
<Return each one to the orchestrator, which records it in `status.md` as a `Q-n`. List the IDs here once they are numbered.>
- Q-<n>: <question>
````

## Checks before handoff

- Check the applicable views, traceability and specific exclusions against [visual modeling](../../rules/visual-modeling.md). Report missing syntax evidence.

- Every Must and Should item in `brief.md` has at least one user story.
- Every story has acceptance criteria, and every AC has an observable, testable result.
- The permissions matrix covers every role in the brief, plus guests.
- Every field has a class and is marked tenant-owned or central.
- Every edge case has an expected behaviour.
- No contradictions are left unresolved, and every open question is in `status.md`.

## Related

- [Diagram review](../../checklists/diagram-review.md) and [design diagrams](../../skills/design-diagrams/SKILL.md).

- Role: `.agents/roles/business-analyst.md`
- Templates: [user-story.md](user-story.md), [acceptance-criteria.md](acceptance-criteria.md), [business-rule.md](business-rule.md)
- Rules: `authorization.md`, `tenancy.md`, `security.md`, `billing.md`, `ai-safety.md`, `performance.md`
