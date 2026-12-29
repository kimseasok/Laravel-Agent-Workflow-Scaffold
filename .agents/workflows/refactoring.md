---
name: refactoring
description: Changes structure without changing behaviour, including dependency upgrades - impact analysis, design if structure changes, a test safety net first, small steps that keep the suite green, docs, review and release, through gates G2, G3, G4 and G6.
track: Refactor / chore
roles: [orchestrator, software-architect, engineering-planner, test-engineer, database-engineer, backend-engineer, frontend-engineer, integration-engineer, ai-engineer, technical-writer, code-reviewer, security-reviewer, qa-engineer, devops-engineer, release-manager]
---

# Refactoring

Improves the code's structure while keeping its behaviour the same, and proves that it stayed the same. It is the Refactor / chore track in `.agents/roles/orchestrator.md`, step by step. Dependency upgrades and other chores follow it too.

**Use for.**

- Restructuring code.
- Removing duplication or dead code.
- Moving code between modules.
- Upgrading dependencies.
- Paying down technical debt.

**Not for.**

- Anything that changes behaviour on purpose: [feature-development](feature-development.md), or [change-request](change-request.md) with the request-change prompt. The exception is a behaviour change that a dependency upgrade forces, which step 2 handles.
- A dependency update that fixes a vulnerability already exploitable in production, and can't wait for the next release: [hotfix](hotfix.md), with the ship-hotfix prompt.

## Route

```text
intake → impact analysis → (design, if structure changes) → plan, with the safety net first ...... G2
→ build in small steps → tests ∥ docs ............................................................ G3
→ review .......................................................................................... G4
→ (acceptance of approved behaviour changes) ...................................................... G5, only then
→ merge → release ................................................................................. G6 (the user approves)
```

## Throughout

