---
name: project-management
description: Coordinate product direction, ordered work, capacity, sprint delivery, feedback and evidence-based progress without replacing delivery workflows.
track: Docs for repository planning changes, Spike for external coordination, no track for read-only reports
roles: [orchestrator, product-manager, business-analyst, engineering-planner, technical-writer, code-reviewer, release-manager]
---

# Manage project delivery

**Use for** deciding what to build next and reviewing progress across work items after setup. Select the one step requested. Each step can run again on new evidence.

**Not for** implementing a feature, completing someone else’s work item or authorizing a deployment. Use [product discovery](product-discovery.md) for unclear product needs and [incident management](incident-management.md) immediately for production incidents.

## Route

Roadmap → ordered backlog → sprint forecast when applicable → coordinate delivery → review → improve. Request status at any time. On-demand and Kanban teams skip sprint steps.

## Throughout

- When GitLab owns planning, use [manage-gitlab](../skills/manage-gitlab/SKILL.md). Map the board order, issue and task criteria, single writer and sprint membership to the agreement. Compare the original selection with actual changes including automatic rollover. Reconcile conflicts with the owner before updating. Use the authorized connector or the [GitLab helper](../scripts/README.md#gitlabphp) and confirm each result. If GitLab hosts only code, keep the selected planning source.
- Read [project overview](../context/project-overview.md#delivery-planning), [planning rules](../rules/project-planning.md) and [manage-project](../skills/manage-project/SKILL.md). Check the source revision, runtime policy and writer. Resolve conflicts before updates. If planning is off, continue ordinary delivery. For a request to enable or change planning, propose a sourced update to the overview and obtain the user’s decision before creating or migrating a plan. Reconcile open sprints before leaving sprint or hybrid mode. Preserve closed history.
- A question, forecast preview or step 7 is read-only. No branch, work item, generated file or tracker write. Report uncertainties directly. A requested change uses one planning work item, branch and `status.md` under the normal intake and ownership rules. An active session resumes its own item. Link delivery items without changing their status files.
- Steps replace the assigned roles’ ordinary outputs. The product manager owns the plan, writes repository updates and prepares any tracker changes. The business analyst traces needs, the engineering planner forecasts effort, and the release manager verifies release references. They return evidence to the orchestrator. Only the user sets priorities, agrees sprint scope and changes, or accepts risk. Preserve decisions by dated source, including the previous order and why it changed.
- Use the [product backlog](../templates/product/project-plan.md) and [sprint entry](../templates/engineering/sprint-backlog.md) or equivalent external fields. For repository updates run `php .agents/scripts/project-plan.php --report`. When revising a plan, also [compare the prior revision](../scripts/README.md#project-planphp) before seeking review. For each update check [project planning review](../checklists/project-planning.md). Assign a separate reviewer who knows the subject and did not author the change. For example, a second product manager can check backlog decisions and a separate engineering planner can check capacity. Repository changes use the [Docs review and merge](small-change.md#3-review-code-reviewer-as-a-separate-agent-on-docs-the-role-that-owns-the-subject) on the same branch, including G4. Only the owning orchestrator executes external writes, after independent review and explicit approval per action and target. Recheck the source revision before writing and confirm the result afterward. Report pending sync on failure. Never duplicate the tracker.
- The user’s stopping point applies. Return proposed changes when asked for a draft. Stop before acting on open questions, stale data or missing authority. A planning decision covers no delivery gate or external action.

## Steps

### 1. Set direction (product-manager, technical-writer when the location changes)

Read approved product goals, capability maps, customer evidence, constraints and previous decisions. Propose measurable outcomes, epics, risks and milestone targets with owners. Link early risks to an epic or milestone. Distinguish deadlines from forecasts. Avoid invented dates. Check the roadmap with the user. For an approved new repository plan, initialize only the necessary fields, leaving other lists empty. For a new or changed location the technical writer updates the [documentation index](../context/documentation-index.md#where-documents-live) using the Docs track. An external source needs only a pointer to the approved planning agreement. Finish with the roadmap and unresolved trade-offs.

### 2. Refine the product backlog (product-manager, business-analyst, engineering-planner)

Use [manage-backlog](../skills/manage-backlog/SKILL.md). Reconcile discovery, bugs, audits, incidents, deferred scope, stakeholder feedback and retrospective actions. Deduplicate by outcome. Break oversized work into independently testable slices with acceptance conditions and dependency IDs. Propose the order, explain what moves down, resolve blockers and ask the user to decide. Return the ordered list and the first actionable items. Do not start delivery.

### 3. Plan a sprint (engineering-planner, product-manager)

Only for sprint or hybrid mode. Agree one goal, dates and success criteria. Apply [estimate-work](../skills/estimate-work/SKILL.md) and [manage-sprint](../skills/manage-sprint/SKILL.md). Select ready items in feasible dependency order. Show alternatives for shortages, what was left out and why. Record an approved forecast only after the user confirms the exact scope. Stop before activation or implementation.

### 4. Coordinate current work (orchestrator, engineering-planner, product-manager)

For a confirmed start, check the date, available capacity and prior commitments before activating the sprint. For Kanban propose the highest eligible item within the work limit. Mark it active only after separate delivery authorization and intake give it a work ID. In hybrid mode account for interruptions against reserve and count both lanes. Check the goal at each agreed check-in. Record observed progress, the next step, the blocker owner and escalation date. Reforecast after interruptions. Keep the original forecast and approved changes.

For each item return the appropriate existing prompt and work ID, or identify the next intake. Start delivery only under a separate authorized request. A scope change to approved work follows [change-request](change-request.md). A production emergency takes precedence over planning. Reconcile the impact after mitigation.

### 5. Review sprint outcomes (product-manager, business-analyst, release-manager)

Inspect the actual increment and evidence with stakeholders. Compare the observed result to the sprint goal. Record feedback or explicitly state whose response is pending. Reconcile every original and added selection, including removals. For unfinished work, retain prior evidence and return the remaining scope to the product backlog. Never auto-select it for another sprint. Record new requests as candidates. Report acceptance, merge and shipping separately. Stop at reviewed.

### 6. Run a retrospective (engineering-planner, product-manager)

After review, compare planned and observed outcomes. Check the previous improvements. Identify what helped, what slowed delivery and a small experiment with a success measure. Record the agreed action, follow-up item, owner and due date, or an explicit team decision to take no action. Close only the sprint and preserve its snapshot. Never close an unfinished delivery item or grant a Go. For continuous flow, log an agreed improvement in the backlog without creating a sprint.

### 7. Report project status (orchestrator)

Use [report-progress](../skills/report-progress/SKILL.md). Inspect the selected source and accessible work and release evidence. Return an as-of summary of progress, blockers and next decisions to the requester. Do not write files or post updates. If the tracker is unavailable, say which questions cannot be answered and what evidence is still available.

## Done when

The requested phase has a verified result or clearly reported gaps. The source and revision are identified. No unapproved work has started. For changes, the approved update is independently checked and confirmed at its destination. Preserve open obligations for [resume-task](../prompts/resume-task.md).

## Related

- [Plan the project](../prompts/plan-project.md), [refine the backlog](../prompts/refine-backlog.md), [plan a sprint](../prompts/plan-sprint.md), [coordinate work](../prompts/coordinate-work.md), [review a sprint](../prompts/review-sprint.md), [run a retrospective](../prompts/run-retrospective.md), [report progress](../prompts/project-status.md)
- [Orchestrator](../roles/orchestrator.md), [planning rules](../rules/project-planning.md), [plan checks](../scripts/README.md#project-planphp)
