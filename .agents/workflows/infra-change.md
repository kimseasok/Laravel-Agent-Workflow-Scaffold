---
name: infra-change
description: Changes CI, environments, servers, production configuration or secrets - a plan with environments, rollback, secrets and downtime that the user approves when it touches a shared environment (G2), the change on a branch, code and security review (G4), then each apply to staging and production with its own approval, verified, and the results recorded in context.
track: Infra / CI
roles: [orchestrator, devops-engineer, software-architect, code-reviewer, security-reviewer, technical-writer]
---

# Infrastructure change

Changes the ground the app runs on with the same care as the app: a written plan with a way back, a review, staging before production, and the user's approval for every apply to a shared environment. It is the Infra / CI track in `.agents/roles/orchestrator.md`, step by step.

**Use for.**

- CI pipelines and their checks.
- Environments, servers, workers, the scheduler, storage, networking and DNS.
- The deploy pipeline and its rollback.
- Production configuration outside a release, such as an env var value, a queue's worker count or a cache driver.
- Rotating secrets and credentials.
- Backups, monitoring and alerting setup.

**Not for.**

- Application code that needs a new env var or a config file change: that is part of its own work item, and ships through [release-management](release-management.md). If the code also needs an environment change, this workflow prepares the environment, and the release ships the code.
- A dependency upgrade: [refactoring](refactoring.md).
- Restoring service during an outage: [incident-management](incident-management.md). A configuration change or secret rotation it decides on is approved there, one action at a time; this workflow is for the lasting change that follows.
- Setting up a repository for these agents: [project-initialization](project-initialization.md).

## Route

```text
intake → plan: changes, environments, rollback, secrets, downtime ............. G2 (the user approves a plan that touches a shared environment)
→ change on a branch → code-reviewer ∥ security-reviewer ....................... G4
→ merge → apply to staging, verify → apply to production, verify ............... each apply with its own approval
→ record the results in context → close
```

## Throughout

