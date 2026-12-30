# Roles

This folder defines the agent roles that plan, build, check and ship the Laravel application in this repository. Each file describes one role: what it is for, when it is engaged, what it reads, what it produces, what it must not do, and when its work counts as done.

Every request starts with the [orchestrator](orchestrator.md). It decides which roles a request needs, passes work between them, and stops wherever a person has to decide.

For GitLab work the orchestrator coordinates ownership and approved updates. DevOps verifies the pipeline. The reviewer checks the actual MR head and evidence. See [manage-gitlab](../skills/manage-gitlab/SKILL.md).

## Roles at a glance

| # | Role | Responsible for | Produces |
|---|---|---|---|
| 1 | [Orchestrator](orchestrator.md) | Routing each request through the roles, enforcing gates, escalating to you | `status.md` |
| 2 | [Product Manager](product-manager.md) | Problem, users, goals, success metrics, scope | `brief.md` |
| 3 | [Business Analyst](business-analyst.md) | User stories, acceptance criteria, business rules, permissions, data, edge cases | `requirements.md` |
| 4 | [Software Architect](software-architect.md) | How the change fits the existing app; decisions recorded as ADRs | `architecture.md` |
| 5 | [Engineering Planner](engineering-planner.md) | Small, ordered tasks with one owner each; checks every acceptance criterion is covered | `tasks.md` |
| 6 | [UI/UX Designer](ui-ux-designer.md) | Flows, screens, states, accessibility and Figma handoff | `design.md` or a separate read-only review report |
| 7 | [Database Engineer](database-engineer.md) | Migrations, indexes, models, factories, seeders, backfills | Code, plus a section in `implementation.md` |
| 8 | [Backend Engineer](backend-engineer.md) | Routes, validation, authorization, business logic, jobs, API responses | Code, plus a section in `implementation.md` |
| 9 | [Frontend Engineer](frontend-engineer.md) | The UI from `design.md`, on the project's Blade, Livewire or Inertia stack | Code, plus a section in `implementation.md` |
| 10 | [Integration Engineer](integration-engineer.md) | Third-party APIs, webhooks, external providers | Code, plus a section in `implementation.md` |
| 11 | [AI Engineer](ai-engineer.md) | Model calls, prompts, output validation, evals, cost | Code, plus a section in `implementation.md` |
| 12 | [Test Engineer](test-engineer.md) | Automated tests that prove every acceptance criterion | Tests, plus `test-report.md` |
| 13 | [Code Reviewer](code-reviewer.md) | Correctness and maintainability review of every change | `code-review.md` |
| 14 | [Security Reviewer](security-reviewer.md) | Vulnerability review and dependency audit | `security-review.md` |
| 15 | [QA Engineer](qa-engineer.md) | Checking the running app against every acceptance criterion and role | `qa-report.md` |
| 16 | [DevOps Engineer](devops-engineer.md) | CI, environments, deployment, queue workers, scheduler | CI and infrastructure changes, plus `deployment.md` |
| 17 | [Technical Writer](technical-writer.md) | Docs for developers, API consumers, operators and end users | Docs, plus `docs.md` |
| 18 | [Release Manager](release-manager.md) | Readiness check, go/no-go, deploy coordination, post-release checks | `release.md` |

## Planning responsibilities

For [project management](../workflows/project-management.md), the product manager maintains the approved roadmap and backlog. The analyst defines testable results. The planner checks dependencies and capacity. The orchestrator coordinates existing delivery tracks and performs approved tracker writes. The technical writer keeps the planning location in the documentation index. Release and review owners verify their own areas independently of the plan author. Status questions and forecasts requested as previews are read-only.

## How a request flows

