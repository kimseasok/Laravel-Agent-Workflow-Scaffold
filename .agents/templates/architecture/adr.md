---
name: adr
description: Architecture decision record (ADR-n) - the context, decision, alternatives and consequences of one significant choice, including new dependencies, with its status and place in the decision index.
filled_by: [software-architect]
output: a block in architecture.md or architecture-design.md
---

# ADR

Records one significant decision, so that later work can follow it or deliberately replace it.

**When to use.**

- Any significant design choice.
- Every new runtime dependency: `require` in `composer.json`, or `dependencies` in `package.json` (`architecture.11`). A development-only tool needs a line in `technology-stack.md` instead, not an ADR.
- Any change to the structure, the module list, a dependency between modules (`domain-boundaries.13`) or a recorded decision (`architecture.12`).
- A deviation from a rule's SHOULD that is not limited to one work item.

**Save as.** A block under "Decisions" in `architecture.md` or `architecture-design.md`.

**How to fill it in.**

- Copy the block below and replace every `<placeholder>`.
- Don't guess. Maintenance status, licence and alternatives must come from sources you checked; name them.
- Name at least one alternative you really considered.
- Number ADRs within the work item. In `.agents/context/decision-index.md`, refer to an ADR as `<work-item>/ADR-n`, unless `documentation-index.md` records a different place and numbering for ADRs.
- Once an ADR is accepted, never edit it to reverse it. Write a new ADR that supersedes it, and set the old one's status (`architecture.13`).

## Template

````markdown
### ADR-<n>: <decision in a few words>

- Status: Proposed | Accepted | Superseded by <work-item>/ADR-<n> | Deprecated
- Date: <YYYY-MM-DD>
- Decided by: <the user | orchestrator at G2>
- Supersedes: <work-item>/ADR-<n>, or none
- Rules and decisions affected: <rule IDs, context entries>

#### Context
<The problem, the forces and constraints, and what the code does today.>

#### Decision
<What we will do, stated so that a reviewer can check the code against it.>

#### Alternatives considered
| Option | Pros | Cons | Why not chosen |
| --- | --- | --- | --- |
| <option> | | | |

#### Consequences
- Positive: <what gets easier>
- Negative: <what gets harder, what it costs>
- Follow-up: <tasks, context updates, flags to remove>

#### Dependency details
<Only when the ADR adds a runtime package (`architecture.11`).>
| Package | Version | Why needed | Maintenance (last release, open issues) | Licence | Alternatives, including Laravel first-party |
| --- | --- | --- | --- | --- | --- |
````

**Who decides.** The orchestrator accepts an ADR at gate G2. The user must decide when the ADR does any of these:

- makes or changes a Project decisions entry recorded in `.agents/context/`, which includes the module list and the dependencies between modules in `domain-map.md`;
- adds a runtime dependency (`architecture.11`);
- costs money;
- can't be undone.

Set "Decided by" to match, and record the user's decision in the work item's `status.md`.

## Checks before handoff

- The decision can be checked against the code.
- At least one real alternative is recorded.
- A dependency ADR covers why it is needed, its maintenance, its licence and the alternatives.
- An accepted ADR is listed in `decision-index.md` with its status (`documentation.4`).

## Related

- Templates: [technical-design.md](technical-design.md), [architecture-design.md](architecture-design.md)
- Rules: `architecture.11`, `architecture.12`, `architecture.13`, `domain-boundaries.13`, `documentation.4`
