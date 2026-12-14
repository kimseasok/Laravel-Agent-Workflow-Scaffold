---
name: observability-review
description: Checks that a change can be seen and supported in production - structured logs with context and request IDs, log levels, no secrets in logs, errors reported once with release and context, health and metrics filterable by tenant, scheduled task and queue monitoring, alerts with owners and runbooks, gated dashboards and a separate audit log.
used_by: [devops-engineer, backend-engineer, code-reviewer]
used_in: Code review of changes to logging, error handling, jobs, scheduled tasks, queues or external calls; devops-engineer's check of new runtime pieces before release; incident follow-up
---

# Observability review

Checks that when this change goes wrong in production, someone finds out, can see which tenants are affected, and knows what to do. Secrets or Restricted data in logs are High.

**When to use.**

- code-reviewer, for changes that add or change logging, error handling, jobs, scheduled tasks, queues or external calls.
- backend-engineer and devops-engineer, before handing over a change that adds a queue, a scheduled task, an alert or an external provider.
- After an incident, to check the follow-up actions on alerts and runbooks.

**How to use.**

- Mark every item Yes, No or N/A. An N/A needs a reason; for example, the change adds no scheduled task.
- Yes means you saw the evidence yourself: the code, the config, the monitoring set-up or a test. The author's report is not evidence.
- Every No is a finding (`CR-n`), with the severity of the rule it breaks.
- Record the result in the review: `observability-review: <a> yes, <b> N/A (items and reasons), <c> no (finding IDs)`.

## Checklist

### Logs

- [ ] **1.** Production logs are structured, and go to the recorded destination (`observability.1`).
- [ ] **2.** Every log entry from a request, job or command carries the request ID, tenant ID, user ID, and job or command name, set once (`observability.2`).
- [ ] **3.** Each incoming request gets a request ID, or accepts one. It is returned in the response, included in error reports, and passed on to providers that accept one (`observability.3`).
- [ ] **4.** Log levels follow the meanings the rule sets: `error` when someone must act, `warning` when handled, `info` for business events, `debug` off in production (`observability.4`).
- [ ] **5.** Logs contain no secrets, tokens, passwords or Restricted data (`observability.5`).

### Errors

- [ ] **6.** Every unhandled exception is reported exactly once, through the exception handler. Handled exceptions that need attention go to `report()`. Nothing is logged and then rethrown (`observability.6`).
- [ ] **7.** Error reports carry the environment, the release version and the log context (`observability.7`).

### Health and metrics

- [ ] **8.** The health endpoint works, and a readiness check, if the platform uses one, verifies the database, cache and queue connection (`observability.8`).
- [ ] **9.** The metrics this change affects are collected: request rate, latency and errors; queue depth, wait time and failed jobs; scheduled task heartbeats; provider error rate and latency; AI token usage and cost; billing webhook failures (`observability.9`).
- [ ] **10.** Metrics and errors can be filtered by tenant (`observability.10`).

### Scheduled tasks and queues

- [ ] **11.** Every new scheduled task reports success and failure, so that a task that stops running raises an alert (`observability.11`).
- [ ] **12.** Failed jobs and queue wait time are alerted on at the recorded thresholds (`observability.12`). Failed jobs are retried only after the cause is fixed, and pruned on a schedule (`queues.18`).

### Alerts, dashboards and audit

- [ ] **13.** Every new alert has an owner, a severity and a runbook link (`observability.13`, `documentation.6`).
- [ ] **14.** Horizon, Pulse and Telescope dashboards are gated by authorization in production, and Telescope is disabled or strictly filtered there (`observability.14`).
- [ ] **15.** The audit log is separate from application logs, and isn't rotated with them (`observability.15`).

## Related

- Rules: `observability.md`, `queues.md`, `documentation.6`
- Context: `.agents/context/technology-stack.md` (where logs go, the error tracker, metrics and uptime tools), `.agents/context/known-constraints.md` (where alerts go, who is on call, log retention)
- Checklists: [deployment-readiness.md](deployment-readiness.md), [integration-review.md](integration-review.md), [code-review.md](code-review.md)
