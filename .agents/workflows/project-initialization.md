---
name: project-initialization
description: Sets up a repository for this agent workflow - surveys an existing Laravel app or scaffolds a new one, fills in every .agents/context file from facts and the user's decisions, puts tooling, CI and the test base in place, and merges it all through one reviewed pull request.
track: Setup
roles: [orchestrator, software-architect, product-manager, database-engineer, backend-engineer, devops-engineer, test-engineer, technical-writer, code-reviewer, security-reviewer]
---

# Project initialisation

Gets a repository ready for the other workflows. Every rule file defers project-specific choices to `.agents/context/`, so until those files are filled in, agents can only raise questions. This workflow fills them in, from the code where there is code, and from the user's decisions where there isn't.

**Use for.**

- Starting to use these agents on an existing Laravel application.
- Starting a new Laravel application, in an empty repository or from an unmodified Laravel skeleton.

**Not for.**

- Changing a decision already recorded: use [architecture-design](architecture-design.md), with the design-architecture prompt.
- Working out what the product is: [product-discovery](product-discovery.md), with the discover-product prompt. Run it first if nobody can say yet what the product is and who it's for.

## Route

```text
intake → survey → context draft → the user's decisions, in two rounds ........ G1
→ (new app or unmodified skeleton: scaffold and baseline) → tooling and CI → test base → docs
→ review .................................................................... G4
→ the user approves → merge
```

## Throughout

