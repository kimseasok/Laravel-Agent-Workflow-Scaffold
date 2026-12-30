# Register

Every file in `.agents/`, with what it is for and how it connects to the rest. Use it to find where something is defined. The folder READMEs explain how to use each kind of file; this register only lists them.

The tables between the "generated" markers are built from each file's own frontmatter and its folder's README by [build-register.php](scripts/build-register.php). When you add, rename or remove a file, update its folder's README, then run `php .agents/scripts/build-register.php`. Everything outside the markers is written by hand.

## Totals

<!-- generated: totals -->
| Folder | Files | Contents |
| --- | --- | --- |
| [roles/](roles/README.md) | 18 | One per role, from orchestrator to release-manager |
| [rules/](rules/README.md) | 26 | 441 numbered rules, cited as `<file>.<n>` |
| [templates/](templates/README.md) | 35 | In 8 folders: architecture, design, engineering, operations, orchestration, product, qa, release |
| [workflows/](workflows/README.md) | 19 | Routes from request to production, and the stages inside them |
| [checklists/](checklists/README.md) | 21 | 481 items |
| [prompts/](prompts/README.md) | 27 | Text to paste into a new agent session |
| [context/](context/README.md) | 12 | The project's facts and decisions, holding all 140 rule decisions |
| [skills/](skills/README.md) | 19 | Procedures, one `SKILL.md` each |
| [runtime/](runtime/README.md) | - | Work item folders, created as work starts. Not counted, so that the register doesn't change with every work item |
| [scripts/](scripts/README.md) | 17 | Scripts that install, check and maintain `.agents/`, run with PHP: build-register.php, check-agents.php, check-docs.php, check-ui.php, check-writing.php, git-guard.php, gitlab-api.php, gitlab.php, install.php, lib.php, project-plan.php, render-diagrams.php, sync-skills.php, test-scripts.php, test-workflows.php, upgrade.php, validate-diagrams.php |
<!-- end generated: totals -->

Each folder also has a `README.md`. At the top level, [README.md](README.md) is the entry point and this file is the register. Outside `.agents/`, [AGENTS.md](../AGENTS.md) at the repository root is what agents read first, and it points them here. [CLAUDE.md](../CLAUDE.md) only imports `AGENTS.md`, for Claude Code.

<!-- generated: tables -->
## Roles

| File | Responsible for | Produces |
| --- | --- | --- |
| [orchestrator.md](roles/orchestrator.md) | Routing each request through the roles, enforcing gates, escalating to you | `status.md` |
| [product-manager.md](roles/product-manager.md) | Problem, users, goals, success metrics, scope | `brief.md` |
| [business-analyst.md](roles/business-analyst.md) | User stories, acceptance criteria, business rules, permissions, data, edge cases | `requirements.md` |
| [software-architect.md](roles/software-architect.md) | How the change fits the existing app; decisions recorded as ADRs | `architecture.md` |
| [engineering-planner.md](roles/engineering-planner.md) | Small, ordered tasks with one owner each; checks every acceptance criterion is covered | `tasks.md` |
| [ui-ux-designer.md](roles/ui-ux-designer.md) | Flows, screens, states, accessibility and Figma handoff | `design.md` or a separate read-only review report |
| [database-engineer.md](roles/database-engineer.md) | Migrations, indexes, models, factories, seeders, backfills | Code, plus a section in `implementation.md` |
| [backend-engineer.md](roles/backend-engineer.md) | Routes, validation, authorization, business logic, jobs, API responses | Code, plus a section in `implementation.md` |
| [frontend-engineer.md](roles/frontend-engineer.md) | The UI from `design.md`, on the project's Blade, Livewire or Inertia stack | Code, plus a section in `implementation.md` |
| [integration-engineer.md](roles/integration-engineer.md) | Third-party APIs, webhooks, external providers | Code, plus a section in `implementation.md` |
| [ai-engineer.md](roles/ai-engineer.md) | Model calls, prompts, output validation, evals, cost | Code, plus a section in `implementation.md` |
| [test-engineer.md](roles/test-engineer.md) | Automated tests that prove every acceptance criterion | Tests, plus `test-report.md` |
| [code-reviewer.md](roles/code-reviewer.md) | Correctness and maintainability review of every change | `code-review.md` |
| [security-reviewer.md](roles/security-reviewer.md) | Vulnerability review and dependency audit | `security-review.md` |
| [qa-engineer.md](roles/qa-engineer.md) | Checking the running app against every acceptance criterion and role | `qa-report.md` |
| [devops-engineer.md](roles/devops-engineer.md) | CI, environments, deployment, queue workers, scheduler | CI and infrastructure changes, plus `deployment.md` |
| [technical-writer.md](roles/technical-writer.md) | Docs for developers, API consumers, operators and end users | Docs, plus `docs.md` |
| [release-manager.md](roles/release-manager.md) | Readiness check, go/no-go, deploy coordination, post-release checks | `release.md` |

