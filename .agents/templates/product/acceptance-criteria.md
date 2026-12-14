---
name: acceptance-criteria
description: How to write acceptance criteria (AC-n) - Given/When/Then, observable results, and the categories every story must cover, including permissions and tenant isolation.
filled_by: [business-analyst]
output: lines under each user story in requirements.md
---

# Acceptance criteria

An acceptance criterion states one behaviour that can be checked. Every AC gets at least one automated test (`testing.1`), and qa-engineer checks every AC in the running app. Write them so that both can do this without asking what you meant.

**When to use.** For every [user story](user-story.md).

**Save as.** Lines under "Acceptance criteria" in each story in `requirements.md`.

**How to fill it in.**

- Use the format below, and replace every `<placeholder>`.
- Don't guess. If you don't know the expected result, raise a question for the orchestrator to record as a `Q-n` in `status.md`; don't write a vague AC.
- Number ACs across the whole work item. Never reuse a number. If an AC is dropped, keep its ID and write "Removed:" and the reason.

## Template

````markdown
- AC-<n>: Given <role, tenant and data state>, when <one action>, then <observable result>.
````

Add these sub-bullets when they help tracing:

````markdown
  - Type: Happy path | Validation | Permission | Tenant isolation | Error | Edge case | Non-functional
  - Rules: <BR-n>
````

## Writing a good AC

- **Observable.** The result is something a test or a person can see: text on screen, a status code, a stored record, an email sent, an event dispatched.
- **One behaviour.** If the "then" needs "and" for unrelated results, split the AC.
- **No implementation.** Say what happens, not which class or table does it.
- **Concrete.** Use real values ("3 invoices", "more than 255 characters"), not "valid data".

| Weak | Better |
| --- | --- |
| Then the export works. | Then a CSV downloads with one row per invoice and the columns in BR-2. |
| Then an error is shown. | Then the form shows "Name is required" under the Name field, and nothing is saved. |
| Then only allowed users can see it. | Given a member without `invoices.export`, when they open /invoices/export, then they get a 403. |

## Categories to cover

For each story, cover every category that applies. If a category doesn't apply, say why in the story's notes.

| Category | Typical AC |
| --- | --- |
| Happy path | The main flow, with its result |
| Validation | Each rule at its boundary: empty, too long, wrong format, duplicate |
| Permission | Allowed role, denied role and guest, for each matrix row (`authorization.13`) |
| Tenant isolation | A user in tenant A cannot see, change or refer to tenant B's records; they get a 404 (`tenancy.9`) |
| Empty and limits | No data yet; the maximum number of items; pagination |
| Errors | A provider down or slow, a conflict (409), a rate limit (429) |
| Side effects | The notification, email, event or broadcast that must or must not happen |
| Duplicates | A repeated submit or a retried request has no second effect |
| Audit | The audit log entry, where `security.md` requires one |

## Checks before handoff

- Every AC has an observable result and a concrete context.
- Every story covers the categories that apply.
- Every permissions-matrix row has an allowed and a denied AC.
- Every tenant-owned resource has a tenant isolation AC.

## Related

- Templates: [user-story.md](user-story.md), [feature-specification.md](feature-specification.md), `.agents/templates/qa/test-case.md`
- Rules: `testing.1`, `testing.3`, `authorization.13`, `tenancy.9`, `tenancy.20`