Use the [assignment message](orchestrator.md#assignment-and-return) to specify ownership, inputs and required evidence. Follow [Execution and handoffs](orchestrator.md#execution-and-handoffs) for every assignment. Each role’s Done when list identifies the evidence to return for its work. The workflow step takes precedence when it specifies different outputs or checks.

The orchestrator first sorts each request into a track. A new feature takes the full route:

```text
request
  → orchestrator
  → product-manager → business-analyst ...................... G1 Scope       (you approve)
  → software-architect ∥ ui-ux-designer → engineering-planner  G2 Design
  → database / backend / frontend / integration / AI engineers
  → test-engineer ............................................ G3 Build
  → technical-writer ∥ devops-engineer (docs, deployment notes)
  → code-reviewer ∥ security-reviewer ........................ G4 Review
  → qa-engineer .............................................. G5 Acceptance
  → merge → release-manager .................................. G6 Release     (you approve)
```

`∥` means the roles run in parallel. A role is engaged only when the work needs it: engineers only for the tasks `tasks.md` assigns them, the designer only when the UI changes, devops-engineer only when the work has deploy-affecting items, and security-reviewer on every Feature, and on other tracks only where the track always has it or the work touches a sensitive area. Docs and deployment notes come before review, so that they are reviewed with the code.

The other tracks (Bug, Refactor / chore, Small change, Docs, Infra / CI, Setup and Spike) take shorter routes, and Incident and Release are run by their own workflows. A bug fix, for example, skips product and architecture, but always gets a regression test, a code review and a QA check. Every track that merges code passes G4. The full route for each track is in [orchestrator.md › Tracks](orchestrator.md#tracks), and each route is spelled out step by step in [.agents/workflows/](../workflows/README.md).

When a reviewer or tester raises a finding, the orchestrator sends it back to the role that owns the code. Once it is fixed, the role that raised the finding checks the fix.

## Where the work goes

Each request that changes something gets a work item folder, `.agents/runtime/<YYYYMMDD>-<short-slug>/`, and a branch. Every role writes its artifact (`brief.md`, `requirements.md` and so on) there, and the orchestrator tracks progress, open questions, assumptions and decisions in `status.md`. Use the selected store and commit the folder only in `git` mode ([runtime README](../runtime/README.md#where-work-items-live)). Questions and read-only investigations get no folder.

Code, migrations, tests and documentation go into the Laravel project itself, not into the work item folder.

## Shared conventions

Every author applies [write-documentation](../skills/write-documentation/SKILL.md) to changed project documents. A different reader tests the result before approval. For discovery and features owners report [documentation impact](../skills/manage-documentation/SKILL.md#track-documentation-impact) to the orchestrator at each handoff. The independent reviewer checks for omitted updates too.

These are defined once, in [orchestrator.md](orchestrator.md); every role uses them.

- **IDs.** Every item gets a numbered ID:

  | ID | Meaning |
  |---|---|
  | `Q-n` | open question |
  | `US-n` | user story |
  | `AC-n` | acceptance criterion |
  | `BR-n` | business rule |
  | `NFR-n` | non-functional requirement |
  | `ADR-n` | architecture decision |
  | `T-n` | task |
  | `TC-n` | manual test case |
  | `CR-n` | code review finding |
  | `SEC-n` | security finding |
  | `BUG-n` | defect |

- **Severity.** Every finding is Critical, High, Medium or Low.
  - Critical and High block the gate: the merge at G4, acceptance at G5, and the release.
  - Medium fixes must be verified by the role that raised them, or the risk accepted by you; the acceptance is recorded.
  - Low is optional.
- **Gates.** G1 to G6, as in the diagram above. You approve G1 (scope) and G6 (release); the orchestrator checks the others against the files. Each track uses only some gates ([orchestrator.md › Gates on each track](orchestrator.md#gates-on-each-track)).
- **Branches.** Each work item has its own branch, `<type>/<YYYYMMDD>-<slug>`, with the type set by its track ([orchestrator.md › Branches](orchestrator.md#branches)).

### Visual design responsibilities

The UI designer prepares the specification. The orchestrator coordinates authorized Figma work and records the user's visual approval. A second UI/UX Designer [checks the design](ui-ux-designer.md#independent-ux-review) in a separate agent or fresh session before the user decides. Frontend builds from the approved sources. An independent reviewer compares the rendered UI and QA exercises it. Follow [design-ui](../skills/design-ui/SKILL.md#visual-approval).

### Diagram responsibilities

The [visual modeling table](../rules/visual-modeling.md#rules) assigns each view to its author. The planner maps paths to tasks, the test engineer maps them to assertions and the writer checks published references. The orchestrator assigns independent visual inspection and checks evidence at the applicable checkpoint. The independent code reviewer verifies implementation drift with [diagram-review](../checklists/diagram-review.md).

## Anatomy of a role file

Every role file has the same core sections, so any agent can pick one up and know what to do:

| Section | What it says |
| --- | --- |
| Frontmatter | `name` (matches the file name) and a one-line `description` |
| Mission | Why the role exists |
| Engage when | Which tracks, workflow steps and situations call for it |
| Inputs | What it reads before starting. The orchestrator has none: it starts from the request |
| Ground rules | The four shared rules below, each pointing to the skill that carries it out |
| Responsibilities, Standards or What to check | What it does, and the Laravel practices it follows. The engineering roles' Standards include a Tenancy section, with 404 for another tenant's record (`tenancy.9`) |
| First, identify the stack, setup or platform | For frontend-engineer, test-engineer and devops-engineer: what to find out from the repository before working |
| Verify or Run | For the engineering roles and test-engineer: the checks to run before handing off |
| Output | The file it produces, pointing to its template in `.agents/templates/` |
| Boundaries | What it must not do, and which role does it instead |
| Done when | The checklist the orchestrator uses to accept the work |
| Handoff | Who receives the work next, and how to report when run as a separate agent |

The four ground rules, which every role follows:

1. **Check before stating.** Read the code, `composer.json`, `package.json`, config and the work item's files. Never assume a version, package or behaviour ([survey-laravel-project](../skills/survey-laravel-project/SKILL.md)).
2. **Raise questions; don't guess.** Missing or contradictory information becomes a question, which the orchestrator records as a `Q-n` in `status.md`. Any assumption a role proceeds on is stated in its handoff, so that it is recorded and confirmed.
3. **Apply your rules, and stay in role.** Read the role's core rule files on every task, and its area files when the task touches their area ([apply-rules](../skills/apply-rules/SKILL.md)). Work that belongs to another role goes through the orchestrator.
4. **Know which instruction wins.** When two instructions disagree, follow [AGENTS.md › Which instruction wins](../../AGENTS.md#which-instruction-wins): the user's words, then rules and context, then the prompt, the workflow, the orchestrator, the role file, the template and the skill. Where a workflow step names other inputs or another output than the role file, the step wins.

A role started as a separate agent also follows [AGENTS.md › Working as a role agent](../../AGENTS.md#working-as-a-role-agent): it never talks to the user or takes an action that needs approval, doesn't write `status.md`, and ends its report with `QUESTION:` and `NEEDS APPROVAL:` lines.

Because of rule 1, the role files hard-code nothing about this project's stack. Each role finds out the Laravel and PHP versions, frontend stack, test framework, hosting platform and AI provider from the repository and `.agents/context/`, or asks.

## What needs your approval

The complete list of irreversible and outward-facing actions is the [request-approval action table](../skills/request-approval/SKILL.md#actions-that-need-approval). The [orchestrator’s escalation list](orchestrator.md#escalate-to-the-user-when) includes the whole table. Examples elsewhere never narrow it.

The orchestrator stops and asks you before the actions below. A role run as a separate agent never asks you itself: it returns a `NEEDS APPROVAL:` line, and the orchestrator asks. Each approval covers one action, unless you grant a standing approval for named actions, or your Go at G6 lists them ([request-approval](../skills/request-approval/SKILL.md)).

- approving scope (G1), the exact reviewed design in Figma modes, or a release (G6);
- any irreversible or outward-facing action: deploying, running migrations on a shared database, deleting data, rewriting git history, pushing, publishing, sending messages or spending money;
- leaving a Medium or worse finding unfixed (only you can accept a risk).

The orchestrator also escalates to you when:

- a requirement is ambiguous in a way that changes what gets built;
- scope grows beyond the brief;
- a Critical finding appears;
- the same gate fails twice for the same reason.

## Using the roles

- **Full workflow:** give an agent [orchestrator.md](orchestrator.md) as its instructions, then the request. It routes the request from there.
- **A single role:** give an agent that role's file, and point it at the work item folder. It reads the inputs listed in its file and writes its own artifact.
- **Shared procedures:** the skills in [.agents/skills/](../skills/README.md) spell out how roles do the steps they all share, such as filling in a template, running a checklist, recording a finding, or asking for approval.

## Customising for this project

| Put this | Here | Used by |
| --- | --- | --- |
| Product, users, domain, hosting, design system | `.agents/context/` | every role |
| Project rules that override role defaults | `.agents/rules/` | every role |
| Templates that replace the artifact outlines in role files | `.agents/templates/` | every role |
| Review checklists | `.agents/checklists/` | 16 of the 18 roles; see [checklists/README.md](../checklists/README.md#which-checklists-each-role-uses) |
| Procedures shared by roles | `.agents/skills/` | every role; see [skills/README.md](../skills/README.md#which-roles-use-each-skill) |

## Adding or changing a role

1. Create the file with the same sections as the others. Make the frontmatter `name` match the file name.
2. Add the role to the table at the top of this README.
3. In [orchestrator.md](orchestrator.md):
   - add the role's artifact to the work item folder table;
   - place the role in the tracks where it belongs;
   - update any gate it affects.
4. Update the Engage when and Handoff sections of the roles just before and after it.
