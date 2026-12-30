---
name: documentation
description: What must be documented, where it lives, and how it stays true - docs updated with code, module READMEs, ADR indexing, API specs, runbooks, changelog, keeping .agents/context current, and writing standards.
applies_to: [technical-writer, software-architect, database-engineer, backend-engineer, frontend-engineer, integration-engineer, ai-engineer, devops-engineer, code-reviewer, release-manager]
---

# Documentation

What must be documented, where it lives, and how it is kept true.

**How to read these rules.**

- MUST and MUST NOT are mandatory; breaking one is a finding.
- SHOULD is the default; deviate only with a reason recorded in the work item's `status.md` or in an ADR.
- A rule with neither MUST nor SHOULD is a MUST.
- Cite a rule by its ID, for example `documentation.4`.
- These rules override the defaults in `.agents/roles/`.

**Severity of violations.** Low for cosmetic preferences. Medium when readers cannot understand a decision, complete a task or recognize its outcome, when required reader evidence is missing, or when shipped documentation is missing or outdated. Apply any higher severity warranted by the underlying risk. High for a missing runbook for a production alert, and for secrets or real personal data in docs.

## Project decisions

| Decision | Record in |
| --- | --- |
| Where each kind of document lives (README, `docs/`, API spec, runbooks, user help) | `.agents/context/documentation-index.md` |
| Recovery and retention of working records and evidence | `.agents/context/repository-map.md` |
| Changelog format (for example Keep a Changelog) | `.agents/context/documentation-index.md` |
| Whether an OpenAPI spec is maintained | `api.md` decisions |
| Where end-user help is published | `.agents/context/documentation-index.md` |

## Rules

### When

- **documentation.1** Documentation MUST change in the same change as the code it describes. A change to setup, env vars, commands, APIs, events, permissions or user-facing behaviour without matching documentation is incomplete.

### What and where

- **documentation.2** The repository `README.md` covers how to set up, run and test the app locally: requirements, install, `.env` keys, migrating and seeding, running, and testing.
- **documentation.3** Each module MUST have a README covering:
  - its purpose;
  - its public API: actions, events and queries (`domain-boundaries.4`);
  - the events it consumes;
  - its dependencies;
  - its configuration and env vars.
- **documentation.4** Every accepted ADR MUST be listed in `.agents/context/decision-index.md`, with its status: accepted, superseded or deprecated.
- **documentation.5** APIs are documented from the code as shipped: Form Request rules, API Resources and routes. If an OpenAPI spec is kept, it is updated in the same change (`api.13`).
- **documentation.6** Every production alert, scheduled task and queue that can fail MUST have a runbook covering what it means, how to diagnose it, how to fix or mitigate it, and how to roll back (`observability.13`). *(High when an alert has none.)*
- **documentation.7** User-facing changes get a changelog entry, in user language, in the recorded format.

### Keeping agent context true

- **documentation.8** When a fact in `.agents/context/` changes, update the file in the same change:

  | When this changes | Update |
  | --- | --- |
  | Approved scope, users or product behavior | `project-overview.md`, `product-context.md` |
  | A shared UI pattern or design token | `design-system.md` |
  | An architectural structure | `architecture-context.md` |
  | A package, version, driver or tool | `technology-stack.md` |
  | A module or a module dependency | `domain-map.md`, `repository-map.md` and `decision-index.md` where affected |
  | A domain term | `domain-glossary.md` |
  | The directory structure | `repository-map.md` |
  | An architectural decision | `decision-index.md` |
  | A constraint, budget or compliance obligation | `known-constraints.md` |
  | A document's location | `documentation-index.md` |

### Writing

- **documentation.9** Write from the code as shipped. Run every command, and try every example, that you document.
- **documentation.10** Use plain language and short sentences, with headings named after tasks ("Configure billing webhooks"). Use terms from `domain-glossary.md`.
- **documentation.11** Keep one source of truth per topic, and link to it instead of copying. Self-contained agent instructions may repeat a canonical safety block only when an automated consistency check enforces exact agreement.
- **documentation.12** Diagrams SHOULD be text-based (for example Mermaid), so that changes show up in diffs.
- **documentation.13** Code comments explain why. PHPDoc is used for types the language cannot express. A `TODO` names an issue or work item (`coding-standards.17`).
- **documentation.14** Docs MUST NOT contain secrets, real credentials or real personal data. *(High.)*

### Discovery and preservation

- **documentation.15** Before planning or changing a project, read the documentation index and affected existing sources. Identify the authoritative document, owner and intended readers. Resolve conflicting sources before relying on them. Record the paths checked, any gaps and planned updates or a reason no change is needed. For product discovery and feature work the orchestrator MUST maintain the [documentation impact table](../skills/manage-documentation/SKILL.md#track-documentation-impact) from intake through handoff. Check it at G2 and against the committed change at review. Before approval an independent reviewer MUST verify coverage, updates and exclusions even when the diff contains no documentation. An omitted document, unresolved row or failed check blocks G4.
- **documentation.16** Preserve approved product scope, requirements, decisions, contracts, design and diagram sources, operational guidance and release outcomes in the project's durable locations. Update the canonical source in place. Keep sensitive material in approved restricted storage. Permanent documentation and context MUST resolve without a work item folder, personal path or temporary preview. A work item ID can identify provenance but cannot be the only way to retrieve the information.
- **documentation.17** Before closure on every track, an independent reviewer MUST verify the durable references, access and required audit evidence under the retention policy in `repository-map.md`. Record the checks and unresolved gaps. Block closure or cleanup on missing proof. Never auto-delete records or discard active, held or unpreserved evidence. Archiving and deletion are separate actions subject to user approval.

### Readability and comprehension

- **documentation.18** Before handing off changed project documentation, edit it for the intended audience and task. Lead with the answer or goal. Use direct, natural wording, explain unfamiliar terms, and remove filler, inflated claims and needless repetition. Keep verified names, examples, conditions, uncertainty and warnings intact. Run the [writing checks](../scripts/README.md#check-writingphp) on changed Markdown. Resolve relevant warnings or explain why the original wording helps the reader. Review other formats manually.
- **documentation.19** An independent reader MUST test the changed material before G4 approval, or before delivery when no G4 applies. Using only the document and its stated prerequisites, explain the decision and its limits or trace the task through its expected result and relevant failure path. Record the revision, reader, task, observation and unresolved gaps. Recheck affected passages after changes. A clean automated scan alone cannot establish comprehension.

## How to check

- The diff touches the docs listed in `documentation.1` to `documentation.8` that the change affects.
- Documented commands run as written.
- Work through `.agents/checklists/documentation-review.md`.

## Related

- [Project planning](project-planning.md) for shared records, traceability and reporting.

- [Write documentation](../skills/write-documentation/SKILL.md) for editing and independent reader checks.
- [Diagram quality](diagram-quality.md) for delivered previews and visual review.

- [Visual modeling](visual-modeling.md) for diagram triggers and validation.

- Rules: `domain-boundaries.md`, `api.md`, `observability.md`, `architecture.md`
- Checklist: `.agents/checklists/documentation-review.md`
