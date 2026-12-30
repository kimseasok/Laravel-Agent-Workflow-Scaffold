# Context

This folder holds the facts and decisions that are specific to one project: its product, stack, structure, domain, constraints and releases. The [rules](../rules/README.md) don't hard-code any of these. Each rule file's Project decisions table names the context file where each choice is recorded, and agents read the value from there instead of assuming it.

In this scaffold, every file here is a **reusable template**. It has empty placeholders and `status: template`. Each project fills in its own copy, through [initialize-project](../prompts/initialize-project.md).

For GitLab, record code hosting and recovery in the repository map. Record the planning source and agreement separately in the project overview. See [manage-gitlab](../skills/manage-gitlab/SKILL.md).

## Files at a glance

| # | File | Holds | Rule decisions | Maintained by |
| --- | --- | --- | --- | --- |
| 1 | [project-overview](project-overview.md) | What the product is, who it's for, where it stands, approvers, delivery mode and planning source | 3 | product-manager, software-architect, technical-writer |
| 2 | [product-context](product-context.md) | Users, tenants in product terms, plans and entitlements, product rules, obligations to customers | 11 | product-manager, business-analyst |
| 3 | [architecture-context](architecture-context.md) | Structure and conventions: business operations, modules, events, queues, tenancy, identity, data, API, admin panels, deploy mode, security headers, hosts and proxies | 32 | software-architect |
| 4 | [technology-stack](technology-stack.md) | Versions, packages, drivers, services and tools, integrations, and every installed package with its ADR | 43 | software-architect, devops-engineer |
| 5 | [domain-glossary](domain-glossary.md) | Domain terms per module, the tenant model, the role list | 2 | business-analyst, product-manager, software-architect |
| 6 | [domain-map](domain-map.md) | Modules, what each owns, allowed dependencies, events between modules, central and tenant-owned models | 2 | software-architect |
| 7 | [repository-map](repository-map.md) | Directories, namespaces, test suites, how git is used, and runtime policy and retention | 10 | software-architect, devops-engineer |
| 8 | [current-release](current-release.md) | Version scheme, what is live, deploy windows, freeze periods, release history | 2 | release-manager |
| 9 | [known-constraints](known-constraints.md) | Budgets, limits and obligations, the personal data inventory, and the critical user journeys | 29 | software-architect, product-manager, devops-engineer |
| 10 | [decision-index](decision-index.md) | Every accepted ADR with its status, and decisions made before the index | 0 | software-architect |
| 11 | [documentation-index](documentation-index.md) | Document and planning locations, and the changelog format | 4 | technical-writer |
| 12 | [design-system](design-system.md) | UI design mode, brand and token sources, layouts, breakpoints, components, UI patterns, voice, email and admin panel styling | 2 | ui-ux-designer, frontend-engineer |

"Rule decisions" counts the Project decisions entries in `.agents/rules/` that name the file: 140 in all. Each one has a row in that file, with the rule files that depend on it.

## Status: template, draft, approved

Each file's frontmatter has a `status`:

| Status | Means | What agents do |
| --- | --- | --- |
| `template` | Pending setup. The installer’s Runtime policy already applies | Treat other entries as undecided, and raise a `Q-n` instead of choosing. plan-feature, implement-module, fix-bug and prepare-release stop, and ask for [initialize-project](../prompts/initialize-project.md) to be run. Review prompts note it in their report |
| `draft` | Filled in, but not yet approved by you | Use the values that have a source. Entries marked `Open:` are still questions |
| `approved` | You approved it, in step 10 of [project-initialization](../workflows/project-initialization.md) | Use it. Later changes go through a work item, which reviews them with the rest of the change |

## How an entry is written

