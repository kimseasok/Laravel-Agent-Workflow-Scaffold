---
name: events
description: How domain events and listeners are named, shaped, dispatched and handled, including cross-module contracts, after-commit dispatch and idempotent listeners.
applies_to: [software-architect, backend-engineer, integration-engineer, ai-engineer, test-engineer, code-reviewer]
---

# Events

How domain events and their listeners are named, shaped, dispatched and handled.

**How to read these rules.**

- MUST and MUST NOT are mandatory; breaking one is a finding.
- SHOULD is the default; deviate only with a reason recorded in the work item's `status.md` or in an ADR.
- A rule with neither MUST nor SHOULD is a MUST.
- Cite a rule by its ID, for example `events.4`.
- These rules override the defaults in `.agents/roles/`.

**Severity of violations.** Medium by default. High when an event is dispatched before its transaction commits, when a listener is not idempotent but can be retried, or when a published event contract breaks.

## Project decisions

| Decision | Record in |
| --- | --- |
| Event transport: Laravel's in-process events with queued listeners (the default), or an external broker | `.agents/context/architecture-context.md` (ADR) |
| Listener registration: automatic discovery or explicit | `.agents/context/architecture-context.md` |
| Whether a transactional outbox is used for events that must not be lost | `.agents/context/architecture-context.md` (ADR) |

## Rules

### Naming and ownership

- **events.1** A domain event records a fact that has already happened. Name it in the past tense (`InvoicePaid`, `MemberInvited`), and define it in the module that owns the fact.
- **events.2** An event MUST be dispatched from the action that caused it, not from controllers, observers or `$dispatchesEvents` (`architecture.7`).

### Payload

- **events.3** The payload MUST include the tenant ID (`tenancy.12`) and the identifiers listeners need. Any state a listener needs exactly as it was when the event happened is included as data, because a queued listener that re-fetches a model sees its current state, not its state at that time.
- **events.4** Payload data MUST be immutable: readonly properties holding scalars, enums or DTOs. Do not include secrets or more personal data than listeners need.

### Dispatching

- **events.5** An event raised inside a transaction MUST be dispatched only after the commit. Use `ShouldDispatchAfterCommit` on the event, or `ShouldHandleEventsAfterCommit` on listeners, where the installed version supports them. Otherwise dispatch after the transaction closes. *(High.)*
- **events.6** A listener's failure MUST NOT roll back or fail the action that published the event, unless the listener is synchronous by design and an ADR records why.

### Listeners

- **events.7** Each listener does one thing.
- **events.8** Listeners that call external services, send messages or do heavy work MUST implement `ShouldQueue`, follow `queues.md`, and restore the tenant context.
- **events.9** Queued listeners MUST be idempotent, because a retry or a duplicate dispatch must not repeat their side effects. *(High.)*
- **events.10** Listeners MUST NOT depend on the order in which other listeners of the same event run.

### Contracts between modules

- **events.11** An event consumed by another module is a contract. Document it with `.agents/templates/architecture/event-contract.md`, and list it in the publishing module's README (`domain-boundaries.4`).
- **events.12** Changing a published event's payload in a way that breaks consumers is a breaking change. Publish a new event, or update every consumer in the same change. *(High.)*

### Related transports

- **events.13** Events broadcast to browsers follow `realtime.md`. Events sent to customers' webhook endpoints follow `integrations.md`.

## How to check

- Search new actions for `event(`, `dispatch(` and `::dispatch(` inside `DB::transaction` closures, and confirm they dispatch after commit.
- Tests:
  - use `Event::fake([...])` to assert that the right event is dispatched with the right payload;
  - test listeners directly, including a second run with the same event;
  - use `Event::assertListening()` to confirm that listeners are wired up.

## Related

- Rules: `architecture.md`, `domain-boundaries.md`, `queues.md`, `realtime.md`, `integrations.md`
- Template: `.agents/templates/architecture/event-contract.md`
