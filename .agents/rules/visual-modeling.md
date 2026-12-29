---
name: visual-modeling
description: Which diagrams a change needs, who creates them, and how to check them against scope, design and implementation.
applies_to: [orchestrator, business-analyst, software-architect, engineering-planner, ui-ux-designer, database-engineer, devops-engineer, code-reviewer, test-engineer, technical-writer]
---

# Visual modeling

Use diagrams to answer concrete questions about the change. An unchanged screen, table or service does not by itself trigger a new drawing.

**How to read these rules.** MUST is mandatory. SHOULD allows a documented reason to deviate. Cite IDs such as `visual-modeling.1`. These rules override role defaults.

**Severity of violations.** Medium by default. Apply the higher severity of any underlying defect. Escalate Critical findings immediately.

## Project decisions

Use the approved scope, project terminology and documentation conventions. No new stack choice is required. A specific notation requested by the user takes precedence.

## Rules

- **visual-modeling.1** At each applicable step the owner MUST assess the changed behavior against the table below. Include every triggered view and any view the user requested. Reuse an accurate existing view by stable path and section. Group the remaining views under a specific N/A reason. A simple CRUD edit on an existing table, one screen and unchanged permissions can need no diagrams. Size alone never overrides a trigger.
- **visual-modeling.2** The named role MUST provide the following views in the step's existing output. For a shared file, return a section to its designated writer. The orchestrator sequences writes and routes specialist contributions. Module scope goes in the brief. For structural design, integrate specialist views in `architecture-design.md`.

| View | Trigger and content | Owner | Default output and checkpoint |
| --- | --- | --- | --- |
| Use case | Several actors with different capabilities or complex permissions. Show actors, goals, system boundary and denied actions in the accompanying permissions matrix. | business-analyst | `requirements.md`, G1 |
| Activity | Business decisions, concurrent paths or compensation. Label conditions, alternatives and outcomes, including failure. | business-analyst | `requirements.md`, G1 |
| Class | Significant domain types, invariants or relationships change. Show responsibilities, associations and multiplicities. | software-architect | `architecture.md`, G2 |
| Sequence | A changed API interaction, multi-service operation, event or queue. Show ordering, sync versus async calls, failures, retries and duplicate handling where relevant. | software-architect | `architecture.md`, G2 |
| State machine | Lifecycle rules or transitions change. Show initial and terminal states, events, guards and forbidden transitions in notes. | software-architect | `architecture.md`, G2 |
| Component | A new module, architectural boundary or dependency changes. Identify owners, public interfaces and dependency direction. Check for cycles. | software-architect | `architecture-design.md` or `architecture.md`, design review |
| ER | A schema or relationship changes. Show affected tables, keys, cardinality, tenant ownership and deletion rules. Include isolated tables when relevant. | database-engineer | Data model in `architecture.md`, before build |
| Deployment | Infrastructure or runtime topology changes. Show affected environments, nodes, workers, connections, trust boundaries and rollback path. | devops-engineer | `infra-plan.md` or architecture section, before approval |
| User flow | A journey spans multiple screens. Show entry, routes, permission branches, errors, recovery and exit. | ui-ux-designer | `design.md`, G2 |

- **visual-modeling.3** Sources MUST be editable, local and reviewable (`documentation.12`). Use Mermaid for supported views. For strict UML use PlantUML or an approved equivalent supporting the notation. A labeled flowchart may represent activity, component, deployment or actor interactions when strict UML is unnecessary. Label it as a flowchart. ER and user flow are complementary views. Never present an approximation as formal UML.
- **visual-modeling.4** Each diagram MUST have a title, a short text explanation, a reference to a requirement, decision or contract and a current or proposed label. Use consistent names and synthetic data. Keep secrets, real personal data and restricted details out of diagrams. Never upload project diagrams to public rendering services.
- **visual-modeling.5** Render each source with a compatible local renderer and inspect its readability under [diagram quality](diagram-quality.md). Record tool, version, source revision or digest, result and any limitations. Without a compatible tool, record syntax as unverified, continue independent work and hold the affected checkpoint. Ask before installing tools. A structural scan alone cannot pass syntax validation.
- **visual-modeling.6** The orchestrator MUST check the applicable views and exemptions before scope approval and design acceptance. Where the track has no such gate, use its existing design or review step. Keep approval authority unchanged. When a task plan is due, it MUST map modeled behavior to tasks and checks. Do not manufacture extra stages for a small change.
- **visual-modeling.7** On scope, design or code changes, update affected sources, revisit exemptions and repeat relevant checks. An independent reviewer MUST compare the model with the changed implementation and tests at the reviewed revision. Report mismatches to the owning role and verify corrections before treating the affected model as current.

## How to check

Run [diagram-review](../checklists/diagram-review.md) on the applicable phase. Follow one successful path and one relevant denied, exceptional or recovery path through the evidence. Cross-check names, transitions and dependencies across views.

## Related

- [Diagram quality](diagram-quality.md) for delivered previews and visual review.

- [Design diagrams](../skills/design-diagrams/SKILL.md), [architecture](architecture.md), [documentation](documentation.md)
- [Module brief](../templates/product/prd.md), [feature specification](../templates/product/feature-specification.md), [technical design](../templates/architecture/technical-design.md), [architecture design](../templates/architecture/architecture-design.md), [UI design](../templates/design/ui-design.md), [plan](../templates/engineering/implementation-plan.md)
