# Scripts

This folder holds the scripts that keep `.agents/` consistent and ready to use. They are written in PHP, so they run in any Laravel project with nothing else installed: `php .agents/scripts/<script>.php`, from the repository root or anywhere else.

Only install, sync-skills and build-register write files, and only where this README says. None of them touches the network, the database or git.

## Scripts at a glance

| Script | What it does | Writes |
| --- | --- | --- |
| [check-agents.php](check-agents.php) | Checks that every link, section link, rule ID and path resolves, that every file has the frontmatter its folder needs, and that the folder READMEs and the register list every file | Nothing |
| [check-agents.php](check-agents.php) `--setup` | Reports what a project still needs before the agents can rely on it: context files not filled in or approved, open entries, unrecorded commands in `AGENTS.md`, and skill copies missing or out of date | Nothing |
| [install.php](install.php) | Installs `.agents/` into a Laravel repository, run from the scaffold. It adds `AGENTS.md` and `CLAUDE.md`, or adds the scaffold's text to the ones the repository has, before a Laravel Boost block if there is one, and copies the skills | The repository it names: `.agents/`, `AGENTS.md`, `CLAUDE.md` and `.claude/skills/` |
| [sync-skills.php](sync-skills.php) | Copies the skills to the folder an agent tool loads skills from: `.claude/skills/` for Claude Code, or another with `--target=<folder>` | The target folder only |
| [build-register.php](build-register.php) | Rebuilds the generated tables in [register.md](../register.md) from each file's frontmatter and its folder's README | `register.md`, between its "generated" markers |
| [lib.php](lib.php) | Helpers the other scripts share. Not run on its own | Nothing |

Each script exits with 0 when everything is in order, and 1 when it finds a problem or something still to do, so that it can run in CI.

## When to run them

| When | Run |
| --- | --- |
| To add `.agents/` to a project, from the scaffold | `php .agents/scripts/install.php <repository> --dry-run`, then without `--dry-run` |
| After initialize-project, to see what is left | `php .agents/scripts/check-agents.php --setup` |
| After changing a skill in `.agents/skills/` | `php .agents/scripts/sync-skills.php` |
| After adding, renaming or removing any file in `.agents/` | `php .agents/scripts/build-register.php`, then `php .agents/scripts/check-agents.php` |
| In CI, to stop drift | `php .agents/scripts/check-agents.php`, `php .agents/scripts/build-register.php --check` and `php .agents/scripts/sync-skills.php --check` |

## The scaffold marker

The file `.agents/SCAFFOLD` marks the scaffold itself. The scripts and `AGENTS.md` use it to tell the scaffold from a project's copy, including a new project whose Laravel app doesn't exist yet. `install.php` never copies it. Don't delete it from the scaffold, and don't add it to a project.

## check-agents.php

- **In the scaffold** (`.agents/SCAFFOLD` exists), every context file must still be at `status: template`.
- **In a project,** context files may be `template`, `draft` or `approved`.
- A link to `SCAFFOLD` is a problem, because `install.php` doesn't copy it, so the link would break in every project.
- Work items in `runtime/` aren't checked, apart from its README.
- `--setup` in the scaffold itself says that there is nothing to set up, and exits with 1. In a project with no Laravel app yet, it reports the rest, and lists creating the app as something to do.
- `--setup` counts, for each context file, the table rows with an `Open:` entry and the `<placeholders>` left. It lists a file to fill in while placeholders are left, a file to get approved while it is a draft, and the open entries to answer.
- `--setup` checks the skill copies in `.claude/skills/` only when `.claude/` exists. Give `--skills-target=<folder>` to check another tool's skills folder.
- Paths with backslashes, from Windows, and files that start with a byte-order mark are handled.

## install.php

- **Run it from the scaffold,** naming the repository: `php .agents/scripts/install.php <repository>`. `--dry-run` says what it would do and changes nothing.
- **It stops without writing anything** if the repository already has `.agents/`, if its `composer.json` doesn't require `laravel/framework`, or if the copy it runs from isn't the scaffold: no `SCAFFOLD` marker, or context files that are filled in. A folder with no `composer.json` is taken as a new app. It only installs: it never updates or merges an existing `.agents/`.
- **`.agents/`** is copied whole, leaving out any work items in `runtime/` and the `SCAFFOLD` marker.
- **`AGENTS.md` and `CLAUDE.md`** are created if the repository has none. If it has them, everything in them is kept. The scaffold's text goes before a `<laravel-boost-guidelines>` block if there is one, so that a tool that reads only the start of a long file still sees it; otherwise it goes at the end. A file that already points to the scaffold is left as it is.
- **Skills** are copied to `.claude/skills/` by sync-skills.php, unless `--no-skills` is given.
- **Laravel Boost.** New Laravel apps ship `AGENTS.md` and `CLAUDE.md` with a `<laravel-boost-guidelines>` block. `boost:install` rewrites only that block, so the scaffold's text stays; this was tested with Laravel 13 and Boost 2. Boost writes the Claude Code guidelines to `CLAUDE.md`, and writes `AGENTS.md` only for the other agents it supports, such as Codex, Cursor or Copilot. Because `CLAUDE.md` imports `AGENTS.md`, Claude Code reads both files, so until Boost rewrites `AGENTS.md`, Claude Code also sees its first-run text asking for Boost to be installed. If you use only Claude Code, delete that block from `AGENTS.md` after running `boost:install`. If you also use one of those agents, keep it: Claude Code then reads Boost's guidelines twice, which costs some context but conflicts with nothing. Boost's skills share `.claude/skills/`, and neither script deletes the other's.

## sync-skills.php

- The copies are generated. Each relative link is rewritten to point back into `.agents/`, or to the copy of another skill, so that every link still works from the new place. Each copied `SKILL.md` carries a comment naming its source and a hash of it.
- Edit the source in `.agents/skills/`, never the copy, then run the script again.
- A skill folder in the target that this script didn't create is never changed or deleted, even if it has the same name as one of these skills. The script says it was skipped.
- `--check` changes nothing, and exits with 1 if a copy is missing or out of date.
- `--prune` deletes copies whose skill no longer exists in `.agents/skills/`. Without it, they are only reported.
- The target must be inside the repository, and outside `.agents/`.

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
