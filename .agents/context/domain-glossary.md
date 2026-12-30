---
name: domain-glossary
description: The domain's terms and what they mean in each module, the tenant model's name and key, and the role list - so that code, specifications, docs and release notes use the same words.
status: template
maintained_by: [business-analyst, product-manager, software-architect]
last_updated: <YYYY-MM-DD>, <work-item>
---

# Domain glossary

The words this product uses, and what each one means. Names in code follow these terms (`domain-boundaries.12`), and so do specifications, docs and release notes (`documentation.10`).

## How to fill it in

- While `status` is `template`, nothing in this file is decided. Agents treat every entry as unknown, and raise a `Q-n` instead of choosing a term.
- [project-initialization](../workflows/project-initialization.md) fills this file in from the code and the approved PRD. [product-discovery](../workflows/product-discovery.md) and [module-development](../workflows/module-development.md) add terms. Set `status` to `draft` when it is filled in, and to `approved` when the user approves it.
- Every entry has a source: a file in the repository, the canonical approved requirements and section, or the user's decision (`User, <YYYY-MM-DD>, <work-item>`).
- A term nobody has defined is `Open: <work-item>/Q-n`. Never guess a meaning.
- When a term changes, update this file in the same change (`documentation.8`), and update `last_updated`.

## Tenant

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| The tenant model's name (for example Team, Organization, Account) and its key column | <value> | <source> | `tenancy` |

## Roles

| Role | Scope: per tenant, or central | What it is for | Source |
| --- | --- | --- | --- |
| <role> | <value> | <summary; permissions are in the policies and each work item's permissions matrix> | <source> |

Rules: `authorization`. Whether roles are assigned per tenant is recorded in the Scope column.

## Terms

When two modules use the same word for different things, give each meaning its own row and name its module. Code translates between them at the module boundary (`domain-boundaries.12`).

| Term | Meaning | Module | Name in code | Don't confuse with | Source |
| --- | --- | --- | --- | --- | --- |
| <term> | <meaning> | <module, or "all"> | <class or table name> | <term> | <source> |