## Rules

| File | Covers | Rules | Roles that follow it |
| --- | --- | --- | --- |
| [ai-safety.md](rules/ai-safety.md) | How AI model features are built and governed | 21 | 10 |
| [api.md](rules/api.md) | How HTTP APIs are designed, versioned, secured and documented | 13 | 7 |
| [architecture.md](rules/architecture.md) | How the application is structured | 15 | 8 |
| [authentication.md](rules/authentication.md) | How users and API clients prove who they are | 24 | 8 |
| [authorization.md](rules/authorization.md) | How the application decides what an authenticated user may do | 13 | 10 |
| [billing.md](rules/billing.md) | How subscriptions, plans, entitlements, usage, payments, invoices and refunds are handled | 20 | 12 |
| [coding-standards.md](rules/coding-standards.md) | How PHP and frontend code is written | 19 | 8 |
| [database.md](rules/database.md) | How the schema, migrations, Eloquent models and data are designed and changed | 26 | 8 |
| [deployment.md](rules/deployment.md) | How changes reach each environment | 18 | 7 |
| [diagram-quality.md](rules/diagram-quality.md) | Readable diagrams, preview delivery, automatic geometry checks and independent visual review | 5 | 10 |
| [documentation.md](rules/documentation.md) | What must be documented, where it lives, and how it stays true | 19 | 10 |
| [domain-boundaries.md](rules/domain-boundaries.md) | How domain modules are defined, what each module exposes, and how modules may depend on and communicate with each other | 15 | 8 |
| [events.md](rules/events.md) | How domain events and listeners are named, shaped, dispatched and handled, including cross-module contracts, after-commit dispatch and idempotent listeners | 13 | 6 |
| [filament.md](rules/filament.md) | How Filament panels, resources, pages, actions, tables, uploads, imports/exports and plugins are built | 17 | 8 |
| [frontend.md](rules/frontend.md) | How UI design is approved and implemented | 18 | 9 |
| [git.md](rules/git.md) | How changes move through git | 12 | 11 |
| [integrations.md](rules/integrations.md) | How the application talks to external systems | 21 | 7 |
| [observability.md](rules/observability.md) | How the running application is made visible | 15 | 8 |
| [performance.md](rules/performance.md) | How the application stays fast as data and tenants grow | 17 | 9 |
| [project-planning.md](rules/project-planning.md) | Delivery modes, product backlog, capacity, sprint decisions, project reporting and traceable outcomes | 7 | 7 |
| [queues.md](rules/queues.md) | How queued jobs and scheduled tasks are designed and run | 20 | 7 |
| [realtime.md](rules/realtime.md) | How live updates reach browsers | 12 | 7 |
| [security.md](rules/security.md) | The security baseline every change must meet | 30 | 12 |
| [tenancy.md](rules/tenancy.md) | Keeps each tenant's data, files, jobs, caches, messages and AI context separate from every other tenant's, for both single-database and database-per-tenant models | 27 | 12 |
| [testing.md](rules/testing.md) | What must be tested and how | 17 | 9 |
| [visual-modeling.md](rules/visual-modeling.md) | Which diagrams a change needs, who creates them, and how to check them against scope, design and implementation | 7 | 10 |

