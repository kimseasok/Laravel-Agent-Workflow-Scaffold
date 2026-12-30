# .agents

Instructions and records for AI agents that build and run a multi-tenant Laravel application with you. Each kind of work has a role, each kind of request has a workflow, and every change is checked against numbered rules. You decide scope, releases, and anything that can't be undone.

It is plain Markdown, so any agent tool that can read and write files can use it. A few optional PHP scripts in [scripts/](scripts/README.md) install it, check it and set it up. It fixes no part of your stack. The Laravel version, tenancy model, billing provider, frontend and hosting are recorded per project in `context/`, and agents ask when something isn't recorded.

When `.agents/SCAFFOLD` exists, follow [Maintaining the scaffold](../AGENTS.md#maintaining-the-scaffold). The workflow below applies to installed projects.

## How it fits together

1. **You start work with a prompt** from [prompts/](prompts/README.md), pasted into a new agent session.
2. **The prompt makes the agent the [orchestrator](roles/orchestrator.md).** It chooses a [workflow](workflows/README.md) and track, and creates a branch and a work item folder in `runtime/`, local by default under the [runtime policy](runtime/README.md#where-work-items-live). A question that changes nothing gets an answer, not a work item.
3. **Each step of the workflow is done by a [role](roles/README.md).** The role follows its [rules](rules/README.md) and the decisions recorded in [context/](context/README.md).
4. **Roles write their documents from [templates](templates/README.md),** check work with [checklists](checklists/README.md), and follow the shared procedures in [skills/](skills/README.md).
5. **Everything is recorded** in the work item's `status.md`, so any later session can pick up where the last one stopped.

```text
prompts ──▶ orchestrator ──▶ workflow ──▶ roles ──▶ documents in runtime/<work-item>/
                                            │
                     rules + context ───────┤  what the work must meet
                     templates + checklists ┤  the shape of the output and the checks
                     skills ────────────────┘  how the shared steps are done
```

## What's here

| Folder | Holds |
| --- | --- |
| [prompts/](prompts/README.md) | 27 prompts that start or resume work, one or more for every workflow |
| [roles/](roles/README.md) | 18 roles: what each does, reads, writes and hands over |
| [workflows/](workflows/README.md) | 19 step-by-step routes, from a request to production |
| [rules/](rules/README.md) | 441 numbered rules in 26 files, cited by ID, such as `tenancy.9` |
| [templates/](templates/README.md) | 35 templates for work items and optional shared project planning |
| [checklists/](checklists/README.md) | 21 checklists, with 481 items, for gates, reviews, audits and releases. Together they cite every rule |
| [context/](context/README.md) | 12 templates for this project's facts and decisions |
| [skills/](skills/README.md) | 19 procedures, such as filling in a template, asking for approval or designing a UI change |
| [runtime/](runtime/README.md) | Work item folders, created as work starts |
| [scripts/](scripts/README.md) | PHP scripts that check consistency, report setup and planning progress, copy the skills, render diagrams, validate previews and rebuild the register |
| [register.md](register.md) | Every file listed, and where each convention is defined |

## Getting started

1. **Install the scaffold.** From this scaffold, run `php .agents/scripts/install.php <repository> --dry-run`. Add `--create` to create a missing project directory under an existing parent. Check the preview and repeat without `--dry-run`. The installer does the following.
   - copies `.agents/`, with `context/` unfilled;
   - adds `AGENTS.md` and `CLAUDE.md` at the root. `AGENTS.md` is the first file agents read, and it points them here. `CLAUDE.md` only imports it, for Claude Code. New Laravel apps already ship both files, with Laravel Boost guidelines: the installer keeps them and adds the scaffold's text before the Boost block;
   - optionally adds GitLab templates and validation with `--gitlab`. Follow [manage-gitlab](skills/manage-gitlab/SKILL.md) when a team chooses GitLab.
   - copies the skills to `.claude/skills/`, where Claude Code loads them (`--no-skills` to skip).

   See the [scripts README](scripts/README.md#installphp) for what it checks first, and what to know about Boost.
2. **If you use an agent tool other than Claude Code,** copy the skills to the folder it loads them from, with `php .agents/scripts/sync-skills.php --target=<folder>` ([scripts README](scripts/README.md#sync-skillsphp)).
3. **If the product isn't defined yet,** run [discover-product](prompts/discover-product.md).
4. **Run [initialize-project](prompts/initialize-project.md).**
   - It surveys the app, or scaffolds a new one, and fills in `context/`.
   - It sets up the formatter, static analysis, CI and the test base.
   - You answer its questions and approve the result.
   - `php .agents/scripts/check-agents.php --setup` then lists anything still to do.
5. **Then start each piece of work with its prompt:**

   | To | Run |
   | --- | --- |
   | Plan across items | [plan-project](prompts/plan-project.md), [refine-backlog](prompts/refine-backlog.md), then [project management](workflows/project-management.md) for the chosen mode |
   | Read project status | [project-status](prompts/project-status.md) |
   | Add or change a feature | [plan-feature](prompts/plan-feature.md), then [implement-feature](prompts/implement-feature.md) |
   | Make an eligible non-UI change or update documentation | [make-small-change](prompts/make-small-change.md) |
   | Add a module | [implement-module](prompts/implement-module.md) |
   | Fix a bug | [fix-bug](prompts/fix-bug.md) |
   | Fix production now | [ship-hotfix](prompts/ship-hotfix.md) |
   | Respond to an outage or a suspected breach | [handle-incident](prompts/handle-incident.md) |
   | Restructure code or upgrade a dependency | [refactor-code](prompts/refactor-code.md) |
   | Change CI, servers, environments or production configuration, or rotate a secret | [change-infrastructure](prompts/change-infrastructure.md) |
   | Change something already approved or shipped | [request-change](prompts/request-change.md) |
   | Repair wrong data | [repair-data](prompts/repair-data.md) |
   | Ship finished work | [prepare-release](prompts/prepare-release.md) |
   | Review a branch, or your uncommitted work | [review-changes](prompts/review-changes.md), or [audit-uncommitted-changes](prompts/audit-uncommitted-changes.md) |
   | Check that something is really done | [verify-implementation](prompts/verify-implementation.md) |
   | Audit security or quality | [audit-module](prompts/audit-module.md) |
   | Continue where a session stopped | [resume-task](prompts/resume-task.md) |

   The [prompts README](prompts/README.md#choosing-a-prompt) says how to choose, and how the prompts connect.

For discovery and features, check [Documentation impact](skills/manage-documentation/SKILL.md#track-documentation-impact) in the work item to see which sources changed, who owns the rest and what the reviewer verified.

For UI work select [the design mode](context/design-system.md#sources) during setup. Both Figma modes require your visual approval before implementation and an independent comparison before G4.

## What you decide

- **Scope and release.** You approve the scope at gate G1, and give the Go or No-go at gate G6.
- **Project decisions.** These are the stack, tenancy, billing and other entries in `context/`, and the ADRs that set or change them, cost money, or can't be reversed.
- **Every irreversible or outward-facing action, one at a time.** That means pushing, opening or merging a pull request, tagging, deploying, migrating a shared database, deleting data, sending messages and spending money. You can grant a standing approval for named actions, such as pushing one branch, and your Go at G6 lists the release actions it covers. Some actions are never covered that way: a production data fix, deleting data, rewriting history, rotating secrets, messaging customers and spending money ([request-approval](skills/request-approval/SKILL.md)).
- **Accepted risks.** Only you can accept a known risk, or an unfixed Medium finding.
- **Emergencies.** Critical findings and production incidents come to you at once.

## Principles every file follows

- **Check, don't guess.** Facts come from the code, the context files or you. A gap becomes a question (`Q-n`), never an assumption written into code.
- **One record.** Each work item's `status.md` holds its outcomes, supporting evidence, questions, decisions, gates and handoffs. Start with the [goal prompt](prompts/README.md#goal-prompt) to specify the requested checks.
- **Independent checks.** Reviews and verification come from an agent that didn't write the work. The author's report isn't evidence.
- **Rules by ID.** Findings cite the rule they break, and take that rule's severity.
- **Project specifics live in `context/`,** never in the rules, roles or templates.

## Using it with an agent tool

- **Give the agent a prompt.** The agent needs to read and write files and run shell commands in the repository.
- **Roles run as separate agents** where the tool can start them. Otherwise the agent takes on one role at a time. Reviews and verification still need an agent that didn't write the work: a separate agent, or a new session ([prompts README](prompts/README.md#what-every-prompt-tells-the-agent)).
- **Check where your tool loads skills.** For Claude Code, run `php .agents/scripts/sync-skills.php` to copy skills into `.claude/skills/` and update their links. Add `--check` to detect outdated copies. See [loading the skills](skills/README.md#loading-the-skills).

## Keeping the scaffold consistent

- **Follow each folder's "Changing or adding" section** when you change a file. Update its folder README in the same change, then run `php .agents/scripts/build-register.php` to update [register.md](register.md).
- **Run `php .agents/scripts/check-agents.php`** before you commit. It finds broken links, section links, rule IDs and paths, missing frontmatter, and files a README or the register doesn't list. The [scripts README](scripts/README.md#when-to-run-them) lists the checks to run in CI.
- **Keep links and rule IDs resolving.** Rule IDs are never renumbered or reused.
- **Don't fill in `context/` in the scaffold itself.** Each project fills in its own copy. The file `.agents/SCAFFOLD`, present only in the scaffold, marks this folder as the scaffold: agents and scripts read it, and `install.php` never copies it.

## Known limits

| Limit | What to do |
| --- | --- |
| Earlier Laravel trials included disposable setup, feature delivery and a simulated release. See `COMPATIBILITY.md` in the source scaffold for the tested versions and limits. Verify the current workflow in each target project | Start with initialize-project on a project, and fix what it shows through the folders' "Changing or adding" sections |
| An agent tool that can't start separate agents can't review its own session's work | The prompt stops before each review and names the prompt to run in a new session |
| The context files decide nothing until a project fills them in. Until then, agents raise a question for every decision instead of choosing | Run initialize-project, then `php .agents/scripts/check-agents.php --setup` |
