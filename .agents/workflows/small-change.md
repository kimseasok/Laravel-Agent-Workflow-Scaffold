---
name: small-change
description: Ships a change small and safe enough to skip planning - an eligibility check at intake, the change with a test for any behaviour change, review by a separate agent with the small-change profile, and a merge carried by the next release, through gates G3 and G4. Also the route for documentation-only changes of any size, through G4.
track: Small change; Docs for documentation-only changes
roles: [orchestrator, backend-engineer, frontend-engineer, technical-writer, code-reviewer, release-manager]
---

# Small change

Keeps a small change from paying for a feature's process, without skipping the checks that matter: a test, a review by someone else, and the user's approval to merge. It is the Small change track in `.agents/roles/orchestrator.md`, step by step, and the Docs track's route.

**Use for.**

- A small non-UI fix whose cause is known and that meets the eligibility list below, such as an incorrect internal log message.
- A small refactor inside one class, with no change in behaviour.
- A documentation change, at any size.

**Not for.**

- Anything that fails the eligibility list: [feature-development](feature-development.md), [bug-fix](bug-fix.md), [refactoring](refactoring.md) or [change-request](change-request.md), by what the change is.
- A bug that hasn't been reproduced, or whose cause isn't known yet: [bug-fix](bug-fix.md).
- An urgent fix to production: [hotfix](hotfix.md).
- CI, environments, servers or production configuration: [infra-change](infra-change.md).

## Eligibility

A change is a small change only if every item holds. The orchestrator checks the list at intake against the request, and again against the diff before review.

