---
name: fill-template
description: Produces a work item document from its template in .agents/templates/ - finding the right one, saving it under the expected name, filling every placeholder with sourced content, and running the template's checks and the role's Done-when list before handoff. Use whenever a role writes brief.md, requirements.md, architecture.md, tasks.md, a contract, a plan, a report or any other work item file.
---

# Fill in a template

Every document in a work item folder comes from a template. The orchestrator and the gates look for exact file names and fields, so a document that skips the template can stall the work.

**Use when.** A role writes any file in `.agents/runtime/<work-item>/`, apart from `status.md`, which [manage-work-item](../manage-work-item/SKILL.md) covers.

**Not for.**

- The context files in `.agents/context/`: use [fill-context](../fill-context/SKILL.md).
- A single finding or bug inside a report: use [record-finding](../record-finding/SKILL.md).

## Source of truth

If this skill and these files disagree, the files win.

- [The templates README](../../templates/README.md): which template produces which file, the shared conventions, and the IDs
- [orchestrator.md](../../roles/orchestrator.md): the Work item folder tables, naming each file, its owner and its template
- The template file itself, and your role file's Output and Done when sections

## Steps

1. **Find the template.** Look up the file you're writing in the work item folder tables in `orchestrator.md`. If a file isn't listed there, raise a `Q-n` rather than invent a shape for it.
2. **Read the template's guidance:** When to use, Save as, How to fill it in, and Checks before handoff.
3. **Start from the block, not the file.** Copy only the block inside the template's four-backtick `markdown` fence. Save it in the work item folder under the name in "Save as". Never edit the template in `.agents/templates/`.
4. **Fill in every placeholder:**
   - Replace each `<placeholder>`. Where options are separated by `|` or ` / `, keep the one that applies.
   - Keep every heading. If a section doesn't apply, write "None" and say why.
   - Cite where content comes from: `AC-n`, `BR-n` and other IDs, rule IDs, `path:line`, or context files.
   - Number new IDs within the work item, and never reuse one ([manage-work-item](../manage-work-item/SKILL.md)).
5. **Don't guess.** A fact you can't confirm from the code, the work item or `.agents/context/` becomes a question. The orchestrator records it as a `Q-n` in `status.md`; a role run as a separate agent returns it as a `QUESTION:` line in its report. Leave a visible reference to it in the document, for example "Open: Q-4", or "Open: question pending" until it has a number.
6. **Check before handing over.** Go through the template's "Checks before handoff", then your role file's "Done when" list. Fix every gap, or record it as a `Q-n`.
7. **Hand over.** Tell the orchestrator which file you wrote. The orchestrator logs the handoff in `status.md`.

## When the template doesn't fit

Don't reshape it to suit the work: keep every section and column. You may add rows to a table when there are more facts than rows. Fill in what applies, mark the rest "None" with the reason, and raise a `Q-n` proposing a change to the template. Templates are changed in `.agents/templates/`, as the templates README describes.

## Handoff check

Read the result as the next role. Check that referenced IDs resolve, every applicable section has evidence or a named open question, and no example value has been presented as project data.

## Related skills

- [Design diagrams](../design-diagrams/SKILL.md) for selecting and checking applicable visual models.

- [manage-work-item](../manage-work-item/SKILL.md): `status.md`, IDs and handoffs.
- [apply-rules](../apply-rules/SKILL.md): the rules a document must meet, and the decisions it must cite.
- [record-finding](../record-finding/SKILL.md): findings and bugs inside reports.
- [design-ui](../design-ui/SKILL.md): the order of work for `design.md`.
