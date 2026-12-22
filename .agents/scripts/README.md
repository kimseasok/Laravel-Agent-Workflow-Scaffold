# Scripts

This folder holds the scripts that keep `.agents/` consistent and ready to use. They are written in PHP, so they run in any Laravel project with nothing else installed: `php .agents/scripts/<script>.php`, from the repository root or anywhere else.

Only install, upgrade, sync-skills and build-register write repository files, and only where this README says. test-scripts writes disposable fixtures under the system temporary directory and removes them when it finishes. None of the scripts touches the network, the database or git.

## Scripts at a glance

| Script | What it does | Writes |
| --- | --- | --- |
| [check-agents.php](check-agents.php) | Checks links, headings, fences, comments, rule numbering, prompt/workflow references, role safety blocks, frontmatter, folder indexes and the register across `.agents/` and root Markdown | Nothing |
| [check-agents.php](check-agents.php) `--setup` | Reports what a project still needs before the agents can rely on it: context files not filled in or approved, open entries, unrecorded commands in `AGENTS.md`, and skill copies missing or out of date | Nothing |
| [install.php](install.php) | Installs `.agents/`, merges the root instructions, copies skills and writes the upgrade baseline | The named repository: `.agents/`, `AGENTS.md`, `CLAUDE.md` and `.claude/skills/` |
| [upgrade.php](upgrade.php) | Compares the baseline, local files and incoming scaffold, then validates the upgrade before saving the new baseline | The named repository's `.agents/` only |
| [sync-skills.php](sync-skills.php) | Copies the skills to the folder an agent tool loads skills from: `.claude/skills/` for Claude Code, or another with `--target=<folder>` | The target folder only |
| [build-register.php](build-register.php) | Rebuilds the generated tables in [register.md](../register.md) from each file's frontmatter and its folder's README | `register.md`, between its "generated" markers |
| [test-scripts.php](test-scripts.php) | Runs integration tests for installation, instruction merging, generated skills, target containment and validation failures | Disposable repositories under the system temporary directory |
| [test-workflows.php](test-workflows.php) | Validates the golden prompt, workflow, gate and artifact routes in `fixtures/workflow-scenarios.json` | Nothing |
| [lib.php](lib.php) | Helpers the other scripts share. Not run on its own | Nothing |

Each script exits with 0 when everything is in order. Checks and tests use 1 for a detected problem or unfinished setup; invalid usage or an environment error uses 2.

## When to run them

| When | Run |
| --- | --- |
| To add `.agents/` to a project, from the scaffold | `php .agents/scripts/install.php <repository> --dry-run`, then without `--dry-run` |
| To upgrade a manifest-based installation, from a newer scaffold | `php .agents/scripts/upgrade.php <repository> --dry-run`, resolve conflicts, then run without `--dry-run` |
| After initialize-project, to see what is left | `php .agents/scripts/check-agents.php --setup` |
| After changing a skill in `.agents/skills/` | `php .agents/scripts/sync-skills.php` |
| After adding, renaming or removing any file in `.agents/` | `php .agents/scripts/build-register.php`, then `php .agents/scripts/check-agents.php` |
| In this scaffold's CI | `php .agents/scripts/test-scripts.php`, `php .agents/scripts/test-workflows.php`, `php .agents/scripts/check-agents.php` and `php .agents/scripts/build-register.php --check` |
| In an installed project's CI, to stop skill-copy drift | `php .agents/scripts/sync-skills.php --check`, with its configured `--target` when that is not `.claude/skills/` |

## The scaffold marker

The file `.agents/SCAFFOLD` marks the scaffold itself. The scripts and `AGENTS.md` use it to tell the scaffold from a project's copy, including a new project whose Laravel app doesn't exist yet. `install.php` never copies it. Don't delete it from the scaffold, and don't add it to a project.

## check-agents.php

- **In the scaffold** (`.agents/SCAFFOLD` exists), every context file must still be at `status: template`.
- **In a project,** context files may be `template`, `draft` or `approved`.
- A link to `SCAFFOLD` is a problem, because `install.php` doesn't copy it, so the link would break in every project.
- Work items in `runtime/` aren't checked, apart from its README.
- Root Markdown is checked in the scaffold. In an installed project, pass `--project-markdown` to lint the host's root Markdown too. An installed copy checks `.agents/` by default and still resolves links from scaffold files into the host.
- Rule IDs are unique and continuous. Prompt frontmatter names an existing workflow and every prompt keeps its required user-facing sections.
- Standard role Ground rules and separate-agent handoffs are compared with the canonical block in `roles/backend-engineer.md`, so intentional safety duplication cannot silently drift.
- `--setup` in the scaffold itself says that there is nothing to set up, and exits with 1. In a project with no Laravel app yet, it reports the rest, and lists creating the app as something to do.
- `--setup` counts, for each context file, the table rows with an `Open:` entry and the `<placeholders>` left. It lists a file to fill in while placeholders are left, a file to get approved while it is a draft, and the open entries to answer.
- `--setup` checks the skill copies in `.claude/skills/` only when `.claude/` exists. Give `--skills-target=<folder>` to check another tool's skills folder.
- Paths with backslashes, from Windows, and files that start with a byte-order mark are handled.

## install.php

