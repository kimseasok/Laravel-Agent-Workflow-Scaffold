# Laravel Agent Workflow Scaffold

Plan, build and review a Laravel application with an AI coding agent. Start with a feature list or a conversation. You decide what to build and when to release it.

**[Open the step-by-step tutorial](docs/user-guides/README.md)** · [Find a prompt](docs/user-guides/reference.md) · [Resume work](docs/user-guides/13-resume-and-recovery.md) · [Troubleshoot](docs/user-guides/troubleshooting.md)

## Start here

| What do you have? | Where to begin |
| --- | --- |
| A new directory or an existing Laravel app without this workflow | [Install the scaffold](docs/user-guides/01-getting-started.md) |
| A feature list such as `features.md` | [Turn a list into a first release](docs/user-guides/02-start-with-features.md) |
| A business idea, or no written requirements | [Start with three questions](docs/user-guides/03-start-from-scratch.md) |
| Approved scope and a project that needs setup | [Initialize the project](docs/user-guides/04-project-initialization.md) |
| A UI to design or review in Figma | [Approve the design before development](docs/user-guides/08-figma-before-development.md) |
| A configured project and one feature | [Plan the feature](docs/user-guides/07-planning-a-feature.md) |

Already installed? [Preview an upgrade](UPGRADING.md) before changing an existing scaffold. Older installations without a manifest need a manual comparison.

## Install it into a project

You need PHP CLI 8.1 or newer, Git and an agent that can read files and run commands.

Choose a writable parent directory that already exists. The installer stops if the target already contains `.agents/`. Omit `--create` if the project directory already exists. For [GitLab templates and CI](docs/user-guides/11-gitlab-collaboration.md), include `--gitlab` on both commands.

From **this scaffold's root**, preview the destination. Run the second command only after checking the path.

```sh
php .agents/scripts/install.php ../market-demo --create --dry-run
php .agents/scripts/install.php ../market-demo --create
```

**Open your agent in the target project** (`../market-demo`). Keep the tutorial open here. Installation prepares the workflow files and `.gitignore`. Git setup and Laravel creation happen later. Never initialize the scaffold itself.

## How to run a prompt

Paste a tutorial's **Agent message** into chat, or open the relevant [prompt](.agents/prompts/README.md), copy its complete **Prompt** block and fill in the inputs. Only run shell commands in a terminal. [See a worked example](docs/user-guides/01-getting-started.md#talk-to-your-agent).

The [approval table](.agents/skills/request-approval/SKILL.md#actions-that-need-approval) lists the decisions you make, when approval expires and which actions need individual permission.

## Work as a GitLab team

Choose one [backlog and planning mode](docs/user-guides/06-backlog-and-sprints.md). GitLab can host your code, planning or both. [Connect an issue to a branch and merge request](docs/user-guides/11-gitlab-collaboration.md) and [transfer work safely](docs/user-guides/13-resume-and-recovery.md).

## Validation status

The [test suites](tests/README.md) use disposable projects, local tools and synthetic GitLab data. See [compatibility evidence](COMPATIBILITY.md) for earlier Laravel trials, including a disposable Laravel 13 project and a simulated release. The [validation protocol](VALIDATION.md) describes how to repeat them. The tutorial’s delivery stages are examples. Confirm real deployments and GitLab runner settings separately.

## Working on this repository

[Agent instructions](AGENTS.md) · [Scaffold overview](.agents/README.md) · [Complete register](.agents/register.md) · [Contributing and checks](CONTRIBUTING.md) · [Project artwork](docs/images/)

## License

[MIT License](LICENSE) · Copyright © 2026 Kimsea Sok.