## Templates

| File | Produces | Saved as | Filled in by |
| --- | --- | --- | --- |
| [architecture/adr.md](templates/architecture/adr.md) | Architecture decision record (ADR-n) | a block in architecture.md or architecture-design.md | software-architect |
| [architecture/api-contract.md](templates/architecture/api-contract.md) | The contract for a new or changed HTTP API | api-contract.md | software-architect, backend-engineer |
| [architecture/architecture-design.md](templates/architecture/architecture-design.md) | System or module-level architecture | architecture-design.md | software-architect |
| [architecture/event-contract.md](templates/architecture/event-contract.md) | The contract for a domain event consumed by another module | event-contract-<EventName>.md | software-architect, backend-engineer |
| [architecture/technical-design.md](templates/architecture/technical-design.md) | How one change fits into the existing application | architecture.md | software-architect |
| [architecture/threat-model.md](templates/architecture/threat-model.md) | Threat model for a feature that touches authentication, authorization, payments, files, external calls, AI or Restricted data | threat-model.md | software-architect, security-reviewer |
| [design/ui-design.md](templates/design/ui-design.md) | UI and UX design of a change | design.md | ui-ux-designer |
| [engineering/change-impact-analysis.md](templates/engineering/change-impact-analysis.md) | What a change to existing behaviour, structure or data will affect | change-impact-analysis.md | software-architect, engineering-planner |
| [engineering/implementation-plan.md](templates/engineering/implementation-plan.md) | The ordered plan for building a work item | tasks.md | engineering-planner |
| [engineering/implementation-report.md](templates/engineering/implementation-report.md) | What was actually built for a work item | implementation.md | database-engineer, backend-engineer, frontend-engineer, integration-engineer, ai-engineer, devops-engineer |
| [engineering/implementation-task.md](templates/engineering/implementation-task.md) | One implementation task (T-n) | a block in tasks.md | engineering-planner |
| [engineering/sprint-backlog.md](templates/engineering/sprint-backlog.md) | Sprint goal, forecast, selected items, plan, changes, review and retrospective inside the project plan | One entry in the project plan sprints list or its external equivalent | engineering-planner, product-manager |
| [operations/incident-report.md](templates/operations/incident-report.md) | Blameless post-incident review | incident-report.md | devops-engineer |
| [orchestration/spike-findings.md](templates/orchestration/spike-findings.md) | The findings note of a Spike | findings.md | business-analyst, software-architect |
| [orchestration/work-item-status.md](templates/orchestration/work-item-status.md) | The work item's running record | status.md | orchestrator |
| [product/acceptance-criteria.md](templates/product/acceptance-criteria.md) | How to write acceptance criteria (AC-n) | lines under each user story in requirements.md | business-analyst |
| [product/business-rule.md](templates/product/business-rule.md) | One business rule (BR-n) stated precisely, with its source, examples, boundary values and exceptions, and later where it is enforced and tested | a block in requirements.md | business-analyst |
| [product/feature-specification.md](templates/product/feature-specification.md) | The detailed, testable specification of a feature | requirements.md | business-analyst |
| [product/prd.md](templates/product/prd.md) | Product requirements document | brief.md | product-manager |
| [product/project-plan.md](templates/product/project-plan.md) | One ordered product backlog with goals, roadmap, risks, dependencies and delivery evidence | Approved repository JSON plan or equivalent fields in the selected tracker | product-manager |
| [product/user-story.md](templates/product/user-story.md) | One user story (US-n) with its acceptance criteria, business rules and traceability to the brief's scope | a block in requirements.md | business-analyst |
| [qa/audit-finding.md](templates/qa/audit-finding.md) | One review or audit finding (CR-n or SEC-n) | a block in code-review.md, security-review.md or an audit report | code-reviewer, security-reviewer |
| [qa/audit-report.md](templates/qa/audit-report.md) | Report of an audit of existing code | audit-report.md | security-reviewer, qa-engineer, test-engineer |
| [qa/code-review-report.md](templates/qa/code-review-report.md) | Code review of a change | code-review.md | code-reviewer |
| [qa/defect-report.md](templates/qa/defect-report.md) | One defect (BUG-n) | a block in qa-report.md or test-report.md | qa-engineer, test-engineer |
| [qa/independent-verification.md](templates/qa/independent-verification.md) | A check, by someone who did not do the work, that claims about it are true | verification.md | code-reviewer, security-reviewer, qa-engineer, test-engineer |
| [qa/security-review-report.md](templates/qa/security-review-report.md) | Security review of a change | security-review.md | security-reviewer |
| [qa/test-case.md](templates/qa/test-case.md) | One manual test case (TC-n) | a block in test-plan.md | qa-engineer |
| [qa/test-execution-report.md](templates/qa/test-execution-report.md) | Results of running tests against a build | test-report.md or qa-report.md | test-engineer, qa-engineer |
| [qa/test-plan.md](templates/qa/test-plan.md) | How a work item will be tested | test-plan.md | test-engineer, qa-engineer |
| [release/deployment-plan.md](templates/release/deployment-plan.md) | The exact plan for deploying a change | deployment.md | devops-engineer |
| [release/docs-report.md](templates/release/docs-report.md) | Record of the documentation a change needed | docs.md | technical-writer |
| [release/go-no-go-report.md](templates/release/go-no-go-report.md) | The release decision | release.md | release-manager |
| [release/release-notes.md](templates/release/release-notes.md) | Notes for a release, written from what actually shipped | the Release notes section of release.md, and the changelog | technical-writer, release-manager |
| [release/rollback-plan.md](templates/release/rollback-plan.md) | The tested way back from a deploy | rollback-plan.md | devops-engineer |

