---
name: design-diagrams
description: Select, draw and validate UML and related diagrams for scope, architecture, data, UI and infrastructure changes. Use during planning, at design gates and when checking implementation drift.
---

# Design diagrams

**Use when.** Assess the changed scope before G1, before design acceptance and when reviewing a change to modeled behavior.

**Not for.** Pixel layouts, task lists or substituting a picture for acceptance criteria. Use [design-ui](../design-ui/SKILL.md) for screen states and wireframes.

## Source of truth

- [Visual modeling](../../rules/visual-modeling.md#rules) defines triggers, owners and evidence. [Diagram review](../../checklists/diagram-review.md) controls the handoff.
- [Diagram quality](../../rules/diagram-quality.md) defines layout, preview delivery and visual sign-off.
- Follow the selected workflow, its output template and [gate owners](../../roles/orchestrator.md#gates). A role returns sections to the designated writer and reports gaps to the orchestrator.

## Steps

1. Read the changed stories, decisions, current code and contracts relevant to your role. Separate facts from proposals. A missing decision becomes a question, never an invented node or transition. Route requests for another role through the orchestrator.
2. Apply the trigger table to the **change**. For each due view, choose create, revise, reuse or N/A with evidence. Group exclusions by reason. Example for an existing CRUD label edit: “No diagrams. Only the label changes on one screen. Permissions, behavior, schema, dependencies and infrastructure are unchanged.”
3. Put the editable block beside the decision it explains. Use the same actor, event, state and field names across artifacts. Split unrelated paths. Describe the outcome and failure path in text. Cite the source IDs, then give the planner the corresponding checks. Read only the relevant [examples](examples.md).
4. Use Mermaid `classDiagram`, `sequenceDiagram`, `stateDiagram-v2` and `erDiagram` for their respective views. Use `flowchart` for the other informal views. For a formal UML request, choose the matching UML notation and a compatible local tool such as [PlantUML](strict-uml.md). Do not silently substitute a flowchart. If the tool or notation is undecided, report the specific gap.
5. Use the [local tools](../../scripts/README.md#diagram-tools). Review the source for private content and external dependencies first. Run `php .agents/scripts/render-diagrams.php NEW_FOLDER SOURCE` with the real artifact and a fresh output folder. The command validates syntax, measures text and creates the gallery. For another approved notation render both formats locally. If a tool is unavailable, report the specific unverified views and hold their checkpoint. Ask before installing anything.
6. Open the gallery, SVG and PNG. Check labels at the intended width and full size. Use consistent direction, high contrast, short verb labels and enough space between paths. Review the 14 px type, 40-character label, 15-node and 7-participant targets. Split crowded diagrams into a short overview and focused views. Retain recovery, denial and timeout paths. Fix and render again in a fresh folder until readable.
7. Deliver working preview links or attachments alongside the editable source and summary. Never upload private diagrams to a public service. Give an independent reader the preview and requirements. Record the source digest, tool versions, viewing width and their findings. If an image cannot be opened or a warning is unresolved, leave the review pending.
8. Compare each decision and relationship with the approved requirements. On implementation review, trace the changed paths to actual code and assertions. Check retries, tenant isolation and negative outcomes where relevant. Route conflicting requirements back before silently changing a model. Recheck dependent views after corrections.

## Handoff check

Identify the owner, view and source location, covered requirement or decision, validation evidence, justified exclusions and any open discrepancy. Link reused diagrams instead of maintaining two copies. An author's render is evidence of syntax only. The orchestrator checks design coverage and an independent reviewer checks implementation.

## Related skills

- [write-documentation](../write-documentation/SKILL.md) for clear explanations and independent reader checks.

- [manage-documentation](../manage-documentation/SKILL.md) for discovery and durable publication.

- [Fill a template](../fill-template/SKILL.md) for placement and source references.
- [Run a checklist](../run-checklist/SKILL.md) for reporting results.
- [Design UI](../design-ui/SKILL.md) for flows and routes.
