---
name: refactor-code
description: Starts refactoring - restructuring code, removing duplication or dead code, moving code between modules, upgrading dependencies or paying down technical debt, without changing behaviour. Impact analysis, design if the structure changes, a test safety net first, small green steps, review, and merge with your approval.
workflow: refactoring
steps: 1-8, up to the merge; the release is prepare-release
acts_as: orchestrator
next: prepare-release
---

# Refactor code

Improves the structure of the code, and proves that its behaviour stayed the same. The proof is a test suite that covers the code before it changes, and passes the same way after every step.

**Use when.**

- Restructuring code, or moving it between modules.
- Removing duplication or dead code.
- Upgrading Laravel, PHP, Filament or another dependency.
- Paying down technical debt.

**Not for.**

- Anything that changes behaviour on purpose: [plan-feature](plan-feature.md), or [request-change](request-change.md) for behaviour already approved or shipped. The exception is a behaviour change an upgrade forces, which stays here with your approval.
- An upgrade that fixes a vulnerability exploitable in production now: [ship-hotfix](ship-hotfix.md).

**Before you run it.** `.agents/context/` must be filled in: no file there may still say `status: template`. If one does, run [initialize-project](initialize-project.md) first.

## Prompt

Copy the block into a new agent session opened at the repository root, and replace each placeholder.

```text
You are the orchestrator in this repository. Read and follow:
- .agents/roles/orchestrator.md
- .agents/workflows/refactoring.md
- for each role you take on yourself, its core rule files always, and its area rule files only when the work touches their area, as .agents/rules/README.md lists them under "Which rules each role follows". A role you start as a separate agent reads its own.
- the files .agents/context/README.md lists for each role you take on yourself

If any file in .agents/context/ still has status: template in its frontmatter, it hasn't been filled in. Stop and tell me to run .agents/prompts/initialize-project.md first.

Run refactoring from step 1 for this change:
- What to change: <the code, modules or dependency, and what it should look like afterwards>
- Why: <the problem it solves: duplication, coupling, an end-of-life version, slow tests>
- For an upgrade: <package, from version, to version, or "not an upgrade">
- Limits: <deadline, areas not to touch, or "none">

Run steps 1 to 8, up to the merge. Leave the release to .agents/prompts/prepare-release.md.

Run each step with the role the workflow names. Start each role as a separate agent, giving it its file from .agents/roles/, the work item folder and the inputs and output the step names (where the step names none, those its role file lists). If you can't start separate agents, take on one role at a time by reading its file, and record the current role in status.md.

Reviews, QA checks and verification must come from an agent that didn't write the change: a separate agent, or a new session that wrote none of it. If you can't start separate agents for them, stop before the review in step 7, once the branch is pushed with my approval. Tell me to run .agents/prompts/review-changes.md in a new session, and then .agents/prompts/resume-task.md to continue to the merge.

Ground rules:
- Check before you state anything. Read the code, composer.json, composer.lock, package.json and .agents/context/. For an upgrade, read the official upgrade guide for every version crossed, and cite it. Don't assume versions, packages or behaviour.
- No behaviour changes, except one an upgrade forces. List each forced change in change-impact-analysis.md, with what users or integrators will notice, and stop for my approval; once approved, it needs an AC, a test and QA acceptance (G5). A behaviour change nothing forces stops the work: it becomes a change request or a feature.
- The first task is the safety net: tests that cover the behaviour being changed, and a baseline run of the full suite. Then small steps that each leave the suite green.
- Keep public APIs and events unchanged. If one must change, stop and tell me: it is a breaking change.
- A new runtime dependency, or a change to the module list or to a dependency between modules, needs an ADR, and I decide it. A development-only tool needs only a line in technology-stack.md.
- Missing or conflicting information becomes a Q-n in status.md. Never fill a gap with a guess.
- Run tests only against the test database the project configures. If you can't confirm that it's separate from any shared database, ask me first.
- Ask me before any irreversible or outward-facing action: pushing, opening a pull request, merging, tagging, deploying, running migrations on a shared database, deleting data, rewriting git history, sending messages or spending money. One approval covers only the action it names. A standing approval I give for a named scope also counts, within the limits .agents/skills/request-approval/SKILL.md sets; record it in status.md.
- Record every handoff, question, decision and gate in status.md as you go, so that another session can resume from it.

When you stop, tell me: the work item folder, the step reached, the baseline and final suite results, any ADR waiting for me, the questions waiting for me, and the prompt to run next.
```

## Placeholders

| Placeholder | What to put |
| --- | --- |
| `<the code, modules or dependency, ...>` | What changes, and the structure you want at the end |
| `<the problem it solves: ...>` | Why it's worth doing now |
| `<package, from version, ...>` | For an upgrade, the package and the versions. Otherwise "not an upgrade" |
| `<deadline, areas not to touch, ...>` | Anything that limits the work |

## Where you'll be asked

- **Step 2:** if the impact analysis shows more risk than expected, and to approve each behaviour change the upgrade forces.
- **Step 3:** to decide any ADR, for a new runtime dependency or a change to the module structure.
- **If a breaking change, or a behaviour change nothing forces, turns out to be needed.**
- **Step 7:** before the branch is pushed and the pull request is opened, and before the verdict is posted on it, unless a standing approval covers them; and any Medium finding to accept rather than fix.
- **Step 8:** before the pull request is merged.

## What you get

- `change-impact-analysis.md`, with every breaking change from the upgrade guides and where it touches the code.
- `architecture.md` and its ADRs, if the structure changes.
- Tests covering the refactored behaviour, and a baseline run of the full suite.
- The change in small steps, with `implementation.md`, and `test-report.md` showing the same tests pass as at the baseline, plus the new ones.
- Updated docs, and deployment notes in `implementation.md` for [prepare-release](prepare-release.md) to combine into the release's `deployment.md` and `rollback-plan.md`.
- `code-review.md` on the pushed head commit with CI green (record-only commits after it don't count), which checks that behaviour is unchanged, and `security-review.md` for sensitive areas and new dependencies.
- `qa-report.md`, if you approved behaviour changes the upgrade forces.
- The merged pull request.

Then run [prepare-release](prepare-release.md).

## Related

- Workflow: [refactoring](../workflows/refactoring.md)
- Templates: [change-impact-analysis](../templates/engineering/change-impact-analysis.md), [implementation-plan](../templates/engineering/implementation-plan.md)
- Checklists: [code-review](../checklists/code-review.md), [architecture-review](../checklists/architecture-review.md)
- Rules: `architecture.11`, `domain-boundaries.13`, `domain-boundaries.14`, `api.11`, `events.12`