- The orchestrator runs this workflow. It records every handoff, question, decision and approval in `status.md`, and checks each output against the role's "Done when" list and the template's "Checks before handoff".
- The gates are the Setup track's, as `orchestrator.md` defines them under "Gates on each track": G1 after the user's decisions, and G4 after review. The others are recorded as "N/A on this track".
- **Roles get this workflow's inputs and outputs, not their usual ones.** Each step below names what the role reads and writes. When the orchestrator starts a role, it gives the role that step, and says that the step replaces the role file's usual inputs and output. A role's rules, ground rules and boundaries still apply.
- Each role reads its core rule files always, and its area rule files only when the step touches their area ([rules README](../rules/README.md#which-rules-each-role-follows)). For the context draft, the Rules column of each context row says which rule needs it.
- Missing or conflicting information becomes a `Q-n`, with the context file and row it settles. Nobody fills the gap with a guess: a context file states only facts found in the repository, with their source, or decisions the user made.
- **Outputs of steps 5 to 8.** backend-engineer and database-engineer write their sections of `implementation.md` from `.agents/templates/engineering/implementation-report.md`, and devops-engineer its Tooling and CI section: what each built, the files, the rules it applied and the checks it ran. test-engineer writes `test-report.md` (Part A of `.agents/templates/qa/test-execution-report.md`), and technical-writer writes `docs.md` from `.agents/templates/release/docs-report.md`. The reviewers in step 9 review the branch against these, `architecture-design.md` and the decisions in `status.md`. For an existing app, where step 5 is skipped, they are written for whatever steps 6 to 8 change.
- **Meet the review's checks while building.** Before building, each role in steps 5 to 8 reads the checklists its reviewers will use for what it touches: [code-review](../checklists/code-review.md) and its area table, [tenant-isolation](../checklists/tenant-isolation.md) and [security-review](../checklists/security-review.md). The review still runs independently in step 9.
- Everything is committed on the branch `chore/<work-item-id>`, the work item folder included, and merges through one pull request at the end ([runtime README](../runtime/README.md#where-work-items-live)).
- Ask the user before irreversible or outward-facing actions, using the [approval procedure](../skills/request-approval/SKILL.md#actions-that-need-approval). Ask before creating remote repositories, changing repository settings or provisioning paid services.

## Steps

### 1. Intake (orchestrator)

- Create the branch `chore/<work-item-id>` (orchestrator.md, Branches), the work item folder and `status.md` from [.agents/templates/orchestration/work-item-status.md](../templates/orchestration/work-item-status.md), with track Setup.
- If the repository has no commit yet, there is no default branch for the setup's pull request to merge into. With the user's approval, create it with an empty first commit, `git commit --allow-empty -m "chore: initial commit"`, the one commit `git.1` allows on the default branch. Then create the branch.
- If the scaffold install isn't committed yet (`.agents/`, the changes to `AGENTS.md` and `CLAUDE.md`, and the skill copies in `.claude/skills/`), commit it as the first commit on this branch, `chore(<work-item-id>): install the .agents scaffold`, before anything else changes. It reaches the default branch with the setup's pull request (`git.1`).
- Decide which case applies, and record it with the evidence:

  | Case | How to tell |
  | --- | --- |
  | Existing app | `composer.json` requires `laravel/framework`, and the app has code of its own: models other than `User`, controllers other than the base `Controller`, routes other than the welcome page, or migrations other than Laravel's default ones |
  | Unmodified skeleton | `composer.json` requires `laravel/framework`, but nothing beyond what a fresh Laravel install creates |
  | New app | There is no `composer.json` |

  An unmodified skeleton is treated as a new app in step 5: its defaults weren't chosen by anyone, so they are confirmed with the user rather than recorded as facts.
- If nobody has said what the product is and who it's for, and no approved PRD exists, stop. Suggest running [product-discovery](product-discovery.md) first, through the discover-product prompt. Continue only if the user says to, and then raise "what the product is" as the first `Q-n`.

### 2. Survey (software-architect)

- **Reads:** the repository, following [survey-laravel-project](../skills/survey-laravel-project/SKILL.md), and the user's answers in `status.md`.
- **Writes:** the Current state section of `architecture-design.md`, from `.agents/templates/architecture/architecture-design.md`. The template's Checks before handoff apply here to the sections this step writes; the rest of the file is filled in step 4, if ADRs are written. Add rows to its tables for any kind of fact the survey finds:
  - PHP and Laravel versions;
  - packages and their versions;
  - directory structure and existing patterns;
  - tests, CI and environments;
  - whether `AGENTS.md` or `CLAUDE.md` holds a `<laravel-boost-guidelines>` block, and whether `composer.json` requires `laravel/boost`;
  - for an existing app, the tenancy plumbing it already has, as step 5 lists it, and each gap. Each gap becomes a `Q-n`: an existing app's plumbing is changed only through its own work item, after setup.
- Give the file or command each fact comes from. For a new app, record that there is no code yet.
- Run the test suite only after checking that it uses a test database separate from any shared one (`phpunit.xml`, and no cached config). Don't copy secret values from `.env`, or from command output, into any file.

### 3. Context draft (software-architect, product-manager, technical-writer)

- **Reads:** the survey, the user's answers, and the approved `brief.md` and `findings.md` if [product-discovery](product-discovery.md) was done.
- **Writes:** every file in `.agents/context/`, following [fill-context](../skills/fill-context/SKILL.md). Each file is a template (`status: template`): fill it in place, keeping its sections and columns, and set its `status` to `draft`.

Each file is drafted by the role below. Where its usual maintainer (`maintained_by`) isn't part of this workflow, another role drafts it, and its maintainer takes it over afterwards.

| File | Holds | Drafted by |
| --- | --- | --- |
| `project-overview.md` | What the product is, who it is for, where it stands | technical-writer, from product-manager's answers |
| `product-context.md` | Users, plans, product rules and obligations | product-manager |
| `architecture-context.md` | Structural decisions and conventions | software-architect |
| `technology-stack.md` | Versions, packages, drivers, services, environments | software-architect; devops-engineer confirms the environments in step 6 |
| `domain-glossary.md` | Domain terms | product-manager for product terms, software-architect for technical ones |
| `domain-map.md` | Modules, what each owns, dependencies, central and tenant-owned models | software-architect |
| `repository-map.md` | Directories and namespaces | software-architect; devops-engineer confirms the CI and hosting rows in step 6 |
| `current-release.md` | Version scheme, current version, freeze periods | software-architect, from tags and the changelog (release-manager isn't part of setup) |
| `known-constraints.md` | Budgets, thresholds, time limits, compliance obligations | software-architect for technical limits, product-manager for obligations to customers |
| `decision-index.md` | Accepted ADRs | software-architect |
| `documentation-index.md` | Where each kind of document lives | technical-writer. It is filled in here, once; step 8 adds what it writes |
| `design-system.md` | Brand, design tokens, layouts, shared components, UI patterns, voice and tone | software-architect, from the frontend code (ui-ux-designer isn't part of setup) |

Roles that write the same file run one after the other. Every Project decisions entry in the rule files (`.agents/rules/README.md`, Project decisions) gets a value with its source, or a `Q-n`.

**Areas not used yet.** Before raising questions row by row, the orchestrator asks the user once which optional areas the product uses now: billing, AI, realtime, an API for other clients, webhooks and other integrations, an admin panel (Filament), file uploads. For each area the user says isn't used yet, every row that serves only that area is written `N/A: not used yet`, with the user's answer as its source, and gets no `Q-n`. The first work item that uses the area fills those rows in ([fill-context](../skills/fill-context/SKILL.md)), and asks the user then.

**Personal data in logs.** The personal data inventory in `known-constraints.md` includes the logs: `observability.2` puts the user ID and tenant ID in every log entry.

Commit the drafts and the work item folder on the branch.

### 4. The user's decisions

- **Round 1, the root decisions.** The orchestrator brings the user the questions most other answers depend on: what the product is and who it's for, the tenancy model, where the user model and the tenant model live, and the stack (Laravel and PHP versions, database, frontend, hosting). These are asked first, alone. Root decisions the user gave up front were written into the drafts in step 3, with the user as their source: round 1 shows them back for confirmation, and asks only the rest.
- **Round 2, the rest,** grouped by the context file each `Q-n` settles. Leave out questions that round 1 has answered.
- **ADRs.** software-architect writes an ADR from `.agents/templates/architecture/adr.md`, in this work item's `architecture-design.md`, for each decision the rules mark "(ADR)" that applies to the product (a decision written `N/A: not used yet`, or left at its rule's `Default:` with nothing yet using it, needs none), and for any other decision the user asks to compare options for ([rules README](../rules/README.md#project-decisions)). They aren't a separate work item, and the user decides each one.
- **Laravel Boost.** If the survey found a `<laravel-boost-guidelines>` block, or this is a new app (a new Laravel app ships one, which step 5 merges in), ask once, in round 2, whether to use Laravel Boost. If `laravel/boost` isn't installed and the user doesn't want it, record that in `technology-stack.md`: agents then skip the block's instructions that need Boost's tools, and follow the rest where `.agents/` says nothing (`AGENTS.md`, Which instruction wins). Installing it is a development-only tool, recorded in `technology-stack.md`.
- Each decision is written into its context file, with the user as its source. A decision the user defers stays as an open `Q-n`.
- **Threat model.** The tenancy plumbing step 5 builds decides how tenants are isolated, so `security.23` applies. software-architect writes `threat-model.md` from `.agents/templates/architecture/threat-model.md` with the ADRs, and security-reviewer, started as a separate agent, reviews it before step 5 begins. For an existing app, it covers the plumbing the survey found.

**Gate G1. The orchestrator checks:** every root decision is answered, and every other `Q-n` is answered or deferred by the user.

### 5. Scaffold and baseline (backend-engineer, database-engineer for migrations; new app or unmodified skeleton only)

For a **new app**, create the application without overwriting anything the repository already holds:

1. Create it in a temporary folder outside the repository, on the Laravel version the user decided, with the installer or `composer create-project`.
2. Move its files into the repository. Never overwrite `.agents/`, `.git`, `AGENTS.md`, `CLAUDE.md` or the repository's `README.md`. Merge `.gitignore`, keeping both sets of lines.
3. If Laravel created its own `AGENTS.md` or `CLAUDE.md`, merge each into the repository's file, with the user's approval: keep the repository's text first, then add Laravel's `<laravel-boost-guidelines>` block after it, as `.agents/scripts/install.php` does. Laravel Boost rewrites only that block, so the order holds.
4. Delete the temporary folder.

For a new app and an unmodified skeleton alike:

- Install only runtime packages with an accepted ADR (`architecture.11`). A development-only tool needs a line in `technology-stack.md` instead.
- Apply the baseline the rules require:
  - strict models (`database.14`);
  - UTC (`database.11`);
  - `config()` instead of `env()` outside config files (`coding-standards.9`);
  - the agreed directory structure (`repository-map.md`);
  - a request ID on every request and in every log entry, with the tenant ID and user ID (`observability.2`, `observability.3`);
  - somewhere for guests to go: authenticated routes need the login route they redirect to, from the starter kit the user chose, or a recorded decision such as returning 401 (`authentication.md`). Without one, the `auth` middleware's redirect to `route('login')` fails.
- Build the tenancy plumbing for the recorded tenancy model, in the shared area (`domain-boundaries.2`), with database-engineer writing its migrations, and the user and tenant models where step 4 decided. Unless the user decided otherwise, the skeleton's `App\Models\User` stays where it is, the tenant model goes beside it, and `repository-map.md` lists `app/Models` as part of the shared area. For a single database:
  - the tenant model, and the tenant key on tenant-owned tables (`tenancy.1`);
  - the current-tenant context, set fresh at the start of every request and job and cleared after it (`tenancy.24`);
  - one scoping mechanism, a global scope and trait, that fails closed with no tenant (`tenancy.4`, `tenancy.21`), and fills the tenant key on create (`tenancy.10`);
  - the middleware that resolves the tenant, and restoring it in queued jobs before they run;
  - tenant IDs in cache and rate-limiter keys (`tenancy.13`).

  For a database or schema per tenant, the scope is replaced by the connection switch, with central and tenant migrations in separate directories and central models pinned to the central connection (`tenancy.22`, `tenancy.23`); the context, the middleware, job restoration and the keys are the same. The middleware verifies the user's membership before it sets the tenant (`tenancy.2`, `tenancy.3`). With a tenancy package, all of this is its configuration instead, as `technology-stack.md` records it.

### 6. Tooling and CI (devops-engineer)

Set up:

- the formatter, and the static analysis tool and level the user decided in `technology-stack.md` (`coding-standards.2`). If the user decided on none, record that: `coding-standards.2` then has nothing to run, and the checks `testing.12` asks for are made with architecture tests;
- the test suite in CI, blocking merges on failure (`testing.13`). With no CI service yet, record in `technology-stack.md` the local command that stands in for CI, such as a `composer ci` script running every check: G4 then needs its result on the reviewed commit, recorded with the commit's hash in `status.md`;
- `composer audit`, and `npm audit` where Node is used (`security.22`). `npm audit` needs a lock file, which the Laravel skeleton doesn't ship: create one with `npm install --package-lock-only --ignore-scripts`, which uses the network, and commit it;
- `.env.example` listing every variable the app needs in some environment, including each one the setup adds. Variables for drivers the app doesn't use can stay out.

Confirm the environment rows of `technology-stack.md` and the CI and hosting rows of `repository-map.md`. Branch protection and repository settings are outside the repository: the user sets them, or approves each change.

### 7. Test base (test-engineer)

- Base test case with `Http::preventStrayRequests()` (`testing.5`), and the test-database guard: it checks the connection's database is the recorded test database before any test runs, and the test command clears the config cache first (`testing.17`, Critical).
- Helpers for tests with two tenants (`tenancy.20`), using the plumbing from step 5, or an existing app's own, and tests that the scope fails closed and that tenant state doesn't leak between jobs (`tenancy.4`, `tenancy.24`).
- Architecture tests for the rules that can be checked mechanically, with the tool `technology-stack.md` records (`testing.12`). With no Pest and no static analysis, they are plain tests in the project's test framework that read the source files and the route list.
- The tenancy checks come from a sweep, not from a list of known cases: go through the installed framework's Eloquent builder, model and relation classes, list every public method that drops global scopes or skips model events, record the list with the Laravel version in `implementation.md`, and give each method a check or a reason it needs none (`tenancy.5`, `tenancy.10`). Reviewers check the sweep against the framework.

### 8. Docs (technical-writer)

- Write the setup steps in the README, and run every command in them (`documentation.9`). For an unmodified skeleton, Laravel's own README is replaced with the project's; only step 5 forbids overwriting a README the repository already had.
- Create the changelog in the format `current-release.md` records, with the setup's user-visible changes under Unreleased, if there isn't one yet.
- Fill in the Commands table in `AGENTS.md` at the repository root, from `technology-stack.md`, and run every command in it (`documentation.9`).
- Add to `documentation-index.md` the documents this step wrote.

### 9. Review (code-reviewer, security-reviewer)

- Push the branch and open a pull request, with the user's approval or under a standing approval. Wait for CI on the pushed commit.
- code-reviewer reviews the scaffold, tooling, CI and docs with [code-review](code-review.md).
- security-reviewer reviews the CI, secrets handling, the tenancy plumbing and production settings. Where no production environment exists yet, it reviews the settings as the config files and `.env.example` will apply them, and marks the rest N/A with that reason.
- The Setup track has no `requirements.md`, `architecture.md` or `tasks.md`. The reviewers read `implementation.md`, `architecture-design.md` and the decisions in `status.md` instead. A checklist section that nothing in the setup touches, such as billing or AI, is marked N/A once, with its reason ([run-checklist](../skills/run-checklist/SKILL.md)).

**Gate G4. The orchestrator checks,** as `orchestrator.md` defines G4: `code-review.md` is Approve on the head commit (record-only commits after it don't count, as `orchestrator.md`'s G4 says); no open Critical or High finding; every Medium verified or accepted by the user; CI green on that commit.

### 10. The user's approval, and merge

- The user approves the context files and the setup. Record it in `status.md`, and set each context file's `status` to `approved`.
- Run `php .agents/scripts/check-agents.php --setup` and record its output in `status.md`. Apart from approving the context files, each item it lists is recorded as an open `Q-n`. Work it still lists, such as a context file to fill in or the Commands table, goes back to its step, and then needs the review in step 9 again: after G4, only record-only commits are made (`orchestrator.md`, G4).
- Before merging, record the user's approval of the merge in `status.md`, set Active session back to none and Next to the merge, and commit. That is the work item's last commit: nothing is committed to the default branch directly (`git.1`).
- Merge the pull request with the user's approval (`git.9`, `git.10`). The merge commit and the CI result on the default branch are recorded by the first release, in its release pull request ([runtime README](../runtime/README.md#where-work-items-live)). From then on, every new branch starts from a default branch whose context is filled in.

## Done when

- Every context file is filled in, with no `status: template` left, and every Project decisions entry has a value or an open `Q-n`.
- For a new app: the app installs, the suite passes, and CI is green.
- For an existing app: every fact in the context files has a source in the repository, or in a command's output named with it.
- The setup steps in the README have been run and work.
- `php .agents/scripts/check-agents.php --setup` was run, and everything it lists is done or an open `Q-n`.
- The setup's pull request is merged.

## Related

- Templates: `.agents/templates/architecture/architecture-design.md`, `.agents/templates/architecture/adr.md`
- Skills: [survey-laravel-project](../skills/survey-laravel-project/SKILL.md), [fill-context](../skills/fill-context/SKILL.md)
- Rules: `architecture.11`, `documentation.8`, `tenancy.1`, `tenancy.4`, `tenancy.10`, `tenancy.13`, `tenancy.20`, `tenancy.21`, `tenancy.24`, `observability.2`, `observability.3`, `testing.5`, `testing.12`, `testing.13`, `testing.17`, `security.22`, `git.10`
- Checklist: `.agents/checklists/definition-of-ready.md`
- Prompt: `.agents/prompts/initialize-project.md`