- The orchestrator runs this workflow. It records every handoff, question, decision and gate in `status.md`, and checks each output against the role's "Done when" list and the template's "Checks before handoff". Checking a gate against the files is not reviewing the work.
- The gates are the Refactor / chore track's: G2, G3, G4 and G6, as `orchestrator.md` defines them under "Gates on each track", plus G5 when the user approved behaviour changes. The others are recorded as "N/A on this track".
- Each role reads its core rule files always, and its area rule files only when the change touches their area ([rules README](../rules/README.md#which-rules-each-role-follows)).
- Missing or conflicting information becomes a `Q-n`. Nobody fills the gap with a guess.
- Ask the user before irreversible or outward-facing actions, using the [approval procedure](../skills/request-approval/SKILL.md#actions-that-need-approval).
- Keep working records in the selected store. Only `git` mode commits them on the work item's branch ([runtime README](../runtime/README.md#where-work-items-live)).
- Reviews and verification come from an agent that didn't write the work: a separate agent, or a new session that wrote none of it.

## Steps

### 1. Intake (orchestrator)

- Confirm that no behaviour change is intended. If one is, use another workflow.
- Create the branch, `refactor/<work-item-id>` or `chore/<work-item-id>` for an upgrade (orchestrator.md, Branches), the work item folder and `status.md`, with track Refactor / chore.

### 2. Impact analysis (software-architect if the structure changes, otherwise engineering-planner)

- Fill in `change-impact-analysis.md` from `.agents/templates/engineering/change-impact-analysis.md`.
- For a dependency upgrade, include the upgrade guide's breaking changes, and every place in the code they touch. An upgrade to a new Laravel major version also lists the sweep of the framework methods that drop tenant scoping or skip model events, as a task for test-engineer (`tenancy.5`).
- **Behaviour changes an upgrade forces.** If the upgrade can't ship without changing behaviour, list each change in `change-impact-analysis.md`, with what users or integrators will notice. Each one needs the user's approval, an AC and a test. Once approved, it stays in this work item, and G5 applies to it. A behaviour change the upgrade doesn't force is a separate work item.

### 3. Design (software-architect, only if the structure changes)

- Record the change in `architecture.md` (`technical-design.md`), with an ADR.
- A change to the module list, or to a dependency between modules, follows [architecture-design](architecture-design.md) first (`domain-boundaries.13`).
- A new runtime dependency needs an ADR, which the user decides (`architecture.11`), and security review.

### 4. Plan (engineering-planner)

Fill in `tasks.md` from `.agents/templates/engineering/implementation-plan.md`:

- The first task belongs to test-engineer: make sure tests cover the behaviour being refactored. Add tests where coverage is missing, and record a baseline run of the full suite.
- Then small steps, each of which leaves the suite green.

For a structural change, the orchestrator runs [diagram-review](../checklists/diagram-review.md) on the design and plan before G2. Otherwise record the reason for exclusion.

**Gate G2. The orchestrator checks:** `tasks.md` is complete, and `architecture.md` if the structure changes; any ADR the user decides is decided; the safety-net task comes first.

### 5. Build (owning engineers)

- Refactor in the planned steps, commit on the work item branch, and fill in `implementation.md`.
- Keep public APIs and events unchanged. If one must change, it is a breaking change: update every dependent in the same change, or version it (`domain-boundaries.14`, `api.11`, `events.12`).

### 6. Tests (test-engineer) ∥ docs (technical-writer, if anything documented changed) ∥ deployment notes (devops-engineer)

- test-engineer: run the full suite. Compare it with the baseline: the same tests pass, plus any new ones, and the tests for approved behaviour changes. Fill in `test-report.md`. Any other difference in behaviour is a `BUG-n`. For a Laravel major upgrade, redo the sweep in `tenancy.5` against the new version, record it in `implementation.md`, and update the architecture checks from it.
- technical-writer: update the documentation the change affects, such as setup steps, module docs or the upgrade's changelog entry, on the branch, so that it is reviewed with the code (`documentation.1`).
- devops-engineer, when `tasks.md` or `implementation.md` lists deploy-affecting items (new env vars, migrations, data fixes, queues or scheduled tasks, runtime or service changes): writes the Deployment notes section of `implementation.md` for the change. When nothing is listed, the owning engineer writes "None beyond the standard pipeline" there. release-management step 3 combines the notes of every work item in the release into its one `deployment.md` and `rollback-plan.md`.

**Gate G3. The orchestrator checks:** the full suite passes with the same results as the baseline, plus the new tests (`test-report.md`).

### 7. Review (code-reviewer; security-reviewer for sensitive areas and new dependencies)

- Push the branch and open a pull request (`git.8`), with the user's approval or under a standing approval. Wait for CI on the pushed commit.
- Review that commit, docs included, with [code-review](code-review.md). The reviewer checks specifically that behaviour is unchanged, apart from the approved changes.
- If the user approved behaviour changes, qa-engineer then checks each one in the running app and records it in `qa-report.md` (G5).

**Gate G4. The orchestrator checks,** as `orchestrator.md` defines G4: `code-review.md` is Approve on the head commit (record-only commits after it don't count, as `orchestrator.md`'s G4 says); no open Critical or High finding; every Medium verified or accepted by the user; CI green on that commit.

### 8. Merge and release

- Record the last gate in `status.md` in the selected store. Commit it only in `git` mode. Then merge, with the user's approval (`git.9`, `git.10`).
- release-manager follows [release-management](release-management.md). Durable repository updates from here on go in the release pull request or the close pull request ([runtime README](../runtime/README.md#where-work-items-live)).

**Gate G6. The user gives the Go** for the release that carries the change (`deployment.1`).

## Loops and stops

| Situation | What happens |
| --- | --- |
| A behaviour change is found to be needed, and an upgrade forces it | Add it to `change-impact-analysis.md`, and bring it to the user (step 2) |
| A behaviour change is found to be needed, and nothing forces it | Stop. It becomes a [change-request](change-request.md) or [feature-development](feature-development.md) item |
| A step breaks the suite | Fix it, or revert the step with a new commit, before going on |
| The impact is larger than analysed | Update `change-impact-analysis.md`, and bring it to the user if the risk grew |

## Done when

- The suite passes, with no behaviour difference from the baseline apart from the changes the user approved, each with an AC and a test.
- Review is approved.
- The change is released with the user's Go, or merged for the next release.

## Related

- Templates: `.agents/templates/engineering/change-impact-analysis.md`, `.agents/templates/engineering/implementation-plan.md`
- Rules: `architecture.11`, `domain-boundaries.13`, `domain-boundaries.14`, `api.11`, `events.12`
- Checklists: `.agents/checklists/code-review.md`, `.agents/checklists/architecture-review.md`
- Prompt: `.agents/prompts/refactor-code.md`
