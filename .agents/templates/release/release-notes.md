---
name: release-notes
description: Notes for a release, written from what actually shipped - for users, API consumers and administrators, plus internal notes on migrations, config, flags, accepted risks and rollback.
filled_by: [technical-writer, release-manager]
output: the Release notes section of release.md, and the changelog
---

# Release notes

Tells each audience what changed in a release and what, if anything, they need to do. technical-writer drafts the notes from the code as shipped; release-manager checks them against the release and publishes them.

**When to use.** Every release that reaches users, API consumers or operators, except a hotfix: a hotfix has only its changelog entry, under its version heading ([release-management, Hotfix profile](../../workflows/release-management.md#hotfix-profile)).

**Save as.**

- Paste the user and internal parts into the Release notes section of `release.md`, which release-management step 2 starts. Publish the approved release notes at the durable indexed destination and keep working files in the selected store.
- Add the user-facing changes to the changelog, in the recorded format (`documentation.7`, `.agents/context/documentation-index.md`).

**How to fill it in.**

- Copy the block below and replace every `<placeholder>`.
- Keep every heading. If a section has nothing in it, write "None".
- Don't guess. Describe what shipped, not what was planned. Check each item against the merged code and `qa-report.md`.
- Write in plain language for each audience, using terms from `domain-glossary.md` (`documentation.10`).
- Never include secrets, internal hostnames or real personal data.

## Template

````markdown
# Release notes: <version>

- Date: <YYYY-MM-DD>
- Work items: <YYYYMMDD-slug, ...>

## For users
### New
- <what users can now do, and where to find it>

### Improved
- <change>

### Fixed
- <what was wrong, in user terms>

### Action needed
- <anything users must do, or none>

### Known issues
- <issue and workaround, or none>

## For API consumers
- New endpoints and fields: <list, or none>
- Deprecated: <endpoint or field, with its Sunset date (`api.12`)>
- Breaking changes: <none within a version (`api.11`); a new version is announced here>

## For administrators
- New permissions or roles to assign: <list, or none>
- New settings: <list, or none>

## Internal
- Migrations: <list, and any long-running ones>
- Env vars and config: <added or changed>
- Queues, workers and scheduled tasks: <added or changed>
- Feature flags: <flag, state at release, removal task>
- Accepted risks: <finding IDs, accepted by the user>
- Runbooks added or changed: <links>
- Rollback: <link to rollback-plan.md>
````

## Checks before handoff

- Every user-facing change that shipped has an entry, and nothing that didn't ship is listed.
- Deprecations have dates, and there are no unannounced breaking changes.
- The internal notes match `deployment.md`.
- No secrets, internal hostnames or real personal data.

## Related

- Roles: `.agents/roles/technical-writer.md`, `.agents/roles/release-manager.md`
- Templates: [go-no-go-report.md](go-no-go-report.md), [deployment-plan.md](deployment-plan.md)
- Rules: `documentation.7`, `documentation.10`, `api.11`, `api.12`
