---
name: fill-context
description: Fills in or updates the project files in .agents/context/ - replacing template placeholders with values that each have a source, marking undecided entries Open and unused features N/A, moving each file's status from template to draft to approved, and keeping facts current when the code changes. Use during project-initialization, after product discovery or an architecture decision, and whenever a change alters a recorded fact.
---

# Fill in the context files

The context files hold this project's facts and decisions. The rules read their choices from here, so a wrong or guessed value spreads into every change that follows.

**Use when.**

- [project-initialization](../../workflows/project-initialization.md) drafts the context, in step 3.
- An approved PRD, ADR or user decision changes a recorded value.
- A change alters a package, module, term, directory, constraint, document location or release (`documentation.8`).

**Not for.** Making a decision. A value comes from the code, an ADR or the user. Choices that need options compared go through [architecture-design](../../workflows/architecture-design.md).

## Source of truth

If this skill and these files disagree, the files win.

- [The context README](../../context/README.md): the status values, how an entry is written, and which change updates which file
- The context file itself, especially its "How to fill it in" section
- [The rules README](../../rules/README.md#project-decisions): which rule files depend on which context file

## Steps

1. **Check the file's `status`.** `template` is pending setup. Preserve the installed Runtime policy row, which already applies. `draft` and `approved` mean you are updating it.
2. **Fill in each entry in place.** Keep the sections, rows and columns; don't delete or reorder them.
   - **Value:** what is true or decided.
   - **Source:** one of these:
     - a file in the repository (`path`, or `path:line`);
     - a command and what it showed (`php artisan route:list`, `git branch -r`), when no file holds the fact;
     - a durable link to the approved design, requirements, contract or ADR. Add the work item ID for provenance only;
     - a contract or regulation;
     - the rule whose default applies (`architecture.4`);
     - the user's decision (`User, <YYYY-MM-DD>, <work-item>`).
   - **Values that differ by environment:** write each one, for example "Production: PostgreSQL 16 (Open: Q-7). Local and CI: SQLite (`phpunit.xml`)".
   - **Facts from the code** come from [survey-laravel-project](../survey-laravel-project/SKILL.md).
3. **Mark what isn't settled:**
   - not decided: `Open: <work-item>/Q-n`, with the question raised in `status.md`. Several questions: `Open: <work-item>/Q-3, Q-7`;
   - not used, because the product doesn't need it: `N/A: <reason>`, for example "N/A: no billing". Something that just isn't installed yet isn't N/A: it is `Open:` until the user says the product doesn't need it. An area the user says the product doesn't use yet, such as billing or AI, is `N/A: not used yet` (project-initialization step 3): the first work item that uses it fills its rows in;
   - a default stated in the row: write `Default: <value>`, with the rule as the source. It counts as filled in, and holds until the user decides otherwise. Raise a `Q-n` only if the code contradicts it.
4. **Ask the user for legal and compliance values.** Compliance, retention and notification obligations are never an agent's reading of the law.
5. **Keep secrets out.** These files are committed. Record where a secret is kept, never the secret. Don't record personal contact details (`git.5`).
6. **Update the frontmatter.** Set `last_updated` to the date and work item. When initialization has filled in a file, set `status: draft`. When the user approves it in step 10, set `status: approved`.

## Updating an approved file

- Make the update in the same change as the code it describes. Use the table in the context README, Keeping them current.
- A change to a recorded structural decision needs an ADR first (`architecture.12`). Add the ADR to [decision-index](../../context/decision-index.md).
- Personal data added by a change goes into the Personal data inventory in [known-constraints](../../context/known-constraints.md) (`security.2`, `database.22`).
- Never overwrite a filled-in file with a template.

## Handoff check

Compare each changed value with its cited source and any other context file that repeats it. Distinguish what is installed from what was approved or proposed. Raise discrepancies before marking a value settled.

## Related skills

- [survey-laravel-project](../survey-laravel-project/SKILL.md): facts from the code.
- [apply-rules](../apply-rules/SKILL.md): how the rules read these values.
- [manage-work-item](../manage-work-item/SKILL.md): raising the `Q-n` behind an `Open:` entry.
- [design-ui](../design-ui/SKILL.md): the design system changes a design lists, recorded in `design-system.md`.