## Workflows

| File | Purpose | Track | Roles involved |
| --- | --- | --- | --- |
| [architecture-design.md](workflows/architecture-design.md) | Makes and records structural decisions | Spike | 5 |
| [bug-fix.md](workflows/bug-fix.md) | Fixes behaviour that differs from what was intended | Bug | 16 |
| [change-request.md](workflows/change-request.md) | Handles a change to scope or behaviour the user already approved | Feature | 5 |
| [code-review.md](workflows/code-review.md) | Reviews a diff, branch or uncommitted changes for correctness and rule compliance | Every track that changes code, at gate G4; Spike when a review is requested on its own | 10 |
| [database-change.md](workflows/database-change.md) | Changes the schema or the data safely | Feature, Bug or Refactor / chore (as part of them); Bug for a stand-alone data fix | 10 |
| [feature-development.md](workflows/feature-development.md) | The full route for new or changed behaviour | Feature | 18 |
| [hotfix.md](workflows/hotfix.md) | Ships an urgent fix to production ahead of the regular release | Bug (expedited) | 15 |
| [incident-management.md](workflows/incident-management.md) | Responds to a production incident or suspected security breach | Incident. Operational work, not a delivery track; its fixes run as their own work items, through hotfix, bug-fix or database-change | 10 |
| [independent-verification.md](workflows/independent-verification.md) | Checks that claims about work are true, using someone who did not do it | Every track, wherever a fix or claim is checked; Spike when a verification is requested on its own | 5 |
| [infra-change.md](workflows/infra-change.md) | Changes CI, environments, servers, production configuration or secrets | Infra / CI | 6 |
| [module-development.md](workflows/module-development.md) | Adds a new domain module | Feature | 14 |
| [product-discovery.md](workflows/product-discovery.md) | Turns an idea for a product, product area or module into an approved PRD | Spike | 4 |
| [project-initialization.md](workflows/project-initialization.md) | Sets up a repository for this agent workflow | Setup | 10 |
| [project-management.md](workflows/project-management.md) | Coordinate product direction, ordered work, capacity, sprint delivery, feedback and evidence-based progress without replacing delivery workflows | Docs for repository planning changes, Spike for external coordination, no track for read-only reports | 7 |
| [qa-audit.md](workflows/qa-audit.md) | Audits the quality of an existing module or the whole application | Spike | 4 |
| [refactoring.md](workflows/refactoring.md) | Changes structure without changing behaviour, including dependency upgrades | Refactor / chore | 15 |
| [release-management.md](workflows/release-management.md) | Ships finished work to production | The final stage of every track that ships code, hotfixes included | 5 |
| [security-audit.md](workflows/security-audit.md) | Audits a module, the whole application or its infrastructure for security outside a change | Spike | 4 |
| [small-change.md](workflows/small-change.md) | Ships a change small and safe enough to skip planning | Small change; Docs for documentation-only changes | 6 |

