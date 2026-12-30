---
name: documentation-review
description: Checks that documentation changed with the code and is true - setup README, module READMEs, ADR index, API docs, runbooks, changelog, agent context, event contracts, verified commands and examples, plain writing, one source of truth, and no secrets or personal data.
used_by: [technical-writer, code-reviewer, release-manager]
used_in: technical-writer before handing over, discovery and feature review, review of documentation changes, definition-of-done and release readiness
---

# Documentation review

Checks that every audience's documentation matches the code as shipped. technical-writer uses it before handing over. code-reviewer and release-manager use it to confirm the docs are done.

**When to use.**

- Any change to setup, env vars, commands, APIs, events, permissions or user-facing behaviour.
- The Docs track, approved discovery and every feature, including a change that omitted its documentation.

**How to use.**

- Mark every item Yes, No or N/A. An N/A needs a reason; for example, there are no API changes.
- Yes means you read the document and, for commands and examples, ran them yourself. The author's report is not evidence.
- Every No is a finding (`CR-n` in review), or a gap sent back to technical-writer, with the severity of the rule it breaks.
- Record the result in `docs.md` or the review: `documentation-review: <a> yes, <b> N/A (items and reasons), <c> no (finding IDs)`.

## Checklist

### Coverage

- [ ] **1.** Documentation changed in the same change as the code it describes (`documentation.1`).
- [ ] **2.** Each affected audience is covered: developers, API consumers, operators and end users.
- [ ] **3.** The repository `README.md` still covers setup, `.env` keys, migrating and seeding, running and testing (`documentation.2`).
- [ ] **4.** Each changed module's README is current, including its public API (`documentation.3`, `domain-boundaries.4`). Events other modules consume are listed (`events.11`).
- [ ] **5.** Every accepted ADR is in `decision-index.md`, with its status (`documentation.4`).
- [ ] **6.** API docs come from the shipped code, and the OpenAPI spec, if kept, is updated (`documentation.5`, `api.13`). Deprecations are documented (`api.12`).
- [ ] **7.** Every new production alert, scheduled task and queue that can fail has a runbook: what it means, how to diagnose, how to fix or mitigate, how to roll back (`documentation.6`, `observability.13`).
- [ ] **8.** User-facing changes have a changelog entry, in user language, in the recorded format (`documentation.7`).
- [ ] **9.** `.agents/context/` files are updated where facts changed (`documentation.8`).

### Accuracy

- [ ] **10.** Every documented command was run, and every example tried, against the shipped code (`documentation.9`). The results are in `docs.md`.
- [ ] **11.** Names, routes, config keys and env vars in the docs match the code.

### Writing

- [ ] **12.** Plain language, short sentences, task-named headings, and terms from `domain-glossary.md` (`documentation.10`).
- [ ] **13.** One source of truth per topic, linked rather than copied (`documentation.11`).
- [ ] **14.** Diagrams are text-based where possible (`documentation.12`).
- [ ] **15.** Code comments explain why, and every `TODO` names an issue or work item (`documentation.13`).

### Safety

- [ ] **16.** No secrets, real credentials or real personal data, in text, screenshots or examples (`documentation.14`).

- [ ] **17.** The source inventory covers affected readers and conflicting claims were resolved (`documentation.15`). For discovery or a feature compare [Documentation impact](../skills/manage-documentation/SKILL.md#track-documentation-impact) with scope, tasks and the actual diff. Verify each destination and reason, including missing changes. At review repeat the check on the reviewed commits. Missing proof, Pending or Blocked prevents approval.
- [ ] **18.** Approved knowledge, diagram sources, safe evidence references and indexes resolve without working records or temporary previews (`documentation.16`).
- [ ] **19.** Before closure an independent reviewer verified access, recovery, retention and holds. Record outstanding obligations at intermediate stops (`documentation.17`).

### Reader checks

- [ ] **20.** A final edit removed filler, repetition and unexplained jargon while preserving the technical meaning, prerequisites and limits (`documentation.18`).
- [ ] **21.** The author checked the changed prose, recorded relevant warning decisions and reviewed material outside the automated scan (`documentation.18`).
- [ ] **22.** An independent reader recorded the task or question, observed result, applicable failure path or limits, and retest on the reviewed revision (`documentation.19`). At author handoff count this item as N/A with reason “pending independent review”. The reviewer must reassess it before approval. Pending review cannot count as evidence.

## Related

- Rule: `documentation.md`
- Role: `.agents/roles/technical-writer.md`
- Template: `.agents/templates/release/release-notes.md`
