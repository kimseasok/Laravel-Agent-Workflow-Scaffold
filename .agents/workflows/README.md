# Workflows

This folder holds the step-by-step routes that work follows, from the first request to production and beyond. The [orchestrator](../roles/orchestrator.md#workflows) chooses one workflow for each request at intake. Each step names the [role](../roles/README.md) that does it, the [template](../templates/README.md) it fills in, and the [rules](../rules/README.md) it must meet.

The workflows spell out the orchestrator's tracks; they don't replace them. If a workflow and `orchestrator.md` disagree, the workflow wins, and the orchestrator records the mismatch as a `Q-n` so that it gets fixed ([AGENTS.md › Which instruction wins](../../AGENTS.md#which-instruction-wins)).

## Workflows at a glance

| # | Workflow | Use for | Track |
| --- | --- | --- | --- |
| 1 | [product-discovery](product-discovery.md) | Working out what to build: a new product, product area or module idea | Spike |
| 2 | [project-initialization](project-initialization.md) | Setting up a repository for these agents: surveying an existing app or scaffolding a new one, and filling in `.agents/context/` | Setup |
| 3 | [architecture-design](architecture-design.md) | Stack decisions, module structure, cross-cutting concerns, structural changes | Spike |
| 4 | [feature-development](feature-development.md) | New or changed behaviour, through gates G1 to G6 | Feature |
| 5 | [module-development](module-development.md) | A new module: design, skeleton, then its features | Feature |
| 6 | [bug-fix](bug-fix.md) | Behaviour that differs from what was intended | Bug |
| 7 | [refactoring](refactoring.md) | Changing structure, or upgrading dependencies, without changing behaviour | Refactor / chore |
| 8 | [change-request](change-request.md) | Changing scope you approved, or behaviour that shipped | Feature (re-entry) |
| 9 | [database-change](database-change.md) | Schema changes, backfills, per-tenant migrations and one-off data fixes | Inside other tracks; Bug for a stand-alone data fix |
| 10 | [code-review](code-review.md) | Reviewing a diff, branch or uncommitted changes, and verifying fixes | Inside other tracks at G4; Spike on its own |
| 11 | [security-audit](security-audit.md) | A security audit of a module, the application or its infrastructure | Spike |
| 12 | [qa-audit](qa-audit.md) | A quality audit of a module or the application | Spike |
| 13 | [independent-verification](independent-verification.md) | Checking claims about work, by someone who didn't do it | Inside other tracks; Spike on its own |
| 14 | [release-management](release-management.md) | Shipping finished work to production | The final stage of every track that ships code |
| 15 | [incident-management](incident-management.md) | A production incident, or a suspected breach | Incident (not a delivery track) |
| 16 | [hotfix](hotfix.md) | An urgent fix to production ahead of the regular release | Bug (expedited) |
| 17 | [small-change](small-change.md) | A change small and safe enough to skip planning, within an eligibility list; documentation changes of any size | Small change; Docs |
| 18 | [infra-change](infra-change.md) | CI, environments, servers, production configuration and secret rotation | Infra / CI |

## How the workflows connect

```text
product-discovery → project-initialization → architecture-design
                                                    ↓
                              module-development → feature-development ←── change-request
                                                    │
         inside every route that changes code:      ├── database-change
                                                    ├── code-review
                                                    ├── independent-verification
                                                    └── release-management

bug-fix, refactoring, small-change ───────────────→ release-management
infra-change: applies its own change to staging, then production
incident-management → hotfix (urgent) | bug-fix | database-change (data repair)
security-audit, qa-audit → remediation through hotfix | bug-fix | refactoring
```

## Choosing a workflow

| If the request is | Use |
| --- | --- |
| "We want to build something new, but it isn't clear what yet" | [product-discovery](product-discovery.md) |
| "Start using these agents on this repository" | [project-initialization](project-initialization.md) |
| "Which tenancy package, billing provider or module structure should we use?" | [architecture-design](architecture-design.md) |
| "Add or change this behaviour" | [feature-development](feature-development.md) |
| "Fix this label", "change this message" or "update the docs", within the eligibility list | [small-change](small-change.md) |
| "Add a new part of the domain, with its own data and rules" | [module-development](module-development.md) |
| "This doesn't work as it should" | [bug-fix](bug-fix.md), or [hotfix](hotfix.md) if production can't wait |
| "Change what we agreed" or "change how this shipped feature works" | [change-request](change-request.md) |
| "Clean this up" or "upgrade this package", with no behaviour change | [refactoring](refactoring.md) |
| "Change the CI, a server or an environment" or "rotate this secret" | [infra-change](infra-change.md) |
| "This data is wrong" | [database-change](database-change.md) |
| "Review these changes" | [code-review](code-review.md) |
| "Check this is really done" | [independent-verification](independent-verification.md) |
| "How secure is this?" or "how well tested is this?" | [security-audit](security-audit.md) or [qa-audit](qa-audit.md) |
| "Ship it" | [release-management](release-management.md) |
| "Production is down", "users see errors" or "we may have been breached" | [incident-management](incident-management.md) |
| A question, or something to investigate, where nothing will change | No workflow and no work item: the agent answers it |

## Anatomy of a workflow file

| Part | What it says |
| --- | --- |
| Frontmatter | `name` (matches the file name), a one-line `description`, the `track` it runs as, and `roles` (every role it involves) |
| Title and purpose | What the workflow achieves |
| Use for / Not for | When to use it, and which workflow to use instead |
| Route | The steps on one line |
| Throughout | The rules that hold at every step |
| Steps | Numbered steps, each naming its role, the template it fills in, and the gates it passes |
| Loops and stops | What happens when something goes wrong (in the delivery workflows) |
| Done when | When the work item can close |
| Related | Templates, roles, rules, checklists and prompts |

## Rules every workflow shares

- **The orchestrator runs it.** It records every handoff, question, decision and gate in `status.md`, and checks each output against the role's "Done when" list and the template's "Checks before handoff".
- **Each role follows its own rules.** That means its role file, the core rule files listed for it in the [rules README](../rules/README.md#which-rules-each-role-follows) on every task, and its area rule files when the change touches their area.
- **No guessing.** Missing or conflicting information becomes a `Q-n`.
- **You approve outward-facing and irreversible actions.** That covers pushing, merging, tagging, deploying, running migrations on a shared database, deleting data, sending messages and spending money (`git.10`, `deployment.1`). One approval covers one action, unless you grant a standing approval for named actions or your Go at G6 lists them, as [request-approval](../skills/request-approval/SKILL.md) describes.
- **Only you accept a risk.** A Medium finding left unfixed needs your acceptance, recorded in `status.md`.

## What you decide

| Workflow | Your decisions |
| --- | --- |
| product-discovery | Approving the PRD; the context updates that follow |
| project-initialization | Every open project decision; approving the context files and the setup; repository settings |
| architecture-design | ADRs that make or change a project decision, cost money, or can't be reversed |
| feature-development | G1 Scope; G6 Release; ADRs as above |
| module-development | The module's scope; the ADR that adds the module |
| change-request | Approving, rejecting or deferring the change; G1 again |
| bug-fix | Reproducing against production; intended behaviour, when the answer changes what was built |
| hotfix | Whether it is a hotfix; fixing without reproducing; G6 Release |
| database-change | Running migrations or data fixes on a shared database, after seeing the dry run |
| security-audit, qa-audit | Scope and limits; the priority of remediation work |
| release-management | Go or No-go; advance approval to roll back; merging, tagging and releasing; who deploys |
| incident-management | Every production action; breach containment; who is told and when; when the incident is over |
| small-change | Merging, unless a standing approval names it; the G6 of the release that carries the change |
| infra-change | The plan, when it touches a shared environment (G2); ADRs that set or change a project decision; every apply to staging and to production; each secret rotation |

## Work item files the workflows add

Four files come from workflows other than feature development. Three have a template; `infra-plan.md` has an outline in its workflow:

| File | Written in | Template |
| --- | --- | --- |
| `findings.md` | [product-discovery](product-discovery.md); the findings note of any Spike | [spike-findings](../templates/orchestration/spike-findings.md) |
| `audit-report.md` | [security-audit](security-audit.md), [qa-audit](qa-audit.md) | [audit-report](../templates/qa/audit-report.md) |
| `incident-report.md` | [incident-management](incident-management.md) | [incident-report](../templates/operations/incident-report.md) |
| `infra-plan.md` | [infra-change](infra-change.md) | None: the outline is in infra-change, step 2 |

All work item files, with their owners, are listed in [orchestrator.md › Work item folder](../roles/orchestrator.md#work-item-folder).

## Prompts

The prompts in [.agents/prompts/](../prompts/README.md) start these workflows. database-change also runs inside the feature, bug and refactoring prompts whenever they change the schema.

| Prompt | Workflow |
| --- | --- |
| `initialize-project.md` | project-initialization |
| `discover-product.md` | product-discovery |
| `design-architecture.md` | architecture-design |
| `plan-feature.md`, `implement-feature.md` | feature-development |
| `implement-module.md` | module-development |
| `fix-bug.md` | bug-fix |
| `review-changes.md`, `audit-uncommitted-changes.md` | code-review |
| `audit-module.md` | security-audit, qa-audit |
| `verify-implementation.md` | independent-verification |
| `prepare-release.md` | release-management |
| `refactor-code.md` | refactoring |
| `request-change.md` | change-request, then feature-development to G2 |
| `repair-data.md` | database-change, for a data fix on its own |
| `ship-hotfix.md` | hotfix, including release-management |
| `handle-incident.md` | incident-management |
| `make-small-change.md` | small-change |
| `change-infrastructure.md` | infra-change |
| `resume-task.md` | Whichever workflow the work item's `status.md` names |

## Changing or adding a workflow

1. Give it the same parts as the others. The frontmatter `name` matches the file name, and `roles` lists every role the steps name.
2. Keep it consistent with the tracks and gates in `orchestrator.md`. If it needs a different route, change `orchestrator.md` in the same change.
3. Add it to the Workflows table in [orchestrator.md](../roles/orchestrator.md#workflows), and to the tables in this README.
4. A new work item file needs a template in `.agents/templates/`. It also needs a row in the orchestrator's work item folder table.
