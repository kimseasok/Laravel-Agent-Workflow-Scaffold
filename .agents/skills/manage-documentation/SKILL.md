---
name: manage-documentation
description: Discover existing project documentation before planning, update authoritative sources with code, and preserve approved designs and required evidence before review, closure or archival. Use for Laravel project documentation and work item handoffs.
---

# Manage project documentation

**Use when.** Starting or resuming project work, preparing a review, or closing a work item.

**Not for.** Scaffold maintenance or publishing externally without permission. Respect the current phase and read-only requests.

## Source of truth

Follow [documentation rules](../../rules/documentation.md), [runtime policy](../../runtime/README.md#where-work-items-live), [documentation index](../../context/documentation-index.md) and [documentation review](../../checklists/documentation-review.md).

## Discover before planning

Read the repository map, documentation index, relevant README files, product inputs, decisions, contracts and affected module or operations guides. Follow their links. Compare claims against the current code and approved scope. Report paths checked, conflicts and intended changes. For a missing decision raise a question through the orchestrator. Before setup use supplied sources and confirm any new destination. Avoid creating an empty directory tree.

## Preserve knowledge

1. Classify each result by audience, approval state, owner and sensitivity. Keep drafts, logs, task lists and review scratch in the selected work item store. Keep the original product input intact.
2. Update accepted requirements, ADRs, interfaces, workflows, data models, runbooks and release outcomes at their canonical destinations. Use existing conventions. For a new project propose only needed paths under `docs/`. Keep restricted records in approved storage and cite safe identifiers. For example, promote an approved refund sequence into the module guide, with editable source and accessible previews. Keep retries from a failed rendering in the working record.
3. Reconcile designs with shipped behavior. Update indexes, affected READMEs and stable links in the same change. Preserve IDs and supersession history. A report such as `docs.md` lists changes and checks. It cannot replace the documents. For a plan-only stop, hand off pending publication explicitly without claiming delivery.
4. Apply [write-documentation](../write-documentation/SKILL.md) to changed project documents before handoff. Arrange an independent reader check before approval.
5. Run `php .agents/scripts/check-agents.php`, verify examples, and inspect custom locations and access manually. Review new links from a clean checkout or the intended reader's authorized view. Verify staged or committed files are available without ignored folders.

## Handoff check

Report each source, durable destination or justified exclusion, checks and unresolved gaps. The orchestrator records them in status.md. Require an independent reader to confirm evidence and recovery under the retention policy before closure. Keep blocked work open. Archive or delete only under [runtime retention](../../runtime/README.md#recovery-and-retention).

## Related skills

- [write-documentation](../write-documentation/SKILL.md) for clear explanations and independent reader checks.

- [manage-work-item](../manage-work-item/SKILL.md) for ownership and resumption.
- [design-diagrams](../design-diagrams/SKILL.md) for rendering and reviewing model sources.
