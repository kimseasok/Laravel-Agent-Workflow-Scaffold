# Laravel Agent Workflow Scaffold

![Laravel Agent Workflow Scaffold: documents and agent roles passing through six human-governed delivery gates](docs/images/readme-hero.png)

An installable workflow and governance scaffold for AI coding agents working on multi-tenant Laravel applications. It routes common engineering requests through defined workflows and roles, checks changes against numbered rules, and instructs agents to bring missing facts and project decisions back to you instead of assuming them.

The core is plain Markdown. An agent tool can use it if it can read and write repository files, run shell commands, and follow the prompts. Tools that support project skills can also load the scaffold's shared procedures automatically once they are copied to the folder that tool reads.

## Guide

- [Check the validation status](#validation-status)
- [Review compatibility evidence](COMPATIBILITY.md)
- [Upgrade an installed copy](UPGRADING.md)
- [Start in the right place](#start-here)
- [Understand the operating model](#how-the-operating-model-works)
- [Install the scaffold](#install-it-into-a-project)
- [Run a prompt](#how-to-run-a-prompt)
- [Start from a feature list](#start-from-an-existing-feature-list)
- [Choose the right prompt](#choose-a-prompt)
- [Take a feature to release](#take-one-feature-from-request-to-release)
- [Understand gates and records](#understand-gates-and-records)
- [Resume interrupted work](#resume-work-safely)
- [Run independent reviews](#use-independent-reviews)
- [Resolve common stops](#common-stops-and-what-to-do)
- [Use the visual assets](#visual-assets)
- [Contribute to the scaffold](#working-on-this-repository)
- [Check the license status](#license)

## Validation status

The scaffold has been exercised through local setup, feature delivery, release simulation and a release refusal on a disposable Laravel 13 project. [COMPATIBILITY.md](COMPATIBILITY.md) records the exact version evidence, and [VALIDATION.md](VALIDATION.md) defines the automated and manual scenario protocols.

- The installer and scripts have been tested on fresh Laravel 13 applications; the Laravel Boost integration has been tested with Boost 2.
- `initialize-project` has been exercised on a fresh application as far as the user's project decisions in step 4.
- The build, review and release workflows have not yet been run end to end on a real project.

Start by installing it into a test project and running `initialize-project`. The other current limits are listed in [.agents/README.md](.agents/README.md#known-limits).

## Start here

This repository is the distributable scaffold, not a Laravel application. Do not run `initialize-project` here. Use this sequence in the Laravel repository that will receive the scaffold:

1. **No `.agents/` directory yet:** [install the scaffold](#install-it-into-a-project).
2. **The product is still an idea or an unstructured feature list:** run [discover-product](.agents/prompts/discover-product.md), before or after initialization.
3. **Any `.agents/context/` file still has `status: template`:** run [initialize-project](.agents/prompts/initialize-project.md). Most delivery prompts stop until this is complete.
4. **The context is filled in:** [choose the prompt](#choose-a-prompt) that matches the work.
5. **A session stopped with a work item:** use [resume-task](.agents/prompts/resume-task.md) with the work item folder and your answers to its open questions.

## How the operating model works

```text
request or source document
        │
        ▼
entry prompt ──▶ orchestrator ──▶ workflow ──▶ roles
                                      │           │
                         rules + context      write artifacts
                                      │           │
                                      └────▶ quality gates
                                                  │
                                           merge and release
```

- A **prompt** starts or continues a session. You copy its Prompt block into an agent tool.
- The **orchestrator** classifies the request, creates a branch and work item for work that changes something, routes every step, and maintains `status.md`.
- A **workflow** defines the ordered steps, stops and gates for one kind of request.
- A **role** owns one kind of work and writes the artifact its step requires.
- **Context** records facts and project decisions. **Rules** state what the work must meet. **Templates** shape the artifacts, and **checklists** test them at reviews and gates.
- A change is not complete merely because code was written. Its workflow decides which tests, reviews, acceptance checks, merge and release steps still apply.

## What's in it

| Folder | What it holds |
| --- | --- |
| [prompts/](.agents/prompts/README.md) | Text to paste into a new agent session for each kind of work, such as planning a feature, fixing a bug, handling an incident or preparing a release |
| [roles/](.agents/roles/README.md) | One file per role, from orchestrator and product-manager to code-reviewer and release-manager: its job, inputs, output and "Done when" |
| [workflows/](.agents/workflows/README.md) | The route each supported request takes, including the gates where you decide |
| [rules/](.agents/rules/README.md) | Numbered rules, such as `tenancy.9`, covering tenancy, security, the database, testing, billing, AI features and more |
| [context/](.agents/context/README.md) | Templates for the project's facts and decisions: stack, architecture, tenancy model, terms and constraints |
| [templates/](.agents/templates/README.md) | The documents a work item produces, such as the PRD, ADRs, test plan, reviews and release report |
| [checklists/](.agents/checklists/README.md) | Review and readiness checks, with each item citing the rule it checks |
| [skills/](.agents/skills/README.md) | Shared procedures, such as filling in a template, recording a finding or asking for approval |
| [runtime/](.agents/runtime/README.md) | The work item folders and records created while work is in progress |
| [scripts/](.agents/scripts/README.md) | Dependency-free PHP scripts that install, check and maintain the scaffold |

[.agents/README.md](.agents/README.md) explains how the pieces fit together, and [.agents/register.md](.agents/register.md) lists and counts every file.

The scaffold fixes no part of the application stack. The Laravel version, tenancy model, billing provider, frontend and hosting are recorded per project. Until a required choice is recorded, agents are instructed to raise a question instead of selecting one.

## Requirements

- A Laravel application in a Git repository, or an empty Git repository for a new application.
- PHP 8.1 or later to run the scripts. The scripts have no package dependencies.
- An agent tool that can read and write files, run shell commands and follow instructions from the repository.
- For independent reviews and verification, either a tool that can start separate agents or a new agent session that did not write the work being checked.

## Install it into a project

Clone or download this scaffold, then run the installer from its root. The target directory must already exist and must not already contain `.agents/`. It may contain a Laravel application, or have no `composer.json` yet if the Laravel application will be created during initialization.

Run the installer with `--dry-run` first:

```sh
php .agents/scripts/install.php /path/to/your-app --dry-run
php .agents/scripts/install.php /path/to/your-app
```

The installer:

- copies `.agents/`, leaving its context templates unfilled;
- creates `AGENTS.md` and `CLAUDE.md`, or keeps their existing content and adds the scaffold's instructions;
- places the scaffold's instructions before an existing Laravel Boost block;
- copies the skills to `.claude/skills/` for Claude Code, unless you pass `--no-skills`.

If you use another tool with project-skill support, run this from the target repository after installation, using the folder that tool documents:

```sh
php .agents/scripts/sync-skills.php --target=<your-tool-skills-folder>
```

The target must be inside the repository and outside `.agents/`. A tool without skill support can still follow the Markdown instructions and prompts, but it will not load those shared procedures automatically.

The installer stops without writing anything if the target already has `.agents/`, or if its `composer.json` exists but does not require `laravel/framework`. It does not update an existing installation. It never changes the target's README, application code or configuration, and it does not touch the network, database or Git. See the [scripts README](.agents/scripts/README.md#installphp) for the complete checks and Laravel Boost details.

## How to run a prompt

The prompts are text for an agent session, not executable shell commands:

1. Open a new agent session at the root of the target repository.
2. Open the appropriate file in `.agents/prompts/` and copy its **Prompt** text block into the session.
3. Replace every `<placeholder>` as its Placeholders table describes.
4. Answer when the agent stops at a decision or approval gate.
5. Continue with the next prompt the agent names. If the session stopped partway through a workflow, use [resume-task](.agents/prompts/resume-task.md).

Use a separate agent or a new session for reviews and verification so that the agent checking the work did not write it.

## First steps in the project

1. If the product is not defined yet, run [discover-product](.agents/prompts/discover-product.md).
2. Run [initialize-project](.agents/prompts/initialize-project.md). This is an interactive setup workflow, not a single command: it surveys or creates the application, records project decisions, establishes the tenancy foundation, and sets up tooling, CI, tests and documentation. It may stop for decisions and approvals and continue through `resume-task` in later sessions.
3. When initialization is complete, run `php .agents/scripts/check-agents.php --setup` to see whether anything remains unresolved.
4. Start each new piece of work with the prompt that matches it.

### Start from an existing feature list

Keep source product documents in the Laravel repository, outside `.agents/`. If `.agents/context/documentation-index.md` is approved, use the location it records. Before initialization, you may choose a location such as `docs/product/features.md`; initialization records the project's documentation locations later.

Do not put the source file in `.agents/context/`, which holds structured project facts and decisions, or `.agents/runtime/`, which holds workflow-generated records. Do not include secrets, real credentials or real personal data.

Choose the first prompt from the contents of the file:

| What the file contains | Start with |
| --- | --- |
| A product idea, backlog, or several features that still need grouping and prioritization | [discover-product](.agents/prompts/discover-product.md), with the file path under **Evidence I have** |
| Capabilities for a clearly defined new domain module | [implement-module](.agents/prompts/implement-module.md), after initialization; use the file as **Product background** |
| One clear feature, with its user, purpose and intended behaviour | [plan-feature](.agents/prompts/plan-feature.md), after initialization; use the file as **Background** |
| Bugs, refactors, infrastructure work or data repairs mixed into the list | Route each entry separately with [fix-bug](.agents/prompts/fix-bug.md), [refactor-code](.agents/prompts/refactor-code.md), [change-infrastructure](.agents/prompts/change-infrastructure.md) or [repair-data](.agents/prompts/repair-data.md) |

For a typical `docs/product/features.md` containing several proposed features, start a new session with the full Prompt block from `discover-product.md` and fill its request like this:

```text
The idea:
Turn the existing feature list into a defined product scope and ordered work items.

The question discovery must answer:
Which capabilities belong in the first release, how should they be grouped into modules, and in what order should they be built?

Evidence I have:
docs/product/features.md
```

Discovery produces an approved PRD, a capability map and proposed work items. It does not build the features. Start each resulting feature with `plan-feature`; start a new domain module with `implement-module`.

## Choose a prompt

| You want to | Start with |
| --- | --- |
| Define a product, product area or unclear request | [discover-product](.agents/prompts/discover-product.md) |
| Set up an existing or new Laravel project | [initialize-project](.agents/prompts/initialize-project.md) |
| Decide the stack, tenancy model, module structure or another cross-cutting concern | [design-architecture](.agents/prompts/design-architecture.md) |
| Add or change a feature | [plan-feature](.agents/prompts/plan-feature.md), then [implement-feature](.agents/prompts/implement-feature.md) |
| Make an eligible small change | [make-small-change](.agents/prompts/make-small-change.md) |
| Add a domain module | [implement-module](.agents/prompts/implement-module.md) |
| Fix a bug | [fix-bug](.agents/prompts/fix-bug.md) |
| Change scope already approved, or behaviour already shipped | [request-change](.agents/prompts/request-change.md) |
| Restructure code or upgrade a dependency without intentionally changing behaviour | [refactor-code](.agents/prompts/refactor-code.md) |
| Repair incorrect data in a shared environment | [repair-data](.agents/prompts/repair-data.md) |
| Respond to a production incident | [handle-incident](.agents/prompts/handle-incident.md) |
| Ship an urgent production fix | [ship-hotfix](.agents/prompts/ship-hotfix.md) |
| Change infrastructure or production configuration | [change-infrastructure](.agents/prompts/change-infrastructure.md) |
| Audit security, quality, a module or an application area | [audit-module](.agents/prompts/audit-module.md) |
| Review committed changes | [review-changes](.agents/prompts/review-changes.md) |
| Review the current uncommitted working tree without changing it | [audit-uncommitted-changes](.agents/prompts/audit-uncommitted-changes.md) |
| Independently verify claims that work is done or fixed | [verify-implementation](.agents/prompts/verify-implementation.md) |
| Prepare finished work for release | [prepare-release](.agents/prompts/prepare-release.md) |
| Continue an interrupted workflow | [resume-task](.agents/prompts/resume-task.md) |

The [prompts README](.agents/prompts/README.md#choosing-a-prompt) is the source of truth for prompt selection and explains how prompts connect.

## Take one feature from request to release

A feature is deliberately split across sessions so that planning, implementation and release have clear evidence and stopping points:

```text
plan-feature
  intake → PRD → specification → G1 → design → implementation plan → G2

implement-feature
  test plan → build → automated tests → G3 → docs → independent review → G4
  → QA acceptance → G5 → merge

prepare-release
  release notes → deployment and rollback plans → regression check → G6
  → tag → deploy → post-release checks → close
```

1. Run `plan-feature` for one coherent feature that can be scoped independently. You approve its PRD and specification at G1. The session stops when its design and task plan pass G2.
2. Note the work item folder it reports, for example `.agents/runtime/20261214-user-invitations/`.
3. Open a new session and run `implement-feature` with that folder. It builds only the approved requirements and tasks, then runs or stops for the required reviews, approvals and merge.
4. Run `prepare-release` with one or more completed work item folders. A release may carry several merged features.

If scope changes after G1, use `request-change`; do not silently expand `requirements.md` during implementation.

## Understand gates and records

Every request that changes something gets a branch and a folder under `.agents/runtime/<YYYYMMDD>-<slug>/`. Application code, tests, migrations and developer documentation remain in their normal Laravel project locations. The runtime folder holds the evidence and decisions for the work, including:

- `status.md`: current step, active session, open `Q-n` questions, decisions, approvals, handoffs and gate results;
- `brief.md` and `requirements.md`: approved product scope and testable behaviour;
- `architecture.md`, `design.md` and `tasks.md`: the design and implementation plan;
- `implementation.md`, `test-report.md`, reviews and `qa-report.md`: evidence of what was built and checked;
- release, deployment and rollback records when the item is shipped.

The exact artifacts depend on the workflow. The [orchestrator's artifact table](.agents/roles/orchestrator.md#work-item-folder) is the source of truth.

| Gate | Meaning on the feature workflow | Decided by |
| --- | --- | --- |
| G1 | Scope and requirements are complete | You |
| G2 | Architecture, UI design when needed, and tasks are ready | Orchestrator, with user decisions for qualifying ADRs |
| G3 | Tasks are complete, the full suite passes, and acceptance criteria map to tests | Orchestrator |
| G4 | Independent reviews approve the head commit, blocking findings are resolved, and CI is green | Orchestrator; you decide whether to accept a Medium risk |
| G5 | QA passes every acceptance criterion with no open Critical or High defect | Orchestrator |
| G6 | The release record is ready and has a Go decision | You |

Other tracks use only the gates they need. See [Gates on each track](.agents/roles/orchestrator.md#gates-on-each-track).

## Resume work safely

At every stop, the agent should report the work item folder, last gate passed, questions waiting for you, and the next prompt. To continue in a new session:

1. Open [resume-task](.agents/prompts/resume-task.md) and copy its complete Prompt block.
2. Replace `<work-item>` with the folder name, without `.agents/runtime/`.
3. Give each new answer with its question ID, for example `Q-3: monthly and yearly plans only`.
4. Start the session from the repository root.

The resume prompt checks the branch, files, commits, previous gates, findings and test evidence before continuing. If you do not know the folder name, leave its placeholder in place; the prompt tells the agent to list work items on local branches and ask which one to resume.

Do not run two sessions on the same work item at the same time. `status.md` records the active session, and `resume-task` stops if another recent session is recorded.

## Use independent reviews

An agent must not review or verify work it wrote. If your tool can start separate agents, the orchestrator assigns the reviewer roles to them. If it cannot:

1. Let the implementation session stop before review.
2. Open a new session and run [review-changes](.agents/prompts/review-changes.md).
3. Fix any findings through the owning implementation role and have the reviewer re-review them.
4. Run `resume-task` in another eligible session to continue the original workflow.

Use [verify-implementation](.agents/prompts/verify-implementation.md) when the task is to prove claims such as tests passing, tasks being complete, or a defect being fixed. A review looks for problems; verification checks named claims with fresh evidence.

## Common stops and what to do

| What you see | What it means | What to do |
| --- | --- | --- |
| A context file still has `status: template` | The project has not been initialized | Run `initialize-project`; only the exceptions listed in `AGENTS.md` may proceed before setup |
| `check-agents.php --setup` lists placeholders or open entries | Setup still has unresolved facts, decisions or skill copies | Answer the named questions or complete the named setup work, then run the check again |
| The agent reports open `Q-n` items | The workflow is waiting for facts or a decision | Answer with the same IDs through `resume-task` |
| The tool cannot start an independent reviewer | The current session cannot pass review by reviewing itself | Stop, open a new session, run `review-changes`, then resume the work item |
| Tests cannot be confirmed to use a separate test database | Running them could affect shared data | Do not run them until the project records and verifies a separate test database |
| The working tree has unrelated changes when resuming | Switching branches or continuing could mix work | Tell the agent what the changes are; do not let it stash, discard or commit them without your direction |
| The installer says `.agents/` already exists | The installer is install-only | For a manifest-based installation, follow [UPGRADING.md](UPGRADING.md). A legacy installation needs one manual upgrade because it has no trustworthy baseline |
| Production is down, degraded, corrupted or may be breached | Incident work takes priority over normal delivery | Run `handle-incident` |

## What stays with you

- **Scope and release:** you approve what gets built at gate G1 and give the release Go or No-go at gate G6.
- **Project decisions:** you decide ADRs that set or change project choices, and whether to accept a known risk.
- **Irreversible and outward-facing actions:** the complete [approval action table](.agents/skills/request-approval/SKILL.md#actions-that-need-approval) defines what requires your approval; examples elsewhere do not narrow it. You may grant a recorded standing approval for a named scope, and a G6 Go may list the release actions it covers. The procedure identifies actions that still require individual approval.
- **Critical findings and incidents:** agents are instructed to bring these to you immediately, including any path by which one tenant could reach another tenant's data.

## Visual assets

- [README hero](docs/images/readme-hero.png) is the wide project illustration shown at the top of this page.
- [Social preview](docs/images/social-preview.jpg) is the 1280×640, solid-background card prepared for the repository host's social-preview setting.
- [Project avatar](docs/images/project-avatar.png) is the square, small-size mark for repository or organization profiles.

Keep technical workflows, architecture and gate definitions as text or Mermaid diagrams rather than raster images. Editable diagrams stay reviewable and cannot silently drift from the workflow files.

## Working on this repository

See [CONTRIBUTING.md](CONTRIBUTING.md) for the complete contribution procedure. This repository is the scaffold itself, with no Laravel application in it. The file `.agents/SCAFFOLD` marks it as such; the installer never copies that marker into a project. Agents working here follow [Maintaining the scaffold](AGENTS.md#maintaining-the-scaffold) in `AGENTS.md`. In short:

- Leave the files in `.agents/context/` unfilled and the Commands table in `AGENTS.md` empty. Each project fills in its own copy.
- Change a file as its folder README describes, and update that README in the same change.
- Never renumber or reuse a rule ID.
- Rebuild the register and check the scaffold before finishing:

  ```sh
  php .agents/scripts/test-scripts.php
  php .agents/scripts/test-workflows.php
  php .agents/scripts/build-register.php
  php .agents/scripts/check-agents.php
  ```

  The integration tests must pass and `check-agents.php` must report no problems. Scaffold CI also runs `php .agents/scripts/build-register.php --check`. Project CI runs `php .agents/scripts/sync-skills.php --check` for the configured skills folder.

`AGENTS.md` and `CLAUDE.md` go into every project that installs the scaffold; this README stays in this repository.

## License

This project is open-source software licensed under the [MIT License](LICENSE). Copyright (c) 2026 Kimsea Sok.