- **Run it from the scaffold,** naming the repository: `php .agents/scripts/install.php <repository>`. `--dry-run` says what it would do and changes nothing.
- **It stops without writing anything** if the repository already has `.agents/`, if its `composer.json` doesn't require `laravel/framework`, or if the copy it runs from isn't the scaffold: no `SCAFFOLD` marker, or context files that are filled in. A folder with no `composer.json` is taken as a new app. It only installs: it never updates or merges an existing `.agents/`.
- **`.agents/`** is copied whole, leaving out any work items in `runtime/` and the `SCAFFOLD` marker.
- **`AGENTS.md` and `CLAUDE.md`** are created if the repository has none. If it has them, everything in them is kept. The scaffold's text goes before a `<laravel-boost-guidelines>` block if there is one, so that a tool that reads only the start of a long file still sees it; otherwise it goes at the end. Each scaffold file has an integration marker; older canonical imports are also recognized. A casual mention of `.agents/README.md` or `@AGENTS.md` is not treated as an integration.
- **Skills** are copied to `.claude/skills/` by sync-skills.php, unless `--no-skills` is given.
- **Upgrade baseline.** A real install writes `.agents/scaffold-manifest.json` with SHA-256 hashes of scaffold-owned files. Root instructions are excluded because installation may merge them with project text.
- **Validation** runs after a real installation. If the installed consistency checker finds a problem, the installer exits with 2 and leaves the files in place for inspection; dry runs do not validate files they did not write.
- **Laravel Boost.** New Laravel apps ship `AGENTS.md` and `CLAUDE.md` with a `<laravel-boost-guidelines>` block. `boost:install` rewrites only that block, so the scaffold's text stays; this was tested with Laravel 13 and Boost 2. Boost writes the Claude Code guidelines to `CLAUDE.md`, and writes `AGENTS.md` only for the other agents it supports, such as Codex, Cursor or Copilot. Because `CLAUDE.md` imports `AGENTS.md`, Claude Code reads both files, so until Boost rewrites `AGENTS.md`, Claude Code also sees its first-run text asking for Boost to be installed. If you use only Claude Code, delete that block from `AGENTS.md` after running `boost:install`. If you also use one of those agents, keep it: Claude Code then reads Boost's guidelines twice, which costs some context but conflicts with nothing. Boost's skills share `.claude/skills/`, and neither script deletes the other's.

## sync-skills.php

- The copies are generated. Each relative link is rewritten to point back into `.agents/`, or to the copy of another skill, so that every link still works from the new place. Each copied `SKILL.md` carries a comment naming its source and a hash of it. A manifest records every generated file in the skill folder.
- Edit the source in `.agents/skills/`, never the copy, then run the script again.
- A skill folder in the target that this script didn't create is never changed or deleted, even if it has the same name as one of these skills. The script says it was skipped.
- `--check` changes nothing, and exits with 1 if a copy is missing or out of date.
- `--prune` deletes copies whose skill no longer exists in `.agents/skills/`. Without it, they are only reported.
- When a file is removed from a source skill, sync removes its generated copy only when the manifest proves the script created it. Other files are preserved.
- Existing generated copies from an older scaffold have no manifest, so the first sync after this update adds one and reports the copy as updated.
- The target must be inside the repository, outside `.agents/`, and reached without passing through a symlink.

## test-scripts.php

- It exercises the installer and safe upgrader in dry-run and real modes, including existing instruction files, conflicts and legacy installations without a baseline.
- It checks a completed installation and its default skill copies, rejects a skill target reached through a symlink, verifies stale generated files are removed, and proves unknown rule namespaces fail validation.
- Every fixture is created beneath one randomly named system temporary directory. A shutdown handler removes that directory on success or failure.
- It has no package dependencies and is the behavioural test command used by this scaffold's CI.

## upgrade.php

- Run it from a newer scaffold checkout, naming an installed project. Always preview with `--dry-run` first.
- It requires the baseline written by a current installer or earlier upgrade. A legacy installation without one is left unchanged for a manual first upgrade.
- Local edits survive when upstream left the same file alone. Files already matching the incoming version need no write. If local and upstream both changed a file differently, review the difference and pass `--keep=.agents/<path>` to accept the local resolution. Repeat the option for each resolved path. Unresolved conflicts stop the entire operation before it writes.
- Manifest entries must remain inside `.agents/`, and no target path may pass through a symlink. Invalid or unsafe entries stop before any write.
- Context, runtime work items and root `AGENTS.md`/`CLAUDE.md` are outside automatic upgrade ownership and are never overwritten. Review new context-template fields and root instruction changes manually.
- Files are replaced individually. The installed checker must pass before the new manifest is saved, and a detected failure restores applied file changes. After an interruption, review your diff and rerun the preview. Update generated skills separately with `sync-skills.php` for each target.

## test-workflows.php

- It validates the dependency-free golden scenarios in `fixtures/workflow-scenarios.json`.
- Each scenario checks prompt handoffs against `next`, gates against their ordered workflow steps, and step outputs against the named templates where applicable. The root `VALIDATION.md` covers real agent behaviour.

## build-register.php

- It replaces only the text between `<!-- generated: totals -->` and `<!-- end generated: totals -->`, and between `<!-- generated: tables -->` and `<!-- end generated: tables -->`. The rest of the register is written by hand.
- The Roles table comes from the table in [roles/README.md](../roles/README.md). Every other table comes from the files' frontmatter.
- Work items in `runtime/` aren't counted, so that `--check` doesn't fail in CI every time a work item is added.
- `--check` changes nothing, and exits with 1 if the register is out of date.

## Changing or adding a script

1. Keep it in PHP with no dependencies, so that it runs in any Laravel project. Put shared helpers in `lib.php`.
2. Say at the top of the file what it does, what it writes, and its options.
3. A script that writes files says exactly where, and never touches anything outside that.
4. Add it to the tables above, and run `php .agents/scripts/build-register.php` so that the register's totals list it.
5. Add or update a case in `test-scripts.php` for every behaviour the script changes, including the failure path.