## Checklists

| File | Checks | Items | Used in |
| --- | --- | --- | --- |
| [accessibility.md](checklists/accessibility.md) | Checks that a screen meets the recorded accessibility target (WCAG 2.2 AA by default) | 26 | Design review; frontend-engineer's own check; code review of UI changes; QA acceptance and qa-audit |
| [ai-review.md](checklists/ai-review.md) | Checks an AI feature against the AI safety rules | 22 | ai-engineer's own check before handover; code review and security review of AI features; any change to a prompt, model, provider or parameters |
| [api-review.md](checklists/api-review.md) | Checks an HTTP API change against its contract and the API rules | 19 | Code review of API endpoints; reviewing an API contract before it is built |
| [architecture-review.md](checklists/architecture-review.md) | Checks that a design or change keeps the application's structure | 25 | architecture-design reviews; code-review of structural changes and refactors |
| [billing-review.md](checklists/billing-review.md) | Checks a billing change | 20 | The building engineer's own check before handover; code review and security review of anything that touches subscriptions, payments, entitlements or billing webhooks |
| [code-review.md](checklists/code-review.md) | The general code review list | 37 | Gate G4 on every track that changes code; code-review workflow, step 3 |
| [database-migration.md](checklists/database-migration.md) | Checks migrations, model changes and data changes | 24 | Code review of migrations and models; database-change workflow, steps 3 and 7 |
| [definition-of-done.md](checklists/definition-of-done.md) | Whether a work item is finished | 21 | Closing a work item, on every track that ships code |
| [definition-of-ready.md](checklists/definition-of-ready.md) | Whether a work item is ready to build | 21 | Gate G2 in feature-development; the start of any build |
| [deployment-readiness.md](checklists/deployment-readiness.md) | Checks that a deploy can start safely | 23 | release-management, step 5 (hotfix, step 9), before the release's deploys; infra-change, step 4, for the plan |
| [diagram-review.md](checklists/diagram-review.md) | Checks diagram selection, source validation, cross-view consistency and evidence from the implementation | 12 | Scope and design checkpoints, then independent review of changes affecting modeled behavior |
| [documentation-review.md](checklists/documentation-review.md) | Checks that documentation changed with the code and is true | 22 | technical-writer before handing over, discovery and feature review, review of documentation changes, definition-of-done and release readiness |
| [frontend-review.md](checklists/frontend-review.md) | Checks UI changes | 23 | Code review of UI changes; frontend-engineer's own check before handing over |
| [integration-review.md](checklists/integration-review.md) | Checks a change to an external integration | 21 | integration-engineer's own check before handover; code review of provider clients, webhooks and outbound calls; security review of webhooks, credentials and user-supplied URLs |
| [observability-review.md](checklists/observability-review.md) | Checks that a change can be seen and supported in production | 15 | Code review of changes to logging, error handling, jobs, scheduled tasks, queues or external calls; devops-engineer's check of new runtime pieces before release; incident follow-up |
| [performance-review.md](checklists/performance-review.md) | Checks that a change stays fast as data and tenants grow | 19 | Code review of queries, caching and hot paths; design review against budgets |
| [project-planning.md](checklists/project-planning.md) | Check the planning source, ordering, capacity, evidence, sprint review and reporting | 7 | Planning updates, selection, review, retrospective and status reports |
| [release-readiness.md](checklists/release-readiness.md) | Checks that a release can go to the user for a Go | 19 | release-management, step 5; the readiness section of release.md before gate G6 |
| [security-review.md](checklists/security-review.md) | The security review list | 51 | Gate G4 when security-reviewer is engaged; security-audit, step 4 |
| [tenant-isolation.md](checklists/tenant-isolation.md) | Checks that one tenant can never read, change, reference or infer another tenant's data | 29 | Code review and security review of tenant-owned data; security-audit and qa-audit; threat models |
| [test-coverage.md](checklists/test-coverage.md) | Checks that the tests prove the change and can be trusted | 25 | test-engineer before G3; code review of tests; qa-audit, step 3 |

