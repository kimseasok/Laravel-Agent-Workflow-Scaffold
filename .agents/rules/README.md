# Rules

This folder holds the project rules: the standards every change to the Laravel application must meet. The [roles](../roles/README.md) say who does what. These rules say how it must be done, and they override any default in a role file.

Each file covers one concern, such as tenancy, billing or deployment. Every rule has an ID, so engineers can follow it, reviewers can cite it in a finding, and the orchestrator can check it at a gate.

## Rules at a glance

| # | File | Covers | Rules |
| --- | --- | --- | --- |
| 1 | [architecture](architecture.md) | Layers, where business logic lives, which way dependencies point, approving architectural change, Octane | 15 |
| 2 | [coding-standards](coding-standards.md) | Formatting, static analysis, typing, naming, errors, debugging leftovers, dependencies | 19 |
| 3 | [domain-boundaries](domain-boundaries.md) | Which module owns what, each module's public API, how modules may depend on and talk to each other | 15 |
| 4 | [tenancy](tenancy.md) | Keeping each tenant's data, files, jobs, caches, search, messages and AI context apart, in a single database or one per tenant; identifying the tenant before route binding; exporting and restoring one tenant | 27 |
| 5 | [authentication](authentication.md) | Passwords, sessions, route authentication, MFA, API tokens, invitations and email changes, SSO, impersonation, brute-force and abuse protection | 24 |
| 6 | [authorization](authorization.md) | Policies, default deny, tenant-scoped roles and permissions, super admins, field-level access | 13 |
| 7 | [database](database.md) | Safe migrations, keys and indexes, types, money and time, strict models, transactions, personal data | 26 |
| 8 | [api](api.md) | Routing, resources, errors, pagination, versioning, idempotency, backward compatibility | 13 |
| 9 | [events](events.md) | Naming, payloads, dispatching after commit, idempotent listeners, contracts between modules | 13 |
| 10 | [queues](queues.md) | Idempotent jobs, retries, timeouts, uniqueness, tenant context, scheduled tasks, workers | 20 |
| 11 | [realtime](realtime.md) | Broadcasting, tenant-scoped channel names and authorization, small payloads, clients that cope with missed messages | 12 |
| 12 | [frontend](frontend.md) | UI design approval, Figma handoff, stack, shared components, states, accessibility, security and localisation | 18 |
| 13 | [filament](filament.md) | Panel access, policy-based authorization, tenant scoping, thin UI code, uploads, imports, exports, plugins | 17 |
| 14 | [integrations](integrations.md) | Provider clients, timeouts and retries, credentials, inbound and outbound webhooks, SSRF, testing without the network | 21 |
| 15 | [ai-safety](ai-safety.md) | What data may reach a model provider, prompt injection, untrusted output, tool permissions, human review, cost, evals | 21 |
| 16 | [billing](billing.md) | The provider as source of truth, verified webhooks, no card data, entitlements, money safety, idempotency | 20 |
| 17 | [security](security.md) | Data classification, secrets, production settings, input and output, HTTP protections, trusted hosts and proxies, masking production data, audit logs, dependencies and the supply chain, email, vulnerabilities | 30 |
| 18 | [testing](testing.md) | Tracing tests to acceptance criteria, required kinds of test, determinism, architecture tests, coverage, flaky tests | 17 |
| 19 | [observability](observability.md) | Structured logs with context, error reporting, health checks, metrics, monitoring scheduled tasks, alerts | 15 |
| 20 | [performance](performance.md) | Budgets, query discipline, pagination, tenant-safe caching, keeping slow work off the request, Octane | 17 |
| 21 | [documentation](documentation.md) | What gets documented and where, impact checks, ADRs, API specs, runbooks, changelog, retention, writing and comprehension | 19 |
| 22 | [git](git.md) | Branches, commits, pull requests, Git protection and prohibited files, which git actions need the user's approval | 12 |
| 23 | [deployment](deployment.md) | Promotion between environments, deploy steps, safe migrations, restarts, backups, rollback, post-deploy checks | 18 |
| 24 | [visual-modeling](visual-modeling.md) | Diagram triggers, notation, evidence, exemptions and implementation review | 7 |
| 25 | [diagram-quality](diagram-quality.md) | Layout, human-viewable previews, automated checks and visual sign-off | 5 |
| 26 | [project-planning](project-planning.md) | Backlog, delivery modes, capacity, sprints, reporting and evidence | 7 |

