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

Keep secrets, real personal data and restricted details out of all records. Preserve closed records unchanged. Link later work back by ID. Check ownership before resuming or switching branches.

## Where work items live

Read the Runtime policy row of [repository-map.md](../context/repository-map.md) even before initialization. A scaffold checkout tracks only this README. Installed projects use the mode selected at installation.

| Mode | Where to write and resume | Git handling |
| --- | --- | --- |
| `local` (default) | Ignored folders here, shared across branches in one working tree. Use the branch recorded in status.md. Other clones need an approved recovery copy. | Never stage the folders. |
| `git` | Folders here on their work item branches. Also inspect other local branches with `git ls-tree -d --name-only BRANCH .agents/runtime/` and `git show`. | Commit safe records on their own branch. Post-merge records follow the release, close or hotfix merge-back procedure. |
| `external` | Use the recorded authorized store and access controls for discovery, ownership, writes and recovery. Confirm the location before intake. | Keep runtime excluded. Never silently fall back to a local copy. |

Workflow references to a work item folder mean the selected store. Instructions to commit, merge or share records always apply to durable project outputs and only include runtime files under `git`. For a records-only task with no repository diff, verify delivery in the approved store and record why the Git steps are inapplicable. Never skip review of published documentation, code, context or release changes. Never force-add ignored records without explicit approval for those paths.

## Recovery and retention

For GitLab-linked work use the [shared handoff procedure](../skills/manage-gitlab/SKILL.md#share-ownership-and-resume) as well as Active session. A fresh clone needs both verified access to the handoff records and the correct revision. Never put local runtime paths, confidential content or credentials on an issue.

At intake confirm storage and access, including a recovery path for handoff to another machine. If unknown, preserve records in place and resolve the policy before transfer or closure. Check [resume-task](../prompts/resume-task.md) for ownership and branch checks. An ignored folder survives a normal restart on the same disk. It is absent from a fresh clone and may be lost during workspace cleanup.

Use [manage-documentation](../skills/manage-documentation/SKILL.md) before closing every item. Preserve approved knowledge and required evidence separately. Confirm the recorded owner, recovery copy, archive trigger, retention period and holds. Do not invent an expiry. Never automatically purge records. Obtain approval for the exact archive destination or deletion scope, separately. Check the archive can be restored before considering removal. `check-agents.php --setup` counts only local folders.