- No migration, schema change or data fix.
- No visible application UI change in any mode. This includes labels, validation messages and translations. Keep documentation edits on the Docs track.
- No new or changed route, permission, policy, gate, middleware, job, event, listener, scheduled task, model or relationship.
- No new dependency, and no dependency update beyond a patch release.
- No change to an API or event contract, an env var or configuration.
- Nothing in a sensitive area ([orchestrator.md › Tracks](../roles/orchestrator.md#tracks)).
- At most 100 changed lines, not counting tests and lock files. A documentation-only change qualifies at any size.

If an item stops holding at any point, the work item moves to the workflow that fits. The orchestrator records why in `status.md`, changes the track and workflow, and continues from that workflow's matching step. Nothing done so far is lost, but nothing is merged under this workflow.

## Route

```text
intake and eligibility → change, with a test for any behaviour change ...... G3 (not on Docs)
→ review by a separate agent .............................................. G4
→ merge, with the user's approval → carried by the next release ........... the release's G6
```

## Throughout

- The orchestrator runs this workflow, in one session. It records every handoff, question, decision and gate in `status.md`, and checks each output against the role's "Done when" list. Checking a gate against the files is not reviewing the work.
- The gates are the Small change track's: G3 and G4, then the G6 of the release that carries the change. On the Docs track, only G4. The others are recorded as "N/A on this track" ([orchestrator.md › Gates on each track](../roles/orchestrator.md#gates-on-each-track)).
- The documents are `status.md`, holding the request and an acceptance criterion of one to three lines, and `code-review.md`. Nothing else is required.
- Each role follows its role file, the core rule files listed for it in the [rules README](../rules/README.md#which-rules-each-role-follows) on every task, and its area rule files when the change touches their area.
- Missing or conflicting information becomes a `Q-n`. Nobody fills the gap with a guess.
- Ask the user before irreversible or outward-facing actions, using the [approval procedure](../skills/request-approval/SKILL.md#actions-that-need-approval).
- Keep working records in the selected store. Only `git` mode commits them on the work item's branch ([runtime README](../runtime/README.md#where-work-items-live)).
- The review comes from an agent that didn't write the change: a separate agent, or a new session that wrote none of it.

For an eligible change with no [diagram trigger](../rules/visual-modeling.md#rules), record the exclusion with the eligibility decision. If new behavior requires an area review, route it to the appropriate workflow instead.

## Steps

### 1. Intake and eligibility (orchestrator)

- Restate the request. Write it in `status.md` with an acceptance criterion of one to three lines, as `AC-1`, that says how anyone can tell the change is done.
- For a visible application fix, even in `specification-only` mode, use [bug fix](bug-fix.md). For new UI use [feature development](feature-development.md) or [change request](change-request.md) for changed scope. Preserve `design.md` and the applicable checks. Hold UI work on an unresolved mode.
- Check the eligibility list against the request, and record the result in `status.md`, item by item. If any item fails, use the workflow that fits instead.
- Choose the track: Docs if only documentation changes, otherwise Small change.
- Choose the owner: the engineer who owns the code (backend-engineer or frontend-engineer), or technical-writer for documentation.
- Create the branch (`feat/`, `fix/` or `docs/<work-item-id>`, by what it changes; orchestrator.md, Branches), the work item folder and `status.md`, from the default branch (`git.1`).

### 2. Change (owner)

- Make the change on the branch, following the owner's role file and rule files. Commit with the work item ID (`git.4`).
- If behaviour changes, add or update a test that fails without the change and passes with it.
- Update the documentation the change affects, in the same change (`documentation.1`), and add a changelog entry under "Unreleased" if users will notice it (`documentation.7`).
- Run the full suite, the formatting check and static analysis, where they are recorded in `AGENTS.md`. Report the results, which the orchestrator records in `status.md`.
- Check the eligibility list against the diff. If an item no longer holds, tell the orchestrator: the work item moves to another workflow.

**Gate G3 (not on Docs). The orchestrator checks:** a test covers the change, or `status.md` records why none applies, such as a comment correction; the full suite passes.

### 3. Review (code-reviewer, as a separate agent; on Docs, the role that owns the subject)

- Push the branch and open a pull request (`git.8`), with the user's approval or under a standing approval. Wait for CI on the pushed commit.
- Small change: code-reviewer reviews that commit with [code-review](code-review.md), using the small-change profile of `.agents/checklists/code-review.md`, and writes `code-review.md`. It confirms the eligibility list against the diff. The change's own tests and documentation do not disqualify it. Return visible UI changes to the orchestrator. If the change touches a sensitive area, or needs any other area checklist from the code-review workflow's table, it isn't a small change: the reviewer tells the orchestrator.
- Docs: the role that owns the subject checks that the documentation is accurate, for example devops-engineer for deployment docs, or the owning engineer for a module's docs, and writes `code-review.md`. Commands and examples are run, not read.

For changed documentation on either track, a reviewer who did not write it runs the [reader checks](../checklists/documentation-review.md#reader-checks) and records observations in `code-review.md`. Include them when a Spike or Incident uses this Docs review. For product discovery, independently repeat [check-docs.php](../scripts/README.md#check-docsphp) with `--discovery`. Compare the approved PRD and capability map with the actual documents, context and any initialization handoff. Missing coverage, invalid exclusions or failed checks block G4.

**Gate G4. The orchestrator checks,** as `orchestrator.md` defines it for the track: `code-review.md` includes applicable reader evidence and is Approve on the head commit (record-only commits after it don't count, as `orchestrator.md`'s G4 says); no open Critical or High finding; every Medium verified or accepted by the user; CI green on that commit.

### 4. Merge (orchestrator)

- Record G4 in `status.md` in the selected store. Commit it only in `git` mode. Then merge, with the user's approval or under a standing approval that names the merge (`git.9`, `git.10`).
- The change ships with the next release. release-manager lists it as a carried work item in [release-management](release-management.md), step 1, and durable project updates after the merge go in that release's pull requests ([runtime README](../runtime/README.md#where-work-items-live)).

**Gate G6. The user gives the Go** for the release that carries the change (`deployment.1`). A documentation change that ships nothing to production is closed at the merge, with G6 recorded as "N/A: ships nothing".

## Loops and stops

| Situation | What happens |
| --- | --- |
| An eligibility item fails at intake | Use the workflow that fits. Record why in `status.md` |
| An eligibility item stops holding during the change or the review | Stop. Move the work item to the workflow that fits, record why, and continue from its matching step |
| The cause of a bug turns out to be unknown | Move to [bug-fix](bug-fix.md), which reproduces it first |
| Review finds a Critical or High | Fix it on the branch, then review again. If the fix breaks eligibility, move the work item |
| The user wants the change in production before the next release | It needs a release now: [release-management](release-management.md), or [hotfix](hotfix.md) if it is urgent |

## Done when

- Every eligibility item held, from intake to merge, and `status.md` records the checks.
- `AC-1` is met, and a test covers any behaviour change.
- `code-review.md` is Approve, by an agent that didn't write the change.
- The pull request is merged with the user's approval, and the work item is carried by the next release, or closed if it ships nothing.

## Related

- Workflows: [code-review](code-review.md), [release-management](release-management.md), [bug-fix](bug-fix.md), [feature-development](feature-development.md)
- Checklist: `.agents/checklists/code-review.md`, its small-change profile
- Rules: `git.1`, `git.4`, `git.8`, `git.9`, `git.10`, `documentation.1`, `documentation.7`
- Prompt: `.agents/prompts/make-small-change.md`