## Prompts

| File | Starts | Covers | Next |
| --- | --- | --- | --- |
| [audit-module.md](prompts/audit-module.md) | security-audit, qa-audit | 1-7 of each audit run | the remediation work items you prioritise, such as fix-bug |
| [audit-uncommitted-changes.md](prompts/audit-uncommitted-changes.md) | code-review | 1-5, scoped to uncommitted changes | fix the findings, then commit; or review-changes once committed |
| [change-infrastructure.md](prompts/change-infrastructure.md) | infra-change | 1-8, the whole workflow | none; if application code must ship with the change, prepare-release. If an apply breaks production, handle-incident |
| [coordinate-work.md](prompts/coordinate-work.md) | project-management | 4 | the applicable delivery prompt or review-sprint |
| [design-architecture.md](prompts/design-architecture.md) | architecture-design | 1-8 (the whole workflow) | the follow-up work items you choose in step 8 |
| [discover-product.md](prompts/discover-product.md) | product-discovery | 1-7 (the whole workflow) | initialize-project, design-architecture, implement-module or plan-feature |
| [fix-bug.md](prompts/fix-bug.md) | bug-fix | 1-10, up to the merge and docs; the release is prepare-release | prepare-release |
| [handle-incident.md](prompts/handle-incident.md) | incident-management | 1-6 and 8-9; the fix in step 7 runs in its own session | ship-hotfix, fix-bug or repair-data for the fix, then resume-task on the incident |
| [implement-feature.md](prompts/implement-feature.md) | feature-development | 6-12, through gates G3, G4 and G5 | prepare-release |
| [implement-module.md](prompts/implement-module.md) | module-development | 1-5 and 7; step 6 is proposed as separate work items | prepare-release for the skeleton; then plan-feature, once for each feature of the module |
| [initialize-project.md](prompts/initialize-project.md) | project-initialization | 1-10 (the whole workflow), through gates G1 and G4 | resume-task until the workflow finishes; then plan-feature, implement-module or design-architecture |
| [make-small-change.md](prompts/make-small-change.md) | small-change | 1-4, the whole workflow; the release that carries it is prepare-release | prepare-release, when you're ready to release the merged changes |
| [plan-feature.md](prompts/plan-feature.md) | feature-development | 1-5, through gates G1 and G2 | implement-feature |
| [plan-project.md](prompts/plan-project.md) | project-management | 1 | refine-backlog |
| [plan-sprint.md](prompts/plan-sprint.md) | project-management | 3 | coordinate-work |
| [prepare-release.md](prompts/prepare-release.md) | release-management | 1-9 (the whole workflow) | none; the work items are closed. If a rollback trigger fires, handle-incident |
| [project-status.md](prompts/project-status.md) | project-management | 7 | the next decision or check |
| [refactor-code.md](prompts/refactor-code.md) | refactoring | 1-8, up to the merge; the release is prepare-release | prepare-release |
| [refine-backlog.md](prompts/refine-backlog.md) | project-management | 2 | plan-sprint or coordinate-work |
| [repair-data.md](prompts/repair-data.md) | database-change | 1 and 3-7 for a data fix, then the staging run in step 8; the production run in step 8 is prepare-release | prepare-release |
| [request-change.md](prompts/request-change.md) | change-request | 1-5; then feature-development steps 4-5, to G2, for shipped behaviour or when the design or plan changes | implement-feature |
| [resume-task.md](prompts/resume-task.md) | the workflow named in the work item's status.md | from the first unfinished action confirmed against current evidence | whatever the workflow reaches next |
| [review-changes.md](prompts/review-changes.md) | code-review | 1-5; 7 when run again after fixes | the fixes, then this prompt again; or resume-task for the work item |
| [review-sprint.md](prompts/review-sprint.md) | project-management | 5 | run-retrospective |
| [run-retrospective.md](prompts/run-retrospective.md) | project-management | 6 | refine-backlog |
| [ship-hotfix.md](prompts/ship-hotfix.md) | hotfix | 1-11, the whole workflow, including the release | resume-task, if a session stops partway, or on the incident the hotfix came from |
| [verify-implementation.md](prompts/verify-implementation.md) | independent-verification | 1-6 (the whole workflow) | the fixes for anything not verified; or resume-task for the work item |

