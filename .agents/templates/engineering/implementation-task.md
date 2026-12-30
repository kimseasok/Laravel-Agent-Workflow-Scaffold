---
name: implementation-task
description: One implementation task (T-n) - owner, goal, size, dependencies, what it touches, steps, rules that apply, tests the owner writes and when it is done.
filled_by: [engineering-planner]
output: a block in tasks.md
---

# Implementation task

One small, reviewable piece of work with one owner. The owner builds it, writes its tests, and records what was done in `implementation.md`.

**When to use.** For every task in an [implementation plan](implementation-plan.md).

**Save as.** A block under "Tasks" in `tasks.md`.

**How to fill it in.**

- Copy the block below and replace every `<placeholder>`.
- Don't guess. "Touches" lists files and areas you found in the code. New files are marked "new".
- Give exactly one owner. If two roles are needed, split the task.
- Name the rule files the owner must follow for this task, so that reviewers can check the same ones.

## Template

````markdown
### T-<n>: <title>

- Owner: <database-engineer | backend-engineer | frontend-engineer | integration-engineer | ai-engineer | test-engineer | devops-engineer | technical-writer | named context maintainer>
- Size: S | M | L
- Depends on: <T-n, or none>
- ACs: <AC-n>
- Business rules: <BR-n, or none>
- Design references: <architecture.md component, api-contract endpoint, design.md screen>
- Goal: <one sentence on the outcome>
- Touches:
  - <path or area>
  - <path> (new)
- Steps:
  1. <step>
- Rules that apply: <rule files or IDs, for example `tenancy.md`, `database.4`>
- Tests the owner writes:
  - <test, and the AC or BR it proves>
- Out of scope: <what this task deliberately leaves to other tasks>
- Done when:
  - <observable condition>
  - The owner's tests and the full suite pass.
  - The owner's section in implementation.md is updated.
- Status: To do | In progress | Done | Blocked by <Q-n or T-n>
````

## Checks before handoff

- One owner, a size of L or smaller, and done criteria.
- Every AC listed is one the task actually delivers.
- The tests prove the ACs and BRs listed.

## Related

- Template: [implementation-plan.md](implementation-plan.md)
- Roles: `.agents/roles/engineering-planner.md`, and the owner's role file
