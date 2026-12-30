---
name: request-approval
description: Asks the user for explicit approval before an irreversible or outward-facing action - pushing, opening or commenting on a pull request, merging, tagging, releasing, deploying, migrating a shared database, changing production configuration, rotating secrets, deleting data, rewriting git history, sending messages or spending money - one action at a time, and records the answer. Use whenever the next step is one of these actions.
---

# Request approval

Some actions can't be undone, or reach beyond this repository. Agents take them only with the user's explicit approval for that action. An approval of something else, or an earlier one, doesn't count, unless it is a standing approval or a G6 Go that covers the action, recorded as described below.

A role that runs as a separate agent never asks. It returns `NEEDS APPROVAL: <action> on <target>` in its report, and the orchestrator asks.

**Use when.** Your next step is one of the actions below.

**Not for.** Questions about requirements or design. Those are `Q-n`s ([manage-work-item](../manage-work-item/SKILL.md)).

## Source of truth

If this skill and these files disagree, the files win.

- [AGENTS.md](../../../AGENTS.md#ground-rules): the repository-wide approval boundary and precedence
- [orchestrator.md](../../roles/orchestrator.md): Escalate to the user
- `git.10`, in [the git rules](../../rules/git.md): push, merge, tag, release, delete branches, rewrite history
- `deployment.1`, in [the deployment rules](../../rules/deployment.md): production deploys need the user's Go at gate G6
- [release-management](../../workflows/release-management.md): steps 1 and 4 (merging), 5 (the Go and what it covers), 6 (tagging), 7 (deploying), 8 (rolling back) and 9 (the close pull request)

## Actions that need approval

| Area | Actions |
| --- | --- |
| Git and code hosting | Pushing; opening a pull request or posting comments on one; merging; tagging; creating a release; deleting a branch; rewriting history |
| Figma | Creating or editing a design, saving a version, posting or resolving comments, uploading assets, changing a library or sharing access. A visual decision covers the named design only |
| External planning | Creating or editing a tracker record, assigning work, changing a shared writer slot, updating labels, board or sprint settings, moving or closing items |
| Environments | Deploying; running migrations on a shared database; changing production configuration; rotating secrets; rolling back |
| Data | Deleting data; running a data fix outside a local or test database; using production data or reproducing a bug against production |
| Outside the project | Sending email, chat or webhook messages; publishing anything; spending money or starting a paid service |

When in doubt, treat it as needing approval.

## How to ask

1. **Ask for one action at a time.** Don't bundle a push and a merge into one question.
2. **Name the action and its target plainly:** the branch and remote, the pull request, the environment, the recipients, or the data.
3. **Say what will happen,** and whether it can be undone, and how.
4. **Wait for an explicit yes.** Silence, an unrelated "go ahead", or approval of a different action isn't approval.
5. **Ask again for anything new.** A one-off approval covers only the action it named, and doesn't carry over to a new session. Three exceptions, each counted only when it is recorded:
   - **A standing approval** covers a named kind of action within a named scope, until the work item closes or the user withdraws it, across sessions. Offer one when the same action will repeat, for example "push to `feat/20261211-invoice-export` and open or update its pull request". Record it in `status.md` with the actions, the scope and when it ends.
   - **A Go at gate G6** covers the actions it lists, for example "tag the candidate, create the hosted release, and deploy to staging and then production as `deployment.md` says" (release-management, step 5). The release pull request has already merged by then, in step 4, with its own approval. Record the list in `release.md`.
   - **An advance approval to roll back** counts only when it is recorded in `release.md`.

   These are never covered by a standing approval or a Go, and are always asked for one at a time: the real run of a data fix in production, after the user has seen its dry-run output; deleting data; rewriting git history; rotating secrets; sending messages to customers; spending money.

## After the answer

- **Record it** in `status.md`, under Decisions, approvals and accepted risks: the date, the action and target, "approved by the user", and their words. A G6 Go is recorded in `release.md` (`deployment.1`).
- **If the answer is no,** don't take the action, and don't look for another way to do the same thing. Record the refusal, and ask how the user wants to proceed.

## Handoff check

Immediately before acting, compare the intended action and current target with the recorded grant, including any revision, environment, limits and expiry. If outside scope, leave it pending and request only the missing authorization. Record the actual result separately from permission.

## Related skills

- [Design UI](../design-ui/SKILL.md#visual-approval) for separate file permissions and visual approval.

- [manage-gitlab](../manage-gitlab/SKILL.md) for selected GitLab projects.
- [manage-work-item](../manage-work-item/SKILL.md): where approvals and refusals are recorded.
