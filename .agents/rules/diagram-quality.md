---
name: diagram-quality
description: Readable diagrams, preview delivery, automatic geometry checks and independent visual review.
applies_to: [orchestrator, business-analyst, software-architect, engineering-planner, ui-ux-designer, database-engineer, devops-engineer, code-reviewer, test-engineer, technical-writer]
---

# Diagram quality

A reader should be able to trace the decision, interaction or relationship in the place where the diagram will be viewed.

**How to read these rules.** MUST is mandatory. SHOULD is the default unless the author records a reason for an exception. Cite IDs such as `diagram-quality.1`. These rules override role defaults.

**Severity of violations.** Medium for missing, unreadable or unvalidated views. A misleading flow inherits the higher severity of the underlying defect.

## Project decisions

Use the approved notation and publication location. Deliver sensitive previews only through the same authorized channels as their sources.

## Rules

- **diagram-quality.1** For each required diagram, deliver editable source and an accessible SVG and PNG preview from that source. Give the reader a working link or attachment, the title and a plain-language summary. Preserve the location and source digest in the handoff. A temporary path inaccessible to the recipient is insufficient. Keep previews out of Git unless the project explicitly tracks them.
- **diagram-quality.2** Use readable type, consistent spacing, high contrast and a stable direction. Aim for at least 14 px at the intended viewing size. Labels MUST be complete without clipping or overlap. Convey meaning in words or shapes as well as color. Separate unrelated paths and minimize connector crossings.
- **diagram-quality.3** Prefer short labels of at most 40 characters. Above 15 nodes or 7 sequence participants, consider an overview with linked detail diagrams. Preserve the exception paths and shared names. These are review triggers, not hard limits. Record why a larger view is still readable if you retain it.
- **diagram-quality.4** Render the exact source locally. Inspect each preview at its intended width and at full size. Check a normal path and any relevant denial, timeout or recovery path against its source. Correct errors and rerender. Missing tooling, unreadable previews and unexamined warnings remain unresolved. Automated geometry checks cannot establish semantic correctness.
- **diagram-quality.5** Have an independent reader open the delivered preview and trace its meaning before signing off. Record who checked it, the source digest, viewing size, observed result and disposition of warnings. Recheck changes to source, renderer or styling. Never infer approval from a successful render.

## How to check

Use [diagram review](../checklists/diagram-review.md). For unsupported notation use an approved local equivalent and retain the same evidence. A change without a required view follows the existing exclusion procedure.

## Related

- [Visual modeling](visual-modeling.md), [documentation](documentation.md), [design diagrams](../skills/design-diagrams/SKILL.md)
- [Rendering and validation](../scripts/README.md#diagram-tools)
