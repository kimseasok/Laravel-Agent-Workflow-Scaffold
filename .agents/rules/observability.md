---
name: observability
description: How the running application is made visible - structured logs with request, tenant and job context, error reporting, health checks, metrics, scheduled-task monitoring, actionable alerts and gated dashboards.
applies_to: [software-architect, backend-engineer, integration-engineer, ai-engineer, code-reviewer, devops-engineer, technical-writer, release-manager]
---

# Observability

How the running application is made visible, so that problems are noticed by us before users report them, and can be diagnosed quickly.

**How to read these rules.**

- MUST and MUST NOT are mandatory; breaking one is a finding.
- SHOULD is the default; deviate only with a reason recorded in the work item's `status.md` or in an ADR.
- A rule with neither MUST nor SHOULD is a MUST.
- Cite a rule by its ID, for example `observability.4`.
- These rules override the defaults in `.agents/roles/`.

**Severity of violations.** Medium by default. High for secrets or Restricted data in logs (`security.19`), for swallowed exceptions, and for unmonitored queues or scheduled tasks in production.

## Project decisions

| Decision | Record in |
| --- | --- |
| Where logs go, and in what format, per environment | `.agents/context/technology-stack.md` |
| Error-tracking service, if any | `.agents/context/technology-stack.md` |
| Metrics, APM and uptime tooling (for example Pulse, or an external service) | `.agents/context/technology-stack.md` |
| Where alerts are sent, and who is on call | `.agents/context/known-constraints.md` |
| Log retention per environment | `.agents/context/known-constraints.md` |

## Rules

### Logs

- **observability.1** Production logs SHOULD be structured (for example JSON), and sent to the recorded destination.
- **observability.2** Every log entry from a request, job or command MUST carry context: request ID, tenant ID, user ID, and job or command name. Set it once with `Log::withContext()`, or the `Context` facade where the installed version provides it (the `Context` facade also carries the values into queued jobs).
- **observability.3** A request ID MUST be assigned to, or accepted from, each incoming request (for example `X-Request-Id`). It is returned in the response, included in error reports, and passed on to outbound calls where the provider accepts one.
- **observability.4** Use log levels consistently:

  | Level | Meaning |
  | --- | --- |
  | `error` | Someone must act |
  | `warning` | Unexpected, but handled |
  | `info` | A business event, such as a signup, subscription change or export |
  | `debug` | Off in production |

- **observability.5** Logs MUST NOT contain secrets, tokens, passwords or Restricted data (`security.19`). *(High.)*

### Errors

- **observability.6** Every unhandled exception is reported exactly once, through the exception handler, to the recorded error tracker. Handled exceptions that still need attention are passed to `report()`. Do not log an exception and then rethrow it.
- **observability.7** Error reports carry the environment, the release version and the context from `observability.2`.

### Health and metrics

- **observability.8** The app exposes a health endpoint (`/up` in Laravel 11 and later, otherwise added). A readiness check, if the platform uses one, also verifies the database, cache and queue connection.
- **observability.9** Collect these metrics, at least:
  - request rate, latency and error rate
  - queue depth, wait time and failed jobs
  - a heartbeat for each scheduled task
  - error rate and latency per external provider
  - AI token usage and cost (`ai-safety.19`)
  - billing webhook failures
- **observability.10** Metrics and errors MUST be filterable by tenant, so that a problem affecting one tenant can be seen.

### Scheduled tasks and queues

- **observability.11** Every scheduled task reports success and failure, using `pingOnSuccess()` and `pingOnFailure()` or the recorded monitoring. A task that silently stops running must raise an alert (`queues.16`).
- **observability.12** Alert when failed jobs or queue wait time cross the recorded thresholds (`queues.18`).

### Alerts

- **observability.13** Every alert MUST have an owner, a severity and a runbook link (`documentation.md`). An alert that needs no action is removed or downgraded.

### Dashboards and audit

- **observability.14** Dashboards that expose application internals (Horizon, Pulse, Telescope) MUST be gated by authorization in production (`security.6`). Telescope, if installed, is disabled or strictly filtered in production.
- **observability.15** The audit log (`security.18`) is separate from application logs, and is not subject to the same rotation.

## How to check

- New jobs, commands and listeners log with context and do not swallow exceptions.
- New scheduled tasks have monitoring, and new failure modes have an alert and a runbook.
- Search the diff's log calls for secrets, tokens and personal data.

## Related

- Rules: `security.md`, `queues.md`, `integrations.md`, `ai-safety.md`, `documentation.md`, `deployment.md`
