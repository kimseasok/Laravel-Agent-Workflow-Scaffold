---
name: business-rule
description: One business rule (BR-n) stated precisely, with its source, examples, boundary values and exceptions, and later where it is enforced and tested.
filled_by: [business-analyst]
output: a block in requirements.md
---

# Business rule

A business rule is a constraint or calculation the business requires, whatever the screen or API. Each one gets unit tests with boundary values (`testing.3`), so it must be precise.

**When to use.** For any rule in a [feature specification](feature-specification.md) that has numbers, money, time, exceptions or more than one example. A simple rule may stay as one row in the specification's Business rules table.

**Save as.** A block under "Business rules" in `requirements.md`.

**How to fill it in.**

- Copy the block below and replace every `<placeholder>`.
- Don't guess. A limit, rate or exception you can't confirm from a source becomes a `Q-n` in `status.md`.
- State units, rounding and currency for money: integer minor units plus an ISO 4217 code (`database.10`).
- State the timezone for time. Stored times are UTC, and are converted only for display (`database.11`).
- Give boundary values on and either side of every limit.
- business-analyst fills in everything except "Enforced in" (engineers) and "Tested by" (test-engineer).

## Template

````markdown
#### BR-<n>: <short name>
- Rule: <one precise sentence, with numbers and units>
- Applies to: <entities, actions, roles>
- Source: <brief.md, a regulation, the user's answer to Q-n, or existing behaviour in <file>>
- Examples:
  | Situation | Result |
  | --- | --- |
  | <input> | <result> |
- Boundaries:
  | Value | Result |
  | --- | --- |
  | <just below the limit> | <result> |
  | <at the limit> | <result> |
  | <just above the limit> | <result> |
- Exceptions: <cases where the rule does not apply, or none>
- On violation: <what the user sees, what is stored, which status code>
- ACs: <AC-n>
- Enforced in: <action, Form Request, policy, database constraint>
- Tested by: <test names>
````

## Example

````markdown
#### BR-4: Late fee
- Rule: An invoice unpaid 30 days after its due date gets a late fee of 2% of the outstanding amount, rounded half up to the nearest minor unit, in the invoice currency.
- Applies to: Invoices in the Sent state
- Source: brief.md, Scope item "Late fees"; the user's answer to Q-3
- Examples:
  | Situation | Result |
  | --- | --- |
  | 10000 EUR minor units outstanding, 31 days overdue | Fee of 200 |
- Boundaries:
  | Value | Result |
  | --- | --- |
  | 29 days overdue | No fee |
  | 30 days overdue | Fee applied |
  | 31 days overdue, fee already applied | No second fee |
- Exceptions: Tenants on a plan without the late-fees entitlement
- On violation: Not applicable; the fee is applied by a scheduled job
- ACs: AC-12, AC-13
````

## Checks before handoff

- The rule is one precise sentence that two people would read the same way.
- Every limit has boundary values.
- Money, time and rounding are explicit.
- The source is named.

## Related

- Templates: [feature-specification.md](feature-specification.md), [acceptance-criteria.md](acceptance-criteria.md)
- Rules: `testing.3`, `database.10`, `database.11`, `billing.md`
