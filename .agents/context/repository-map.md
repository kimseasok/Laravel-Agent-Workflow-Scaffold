---
name: repository-map
description: Where code lives - module layout and namespaces, the shared area, the main directories and test suites - and how git is used - host, default branch, branching model, commit convention, merge strategy and required checks.
status: template
maintained_by: [software-architect, devops-engineer]
last_updated: <YYYY-MM-DD>, <work-item>
---

# Repository map

Where things are in this repository, and how changes reach the default branch. Architecture tests and boundary checks use the namespaces recorded here (`architecture.md`, `domain-boundaries.md`, How to check).

## How to fill it in

- While `status` is `template`, nothing in this file is decided. Agents treat every entry as unknown, and raise a `Q-n` instead of choosing.
- [project-initialization](../workflows/project-initialization.md) fills this file in from the repository and the git host, and from the user's decisions. Set `status` to `draft` when it is filled in, and to `approved` when the user approves it.
- Every value has a source: a path in the repository, the git host's settings, an ADR (`<work-item>/ADR-n`), or the user's decision (`User, <YYYY-MM-DD>, <work-item>`).
- A value nobody has decided is `Open: <work-item>/Q-n`. Never guess a value.
- The Rules column names the rule files that depend on each entry, in `.agents/rules/`.
- When the directory structure or the git setup changes, update this file in the same change (`documentation.8`), and update `last_updated`.

## Layout

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| Where modules live on disk, their directory layout, and their namespaces (for example `app/Modules/<Module>/` as `App\Modules\<Module>`) | <value> | <source> | `architecture`, `domain-boundaries` |
| Where shared, cross-cutting code lives | <value> | <source> | `domain-boundaries` |

### Directories

| Path | Namespace | What lives there | Source |
| --- | --- | --- | --- |
| <path> | <namespace, or none> | <value> | <source> |

### Test suites

| Path | Suite | What it covers | Source |
| --- | --- | --- | --- |
| <path> | <for example Unit, Feature, Architecture, Browser> | <value> | <`phpunit.xml`, or the Pest configuration> |

## Git

Branch names are fixed by `git.1`: `<type>/<work-item-id>`, never committing directly to the default branch or a release branch.

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| Git host, and the default branch name | <value> | <source> | `git` |
| Branching model. Default: short-lived branches off the default branch | <value> | <source> | `git` |
| Commit message convention. Default: Conventional Commits (`git.4`) | <value> | <source> | `git` |
| Merge strategy: squash, rebase or merge commits | <value> | <source> | `git` |
| Required checks and reviews before merge | <value> | <the git host's branch protection settings, or the user's decision> | `git` |
| Where work item folders in `.agents/runtime/` are committed. Default: on the work item's branch, as [runtime/README.md](../runtime/README.md#where-work-items-live) describes. They never hold secrets or real personal data (`git.5`) | <value> | <source> | `git` |
| Who approves pull requests on the git host (the user, a bot account, or nobody), and which CI checks are required before merging. An account can't approve its own pull request on most hosts | <value> | <source> | `git` |

Release branch and tag naming are recorded in [current-release.md](current-release.md).
