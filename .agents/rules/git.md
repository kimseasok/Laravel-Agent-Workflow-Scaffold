---
name: git
description: How changes move through git - branches tied to work items, commit and PR conventions, what must never be committed, protected history, and which git actions agents may take only with the user's approval.
applies_to: [orchestrator, database-engineer, backend-engineer, frontend-engineer, integration-engineer, ai-engineer, test-engineer, code-reviewer, devops-engineer, technical-writer, release-manager]
---

# Git

How changes move through version control.

**How to read these rules.**

- MUST and MUST NOT are mandatory; breaking one is a finding.
- SHOULD is the default; deviate only with a reason recorded in the work item's `status.md` or in an ADR.
- A rule with neither MUST nor SHOULD is a MUST.
- Cite a rule by its ID, for example `git.4`.
- These rules override the defaults in `.agents/roles/`.

**Severity of violations.** Low for message style. High for committing to the default branch directly, and for rewriting shared history. Critical for committed secrets.

## Project decisions

| Decision | Record in |
| --- | --- |
| Git host, and the default branch name | `.agents/context/repository-map.md` |
| Branching model (short-lived branches off the default branch, or another model) | `.agents/context/repository-map.md` |
| Commit message convention (Conventional Commits unless recorded otherwise) | `.agents/context/repository-map.md` |
| Merge strategy: squash, rebase or merge commits | `.agents/context/repository-map.md` |
| Required checks and reviews before merge | `.agents/context/repository-map.md` |
| Runtime policy and recovery, retention and archive requirements | `.agents/context/repository-map.md` |
| Release branch and tag naming | `.agents/context/current-release.md` |

## Rules

### Branches

- **git.1** Nobody, human or agent, commits directly to the default branch or a release branch, such as a hotfix's base branch. Work happens on a branch named `<type>/<work-item-id>`, for example `feat/20261211-invoice-export` or `fix/20261211-duplicate-webhook`. The one exception is the empty first commit that creates the default branch in a repository with no commits, made with the user's approval (project-initialization, step 1). *(High.)*
- **git.2** Branches SHOULD be short-lived. Rebase or merge from the default branch often enough that conflicts stay small.

### Commits

- **git.3** Each commit is one logical change that builds and passes tests on its own, where practical. Formatting-only changes are committed separately from behaviour changes.
- **git.4** Commit messages follow the recorded convention. Without one, use Conventional Commits: `type(scope): summary`, with the work item ID in the body.

### Never commit

- **git.5** Never commit any of these:
  - `.env` files, credentials, keys, tokens or certificates *(Critical)*
  - `vendor/` or `node_modules/`
  - build output (for example `public/build/`)
  - local IDE files
  - logs, database dumps, or files containing real personal data

  In installed projects, run `php .agents/scripts/check-agents.php` before staging. Before the first non-empty commit in each checkout enable [Git protection](../scripts/README.md#git-guardphp). After staging run `php .agents/scripts/git-guard.php` and inspect the staged diff before each commit. Stop on any prohibited file, sensitive content, unrelated edits or failed check. The filename check cannot identify all secrets or personal data. For the approved empty initial commit verify the index is empty first.

  If a secret is committed, rotate it immediately; removing it from history is not enough (`security.3`).
- **git.6** `composer.lock` and the npm lock file MUST be committed with every dependency change (`coding-standards.19`).

### History

- **git.7** Never rewrite shared history: no force-push to the default branch, release branches, or any branch someone else uses. On your own branch, use `--force-with-lease` only. *(High.)*

### Pull requests

- **git.8** Each pull request SHOULD cover one work item, and stay small enough to review in one sitting. It MUST include:
  - the work item ID and a summary of the change;
  - the ACs it delivers;
  - test evidence;
  - screenshots for UI changes;
  - migration and deployment notes, where they apply.
- **git.9** A pull request merges only when:
  - CI is green on the commit that was reviewed;
  - the required reviews are approved, including security review for sensitive areas (`.agents/roles/orchestrator.md`);
  - gate G4 has passed, as the work item's track defines it (`orchestrator.md`, Gates on each track).

  Changes to durable project documentation outside the record-only exceptions below require Docs G4 before merge, including on a Spike or Incident branch. Apply the Docs review from small-change on that branch without changing the original track. Preserve working records in the selected store. Include runtime files only in `git` mode.

  A pull request that holds only records needs no code review or G4, and merges with CI green and the user's approval: a records-only pull request that changes nothing outside `.agents/runtime/`, a release pull request (release notes, the changelog's version heading, `current-release.md` and the release's work item files), a close pull request, and a hotfix's merge-back pull request whose fix matches the diffs reviewed in the hotfix's pull requests into its base. A records-only pull request may also change `.agents/context/` to record the decisions taken in that work item: what the user approved, such as a PRD, and ADRs accepted after the workflow's own reviews. Each is recorded in the work item's `status.md`.

### Agent actions

- **git.10** Agents MUST NOT push, merge, tag, create releases, delete branches or rewrite history without the user's explicit approval for that action (`.agents/roles/orchestrator.md`, "Escalate to the user").

### Releases and hotfixes

- **git.11** Releases are tagged with the version chosen by release-manager, following the recorded scheme.
- **git.12** A hotfix branches from the released commit: the release tag, or the production commit recorded in `current-release.md` when the project doesn't tag releases. Its pull request targets a base branch created at that commit (`hotfix/<version>-base`), not the default branch; nobody commits to the base branch directly (`git.1`). Once released, the fix is merged back to the default branch through a merge-back branch made from the base (`hotfix/<work-item-id>-merge-back`), which also carries durable outcome updates after the hotfix merged into the base.

## How to check

- The branch name contains the work item ID, and the PR description has the required sections.
- `git diff --cached --name-only` shows none of the files listed in `git.5`.
- `.gitignore` covers the env file and local variants, `auth.json`, dependencies and build output. The sanitized `.env.example`, lock files and permanent documentation remain trackable.

## Related

- [Project planning](project-planning.md) for shared records, traceability and reporting.

- Rules: `security.md`, `coding-standards.md`, `deployment.md`
- Workflows: `.agents/workflows/hotfix.md`, `.agents/workflows/release-management.md`
