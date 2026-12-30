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

## Track documentation impact

For product discovery and feature work, the owning orchestrator keeps one [Documentation impact table](../../templates/orchestration/work-item-status.md) in `status.md`. Other roles return rows and evidence. For a read-only request report the findings without creating or editing records.

1. At intake read the approved sources. Start a row for each applicable document or context file. Use the [required topics and commands](../../scripts/README.md#check-docsphp) and [context map](../../context/README.md#keeping-them-current). Include additional topics for contracts, diagrams, runbooks, release notes and custom locations as needed. Identify the audience and conflicts in Documentation and recovery.
2. Use one row per topic and destination. Use plain repository paths from the root, or `external:` followed by an approved safe ID such as `external:help-27`. Give the responsible role. In Evidence cite the source, task, check or decision and what it proves. Use no pipe characters in cells.
3. After discovery approval preserve the PRD (`scope`) and capability map (`capabilities`). Before setup use `Not applicable` for the three context topics and name the initialization handoff in Evidence. Keep the source material and templates intact. Once configured, update changed facts and terms. Carry the durable references into the next feature's intake.
4. At G1 confirm scope, requirements and audiences with the user. At G2 verify at least one preserved source for each of scope, requirements and design. Preserve accepted decisions. Link each pending publication to a task in `tasks.md`. Run the [planning check](../../scripts/README.md#check-docsphp) with the selected record. A planning stop may carry pending implementation docs. Never describe them as published.
5. Complete planned documentation tasks after their dependencies and before G3. Compare the table with the actual change after building, at every handoff and on resume. Add missed topics, log reasons for changed or retired destinations and preserve earlier decisions. Reconstruct missing rows from original evidence on older items. Return unresolved conflicts to the owner. Never clear an obligation by dropping its row.
6. Before discovery or feature review run `check-docs.php` with the matching phase and committed range. An independent reviewer repeats the check, inspects the actual sources and verifies every exclusion and external reference. Recheck after fixes, a changed base or head, or altered evidence. Missing coverage, an invalid check or unverified reasoning blocks approval.

| Status | What to record |
| --- | --- |
| Updated | Changed durable destination, source and result. Point to the relevant section or external revision |
| Unchanged | Existing destination and evidence that it remains accurate, including what was compared |
| Pending | Planned destination, task ID such as `T-3` and next action. Resolve before review |
| Blocked | Gap or question and who can resolve it. Stop the affected gate |
| Not applicable | Use `-` as destination and explain why the topic does not apply. Never use this for a missing required document |

For example, a route formatting change may leave the API guide accurate. Compare the method, URL, permissions and response before claiming that. A new order export needs the actual changes to its guide, contract, module README and changelog, with any new terms and module relationships recorded in context.

## Preserve knowledge

1. Classify each result by audience, approval state, owner and sensitivity. Keep drafts, logs, task lists and review scratch in the selected work item store. Keep the original product input intact.
2. Update accepted requirements, ADRs, interfaces, workflows, data models, runbooks and release outcomes at their canonical destinations. Use existing conventions. For a new project propose only needed paths under `docs/`. Keep restricted records in approved storage and cite safe identifiers. For example, promote an approved refund sequence into the module guide, with editable source and accessible previews. Keep retries from a failed rendering in the working record.
3. Reconcile designs with shipped behavior. Update indexes, affected READMEs and stable links in the same change. Preserve IDs and supersession history. A report such as `docs.md` lists changes and checks. It cannot replace the documents. For a plan-only stop, hand off pending publication explicitly without claiming delivery.
4. Apply [write-documentation](../write-documentation/SKILL.md) to changed project documents before handoff. Arrange an independent reader check before approval.
5. Run `php .agents/scripts/check-agents.php` (add `--project-markdown` when the root README is affected), verify examples, and inspect custom locations and access manually. Review new links from a clean checkout or the intended reader's authorized view. Verify staged or committed files are available without ignored folders.

## Handoff check

Report each source, durable destination or justified exclusion, checks and unresolved gaps. The orchestrator records them in status.md. Require an independent reader to confirm evidence and recovery under the retention policy before closure. Keep blocked work open. Archive or delete only under [runtime retention](../../runtime/README.md#recovery-and-retention).

## Related skills

- [write-documentation](../write-documentation/SKILL.md) for clear explanations and independent reader checks.

- [manage-work-item](../manage-work-item/SKILL.md) for ownership and resumption.
- [design-diagrams](../design-diagrams/SKILL.md) for rendering and reviewing model sources.