## Context templates

| File | Holds | Rule decisions | Maintained by |
| --- | --- | --- | --- |
| [architecture-context.md](context/architecture-context.md) | The project's structural decisions and conventions | 32 | software-architect |
| [current-release.md](context/current-release.md) | The version scheme, release branch and tag naming, the versions now in each environment, deploy windows and freeze periods, and the release history | 2 | release-manager |
| [decision-index.md](context/decision-index.md) | Every accepted architecture decision record (ADR), with its status | 0 | software-architect |
| [design-system.md](context/design-system.md) | What the UI is built from | 2 | ui-ux-designer, frontend-engineer |
| [documentation-index.md](context/documentation-index.md) | Where each kind of document lives | 4 | technical-writer |
| [domain-glossary.md](context/domain-glossary.md) | The domain's terms and what they mean in each module, the tenant model's name and key, and the role list | 2 | business-analyst, product-manager, software-architect |
| [domain-map.md](context/domain-map.md) | The modules, what each owns, their public APIs, the allowed dependencies between them, the events that cross module boundaries, and whether each model is central or tenant-owned | 2 | software-architect |
| [known-constraints.md](context/known-constraints.md) | The limits and obligations the work must respect | 29 | software-architect, product-manager, devops-engineer |
| [product-context.md](context/product-context.md) | Users, tenants, plans and entitlements, and the product rules and obligations the rule files leave to the product | 11 | product-manager, business-analyst |
| [project-overview.md](context/project-overview.md) | What the product is, who it is for, where it stands, and who approves the work | 3 | product-manager, software-architect, technical-writer |
| [repository-map.md](context/repository-map.md) | Where code lives | 10 | software-architect, devops-engineer |
| [technology-stack.md](context/technology-stack.md) | Versions, packages, drivers, services and tools | 43 | software-architect, devops-engineer |

## Skills

| Skill | Does |
| --- | --- |
| [apply-rules](skills/apply-rules/SKILL.md) | Finds the rule files that apply to a role or a change, reads MUST and SHOULD correctly, resolves the project decisions a rule defers to from .agents/context/, cites rules by ID, and handles deviations and conflicts |
| [design-diagrams](skills/design-diagrams/SKILL.md) | Select, draw and validate UML and related diagrams for scope, architecture, data, UI and infrastructure changes |
| [design-ui](skills/design-ui/SKILL.md) | Design and review UI in Figma required, Figma reference or specification-only mode |
| [estimate-work](skills/estimate-work/SKILL.md) | Forecast effort and available capacity for backlog selection, sprint changes or an interrupted plan |
| [fill-context](skills/fill-context/SKILL.md) | Fills in or updates the project files in .agents/context/ |
| [fill-template](skills/fill-template/SKILL.md) | Produces a work item document from its template in .agents/templates/ |
| [manage-backlog](skills/manage-backlog/SKILL.md) | Capture, deduplicate, order and refine product backlog items |
| [manage-documentation](skills/manage-documentation/SKILL.md) | Discover existing project documentation before planning, update authoritative sources with code, and preserve approved designs and required evidence before review, closure or archival |
| [manage-gitlab](skills/manage-gitlab/SKILL.md) | Coordinate GitLab issues, tasks, boards, sprints, ownership transfers, merge requests and CI evidence for humans and agents |
| [manage-project](skills/manage-project/SKILL.md) | Coordinate a shared roadmap, milestones, risks, planning ownership and cross-item handoffs |
| [manage-sprint](skills/manage-sprint/SKILL.md) | Plan a sprint, coordinate selected work, reconcile the review and turn retrospective decisions into tracked improvements |
| [manage-work-item](skills/manage-work-item/SKILL.md) | Creates and keeps a work item's folder and status.md |
| [record-finding](skills/record-finding/SKILL.md) | Writes up a code review finding (CR-n), security finding (SEC-n) or defect (BUG-n) |
| [report-progress](skills/report-progress/SKILL.md) | Answer project status questions with dated evidence, blockers, dependencies, risk owners and next decisions |
| [request-approval](skills/request-approval/SKILL.md) | Asks the user for explicit approval before an irreversible or outward-facing action |
| [run-checklist](skills/run-checklist/SKILL.md) | Works through a checklist from .agents/checklists/ |
| [survey-laravel-project](skills/survey-laravel-project/SKILL.md) | Establishes facts about this Laravel project from its own files |
| [verify-claim](skills/verify-claim/SKILL.md) | Checks a claim about work |
| [write-documentation](skills/write-documentation/SKILL.md) | Write, rewrite or review project guides, READMEs, technical references, decisions, runbooks and release notes for clarity and natural language |
<!-- end generated: tables -->