- The orchestrator runs this workflow. It records every handoff, question, decision and gate in `status.md`, and checks each output against the role's "Done when" list. Checking a gate against the files is not reviewing the work.
- The gates are the Infra / CI track's: G2 and G4, plus an approval for each apply to a shared environment. G6 applies only if application code ships, through the release that carries it. The others are recorded as "N/A on this track" ([orchestrator.md › Gates on each track](../roles/orchestrator.md#gates-on-each-track)).
- Each role follows its role file, the core rule files listed for it in the [rules README](../rules/README.md#which-rules-each-role-follows) on every task, and its area rule files when the change touches their area, especially `deployment.md` and `security.md`.
- Missing or conflicting information becomes a `Q-n`. Nobody fills the gap with a guess about the platform, its limits or what a setting does.
- Every apply to a shared environment, and every change to production configuration, needs the user's approval for that action, recorded in `status.md` (`deployment.1`). A standing approval can cover pushing the branch and updating its pull request, never an apply to production.
- **Secrets.** Secret values never appear in the work item, the repository, CI logs or the pull request: refer to a secret by its name and where it is stored (`security.3`). Rotating a secret is asked for on its own, one secret at a time, every time; no standing approval or Go covers it.
- Keep working records in the selected store. Only `git` mode commits them on the work item's branch ([runtime README](../runtime/README.md#where-work-items-live)). Durable updates after the merge, such as safe references to apply results, go in a close pull request, `chore/<work-item-id>-close`, which changes no code or configuration.
- Reviews come from agents that didn't write the change: a separate agent, or a new session that wrote none of it.

## Steps

### 1. Intake (orchestrator)

- Restate the request, and what will be different afterwards.
- Check it belongs here, not in a release, an incident or a refactor.
- Create the branch, `ci/<work-item-id>` for pipelines or `chore/<work-item-id>` for environments and servers (orchestrator.md, Branches), the work item folder and `status.md`, with track Infra / CI (`git.1`).

### 2. Plan (devops-engineer; software-architect if the hosting, environments or platform change)

Write `infra-plan.md` in the work item folder, with these sections:

- **Change:** what changes, in which files or consoles, and why.
- **Deployment view:** show topology changes, boundary crossings and rollback in `infra-plan.md`, or explain why topology is unaffected.

- **Environments:** each environment it touches, in the order it is applied. Staging comes first wherever a staging environment exists (`deployment.2`).
- **Secrets:** each secret added, changed, rotated or removed, by name and secret store, never by value. For a rotation: where the new value is set, what reloads or redeploys to pick it up, how to check it works, and when the old value is revoked. Rotating `APP_KEY` needs its own plan (`security.5`). CI and deploy credentials get the least privilege they need (`security.27`).
- **Downtime and risk:** expected downtime, if any, and what users notice; maintenance mode only where zero downtime isn't possible (`deployment.9`); what else depends on the thing changing, such as queue workers, the scheduler or shared storage (`deployment.10`, `deployment.11`, `deployment.12`).
- **Rollback:** how to undo each apply, and how long it takes, rehearsed on staging or with a written fix-forward plan (`deployment.13`). A secret rotation's rollback is keeping the old value valid until the new one is confirmed.
- **Checks:** how to verify each apply worked, for example a pipeline run, a health check, a job processed, or an alert firing in a test.
- **Context changes:** the rows in `.agents/context/` that change, such as `technology-stack.md`'s environments, hosting and secret store.

A change to hosting, environments or the platform that sets or changes a project decision needs an ADR, which the user decides.

Run [diagram-review](../checklists/diagram-review.md) before G2. The orchestrator records the result with the plan.

**Gate G2. The orchestrator checks:** `infra-plan.md` has every section, rollback included; any ADR is decided. If the plan touches a shared environment, the user approves the plan. Approving the plan isn't approving any apply.

### 3. Change (devops-engineer)

- Make the change on the branch: pipeline files, infrastructure as code, deploy scripts, config files, `.env.example` (`deployment.4`), and the docs that describe them (`documentation.1`), the runbooks and operating docs included (`observability.13`). They are reviewed with the change. Commit with the work item ID (`git.4`).
- A change made in a console rather than in files is written as exact steps in `infra-plan.md`, so it can be reviewed and repeated.
- Run what can be run without touching a shared environment, such as the pipeline on the branch, or a validation command, and report the results, which the orchestrator records in `status.md`.

### 4. Review (code-reviewer ∥ security-reviewer)

- Push the branch and open a pull request (`git.8`), with the user's approval or under a standing approval. Wait for CI on the pushed commit.
- code-reviewer reviews the commit and `infra-plan.md` with [code-review](code-review.md) and `.agents/checklists/deployment-readiness.md`.
- security-reviewer reviews secrets handling, credentials, access and exposure, with `.agents/checklists/security-review.md`.

**Gate G4. The orchestrator checks,** as `orchestrator.md` defines it: `code-review.md` is Approve and `security-review.md` is Pass, on the head commit (record-only commits after it don't count, as `orchestrator.md`'s G4 says); no open Critical or High finding; every Medium verified or accepted by the user; CI green on that commit.

### 5. Merge (orchestrator)

Record G4 in `status.md` in the selected store. Commit it only in `git` mode. Then merge, with the user's approval or under a standing approval that names the merge (`git.9`, `git.10`).

### 6. Apply to staging, and verify (devops-engineer)

- Ask for approval to apply to staging, naming the change, what it affects and how to undo it.
- Apply it as `infra-plan.md` says. Run its checks, and report the results, which the orchestrator records in `status.md`.
- For a secret rotation, ask for each rotation on its own, and confirm the new value works before the old one is revoked.
- If a check fails, roll back as the plan says, record it, and bring it to the user before trying again.

Where there is no staging environment, record that in `status.md`, and the user decides whether production is applied without it.

### 7. Apply to production, and verify (devops-engineer)

- Ask for approval to apply to production, with the staging results in front of the user. One approval covers one apply.
- Apply it as `infra-plan.md` says. Run its checks, and watch errors and alerts for the period the plan names.
- If a check fails, roll back as the plan says, and bring it to the user. A production problem the change caused follows [incident-management](incident-management.md).
- If application code ships with the change, it goes through [release-management](release-management.md), and G6 applies there.

### 8. Record and close (devops-engineer, technical-writer)

- Update the rows in `.agents/context/` that the reviewed plan named, as it named them, with the work item as their source ([fill-context](../skills/fill-context/SKILL.md)). These record a reviewed decision, so the close pull request needs no new review (`git.9`). Any other context change, or a runbook step the apply showed was wrong, is its own Docs change, through [small-change](small-change.md).
- Commit safe references to the apply results and context updates in the close pull request `chore/<work-item-id>-close`, with the user's approval, and close the work item.

## Loops and stops

| Situation | What happens |
| --- | --- |
| The change needs application code | That code is its own work item, or this one carries it through a release. Bring it to the user |
| A staging check fails | Roll back, record it, and bring it to the user before trying again |
| A production check fails | Roll back as the plan says, and bring it to the user. If users are affected, [incident-management](incident-management.md) |
| A secret value appears in the work item, a log or the pull request | Stop. Remove it, tell the user, and treat the secret as exposed: it needs rotating (`security.3`) |
| The platform behaves differently from the plan | Stop, record what happened, and update `infra-plan.md`. Bring it to the user if the risk grew |

## Done when

- `infra-plan.md` is complete, with its rollback, and the user approved it if it touched a shared environment.
- `code-review.md` is Approve, `security-review.md` is Pass, and the pull request is merged.
- Each apply had its own approval, and its checks passed, on staging first where staging exists.
- No secret value appears anywhere in the work item, the repository or the logs.
- The context rows and docs the change affects are updated, and the close pull request is merged.

## Related

- Workflows: [release-management](release-management.md), [incident-management](incident-management.md), [code-review](code-review.md)
- Checklists: `.agents/checklists/deployment-readiness.md`, `.agents/checklists/security-review.md`
- Rules: `deployment.1`, `deployment.2`, `deployment.4`, `deployment.9`, `deployment.13`, `security.3`, `security.5`, `security.27`
- Prompt: `.agents/prompts/change-infrastructure.md`
