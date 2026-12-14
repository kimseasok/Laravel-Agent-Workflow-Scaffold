---
name: user-story
description: One user story (US-n) with its acceptance criteria, business rules and traceability to the brief's scope.
filled_by: [business-analyst]
output: a block in requirements.md
---

# User story

States one capability that one role needs, and why. Each story carries the acceptance criteria that prove it is done.

**When to use.** For every story in a [feature specification](feature-specification.md).

**Save as.** A block under "User stories" in `requirements.md`.

**How to fill it in.**

- Copy the block below and replace every `<placeholder>`.
- Don't guess. A fact you can't confirm from `brief.md`, the code or `.agents/context/` becomes a `Q-n` in `status.md`.
- Write one role and one capability per story. If the story needs "and", split it.
- The role must appear in the permissions matrix.
- "So that" states the benefit to the user or business, not the capability again.
- Keep stories small enough that their ACs can be built and checked in one work item.

## Template

````markdown
### US-<n>: <short title>

As a <role from the permissions matrix>, I want <capability>, so that <benefit>.

- Scope item: <item from brief.md>
- Priority: Must | Should | Could
- Acts in: <a tenant / central>
- Depends on: <US-n, or none>
- Business rules: <BR-n, or none>
- Design: <flow in design.md, once it exists>

#### Acceptance criteria
- AC-<n>: Given <context>, when <action>, then <observable result>.
- AC-<n>: Given <context>, when <action>, then <observable result>.

#### Notes
<Assumptions (also recorded in status.md), examples, links.>
````

## Example

````markdown
### US-3: Export invoices

As a tenant admin, I want to export this month's invoices to CSV, so that I can import them into our accounting system.

- Scope item: Invoice export
- Priority: Must
- Acts in: a tenant
- Depends on: none
- Business rules: BR-2
- Design: design.md, Flow 2

#### Acceptance criteria
- AC-7: Given a tenant admin with 3 invoices this month, when they export, then they get a CSV with 3 rows and the columns listed in BR-2.
- AC-8: Given a tenant member without the export permission, when they open the export page, then they get a 403 and no file.
- AC-9: Given a tenant admin in tenant A, when they export, then the file contains no invoices from tenant B.
````

## Checks before handoff

- The story traces to a scope item in `brief.md`.
- The role is in the permissions matrix.
- There is at least one AC, and the ACs cover the categories in [acceptance-criteria.md](acceptance-criteria.md) that apply.

## Related

- Templates: [feature-specification.md](feature-specification.md), [acceptance-criteria.md](acceptance-criteria.md), [business-rule.md](business-rule.md)
