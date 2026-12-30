# Skills

This folder holds the procedures that roles share: how to survey the project, keep a work item's record, apply the rules, fill in a template, run a checklist, record a finding, verify a claim, fill in the context files, and ask for approval. The design-diagrams skill coordinates visual models across roles. The design-ui skill covers screen design. Each one is a folder with a `SKILL.md`, in the format agent tools use for skills: a `name`, a `description` that says when to use it, then the steps.

A skill adds no rules. Each one names the files it is based on under "Source of truth", and those files win if they disagree.

- [Roles](../roles/README.md) say who does the work.
- [Workflows](../workflows/README.md) say when.
- [Rules](../rules/README.md) say what it must meet.
- [Templates](../templates/README.md) and [checklists](../checklists/README.md) give the shape of the output.
- Skills say how to carry out the steps that recur across all of them.

## Skills at a glance

| # | Skill | Use when | Based on |
| --- | --- | --- | --- |
| 1 | [survey-laravel-project](survey-laravel-project/SKILL.md) | Before stating any version, package or behaviour, and in project-initialization step 2 | [project-initialization](../workflows/project-initialization.md), the [context](../context/README.md) files |
| 2 | [manage-work-item](manage-work-item/SKILL.md) | In installed projects only, tracking outcomes and recovery, starting a request, raising a question, handing over, recording a gate or decision, resuming | [orchestrator.md](../roles/orchestrator.md) |
| 3 | [apply-rules](apply-rules/SKILL.md) | Before designing, building or reviewing, and whenever a rule defers to a recorded decision | [The rules README](../rules/README.md) |
| 4 | [fill-template](fill-template/SKILL.md) | Writing any work item file other than `status.md` | [The templates README](../templates/README.md), the orchestrator's file tables |
| 5 | [run-checklist](run-checklist/SKILL.md) | A gate, review, audit or readiness step names a checklist | [The checklists README](../checklists/README.md) |
| 6 | [record-finding](record-finding/SKILL.md) | A review, test, checklist or audit finds a problem, or a finding's status changes | [audit-finding](../templates/qa/audit-finding.md), [defect-report](../templates/qa/defect-report.md) |
| 7 | [verify-claim](verify-claim/SKILL.md) | Verifying fixes, checking claims before a gate, resuming work | [independent-verification](../workflows/independent-verification.md) |
| 8 | [fill-context](fill-context/SKILL.md) | Filling in `.agents/context/`, or updating it when a recorded fact changes | [The context README](../context/README.md) |
| 9 | [request-approval](request-approval/SKILL.md) | The next step is irreversible or reaches outside the repository | [AGENTS.md](../../AGENTS.md#ground-rules), `git.10`, `deployment.1`, [orchestrator.md](../roles/orchestrator.md) |
| 10 | [design-ui](design-ui/SKILL.md) | A Feature work item changes the UI, or a bug fix changes what users see or do | [ui-ux-designer.md](../roles/ui-ux-designer.md), the [ui-design](../templates/design/ui-design.md) template, [design-system](../context/design-system.md) |
| 11 | [design-diagrams](design-diagrams/SKILL.md) | Selecting, rendering and inspecting diagrams and delivering SVG and PNG previews | [visual-modeling](../rules/visual-modeling.md), [diagram-review](../checklists/diagram-review.md) |
| 12 | [manage-documentation](manage-documentation/SKILL.md) | Track documentation impact from discovery through review and preserve project knowledge | [documentation](../rules/documentation.md) |
| 13 | [write-documentation](write-documentation/SKILL.md) | Write for a specific audience and check comprehension | [documentation](../rules/documentation.md), [documentation review](../checklists/documentation-review.md) |
| 14 | [manage-project](manage-project/SKILL.md) | Coordinate a shared roadmap, milestones, risks, planning ownership and cross-item handoffs | [project planning](../rules/project-planning.md) |
| 15 | [manage-backlog](manage-backlog/SKILL.md) | Capture, deduplicate, order and refine product backlog items | [project planning](../rules/project-planning.md) |
| 16 | [estimate-work](estimate-work/SKILL.md) | Forecast effort and available capacity for backlog selection, sprint changes or an interrupted plan | [project planning](../rules/project-planning.md) |
| 17 | [manage-sprint](manage-sprint/SKILL.md) | Plan a sprint, coordinate selected work, reconcile the review and turn retrospective decisions into tracked improvements | [project planning](../rules/project-planning.md) |
| 18 | [report-progress](report-progress/SKILL.md) | Answer project status questions with dated evidence, blockers, dependencies, risk owners and next decisions | [project planning](../rules/project-planning.md) |
| 19 | [manage-gitlab](manage-gitlab/SKILL.md) | Coordinate issues, handoffs, sprints and merge requests with the included GitLab templates | [Git](../rules/git.md), [project planning](../rules/project-planning.md) |

## Which roles use each skill

| Skill | Used by |
| --- | --- |
| survey-laravel-project | software-architect for the initialization survey; any role before it states a fact about the code |
| write-documentation | Authors of project documents and independent reviewers |
| manage-documentation | Every project role, coordinated by the orchestrator |
| manage-work-item | The orchestrator; any role that raises a question or hands work over |
| apply-rules | Every role, for the rule files the [rules README](../rules/README.md#which-rules-each-role-follows) lists for it |
| fill-template | Every role that writes a work item file |
| run-checklist | The roles each checklist names ([checklists README](../checklists/README.md#which-checklists-each-role-uses)) |
| record-finding | code-reviewer (`CR-n`), security-reviewer (`SEC-n`), test-engineer and qa-engineer (`BUG-n`) |
| verify-claim | The verifiers in [independent-verification](../workflows/independent-verification.md), step 2: code-reviewer, security-reviewer, qa-engineer and test-engineer. Also the orchestrator, when resuming work |
| fill-context | The maintainers named in each context file: product-manager, business-analyst, software-architect, devops-engineer, technical-writer, release-manager, ui-ux-designer and frontend-engineer |
| request-approval | Every role. Mostly the orchestrator, release-manager and devops-engineer |
| design-ui | ui-ux-designer |
| design-diagrams | orchestrator, business-analyst, software-architect, database-engineer, devops-engineer, ui-ux-designer, engineering-planner, test-engineer, technical-writer, code-reviewer |
| manage-project | Orchestrator and product manager |
| manage-backlog | Product manager and business analyst |
| estimate-work | Engineering planner |
| manage-sprint | Product manager and engineering planner |
| report-progress | Orchestrator, with evidence from delivery owners |
| manage-gitlab | Orchestrator with planning, review and DevOps roles |

## Where each skill comes in

| Skill | Workflow steps |
| --- | --- |
| survey-laravel-project | project-initialization step 2; architecture-design step 2; any step that needs a fact from the code |
| write-documentation | Drafting, editing, handoff and review before approval or delivery |
| manage-documentation | Intake, planning, review and closure on every track |
| manage-work-item | Intake in every workflow, then every handoff and gate; resume-task |
| apply-rules | Design, build and review steps in every workflow that changes code |
| fill-template | Every step that writes a work item file |
| run-checklist | G2 (definition of ready), G4 (code and security review), release-management step 5 (readiness), the audits, and closing a work item (definition of done) |
| record-finding | code-review step 4; the review, test and acceptance steps of feature-development and bug-fix; security-audit step 5; qa-audit step 5 |
| verify-claim | code-review step 7; independent-verification; before a gate; resume-task |
| fill-context | project-initialization steps 3, 4 and 10; product-discovery step 7; architecture-design step 7; module-development step 7; release-management step 9; database-change, for the personal data inventory |
| request-approval | Before every push, pull request, merge, tag, deploy, shared-database migration, data deletion, message or payment. For example: feature-development steps 10 and 12, and release-management steps 1, 4 and 6 to 9 |
| design-ui | feature-development step 4; bug-fix, when triage (step 4) finds the fix changes what users see or do |
| design-diagrams | Feature scope, design and plan, module and infrastructure design, changed models at review |
| manage-project | All planning steps and delivery handoffs |
| manage-backlog | Refinement and delivery feedback |
| estimate-work | Refinement, forecasting and replanning |
| manage-sprint | Sprint planning through retrospective |
| report-progress | Status and sprint review |
| manage-gitlab | GitLab setup, planning, intake, recovery, review and status |

## Loading the skills

Skills only help an agent that knows about them.

- **Tools that support skills** load a skill when the task matches its `description`, from the folder the tool reads skills from. Check your tool's documentation for that folder; it may not be `.agents/skills/`. Claude Code, for example, reads project skills from `.claude/skills/`. The installer copies them there ([install.php](../scripts/README.md#installphp)); after that, run `php .agents/scripts/sync-skills.php` whenever a skill changes, to copy it again, with their links rewritten to point back into `.agents/`. For another tool, add `--target=<its folder>` ([scripts README](../scripts/README.md#sync-skillsphp)).
- **Tools without skill support** can still use them. Point the agent at the `SKILL.md` it needs, as you would point it at a role file.
- **Roles and prompts** mention this folder in their READMEs, so an agent following them knows the procedures exist.

## How a skill is laid out

| Part | What it holds |
| --- | --- |
| Frontmatter | `name` (matches the folder name; lowercase words joined by hyphens), and `description` (what the skill does and when to use it; at most 1,024 characters) |
| Title and purpose | What the procedure is for, in a sentence or two |
| Use when, Not for | When to use it, and which skill or file to use instead |
| Source of truth | The files the skill is based on. If they disagree with it, they win |
| Steps, and tables | The procedure itself |
| Handoff check | What to compare with the requested outcome before reporting the result, under [Execution and handoffs](../roles/orchestrator.md#execution-and-handoffs) |
| Related skills | The skills it hands over to |

## Scaffold defaults

These conventions are part of the scaffold, and hold until a project records otherwise:

| Choice | Where |
| --- | --- |
| Skills are procedures over the existing files, not entry points (the prompts are) and not Laravel recipes | Every skill |
| The survey is read-only. It installs nothing, runs only read-only `artisan` commands that can't reach a shared database, and copies no secret values | [survey-laravel-project](survey-laravel-project/SKILL.md) |
| The approval list adds posting pull request comments and using production data. After a refusal, the agent doesn't look for another way to do the same thing | [request-approval](request-approval/SKILL.md) |
| An open question is also marked in the document itself, as "Open: Q-n" | [fill-template](fill-template/SKILL.md) |
| The skills are edited only in `.agents/skills/`. sync-skills copies them to a tool's folder on request, and never changes a skill folder there that it didn't create | This README, Loading the skills; [sync-skills.php](../scripts/sync-skills.php) |
| design-ui is one role's procedure rather than a shared one, and it adds a step the role file doesn't have: agreeing routes and data with software-architect | [design-ui](design-ui/SKILL.md) |

## Changing or adding a skill

1. **Base it on existing files.** A skill describes how to follow the roles, rules, workflows, templates or checklists, and lists them under "Source of truth". If the procedure needs a new rule, add the rule first.
2. **Name it** with lowercase words joined by hyphens. The folder and the `name` field must match.
3. **Write the description for matching.** Say what the skill does and when to use it, in at most 1,024 characters. Agents choose skills by their descriptions.
4. **Keep the parts above,** and link related skills both ways.
5. **Update the tables in this README.** Then run `php .agents/scripts/sync-skills.php` in projects that use a tool's skills folder, so the copies follow.
