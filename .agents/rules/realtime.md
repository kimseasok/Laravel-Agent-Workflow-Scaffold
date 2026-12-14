---
name: realtime
description: How live updates reach browsers - broadcasting driver, channel types, tenant-scoped channel names and authorization, minimal payloads, and clients that tolerate missed messages.
applies_to: [software-architect, backend-engineer, frontend-engineer, test-engineer, code-reviewer, security-reviewer, devops-engineer]
---

# Realtime

How live updates reach browsers, and how they are kept private, small and safe to miss.

**How to read these rules.**

- MUST and MUST NOT are mandatory; breaking one is a finding.
- SHOULD is the default; deviate only with a reason recorded in the work item's `status.md` or in an ADR.
- A rule with neither MUST nor SHOULD is a MUST.
- Cite a rule by its ID, for example `realtime.4`.
- These rules override the defaults in `.agents/roles/`.

**Severity of violations.** Medium by default. Critical when tenant data is broadcast on a public channel, or on a channel another tenant can join. High when a channel has no authorization.

## Project decisions

| Decision | Record in |
| --- | --- |
| Broadcasting driver: Reverb, Pusher, Ably or other | `.agents/context/technology-stack.md` |
| Client library (for example Laravel Echo) | `.agents/context/technology-stack.md` |
| Which features are live, and which use polling instead | `.agents/context/product-context.md` |
| How the WebSocket server is hosted and scaled | `deployment.md` decisions |

## Rules

### Mechanism

- **realtime.1** Live updates MUST use Laravel broadcasting (`ShouldBroadcast` events), with the recorded driver and client, unless an ADR says otherwise.
- **realtime.2** Broadcast events MUST be queued (`ShouldBroadcast`, not `ShouldBroadcastNow`) unless an ADR records why a synchronous broadcast is needed. They are dispatched after commit (`events.5`).

### Channels

- **realtime.3** Anything specific to a user or a tenant MUST be broadcast on a private or presence channel. Public channels carry only data that is public on the website. *(Critical when tenant data is involved.)*
- **realtime.4** Channel names MUST include the tenant ID, for example `tenant.{tenantId}.invoices.{invoiceId}` (`tenancy.13`).
- **realtime.5** Every channel callback in `routes/channels.php`, or a module's channel file, MUST check tenant membership and reuse the model's policy. A callback that returns `true` without checks is a finding. *(High.)*

### Payloads

- **realtime.6** Every broadcast event MUST define `broadcastWith()`, returning only what the UI needs: identifiers, a status, a short summary. Never broadcast whole models, hidden attributes or secrets.
- **realtime.7** Every broadcast event MUST define a stable `broadcastAs()` name. Names and payloads are a contract with the frontend; change them only together with the frontend.

### Clients

- **realtime.8** Realtime is an enhancement. The server's stored state is the truth. Clients MUST reload state on reconnect, and pages MUST still be correct when no message arrives.
- **realtime.9** Client events (whispers) MAY be used only for short-lived UI signals, such as typing indicators. Nothing that changes stored data or permissions may depend on them.
- **realtime.10** High-frequency updates SHOULD be throttled or combined on the server, so that a burst of changes does not flood clients.

### Secrets and operations

- **realtime.11** The broadcaster's app secret stays on the server. Only the public key and host may appear in `VITE_` variables.
- **realtime.12** The WebSocket server is restarted on deploy (for example `reverb:restart`), and is scaled as recorded (`deployment.md`).

## How to check

- Every new broadcast event has `broadcastOn()` with a private or presence channel that includes the tenant, plus `broadcastWith()` and `broadcastAs()`.
- Tests:
  - assert that events are broadcast, with the expected payload;
  - test each channel callback with an allowed user, a user without permission, and a user from another tenant.

## Related

- Rules: `events.md`, `tenancy.md`, `authorization.md`, `frontend.md`, `deployment.md`
