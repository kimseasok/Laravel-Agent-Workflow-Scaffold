---
name: write-documentation
description: Write, rewrite or review project guides, READMEs, technical references, decisions, runbooks and release notes for clarity and natural language. Use before documentation handoff and for independent reader checks. Use manage-documentation for storage and retention.
---

# Write documentation people can use

**Use when** drafting or editing project documentation, or checking whether a reader can use it without the author’s help.

**Not for** changing approved requirements or product behavior. In a review, report problems without rewriting files.

## Source of truth

Follow [documentation rules](../../rules/documentation.md#readability-and-comprehension) and [documentation review](../../checklists/documentation-review.md). Verify claims against the approved scope, current implementation and project glossary.

## Start with the reader

Identify who will read this, what they already know, what they need to do or decide and how they will recognize success. Use the document’s language and the project’s terms. If readers need different instructions, separate their paths.

| Reader | Include |
| --- | --- |
| End user | Goal, prerequisites, exact screen labels, visible result and how to recover |
| Developer | Starting state, verified command or example, expected output and a likely failure |
| API consumer | Required fields, exact identifiers, sample request and response, error handling |
| Operator | Symptom, checks, safe actions, stop conditions, rollback and escalation |
| Decision maker | Decision, reason, trade-offs, limits and any open question |

## Edit before handoff

1. Put the answer first. For a procedure, give prerequisites before the first action. Put warnings before the step they govern. Name who acts when responsibility matters.
2. Read each paragraph as if explaining it to a colleague. Prefer common verbs and active voice. Replace vague references with the exact action or object. Cut generic openings, sales claims and summaries that repeat the heading. Keep useful technical terms and explain unfamiliar ones on first use.
3. Break long procedures into steps. Use a table for choices and a diagram when it clarifies a flow. Keep the key instructions in words. Preserve commands, field names, error messages, units, exceptions, timing, permissions and the difference between “may” and “must”.
4. Compare the edited text with the source. Never invent a button, command, cause, example result or guarantee to make prose sound confident. Flag missing facts. Try examples in an authorized environment.
5. Run `php .agents/scripts/check-writing.php docs/guide.md` with the actual changed Markdown paths. Inspect each warning in context. Fix it or record a reason to keep the wording. Review prose in tables, technical examples, other formats and other languages yourself.

## Editing examples

These examples illustrate wording. Check the facts for the actual project.

| Before | After |
| --- | --- |
| It is important to note that the submission of a request does not guarantee its approval. | Submitting a request does not guarantee approval. |
| The seamless export functionality facilitates the generation of CSV files. | You can export the data as a comma-separated values (CSV) file. |
| In the event that `status` is `pending`, reissuance of the request must be avoided. | If `status` is `pending`, do not send the request again. |
| Due to the fact that delivery may take up to ten minutes, immediate receipt cannot be guaranteed. | Delivery may take up to ten minutes. |

## Handoff check

The author records the audience, task, changed passages, checks, warning decisions and gaps in [docs.md](../../templates/release/docs-report.md) or the assigned handoff. Mark independent review pending until it happens.

A reviewer who did not write the material starts from the stated prerequisites. Without author coaching, use the text to carry out a safe example or trace the steps, identify success and explain what happens if a relevant condition fails. For reference or decision prose, answer a realistic question and state the limits. Never perform an unauthorized action. Report any untested step and why.

Record the document revision, reviewer, audience, question or task, observed result, ambiguities and any retest in [code-review.md](../../templates/qa/code-review-report.md) or the assigned independent review. Cite the exact passage if a reader must guess. Apply `documentation.19` and the existing severity and acceptance rules. Return corrections to the author.

## Related skills

- [manage-documentation](../manage-documentation/SKILL.md) for discovery and durable publication.
- [design-diagrams](../design-diagrams/SKILL.md) for visual explanations and preview checks.
