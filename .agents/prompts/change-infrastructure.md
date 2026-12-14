---
name: change-infrastructure
description: Starts infra-change - plans a change to CI, environments, servers, production configuration or secrets with its rollback, gets your approval for the plan, reviews the change, applies it to staging and then production with your approval for each apply, and records the results in context.
workflow: infra-change
steps: 1-8, the whole workflow
acts_as: orchestrator
next: none; if application code must ship with the change, prepare-release. If an apply breaks production, handle-incident
---

# Change infrastructure

Changes CI, environments, servers, production configuration or secrets with a written plan, a way back, a review, and your approval for every apply. Nothing reaches a shared environment without your yes for that apply.

**Use when.**

- A CI pipeline or check changes.
- An environment, server, worker, scheduler, storage, network or DNS setting changes.
- The deploy pipeline or its rollback changes.
- Production configuration changes outside a release.
- A secret or credential needs rotating.
- Backups, monitoring or alerting are set up or changed.

**Not for.**

- Application code that needs a new env var: that is part of its own work item, through [plan-feature](plan-feature.md), [fix-bug](fix-bug.md) or [make-small-change](make-small-change.md).
- Restoring service during an outage: [handle-incident](handle-incident.md).
- Upgrading dependencies: [refactor-code](refactor-code.md).

**Before you run it.** `.agents/context/` must be filled in: no file there may still say `status: template`. If one does, run [initialize-project](initialize-project.md) first. Have access to the platform's consoles ready if the change is made there: the agent writes the steps, and asks before each apply.

## Prompt

Copy the block into a new agent session opened at the repository root, and replace each placeholder.

```text
You are the orchestrator in this repository. Read and follow:
- .agents/roles/orchestrator.md
- .agents/workflows/infra-change.md
- .agents/rules/README.md, and for each role you take on yourself, its core rule files always, and its area rule files only when the work touches their area, as the rules README lists them under "Which rules each role follows", especially deployment.md and security.md. A role you start as a separate agent reads its own.
- the context files .agents/context/README.md lists for each role you take on yourself

If any file in .agents/context/ still has status: template in its frontmatter, it hasn't been filled in. Stop and tell me to run .agents/prompts/initialize-project.md first.

Run infra-change from step 1 for this change:
- The change: <what should change: pipeline, environment, server, configuration or secret>
- Why: <the reason: a problem, a requirement, an alert, a rotation schedule>
- Environments: <which ones, for example staging and production>
- Constraints: <maintenance windows, downtime allowed, deadlines, or "none">

At step 2, show me infra-plan.md, and wait for my approval of the plan if it touches a shared environment. Approving the plan isn't approving any apply.

Run each step with the role the workflow names. Start each role as a separate agent, giving it its file from .agents/roles/, the work item folder and the inputs and output the step names. If you can't start separate agents, take on one role at a time by reading its file, and record the current role in status.md.

Reviews must come from agents that didn't write the change (.agents/workflows/independent-verification.md). If you can't start separate agents for them, stop before step 4. Tell me to run .agents/prompts/review-changes.md in a new session, and then .agents/prompts/resume-task.md to continue.

Ground rules:
- Check before you state anything. Read the pipeline files, the infrastructure code, the config files and .agents/context/. Don't assume the platform, its limits or what a setting does: where the docs don't say, raise a Q-n.
- Never write a secret value into the work item, the repository, a pull request, a commit message or a log. Refer to a secret by its name and secret store. If one appears anywhere, stop and tell me: treat it as exposed.
- Every apply to a shared environment needs my approval for that apply, with the plan's rollback and checks in front of me. Staging first, wherever a staging environment exists.
- Rotating a secret is asked for on its own, one secret at a time. No standing approval covers it.
- If an apply's checks fail, roll back as the plan says, and tell me before trying again.
- Missing or conflicting information becomes a Q-n in status.md. Never fill a gap with a guess.
- Ask me before any irreversible or outward-facing action: pushing, opening a pull request, merging, applying to a shared environment, changing production configuration, rotating secrets, deleting data or resources, rewriting git history, sending messages or spending money. One approval covers only the action it names. A standing approval I give, recorded in status.md, can cover pushing this branch and updating its pull request, never an apply to production.
- Record every handoff, question, decision, approval and gate in status.md as you go, so that another session can resume from it.

When you stop, tell me: the work item folder, the step reached, the plan's status, each apply and its check results, the context rows updated, the questions waiting for me, and the prompt to run next.
```

## Placeholders

| Placeholder | What to put |
| --- | --- |
| `<what should change: ...>` | The change, as exactly as you can: which pipeline, environment, setting or secret, and what it becomes. Never a secret value |
| `<the reason: ...>` | Why it's needed now |
| `<which ones, ...>` | The environments the change reaches |
| `<maintenance windows, ...>` | Anything that limits when or how it can be applied |

## Where you'll be asked

- **Step 2:** to approve `infra-plan.md`, if it touches a shared environment, and to decide any ADR it needs.
- **Step 4:** before the branch is pushed and the pull request is opened. You can grant a standing approval for pushing this branch and updating its pull request.
- **Step 5:** before the merge.
- **Step 6:** before the apply to staging, and before each secret rotation there.
- **Step 7:** before the apply to production, with the staging results in front of you, and before each secret rotation there.
- **Step 8:** before the close pull request is merged.
- **Any time:** if a check fails and the agent has rolled back.

## What you get

- `infra-plan.md`: the change, environments, secrets by name, downtime and risk, rollback, checks, and the context rows that change.
- The change on its branch, reviewed in `code-review.md` and `security-review.md`, and merged.
- Each apply recorded in `status.md` with its approval and check results, staging first.
- The runbooks the change affects updated on the branch and reviewed with it, and the context rows the plan named updated through the close pull request.

## Related

- Workflows: [infra-change](../workflows/infra-change.md), [release-management](../workflows/release-management.md), [incident-management](../workflows/incident-management.md)
- Checklists: [deployment-readiness](../checklists/deployment-readiness.md), [security-review](../checklists/security-review.md)
- Rules: `deployment.1`, `deployment.2`, `deployment.13`, `security.3`, `security.27`
