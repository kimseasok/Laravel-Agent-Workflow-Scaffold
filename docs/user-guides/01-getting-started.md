[Tutorial home](README.md)  /  Chapter 01  /  [Troubleshooting](troubleshooting.md)

# Install the workflow and open the right folder

You need a copy of this scaffold, Git, PHP CLI 8.1 or later and a coding agent that can read the project, edit files and run local commands. You can start without Laravel or Composer installed. The agent will check project requirements before creating the application.

## Know which folder you are in

| Folder | What belongs here | How to recognize it |
| --- | --- | --- |
| Scaffold | Installer, tutorials and examples | Contains `.agents/SCAFFOLD` |
| Project | Your application and its installed workflow | Has `AGENTS.md` and `.agents/` after installation, with no scaffold marker |

The examples use a POSIX shell. Open a terminal at the scaffold root. Check the tools first.

```sh
php -v
git --version
```

If either command is unavailable, resolve that prerequisite first. Ask before installing tools. For a rehearsal, choose an unused folder beside the scaffold. Replace `market-demo` consistently if it already holds someone’s work.

## Pick one installation

**Optional flags go on both commands.** Choose before running the real installation.

| Add this flag | When to use it |
| --- | --- |
| [`--gitlab`](11-gitlab-collaboration.md) | You want GitLab issue and merge request templates and a validation job |
| `--runtime=git` | The team reviews and commits safe work records. The default `local` keeps them ignored. |
| `--runtime=external` | The team has an approved separate store and can confirm access before intake |
| `--no-skills` | Skip generated Claude Code skill copies. The source skills stay in `.agents/skills/`. |

**New folder.** Its parent must exist and allow directory creation. Run the preview first and check the absolute destination.

```sh
php .agents/scripts/install.php ../market-demo --create --dry-run
```

The preview should say the project directory would be created. Nothing should appear on disk. When the path is correct, run the installation.

```sh
php .agents/scripts/install.php ../market-demo --create
```

**Existing folder.** For a Laravel application or empty directory named `../existing-shop`, use this pair instead. Review the first result before running the second.

```sh
php .agents/scripts/install.php ../existing-shop --dry-run
php .agents/scripts/install.php ../existing-shop
```

The installer preserves existing instructions and appends missing ignore rules. It stops on an existing `.agents/` or an incompatible `composer.json`. [Resolve an installation stop](troubleshooting.md#installation) before trying again.

## Verify the copy

In a **new terminal at the project root**, run the following.

```sh
php .agents/scripts/check-agents.php
```

Look for “no problems” and check that `.gitignore`, `AGENTS.md`, `CLAUDE.md` and `.agents/` exist. A fresh install can pass while the application is still absent. Git checks require a Git checkout. The [setup check](04-project-initialization.md#verify-setup) comes later.

## Talk to your agent

Open a new agent session **in the project**, leaving this guide open in the scaffold. Copy this **Agent message** into chat.

```text
Read AGENTS.md and inspect this directory without changing anything.
Which folder am I in? Is the scaffold installed? Is the project initialized?
Tell me what evidence you used. Do not create a work item.
```

**Example exchange**

> **Agent** — I found the scaffold marker. This is the installer repository.
>
> **You** — Stop here. I’ll open the new project folder.

In the correct folder, a new install has template context. Your agent should report that setup is pending.

Later messages ask the agent to read the full **Prompt** block in a named file. If your tool needs the text pasted directly, open the linked file, copy that block and fill its fields from the example. Keep the safeguards and stopping point. A prompt name is an instruction for the agent, never a shell command.

For a multi-session goal, you can put the [goal prompt](../../.agents/prompts/README.md#goal-prompt) above the full project prompt. Supply the outcome, proof, limits and stopping point. The goal grants no extra approvals.

## Before the first change

Discovery can run before initialization. Its [intake](../../.agents/workflows/product-discovery.md#1-intake-orchestrator) checks the intended Git root and ignore rules. If Git is missing in the project, confirm the root before initialization, especially inside another checkout. For a repository without commits, the agent must check the index is empty and ask before an empty first commit.

Before the first non-empty commit in each checkout, the agent enables [Git protection](../../.agents/scripts/README.md#git-guardphp) or integrates it with the existing hook owner. The first such commit needs the reviewed root `.gitignore`. Keep unrelated files out. Push, pull request and merge each need authorization.

**Choose your next chapter** · [I have a feature list](02-start-with-features.md) · [I have no written requirements](03-start-from-scratch.md) · [My product is already defined](04-project-initialization.md)