- **Value, Source, Rules.** Most entries are table rows with these three columns. The Rules column names the rule files in `.agents/rules/` that depend on the entry.
- **Every value has a source:** a file and line in the repository; a command and what it showed, when no file holds the fact; a durable document or decision link with its work item ID; a contract or regulation; the rule whose default applies; or the user's decision (`User, <YYYY-MM-DD>, <work-item>`).
- **Undecided is `Open: <work-item>/Q-n`,** or `Open: <work-item>/Q-3, Q-7` for several questions. Nobody fills a gap with a guess. Legal and compliance values come from the user, never from an agent's reading of the law.
- **Not applicable is `N/A: <reason>`,** for example "N/A: no billing". Optional features such as billing, AI, realtime and Filament are switched off this way, by the user's decision. A package that just isn't installed yet isn't N/A: the entry stays `Open:` until the user says the product doesn't need it. An area the user says the product doesn't use yet is `N/A: not used yet` (project-initialization step 3), and the first work item that uses it fills its rows in.
- **Defaults are written `Default: <value>`.** Where a rule sets a default (one action class per operation, snake_case JSON, Conventional Commits, WCAG 2.2 AA), the row says so. Writing `Default: <value>`, with the rule as the source, counts as filled in, and the default holds until the user decides otherwise.
- **Values that differ by environment** are written per environment, for example "Production: <value>. Local and CI: <value>".
- **No secrets.** These files are committed with the code. Never put credentials, keys, tokens, real personal data or personal contact details in them (`git.5`). Record where a secret is kept, not the secret.

## Which files each role reads

Read the files for your role, not all of them. Read another file when a rule you apply points to it in its Project decisions table.

| Role | Files |
| --- | --- |
| Every role | [project-overview](project-overview.md), [domain-glossary](domain-glossary.md) |
| orchestrator | [documentation-index](documentation-index.md), [repository-map](repository-map.md), and [current-release](current-release.md) for release work |
| product-manager, business-analyst | [product-context](product-context.md), [domain-map](domain-map.md), [known-constraints](known-constraints.md) |
| software-architect | [technology-stack](technology-stack.md), [architecture-context](architecture-context.md), [domain-map](domain-map.md), [repository-map](repository-map.md), [known-constraints](known-constraints.md), [decision-index](decision-index.md) |
| engineering-planner | [architecture-context](architecture-context.md), [domain-map](domain-map.md), [repository-map](repository-map.md) |
| ui-ux-designer, frontend-engineer | [design-system](design-system.md), [technology-stack](technology-stack.md), [architecture-context](architecture-context.md) |
| database-engineer, backend-engineer, integration-engineer, ai-engineer | [technology-stack](technology-stack.md), [architecture-context](architecture-context.md), [domain-map](domain-map.md), [repository-map](repository-map.md) |
| test-engineer, qa-engineer | [technology-stack](technology-stack.md), [architecture-context](architecture-context.md), [known-constraints](known-constraints.md) |
| code-reviewer | [technology-stack](technology-stack.md), [architecture-context](architecture-context.md), [domain-map](domain-map.md), [repository-map](repository-map.md) |
| security-reviewer | [technology-stack](technology-stack.md), [architecture-context](architecture-context.md), [known-constraints](known-constraints.md) |
| devops-engineer | [technology-stack](technology-stack.md), [repository-map](repository-map.md), [known-constraints](known-constraints.md), [current-release](current-release.md) |
| release-manager | [current-release](current-release.md), [repository-map](repository-map.md), [known-constraints](known-constraints.md) |
| technical-writer | [documentation-index](documentation-index.md), [repository-map](repository-map.md) |

## Filling them in

1. **If the product isn't clear yet,** run [discover-product](../prompts/discover-product.md) first. While these files are still templates, it leaves them alone: initialize-project then drafts `project-overview.md`, `product-context.md` and `domain-glossary.md` from the approved `brief.md` and `findings.md`. In a project that is already set up, discover-product updates them itself.
2. **Run [initialize-project](../prompts/initialize-project.md).**
   - For an existing app, software-architect reads each fact from the code and cites the file.
   - For a new app, the values come from your decisions. Choices that need options compared go through [architecture-design](../workflows/architecture-design.md) as ADRs.
3. **Answer the open questions.** The orchestrator brings them to you grouped by file. `technology-stack.md` and `architecture-context.md` hold the most decisions, so answering those first unblocks the most work.
4. **Approve the files.** Each one then moves to `status: approved`.

## Keeping them current

When a fact changes, the same change updates its file (`documentation.8`), and [definition-of-done](../checklists/definition-of-done.md) checks it at close.