## Where each convention is defined

| Convention | Defined in |
| --- | --- |
| Work item folders, the files in them, and release work items | [orchestrator.md, Work item folder](roles/orchestrator.md#work-item-folder) |
| IDs (`Q-n`, `US-n`, `AC-n`, `BR-n`, `NFR-n`, `ADR-n`, `T-n`, `TC-n`, `CR-n`, `SEC-n`, `BUG-n`) and how they are numbered | [orchestrator.md, IDs](roles/orchestrator.md#ids) |
| Severity: Critical, High, Medium, Low | [orchestrator.md, Severity](roles/orchestrator.md#severity) |
| Tracks, and the sensitive areas that always get security review | [orchestrator.md, Tracks](roles/orchestrator.md#tracks) |
| Which workflow each kind of request follows | [orchestrator.md, Workflows](roles/orchestrator.md#workflows) |
| Gates G1 to G6, and who approves each | [orchestrator.md, Gates](roles/orchestrator.md#gates) |
| When to bring something to the user | [orchestrator.md, Escalate to the user when](roles/orchestrator.md#escalate-to-the-user-when) |
| The format of `status.md` | [orchestrator.md, Output](roles/orchestrator.md#output-statusmd) |
| Finding and bug statuses: open, fixed, verified, accepted | [templates README, Shared conventions](templates/README.md#shared-conventions) |
| Rule IDs, MUST and SHOULD, and how a rule sets severity | [rules README, Reading a rule](rules/README.md#reading-a-rule) |
| Project decisions, and where each is recorded | [rules README, Project decisions](rules/README.md#project-decisions) |
| Defaults that hold until you record something else | [rules README, Defaults to confirm](rules/README.md#defaults-to-confirm) |
| Context file status: template, draft, approved | [context README, Status](context/README.md#status-template-draft-approved) |
| How a context entry is written: Value, Source, `Open:`, `N/A:` | [context README, How an entry is written](context/README.md#how-an-entry-is-written) |
| How a checklist is run, and its result line | [checklists README, How to run a checklist](checklists/README.md#how-to-run-a-checklist) |
| Who may verify a claim, and what counts as evidence | [independent-verification](workflows/independent-verification.md) |
| Branch names | `git.1`, in [git.md](rules/git.md) |
| Commit messages | `git.4`, in [git.md](rules/git.md), unless [repository-map.md](context/repository-map.md) records another convention |
| Actions that need your approval | `git.10`, in [git.md](rules/git.md); `deployment.1`, in [deployment.md](rules/deployment.md); [request-approval](skills/request-approval/SKILL.md) |
| How a prompt file is laid out | [prompts README](prompts/README.md#how-a-prompt-file-is-laid-out) |
| How a skill is laid out | [skills README](skills/README.md#how-a-skill-is-laid-out) |
