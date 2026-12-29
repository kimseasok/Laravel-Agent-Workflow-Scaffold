---
name: current-release
description: The version scheme, release branch and tag naming, the versions now in each environment, deploy windows and freeze periods, and the release history.
status: template
maintained_by: [release-manager]
last_updated: <YYYY-MM-DD>, <work-item>
---

# Current release

What is live, how versions are named, and when deploys may happen. release-manager reads it when choosing a version and a deploy window, and updates it when a release closes ([release-management](../workflows/release-management.md), steps 1 and 9).

## How to fill it in

- While `status` is `template`, nothing in this file is decided. Agents treat every entry as unknown, and raise a `Q-n` instead of choosing.
- [project-initialization](../workflows/project-initialization.md) fills this file in from the git tags, the existing changelog and the user's decisions. For a new app, there is no version yet: write "none". Set `status` to `draft` when it is filled in, and to `approved` when the user approves it.
- Every value has a source: a git tag, a durable release record from documentation-index.md, or the user's decision (`User, <YYYY-MM-DD>, <work-item>`).
- A value nobody has decided is `Open: <work-item>/Q-n`. Never guess a value.
- The Rules column names the rule files that depend on each entry, in `.agents/rules/`.
- release-manager updates this file when each release closes, and updates `last_updated`.

## Versioning

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| Version scheme (for example Semantic Versioning or calendar versioning) | <value> | <source> | `git` |
| Release branch and tag naming | <value> | <source> | `git` |

## Now live

| Environment | Version | Deployed on | Release record | Source |
| --- | --- | --- | --- | --- |
| Production | <version, or "none"> | <YYYY-MM-DD> | <durable release reference> | <source> |
| Staging | <version, or "none"> | <YYYY-MM-DD> | <durable release reference> | <source> |

## Deploy windows and freeze periods

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| When deploys to production may happen | <for example "weekdays, 09:00 to 15:00 UTC"> | <source> | `deployment` |

| Freeze period | From | To | Reason | Source |
| --- | --- | --- | --- | --- |
| <name> | <YYYY-MM-DD> | <YYYY-MM-DD> | <value> | <source> |

## Release history

Newest first.

| Version | Released on | Work items | Release record | Outcome |
| --- | --- | --- | --- | --- |
| <version> | <YYYY-MM-DD> | <work items> | <durable release reference> | <"pending" when the release pull request adds the row; "released", "rolled back" or "No-go" once the close pull request records the outcome> |
