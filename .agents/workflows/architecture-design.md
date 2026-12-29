---
name: architecture-design
description: Makes and records structural decisions - stack choices, module structure, cross-cutting concerns and structural changes - as an architecture design with ADRs, options compared, reviews, the user's approval where required, and updated context.
track: Spike
roles: [orchestrator, software-architect, security-reviewer, devops-engineer, database-engineer]
---

# Architecture design

Decides how the application, or one module, is structured, and records each decision so that all later work follows it. Decisions that fill or change a project decision are the user's.

**Use for.**

- A Project decisions entry in a rule file that has no value yet, such as the tenancy model or billing provider.
- Designing the structure of the whole application, or of a new module.
- Any change to the structure, the module list or a recorded decision (`architecture.12`, `domain-boundaries.13`).

Runs on its own as a Spike, with its own work item. Inside [project-initialization](project-initialization.md) or [module-development](module-development.md), it runs as a step of that work item instead: skip step 1, and write into that work item's folder and branch.

**Not for.**

- A change that fits the existing structure: its technical design is part of [feature-development](feature-development.md), started with the plan-feature prompt.

## Route

```text
intake → survey → options → design and ADRs → reviews → decisions (the user, or the orchestrator) → context updated → records merged → follow-up work proposed
```

## Throughout

- The orchestrator runs this workflow. It records every handoff, question, decision and approval in `status.md`, and checks each output against the role's "Done when" list and the template's "Checks before handoff".
- Each role reads its core rule files always, and its area rule files only when the design touches their area ([rules README](../rules/README.md#which-rules-each-role-follows)).
- Missing or conflicting information becomes a `Q-n`. Nobody fills the gap with a guess: claims about a package's maintenance, licence or cost name the source checked.
- No application code is changed. Follow-up work items make the changes.
- On its own, approved documents and context updates are committed on the branch `docs/<work-item-id>`, and merge through a pull request when the work closes ([runtime README](../runtime/README.md#where-work-items-live)). Pushing, opening the pull request and merging each need the user's approval, or a standing approval recorded in `status.md`.

## Steps

### 1. Intake (orchestrator)

- Restate the decision or design needed, and its scope: whole application, one module, or one concern.
- Create the branch `docs/<work-item-id>` (orchestrator.md, Branches), the work item folder and `status.md`, with track Spike.

### 2. Survey (software-architect)

- Fill in the Current state section of `architecture-design.md` from `.agents/templates/architecture/architecture-design.md`.
- List the Project decisions entries in scope, the existing ADRs in `decision-index.md`, and the rules that constrain the choice.

### 3. Options (software-architect)

For each decision, compare at least two real options. Laravel's first-party features and installed packages come first (`architecture.11`). For each option record:

- how well it fits the rules and constraints;
- cost and licence;
- maintenance status;
- migration effort from today.

Each claim about maintenance, licence or cost names the source checked and the date. If a source can't be reached, for example without network access, record the claim as unverified, with a `Q-n`.

### 4. Design and ADRs (software-architect)

- Complete `architecture-design.md`, and write one ADR per decision with `.agents/templates/architecture/adr.md`, status Proposed.
- If the decision touches authentication, authorization, payments, files, external calls, AI or Restricted data, write `threat-model.md` with `.agents/templates/architecture/threat-model.md` (`security.23`).

Apply [design-diagrams](../skills/design-diagrams/SKILL.md) to structural changes. Include the module dependency view. The orchestrator commissions any ER or topology sections from the specialists and hands their results to the architect.

### 5. Reviews

- security-reviewer reviews the threat model and the security section.
- devops-engineer checks that the deployment topology can be built and operated on the recorded platform.
- database-engineer checks the data and tenancy model, where the decision affects them.

Findings go back to software-architect, and the reviewer checks the changes.

The orchestrator runs [diagram-review](../checklists/diagram-review.md) on the design and records the result before decisions. A specialist who authored a section cannot independently review it. Assign a fresh reviewer for that section.

### 6. Decisions

- **The user decides** an ADR that sets or changes a project decision recorded in `.agents/context/`, adds a runtime dependency (`architecture.11`), costs money, or can't be undone.
- The orchestrator accepts the others.

Record each decision in the ADR's status, and in `status.md`.

### 7. Record (software-architect)

- Update the context files the decisions change (`documentation.8`): `architecture-context.md`, `technology-stack.md`, `domain-map.md`, `repository-map.md`, and `decision-index.md` for every accepted ADR (`documentation.4`).
- Mark replaced ADRs as superseded; never edit an accepted ADR to reverse it (`architecture.13`).

### 8. Follow-up (orchestrator)

- List the work items needed to put the decisions into effect, such as [refactoring](refactoring.md), [module-development](module-development.md) or [database-change](database-change.md). The user chooses which to start.
- On its own: commit approved documents and context updates. Obtain approval separately to push and open the pull request. Require the [Docs review](small-change.md) on this branch (`git.9`) before asking to merge.

## Done when

- Every decision in scope is accepted, or has an open `Q-n`.
- Every accepted ADR names a real alternative, and is listed in `decision-index.md`.
- The context files reflect the accepted decisions.
- Follow-up work items are listed.
- On its own, accepted designs, ADRs and context updates are merged at their durable locations.

## Related

- Templates: `.agents/templates/architecture/architecture-design.md`, `.agents/templates/architecture/adr.md`, `.agents/templates/architecture/threat-model.md`
- Rules: `architecture.11`, `architecture.12`, `architecture.13`, `domain-boundaries.13`, `documentation.4`, `documentation.8`, `security.23`
- Checklist: `.agents/checklists/architecture-review.md`
- Prompt: `.agents/prompts/design-architecture.md`
