# Templates

This folder holds the document templates that agents fill in for each work item: the status record, briefs, specifications, designs, plans, reviews, reports, release records and incident reviews. Every file in a work item folder has a template here. The [roles](../roles/README.md) say who writes each document, and the [rules](../rules/README.md) say what it must cover. The templates give each document a fixed shape, so every agent produces the same thing and the orchestrator can check it.

A template replaces the outline in a role file ([ground rule 4](../roles/README.md#anatomy-of-a-role-file)). Every template that does so keeps all the fields its role's "Done when" list checks, and adds the fields the rules require.

Use the optional GitLab issue and merge request assets alongside the work item status. Keep restricted and temporary records in the approved store. See [manage-gitlab](../skills/manage-gitlab/SKILL.md).

## Templates at a glance

### Orchestration

| Template | Produces | Filled in by | Use when |
| --- | --- | --- | --- |
| [work-item-status](orchestration/work-item-status.md) | `status.md` | orchestrator, alone. Other roles return their entries in their reports | Every work item, from intake. The header (Scope, Step, Next, Waiting for user, Active session), question and assumption statuses, outcome states, Documentation impact, evidence and gates are updated in place; Decisions, Checklist results, Timeline and Log are append-only |
| [spike-findings](orchestration/spike-findings.md) | `findings.md` | business-analyst, software-architect: the role leading the Spike | Product discovery, and any Spike with no other output document |

### Product

| Template | Produces | Filled in by | Use when |
| --- | --- | --- | --- |
| [project-plan](product/project-plan.md) | Durable plan, product backlog and risks | product-manager | Opt-in shared planning |
| [prd](product/prd.md) | `brief.md` | product-manager | Every Feature work item; product discovery |
| [feature-specification](product/feature-specification.md) | `requirements.md` | business-analyst | Every Feature work item; defining intended behaviour on the Bug track |
| [user-story](product/user-story.md) | A `US-n` block in `requirements.md` | business-analyst | Every story in a specification |
| [acceptance-criteria](product/acceptance-criteria.md) | `AC-n` lines under each story in `requirements.md` | business-analyst | Every story |
| [business-rule](product/business-rule.md) | A `BR-n` block in `requirements.md` | business-analyst | Rules with numbers, money, time, exceptions or several examples |

### Architecture

| Template | Produces | Filled in by | Use when |
| --- | --- | --- | --- |
| [architecture-design](architecture/architecture-design.md) | `architecture-design.md` | software-architect | Initialising the project, adding a module, or changing the structure |
| [technical-design](architecture/technical-design.md) | `architecture.md` | software-architect | Every Feature work item; Refactors that change structure |
| [adr](architecture/adr.md) | An `ADR-n` block in `architecture.md` or `architecture-design.md` | software-architect | Significant choices, new dependencies, structural changes |
| [api-contract](architecture/api-contract.md) | `api-contract.md` | software-architect, backend-engineer | Every new or changed API (`api.13`) |
| [event-contract](architecture/event-contract.md) | `event-contract-<EventName>.md` | software-architect, backend-engineer | Every event another module consumes (`events.11`) |
| [threat-model](architecture/threat-model.md) | `threat-model.md` | software-architect writes; security-reviewer reviews | Features touching authentication, authorization, payments, files, external calls, AI or Restricted data (`security.23`) |

### Design

| Template | Produces | Filled in by | Use when |
| --- | --- | --- | --- |
| [ui-design](design/ui-design.md) | `design.md` | ui-ux-designer | Feature work items that change the UI; bug fixes that change what users see or do |

### Engineering

| Template | Produces | Filled in by | Use when |
| --- | --- | --- | --- |
| [sprint-backlog](engineering/sprint-backlog.md) | Sprint entry in the shared plan | engineering-planner, product-manager | Sprint and hybrid modes |
| [implementation-plan](engineering/implementation-plan.md) | `tasks.md` | engineering-planner | Every Feature and Refactor work item |
| [implementation-task](engineering/implementation-task.md) | A `T-n` block in `tasks.md` | engineering-planner | Every task in a plan |
| [implementation-report](engineering/implementation-report.md) | `implementation.md` | Each engineering role, one section each; devops-engineer writes the Deployment notes section | Every work item that changes code |
| [change-impact-analysis](engineering/change-impact-analysis.md) | `change-impact-analysis.md` | software-architect or engineering-planner | Changing something that already shipped: change requests, refactors, existing tables, published APIs or events, dependency upgrades |

### QA

| Template | Produces | Filled in by | Use when |
| --- | --- | --- | --- |
| [test-plan](qa/test-plan.md) | `test-plan.md` | test-engineer, qa-engineer | Every Feature work item, after G2 |
| [test-case](qa/test-case.md) | A `TC-n` block in `test-plan.md` | qa-engineer | Every manual check in a test plan |
| [test-execution-report](qa/test-execution-report.md) | `test-report.md` (Part A) and `qa-report.md` (Part B) | test-engineer (A), qa-engineer (B) | Every test run reported at G3 and G5 |
| [defect-report](qa/defect-report.md) | A `BUG-n` block in `qa-report.md` or `test-report.md` | qa-engineer, test-engineer | Every bug, from reproduction through verification or risk acceptance |
| [audit-finding](qa/audit-finding.md) | A `CR-n` or `SEC-n` block in `code-review.md`, `security-review.md` or an audit report | code-reviewer, security-reviewer | A finding that needs more than a table row; every finding in an audit |
| [code-review-report](qa/code-review-report.md) | `code-review.md` | code-reviewer | Every change that reaches review |
| [security-review-report](qa/security-review-report.md) | `security-review.md` | security-reviewer | Every change that touches a sensitive area |
| [audit-report](qa/audit-report.md) | `audit-report.md` (Part A security, Part B QA) | security-reviewer (A); qa-engineer and test-engineer (B) | Security and QA audits of existing code |
| [independent-verification](qa/independent-verification.md) | `verification.md` | code-reviewer, security-reviewer, qa-engineer or test-engineer; never the author of the work | Verifying fixes, implementations or reports |

### Release

| Template | Produces | Filled in by | Use when |
| --- | --- | --- | --- |
| [deployment-plan](release/deployment-plan.md) | `deployment.md` | devops-engineer | Once per release, combining every carried item's deployment notes, for every deploy to staging or production. A release that needs nothing beyond the standard pipeline uses the short form |
| [rollback-plan](release/rollback-plan.md) | `rollback-plan.md` | devops-engineer | Every production deploy, and staging deploys with migrations. The short form goes with the short form of `deployment.md`, when the standard rollback has a recorded test date |
| [release-notes](release/release-notes.md) | The Release notes section of `release.md`, and the changelog | technical-writer drafts; release-manager publishes | Every release that reaches users, API consumers or operators |
| [docs-report](release/docs-report.md) | `docs.md` | technical-writer | Every change that affects setup, operations, APIs or what users see |
| [go-no-go-report](release/go-no-go-report.md) | `release.md` | release-manager | Every release |

### Operations

| Template | Produces | Filled in by | Use when |
| --- | --- | --- | --- |
| [incident-report](operations/incident-report.md) | `incident-report.md` | devops-engineer, with every role involved | The post-incident review, once an incident is over |

For Figma work link Visual handoff in `design.md`, UI approval in `status.md` and Visual comparison in `code-review.md` by work item ID, dated review and decision IDs, and the [design digest](../scripts/README.md#check-uiphp). Keep approved design references in the durable documentation index.

## Diagram placement

Use [design-diagrams](../skills/design-diagrams/SKILL.md) inside existing artifacts. Scope views belong with requirements or the module brief, component and domain views with architecture, ER with the data model, user flow with UI design and deployment with the infrastructure plan. The implementation plan, test plan, implementation report and review trace these views to the work. The orchestrator records [diagram-review](../checklists/diagram-review.md) with the applicable gate.

## Shared planning

The project plan and sprint backlog describe one tracked JSON file or equivalent fields in an approved tracker. Their JSON examples illustrate the fields. Replace sample decisions, dates and work with verified project facts. The Markdown conventions below apply to work item documents.

## Where each work item file comes from

The work item folder (`.agents/runtime/<YYYYMMDD>-<slug>/`) is defined in [orchestrator.md](../roles/orchestrator.md#work-item-folder). Each file in it comes from a template:

| Work item file | Comes from | Checked at |
| --- | --- | --- |
| `status.md` | [work-item-status](orchestration/work-item-status.md) | Every gate |
| `brief.md` | [prd](product/prd.md) | G1 Scope |
| `requirements.md` | [feature-specification](product/feature-specification.md) | G1 Scope |
| `architecture.md` | [technical-design](architecture/technical-design.md) | G2 Design |
| `design.md` | [ui-design](design/ui-design.md) | G2 Design |
| `tasks.md` | [implementation-plan](engineering/implementation-plan.md) | G2 Design |
| `implementation.md` | [implementation-report](engineering/implementation-report.md) | G3 Build |
| `test-report.md` | [test-execution-report](qa/test-execution-report.md), Part A | G3 Build |
| `code-review.md` | [code-review-report](qa/code-review-report.md) | G4 Review |
| `security-review.md` | [security-review-report](qa/security-review-report.md) | G4 Review |
| `qa-report.md` | [test-execution-report](qa/test-execution-report.md), Part B | G5 Acceptance, including verification or user acceptance of Medium bugs |
| `deployment.md` | [deployment-plan](release/deployment-plan.md) | G6 Release |
| `docs.md` | [docs-report](release/docs-report.md) | G6 Release |
| `release.md` | [go-no-go-report](release/go-no-go-report.md) | G6 Release |

The templates add these files. The orchestrator's work item table lists them too, under "added when the work needs them":

- `architecture-design.md`
- `api-contract.md`
- `event-contract-<EventName>.md`
- `threat-model.md`
- `change-impact-analysis.md`
- `test-plan.md`
- `verification.md`
- `rollback-plan.md`
- `findings.md`
- `audit-report.md`
- `incident-report.md`

`infra-plan.md` has no template: its outline is in [infra-change](../workflows/infra-change.md), step 2.

## Order of use

On the Feature track, the templates are filled in in this order:

```text
Intake          work-item-status, kept current to the end
G1 Scope        prd → feature-specification (user-story, acceptance-criteria, business-rule)
G2 Design       technical-design (adr, api-contract, event-contract, threat-model), with ui-design if the UI changes
                → implementation-plan (implementation-task)
                test-plan, once G2 has passed
G3 Build        implementation-report → test-execution-report, Part A (defect-report)
G4 Review       code-review-report, security-review-report (audit-finding for findings) → re-review of the fixes, in the same reports
G5 Acceptance   test-execution-report, Part B (test-case, defect-report)
G6 Release      docs-report, release-notes, deployment-plan, rollback-plan → go-no-go-report
```

Other tracks use the templates they need:

- **Bug:** defect-report first, to reproduce the problem; ui-design, for the screens the fix changes, if it changes what users see; then a regression test; then independent-verification of the fix.
- **Refactor, change request or upgrade:** change-impact-analysis before planning.
- **Project setup or a new module:** architecture-design.
- **Spike:** spike-findings, unless the workflow has its own output document.
- **Audit:** audit-report, Part A or Part B, with an audit-finding or defect-report block for every finding.
- **Incident:** work-item-status with its timeline, then incident-report.

## Anatomy of a template file

| Part | What it says |
| --- | --- |
| Frontmatter | `name` (matches the file name), a one-line `description`, `filled_by` (the roles that fill it in) and `output` (the file or block it produces) |
| Title and purpose | What the document is for, and who reads it |
| When to use | The tracks and situations that need it |
| Save as | The file name in the work item folder, or the document it goes into |
| How to fill it in | Rules for this template, on top of the shared conventions below |
| Template | The block to copy, in a `markdown` code fence of four backticks, so that it can contain ordinary fences. Some templates add a worked example |
| Checks before handoff | What must be true before the work is handed back. The orchestrator checks these along with the role's "Done when" list |
| Related | Roles, rules, checklists and other templates |

## Shared conventions

- **Placeholders.** Replace every `<placeholder>`. Where options are separated by `|`, keep the one that applies.
- **No empty sections.** Keep every heading. If a section does not apply, write "None" and say why.
- **Don't guess.** A fact you can't confirm from the code, the work item or `.agents/context/` becomes a `Q-n` in `status.md`.
- **Severity.** Use the Critical, High, Medium and Low scale in [orchestrator.md](../roles/orchestrator.md#severity). A finding takes its severity from the rule it breaks.
- **Findings and bugs.**
  - The owner marks the item "fixed".
  - The role that raised it marks it "verified".
  - Only the user can mark it "accepted", and that is recorded in `status.md`.
- **Numbering.** IDs are numbered within the work item and never reused. A dropped item keeps its ID and says "Removed:" with the reason.

### IDs

Project planning IDs (GOAL, EPIC, M, PBI, RISK and SPRINT) span work items. Keep them in the [project plan](product/project-plan.md) or the approved tracker. Work item IDs and local numbering remain unchanged.

The templates use the IDs defined in [orchestrator.md](../roles/orchestrator.md#ids):

| ID | Meaning | Assigned by |
| --- | --- | --- |
| `Q-n` | Open question | any role raises it; the orchestrator numbers it in `status.md` |
| `US-n` | User story | business-analyst |
| `AC-n` | Acceptance criterion | business-analyst |
| `BR-n` | Business rule | business-analyst |
| `NFR-n` | Non-functional requirement | business-analyst |
| `ADR-n` | Architecture decision | software-architect |
| `T-n` | Task | engineering-planner |
| `TC-n` | Manual test case | qa-engineer |
| `CR-n` | Code review finding | code-reviewer |
| `SEC-n` | Security finding | security-reviewer |
| `BUG-n` | Defect | test-engineer, qa-engineer |

**Who decides an ADR.** The orchestrator accepts an ADR at gate G2, unless it makes or changes a project decision recorded in `.agents/context/` (the module list and dependencies between modules included), adds a runtime dependency, costs money or can't be undone. Then the user decides. A development-only tool needs no ADR, only a line in `technology-stack.md` (`architecture.11`). The [adr](architecture/adr.md) template has the rule.

ADRs are numbered within a work item. Outside it, for example in `.agents/context/decision-index.md`, refer to one as `<work-item>/ADR-n`, unless `.agents/context/documentation-index.md` records a different place and numbering.

## Using the templates

- **In a role:** open the template whose "Produces" column names your artifact, and save the result as its **Save as** section says.
- **As the orchestrator:** when routing work, name the artifact and its template, and check the result against the template's "Checks before handoff".

Use [docs-report](release/docs-report.md) for the author’s editing pass and [code-review-report](qa/code-review-report.md) for the independent reader’s observations.

Record discovery, publication and recovery in [work item status](orchestration/work-item-status.md). Keep approved project documents at their indexed destinations.

## Changing or adding a template

1. Keep every field that the role's outline and "Done when" list rely on. If you remove one, update the role file in the same change.
2. Keep the frontmatter accurate: `name` matches the file name, `filled_by` names real roles, and `output` names the file the template produces.
3. If the template produces a new work item file, add it to the work item folder table in [orchestrator.md](../roles/orchestrator.md#work-item-folder).
4. Update the tables in this README.
5. Point the Related sections of the relevant rule files to it.
