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

**Severity of violations.** Low for style. Medium for docs that are missing or out of date for a shipped change. High for a missing runbook for a production alert, and for secrets or real personal data in docs.

## Project decisions

| Decision | Record in |
| --- | --- |
| Where each kind of document lives (README, `docs/`, API spec, runbooks, user help) | `.agents/context/documentation-index.md` |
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
  | A package, version, driver or tool | `technology-stack.md` |
  | A module or a module dependency | `domain-map.md` |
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

## How to check

- The diff touches the docs listed in `documentation.1` to `documentation.8` that the change affects.
- Documented commands run as written.
- Work through `.agents/checklists/documentation-review.md`.

## Related

- Rules: `domain-boundaries.md`, `api.md`, `observability.md`, `architecture.md`
- Checklist: `.agents/checklists/documentation-review.md`
