# Runtime

This folder holds the work items: one folder per request, created by the orchestrator at intake. Each one is the full record of the work: what was asked, every document the roles wrote, and every question, decision, approval and gate. Another session resumes from it ([resume-task](../prompts/resume-task.md)).

In the scaffold, this folder is empty apart from this file.

## Folder names

| Work item | Folder |
| --- | --- |
| Most requests | `<YYYYMMDD>-<slug>`, for example `20261211-invoice-export` |
| An incident | `<YYYYMMDD>-incident-<slug>` |
| A release that carries several work items | `<YYYYMMDD>-release-<version>`. Before the version is chosen: `<YYYYMMDD>-release-pending`, renamed once it is, with the rename in its Log |

The folders, the files in them and their templates are defined in [orchestrator.md › Work item folder](../roles/orchestrator.md#work-item-folder).

## What's in a work item folder

- `status.md` first, from [work-item-status](../templates/orchestration/work-item-status.md), kept current at every handoff.
- The documents of the work item's workflow: `brief.md`, `requirements.md`, `architecture.md`, `design.md`, `tasks.md`, the reports and the release records, each from its template in [templates/](../templates/README.md).

Code, migrations, tests and documentation don't go here. They go into the Laravel project itself.

## Rules for this folder

- **No secrets, and no real personal data.** Refer to tenants and users by ID, and redact logs and error messages before pasting them (`git.5`).
- **It is committed with the work.** See [Where work items live](#where-work-items-live). A project that wants another rule records it in `.agents/context/repository-map.md`.
- **Never rewrite a closed work item.** A later change gets its own work item, which links back to this one.

## Where work items live

Work item folders are committed, so that every session, reviewer and teammate sees the same record, and the ADRs and release records they hold stay reachable from `.agents/context/decision-index.md` and `current-release.md`.

- **On the work item's branch.** The orchestrator creates the branch at intake ([orchestrator.md › Branches](../roles/orchestrator.md#branches)), and the folder is committed there with the work. It reaches the default branch when the work item's pull request merges.
- **Records written after the work item's merge** go in the release pull request, if they are written before it merges. Records written after the release pull request merges, such as the regression results, `release.md` with the Go, the post-release checks and closing, go in a close pull request, `chore/<release work item>-close`, which changes no code ([release-management](../workflows/release-management.md)). A hotfix uses its merge-back pull request instead.
- **Work items that change no code,** such as a Spike, an audit or an incident, are committed on their own `docs/<work-item-id>` branch, and merged when they close.
- **Work in flight on other branches** isn't in this folder on the default branch. [resume-task](../prompts/resume-task.md) also lists the work item folders on every local branch, with `git ls-tree -d --name-only <branch> .agents/runtime/`.
- **One session per work item.** `status.md` names the active session; another session doesn't work on the item at the same time.

A project that keeps work items out of git instead, or commits them elsewhere, records that in `.agents/context/repository-map.md`. Then ADRs must be copied to where the project keeps decisions, because links to them from the context files would break.

## Checking where work stands

- [resume-task](../prompts/resume-task.md), with no work item named, lists every work item here and on other local branches, with its step, next step and what is waiting for the user.
- `php .agents/scripts/check-agents.php --setup` counts the work items, along with the rest of the setup.