| When this changes | Update | Impact topic | Usually done in |
| --- | --- | --- | --- |
| Product scope, users or plans | `project-overview.md`, `product-context.md` | `overview`, `product` | product-discovery, step 7 |
| A package, version, driver or tool | `technology-stack.md` | `stack` | The work item that changes it; architecture-design, step 7 |
| A structural decision | `architecture-context.md`, `decision-index.md` | `architecture`, `decisions` | architecture-design, step 7 |
| A module, or a dependency between modules | `domain-map.md`, `repository-map.md`, `decision-index.md` | `domain`, `layout`, `decisions` | module-development, step 7; architecture-design, step 7 |
| A domain term | `domain-glossary.md` | `terms` | product-discovery, step 7; module-development, step 7 |
| The directory structure | `repository-map.md` | `layout` | The work item that changes it |
| Personal data stored | `known-constraints.md`, Personal data inventory | `constraints` | database-change |
| A constraint, budget or obligation | `known-constraints.md` | `constraints` | The work item that learns of it, with your decision |
| A document's location | `documentation-index.md` | `index` | technical-writer, in the work item that moves it |
| UI design mode | `design-system.md` | `ui` | Confirm with the user at setup or before planning UI. Revisit existing approvals when the user changes the mode |
| A layout, shared component, UI pattern, token group or voice guideline | `design-system.md` | `ui` | The work item that adds it: ui-ux-designer lists it in `design.md`, and frontend-engineer records it once built |
| A release | `current-release.md` | `release` | release-management, step 9 |

Use these topic names in [Documentation impact](../skills/manage-documentation/SKILL.md#track-documentation-impact). Recheck scope, product rules and terminology during feature planning and review, even when discovery already settled them. Only edit affected facts. Give the source and update `last_updated` for each changed file.

## Reusing the templates

- **Keep the scaffold's copies unfilled.** Don't run initialize-project in the repository that holds this scaffold, or the templates are overwritten.
- **To start a project,** install `.agents/` into the Laravel repository with `php .agents/scripts/install.php <repository>`, which copies these files as they are, then run initialize-project there. The installer refuses to copy context files that have been filled in.
- **To reset one file,** copy its template from the scaffold, and fill it in again.
- **To pick up a later improvement to a template** in a project whose files are filled in, merge it section by section. Never overwrite a filled-in file with a template.

## Checks before approval

Before the user approves a context file, the orchestrator checks that:

- no `<placeholder>` is left: every entry has a value, `Default:`, `Open:` or `N/A:`;
- every value names its source, and every `Open:` names a `Q-n` that exists in the work item's `status.md`;
- no secret, personal contact detail or real personal data is in the file;
- `status` and `last_updated` are set.

`php .agents/scripts/check-agents.php --setup` counts the placeholders left and the open entries in each file.

## Scaffold defaults

These conventions are part of the scaffold, and hold until a project records otherwise:

| Choice | Where |
| --- | --- |
| The `status` field, with three values. Prompts treat `template` as "not set up" | Every file; the prompts that check it |
| Each project fills in its copy in place, rather than generating files from templates kept elsewhere | Every file |
| `maintained_by` is taken from the workflows that update each file, because no role file names a maintainer | Every file's frontmatter |
| The personal data inventory is a section of `known-constraints.md`, and `security.2` now points there. No file said where it lives | [known-constraints](known-constraints.md), `rules/security.md` |
| Rows that other files refer to but no Project decisions table lists: allowed CORS origins (`api.10`), module registration, and incident notification obligations (incident-management step 5) | [architecture-context](architecture-context.md), [known-constraints](known-constraints.md) |
| Sections no file asked for: "Who approves", "Obligations to customers", "Decisions made before this index" | [project-overview](project-overview.md), [product-context](product-context.md), [decision-index](decision-index.md) |
| The on-call entry names a channel or rota, not personal contact details | [known-constraints](known-constraints.md) |
| `design-system.md` records where tokens, layouts and components are defined, not their values, so that they can't drift from the code | [design-system](design-system.md) |
| ui-ux-designer isn't part of project-initialization, so software-architect fills in `design-system.md` there from the code, and brand and voice go to you as questions | [design-system](design-system.md), [project-initialization](../workflows/project-initialization.md) step 3 |

## Changing or adding a context file

1. **A new project decision** gets a row in its rule file's Project decisions table and in the context file it names, with the rule file in the Rules column.
2. **Keep the shared parts:** the frontmatter (`name`, `description`, `status`, `maintained_by`, `last_updated`), the How to fill it in section, and the Value, Source and Rules columns.
3. **A new file** also needs a row in:
   - this README;
   - the table in step 3 of [project-initialization](../workflows/project-initialization.md);
   - the "Where to read next" table in [project-overview](project-overview.md);
   - the Project decisions table in [the rules README](../rules/README.md), if it holds rule decisions.
4. **Change templates here, in the scaffold.** Projects that already use them pick up the change by hand, as above.