That is 441 rules in all. Tenancy, billing, realtime, Filament and AI each have their own file, so projects can apply them where relevant. How each one is implemented (package, provider, driver, version) is left to the project; see [Project decisions](#project-decisions).

## Which rules each role follows

Each file's `applies_to` frontmatter lists the roles that must follow it. A role doesn't read all of them on every task:

- **Core files:** read before every task.
- **Area files:** read before a task that touches the area, as the next table says. When unsure whether a task touches an area, read the file.

`tenancy` and `security` are core for every role that builds, tests or reviews code, because a slip in either is the costliest kind of finding.

| Role | Core: every task | Area: when the task touches it |
| --- | --- | --- |
| [Orchestrator](../roles/orchestrator.md) | git | frontend, visual-modeling, diagram-quality, project-planning |
| [Product Manager](../roles/product-manager.md) | None | ai-safety, billing, project-planning |
| [Business Analyst](../roles/business-analyst.md) | authorization | ai-safety, billing, performance, visual-modeling, diagram-quality, project-planning |
| [Software Architect](../roles/software-architect.md) | architecture, domain-boundaries, tenancy, security, documentation | ai-safety, api, authentication, authorization, billing, database, events, filament, integrations, observability, performance, queues, realtime, visual-modeling, diagram-quality |
| [Engineering Planner](../roles/engineering-planner.md) | architecture, domain-boundaries, tenancy | frontend, visual-modeling, diagram-quality, project-planning |
| [UI/UX Designer](../roles/ui-ux-designer.md) | frontend | visual-modeling, diagram-quality |
| [Database Engineer](../roles/database-engineer.md) | database, tenancy, security, coding-standards, testing, git | architecture, deployment, documentation, domain-boundaries, performance, visual-modeling, diagram-quality |
| [Backend Engineer](../roles/backend-engineer.md) | architecture, coding-standards, tenancy, security, testing, git | Every other file, by area |
| [Frontend Engineer](../roles/frontend-engineer.md) | frontend, coding-standards, tenancy, security, testing, git | ai-safety, architecture, authentication, authorization, billing, documentation, domain-boundaries, filament, performance, realtime |
| [Integration Engineer](../roles/integration-engineer.md) | integrations, coding-standards, tenancy, security, testing, git | api, architecture, authentication, authorization, billing, deployment, documentation, domain-boundaries, events, observability, performance, queues |
| [AI Engineer](../roles/ai-engineer.md) | ai-safety, coding-standards, tenancy, security, testing, git | architecture, authorization, documentation, domain-boundaries, events, observability, performance, queues |
| [Test Engineer](../roles/test-engineer.md) | testing, authorization, coding-standards, tenancy, security, git | ai-safety, api, authentication, billing, database, events, filament, frontend, integrations, queues, realtime, visual-modeling, diagram-quality |
| [Code Reviewer](../roles/code-reviewer.md) | architecture, coding-standards, tenancy, security, testing, git | Every other file, by area |
| [Security Reviewer](../roles/security-reviewer.md) | security, tenancy, authentication, authorization | ai-safety, api, billing, database, deployment, filament, frontend, integrations, realtime |
| [QA Engineer](../roles/qa-engineer.md) | testing, tenancy, security, authorization | ai-safety, authentication, billing, filament, frontend |
| [DevOps Engineer](../roles/devops-engineer.md) | deployment, observability, tenancy, security, git | billing, coding-standards, database, documentation, filament, integrations, performance, queues, realtime, testing, visual-modeling, diagram-quality |
| [Technical Writer](../roles/technical-writer.md) | documentation, git | api, observability, visual-modeling, diagram-quality, project-planning |
| [Release Manager](../roles/release-manager.md) | deployment, documentation, git | billing, database, observability, security, project-planning |

A role reads an area file only if the file's `applies_to` lists the role. Read it when the task touches:

| Area file | The task touches |
| --- | --- |
| ai-safety | A model call, prompt, retrieval, embedding or AI tool |
| api | An API endpoint, resource, API contract or API token |
| architecture | A new class kind, layer or module, an action, a new dependency or version upgrade, a feature flag, Octane |
| authentication | Login, registration, passwords, sessions, MFA, tokens, invitations, email changes, SSO, impersonation |
| authorization | A route, policy, gate, role or permission, or any new entry point |
| billing | Plans, subscriptions, payments, entitlements or billing webhooks |
| coding-standards | Any PHP or JavaScript code |
| database | A migration, model, relationship, query, transaction, data fix or personal data column |
| deployment | A deploy, env var, production migration, backup, restore or rollback |
| documentation | Docs, ADRs, runbooks, the changelog or `.agents/context/` |
| domain-boundaries | More than one module, a new module, or a call or event between modules |
| events | An event or listener |
| filament | A Filament panel, resource, page, action, import or export |
| frontend | Customer-facing UI: Blade, Livewire, Inertia, JavaScript or CSS |
| git | Branches, commits or pull requests |
| integrations | A provider client, inbound or outbound webhook, or a request to a user-supplied URL |
| observability | Logging, error handling, health checks, monitoring or alerts |
| performance | Queries on growing tables, caching, hot paths, quotas or Octane |
| project-planning | Shared project plans, linked delivery work, sprint forecasts or status reports |
| queues | A job, scheduled task, queue or worker setting |
| realtime | Broadcasting, channels or client listeners |
| security | Always core where listed |
| tenancy | Always core where listed |
| testing | Tests, or the test setup and CI |
| diagram-quality | Creating, publishing or reviewing any diagram or preview |
| visual-modeling | Scope, design, planning or review of changed behavior, data, interfaces, screens or deployment topology |

## How a rule file is laid out

Every rule file has the same parts, in this order:

| Part | What it says |
| --- | --- |
| Frontmatter | `name` (matches the file name), a one-line `description`, and `applies_to` (the roles that must follow it) |
| Title and purpose | One sentence on what the file is for |
| How to read these rules | What MUST and SHOULD mean, and how to cite a rule |
| Severity of violations | The default severity of a broken rule, and what makes it worse |
| Project decisions | The choices the file leaves to the project, and the `.agents/context/` file where each is recorded |
| Rules | The numbered rules, grouped under headings |
| How to check | Concrete checks a reviewer can run, such as commands, searches and tests |
| Related | Other rule files, checklists and templates on the same topic |

### Reading a rule

- **MUST** and **MUST NOT** are mandatory. Breaking one is a finding.
- **SHOULD** is the default. A role may deviate only with a reason recorded in the work item's `status.md` or in an ADR.
- **Neither:** a rule with neither MUST nor SHOULD is a MUST.
- **IDs** are `<file>.<number>`, for example `tenancy.9` or `billing.4`. They don't clash with finding IDs such as `SEC-n`.
- **Citing.** A finding names the rule it breaks, for example "CR-3: breaks `tenancy.9`".

### Severity

The rules use the same Critical, High, Medium and Low scale as the roles (see [orchestrator.md](../roles/orchestrator.md)):

- Each file states its default severity, and the cases that raise it. For example, any path that lets one tenant read another tenant's data is Critical (`tenancy.md`).
- A severity marked on a rule itself, such as *(High.)*, overrides the file's default.
- Critical and High block release. A Medium needs a verified fix or acceptance by the user.

## Project decisions

Nothing in the rules hard-codes this project's stack. The Laravel version, tenancy package, billing provider, broadcasting driver, Filament version, test framework, AI provider and hosting are not fixed here. Each file lists the choices it depends on in its Project decisions table, and names the context file where each choice is recorded:

| Context file | Holds decisions for |
| --- | --- |
| `.agents/context/technology-stack.md` | architecture, coding-standards, domain-boundaries, tenancy, authentication, authorization, database, queues, realtime, frontend, filament, integrations, ai-safety, billing, security, testing, observability, performance, deployment |
| `.agents/context/architecture-context.md` | architecture, domain-boundaries, tenancy, authentication, authorization, database, api, events, queues, filament, integrations, billing, security, deployment |
| `.agents/context/known-constraints.md` | tenancy, authentication, database, queues, frontend, ai-safety, billing, security, testing, observability, performance, deployment |
| `.agents/context/project-overview.md` | project-planning |
| `.agents/context/product-context.md` | authentication, database, api, realtime, frontend, integrations, ai-safety, billing |
| `.agents/context/repository-map.md` | architecture, domain-boundaries, git |
| `.agents/context/current-release.md` | git, deployment |
| `.agents/context/documentation-index.md` | api, documentation |
| `.agents/context/domain-glossary.md` | tenancy, authorization |
| `.agents/context/domain-map.md` | domain-boundaries, tenancy |
| `.agents/context/design-system.md` | frontend |

When a decision a role needs is not recorded, the role MUST NOT make it in code. It raises a `Q-n` in `status.md`, and the orchestrator brings it to the user.

A decision marked "(ADR)" is costly to change later, so it is made through an ADR ([adr template](../templates/architecture/adr.md)): software-architect compares the options, the user decides, and the context file records the value with the ADR as its source. At setup, project-initialization step 4 writes one for each marked decision that applies. A decision written `N/A: not used yet`, or left at its rule's `Default:` while nothing uses it yet, needs none until the first work item that uses its area or departs from the default.

`technology-stack.md` and `architecture-context.md` hold the most decisions, so filling them in first unblocks the most work.

### Defaults to confirm

A few rules set a default rather than a universal practice. Each holds until the user records something different:

| Default | Rule | Change it in |
| --- | --- | --- |
| One action class per business operation | `architecture.4` | `architecture-context.md` |
| Money as integer minor units plus an ISO 4217 currency code | `database.10` | an ADR (for example, to use `decimal`) |
| Application timezone is UTC | `database.11` | this rule |
| Another tenant's record returns 404, not 403 | `tenancy.9` | this rule |
| MFA required for central admins | `authentication.10` | this rule (MFA for other users is a recorded decision) |
| Four data classes: Public, Internal, Confidential, Restricted | `security.1` | this rule |
| Accessibility target is WCAG 2.2 AA | `frontend.md` decisions | `known-constraints.md` |
| Branches named `<type>/<work-item-id>` | `git.1` | this rule |
| Conventional Commits | `git.4` | `repository-map.md` |

## How the rules fit with the rest of `.agents/`

- **Rules override the defaults in role files.** Where a role file and a rule disagree, follow the rule.
- **Recorded decisions fill the gaps.** Where a rule defers to a decision recorded in `.agents/context/` or an ADR, the recorded decision applies.
- **Conflicts are questions.** If two rules conflict, or a rule conflicts with a recorded decision, don't choose one. Raise a `Q-n`.
- **Checklists and templates** in `.agents/checklists/` and `.agents/templates/` turn these rules into review steps and document outlines. Each rule file's Related section names the ones it uses.

## Using the rules

- **Building:** before starting a task, read your role's core files, and the area files for every area the task touches ([Which rules each role follows](#which-rules-each-role-follows)).
- **Reviewing:** work through the How to check section of each file the change touches, and cite rule IDs in findings.
- **Deviating:** a SHOULD may be skipped with a reason recorded in `status.md` or an ADR. A MUST may not be skipped; if it does not fit, raise a `Q-n` to change the rule.

## Changing the rules

To change a rule:

1. Edit it in place, keeping its ID.
   Long rules may use labelled sub-bullets to separate invariants, mechanisms and tests without creating new IDs or changing their meaning.
2. Never renumber or reuse an ID, because earlier findings cite them. To drop a rule, keep its ID and replace the text with *Retired*, the date and the reason.
3. A new rule takes the next unused number in its file, even if it sits under an earlier heading.
4. If the rule depends on a project choice, add a row to the file's Project decisions table.
5. Update the count in the table at the top of this README.

To add a rule file:

1. Give it the same parts as the others, with the frontmatter `name` matching the file name.
2. List in `applies_to` every role that must follow it.
3. Add it to both tables in this README.
4. Add it to the Related section of the files that cover neighbouring topics.
