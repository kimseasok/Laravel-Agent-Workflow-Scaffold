---
name: event-contract
description: The contract for a domain event consumed by another module - what fact it records, when it is dispatched, its payload, its delivery guarantees, its consumers and how it may change.
filled_by: [software-architect, backend-engineer]
output: event-contract-<EventName>.md
---

# Event contract

An event consumed by another module is a contract between modules (`events.11`). This template records it, so that publishers and consumers can change independently without breaking each other.

**When to use.** Every event that another module listens to, whether new or changed. An event used only inside its own module doesn't need one.

**Save as.** `event-contract-<EventName>.md` in the work item folder, linked from the Events section of `architecture.md`. List the event in the publishing module's README (`domain-boundaries.4`).

**How to fill it in.**

- Copy the block below into the file named in **Save as**, and replace every `<placeholder>`.
- Keep every heading. If a section does not apply, write "None" and say why.
- Don't guess. Name the actual action that dispatches the event and the actual listeners, with their files.
- Use the IDs and severity scale in `.agents/roles/orchestrator.md`, and cite rules by ID, for example `events.3`.

## Template

````markdown
# Event contract: <EventName>

- Work item: <YYYYMMDD-slug>
- Class: <fully qualified class name>
- Owning module: <module that owns the fact (`events.1`)>
- Status: Draft | Agreed | Published | Deprecated (replaced by <EventName>)

## Meaning
<The fact this event records, in the past tense: "An invoice was paid in full.">

## Dispatch
- Dispatched by: <action class (`events.2`)>
- When: <the moment the fact becomes true>
- After commit: <ShouldDispatchAfterCommit on the event, ShouldHandleEventsAfterCommit on listeners, or dispatched after the transaction closes (`events.5`)>

## Payload
All properties are readonly, and hold scalars, enums or DTOs (`events.4`).

| Property | Type | Nullable | Meaning | Personal data? |
| --- | --- | --- | --- | --- |
| tenantId | <type> | No | Tenant the fact belongs to (`events.3`) | No |
| <property> | <type> | Yes / No | <meaning; say if it is a snapshot of state at dispatch time> | Yes / No |

No secrets, and no more personal data than consumers need.

## Delivery
- Consumers may receive the event more than once, so every queued listener is idempotent (`events.9`).
- Listeners must not depend on the order in which other listeners run (`events.10`).
- A listener's failure does not roll back the publishing action (`events.6`).

## Consumers
| Module | Listener | Queued? | What it does | Idempotent how | Restores tenant context? |
| --- | --- | --- | --- | --- | --- |
| <module> | <class> | Yes / No | <effect> | <unique key, state check> | Yes / N/A |

## Other transports
- Broadcast to browsers: <no, or channel name; follows `realtime.md`>
- Sent to customers' webhook endpoints: <no, or webhook event name; follows `integrations.md`>

## Compatibility
- Allowed without a new event: adding an optional property.
- Breaking: removing or renaming a property, or changing its type or meaning. Publish a new event, or update every consumer in the same change (`events.12`).
- Changes so far: <date, change, consumers updated>

## Example
```php
<example of constructing the event>
```

## Open questions
- Q-<n>: <question>
````

## Checks before handoff

- The name is in the past tense, and the event lives in the module that owns the fact.
- The payload carries the tenant ID and is immutable.
- Dispatch happens after the commit.
- Every consumer is listed, and every queued listener says how it is idempotent.
- The event is listed in the publishing module's README.

## Related

- Template: [technical-design.md](technical-design.md)
- Rules: `events.md`, `domain-boundaries.md`, `queues.md`, `tenancy.12`, `realtime.md`, `integrations.md`
