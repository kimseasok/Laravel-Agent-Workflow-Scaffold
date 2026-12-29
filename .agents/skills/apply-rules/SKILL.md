---
name: apply-rules
description: Finds the rule files that apply to a role or a change, reads MUST and SHOULD correctly, resolves the project decisions a rule defers to from .agents/context/, cites rules by ID, and handles deviations and conflicts. Use when a role in a work item designs, builds or reviews a change, when a rule says "the recorded" choice, and when a rule seems not to fit.
---

# Apply the rules

The rules in `.agents/rules/` hold what every change must meet. This skill is how to find the ones that apply, read them, and fill in the choices they leave to the project, without deciding those choices yourself.

**Use when.**

- You start a task, a design or a review.
- A rule refers to "the recorded" stack, scheme, format or limit.
- A rule seems not to fit the work, or two rules seem to conflict.

**Not for.** Changing a rule. Raise a `Q-n` proposing the change ([rules README](../../rules/README.md#using-the-rules)); rules are edited as [Changing the rules](../../rules/README.md#changing-the-rules) describes.

## Source of truth

If this skill and these files disagree, the files win.

- [The rules README](../../rules/README.md): which rules each role follows, how a rule file is laid out, MUST and SHOULD, severity, project decisions, and defaults
- The rule files themselves, in [.agents/rules/](../../rules/README.md)
- [The context README](../../context/README.md): how a decision is recorded

## Finding the rules that apply

1. **Core files, on every task.** Read the core files listed for your role under [Which rules each role follows](../../rules/README.md#which-rules-each-role-follows) in the rules README.
2. **Area files, when the task touches their area.** Use that section's trigger table to pick the area files listed for your role that the task touches. For example, a job that sends email touches `queues` and `integrations`, and `security` is already core. When unsure whether the task touches an area, read the file.
3. **For a review,** also use each file's How to check section, and the checklists it names ([run-checklist](../run-checklist/SKILL.md)).

## Reading a rule

- **MUST** and **MUST NOT** are mandatory. Breaking one is a finding.
- **SHOULD** is the default. You may deviate only with a reason recorded in `status.md` or in an ADR.
- **Severity:** a severity marked on the rule itself, such as *(High.)*, overrides the file's default in its "Severity of violations" section.
- **Cite rules by ID,** for example `tenancy.9`, in designs, findings, task notes and questions.

## When a rule defers to a project decision

1. **Open the rule file's Project decisions table,** and find the context file it names.
2. **Find the row in that file:**

   | The row says | Do this |
   | --- | --- |
   | A value with a source | Follow it |
   | A default, stated in the row, with no other value recorded | Follow the default |
   | `Open: <work-item>/Q-n`, a placeholder, or the file still has `status: template` | Don't decide it in code. Raise or reuse a `Q-n` ([manage-work-item](../manage-work-item/SKILL.md)), and wait for the answer, or work only on what doesn't depend on it |
   | `N/A: <reason>` | The feature isn't used. If your work needs it, that is a scope question: raise a `Q-n` |

3. **If the code disagrees with the recorded value,** don't pick one. Raise a `Q-n`.

## Precedence and conflicts

- **Rules override role files.** Where a role file and a rule disagree, follow the rule.
- **Recorded decisions fill gaps** that rules leave to the project.
- **Conflicts are questions.** If two rules conflict, or a rule conflicts with a recorded decision, don't choose. Raise a `Q-n`.
- **A MUST that doesn't fit the work** can't be skipped. Raise a `Q-n` proposing a change to the rule.

## Handoff check

Compare the actual affected files and behaviors with the selected rules. For each unresolved conflict, identify the rule IDs, decision source and affected work so the orchestrator can isolate the blocker.

## Related skills

- [record-finding](../record-finding/SKILL.md): a broken rule becomes a finding with the rule's severity.
- [run-checklist](../run-checklist/SKILL.md): the checklists turn rules into review items.
- [fill-context](../fill-context/SKILL.md): recording a decision once the user has made it.
