---
name: fix-bug
description: Starts bug-fix - reproduces the defect, writes a regression test that fails first, makes the smallest fix, reviews it, verifies it in the running app, and merges with your approval. Continues in the work item an incident created.
workflow: bug-fix
steps: 1-10, up to the merge and docs; the release is prepare-release
acts_as: orchestrator
next: prepare-release
---

# Fix bug

Fixes a defect with proof. The proof is a regression test that fails before the fix and passes after it, plus a check in the running app by the role that reproduced it. The release itself is run by [prepare-release](prepare-release.md).

**Use when.** Something behaves differently from what was intended. If [handle-incident](handle-incident.md) created the fix's work item, name it below, and the fix continues in it.

**Not for.**

- An urgent fix to production that can't wait for the next release: [ship-hotfix](ship-hotfix.md).
- An outage or suspected breach happening now: [handle-incident](handle-incident.md).
- A request for different behaviour: [request-change](request-change.md) for a change to shipped behaviour, or [plan-feature](plan-feature.md) for something new.
- A small non-UI fix that meets the eligibility list in [small-change](../workflows/small-change.md): [make-small-change](make-small-change.md).

**Before you run it.** `.agents/context/` must be filled in: no file there may still say `status: template`. If one does, run [initialize-project](initialize-project.md) first. The exception is a fix that comes from an incident: it may run before setup, and raises a question for each decision the context would hold.

## Prompt

Copy the block into a new agent session opened at the repository root, and replace each placeholder.

```text
You are the orchestrator in this repository. Read and follow:
- .agents/roles/orchestrator.md
- .agents/workflows/bug-fix.md
- .agents/rules/README.md, and for each role you take on yourself, its core rule files always, and its area rule files only when the work touches their area, as the rules README lists them under "Which rules each role follows". A role you start as a separate agent reads its own.
- the context files .agents/context/README.md lists for each role you take on yourself

If any file in .agents/context/ still has status: template in its frontmatter, the project isn't set up. Continue only if this fix comes from an incident, with the incident's work item named below: then raise a Q-n for each decision those files would hold, and ask me. Otherwise stop and tell me to run .agents/prompts/initialize-project.md first.

Work item: <.agents/runtime/ folder the incident created for this fix, or "new">

If a work item folder is named above, continue in it: read its status.md, and don't create another. Then, if the fix has no branch yet, create `fix/<work-item-id>` from the default branch and commit the work item folder on it only in git mode (.agents/roles/orchestrator.md, Branches). Otherwise create the work item and its branch at step 1.

For a visible fix follow .agents/skills/design-ui/SKILL.md. In Figma modes wait for independent UX review and my visual approval before the fix, then require independent comparisons before G4. Keep reference files read-only.

Run bug-fix from step 1 for this report:
- What happens: <the actual behaviour>
- What should happen: <the intended behaviour, and where that is written down, if anywhere>
- Steps to reproduce: <steps, or "unknown">
- Where: <environment, tenant, user role, URL or command>
- Evidence: <error message, log lines, screenshot paths, or "none">

Run steps 1 to 10, up to the merge and the docs. Leave the release to .agents/prompts/prepare-release.md.

For a pending pre-build UX review in either Figma mode, assign a second ui-ux-designer who did not author the design. If separate agents are unavailable, stop before review and give me the Independent UX review assignment from .agents/roles/ui-ux-designer.md for a fresh session. Return the read-only report to the owning orchestrator on the same item. Verify the review and obtain my explicit design approval before proceeding.

Run each step with the role the workflow names. Start each role as a separate agent, giving it its file from .agents/roles/, the work item folder and the inputs and output the step names. If you can't start separate agents, take on one role at a time by reading its file, and record the current role in status.md.

Reviews and verification must come from an agent that didn't write the fix (.agents/workflows/independent-verification.md). If you can't start separate agents for them, stop before step 8. Tell me to run .agents/prompts/review-changes.md in a new session, and then .agents/prompts/resume-task.md to continue.

Ground rules:
- Check before you state anything. Read the code, the logs I pointed to and .agents/context/. Don't assume versions, packages or behaviour.
- Nothing is fixed until it is reproduced. If you can't reproduce it, record what you tried, and stop and ask me for more detail.
- Reproducing against production needs my approval. Copy no real personal data, secrets or tokens into the work item: redact them.
- Until the fix is released, how to exploit a security flaw stays out of the work item, commits and pull requests: write only where the details are held, the restricted place recorded in .agents/context/known-constraints.md (security.1). If none is recorded, ask me for one, and record it there. The fix and its regression test are still committed, with a title and description that say what is fixed, not how to exploit it.
- If one tenant can see or change another tenant's data, stop and tell me at once.
- If the report turns out to be a request for different behaviour, stop and tell me.
- Missing or conflicting information becomes a Q-n in status.md. Never fill a gap with a guess.
- Run tests only against the test database the project configures. If you can't confirm that it's separate from any shared database, ask me first.
- Ask me before any irreversible or outward-facing action: pushing, opening a pull request, merging, tagging, deploying, running migrations on a shared database, deleting data, rewriting git history, sending messages or spending money. One approval covers only the action it names, unless I give a standing approval for this work item, recorded in status.md.
- Record every handoff, question, decision and gate in status.md as you go, so that another session can resume from it.

When you stop, tell me: the work item folder, the step reached, the cause of the bug with its evidence, the questions waiting for me, and the prompt to run next.
```

## Placeholders

| Placeholder | What to put |
| --- | --- |
| `<.agents/runtime/ folder the incident created ...>` | The fix's work item from [handle-incident](handle-incident.md), step 7, or "new" |
| `<the actual behaviour>` | What you saw, as exactly as you can |
| `<the intended behaviour, ...>` | What should have happened. If it was never written down, say so; business-analyst will confirm it with you |
| `<steps, or "unknown">` | The steps that show the bug, starting from a known state |
| `<environment, tenant, ...>` | Where you saw it. Use a tenant ID rather than a customer's name |
| `<error message, ...>` | Redact personal data, secrets and tokens before pasting |

## Where you'll be asked

- Before a visible fix in either Figma mode, review and approve the exact design revision.

- **If it can't be reproduced:** for more detail.
- **Before reproducing against production.**
- **Triage:** at once, if one tenant can see or change another tenant's data. The orchestrator may then move to incident management.
- **Step 8:** before the branch is pushed and the pull request is opened. You can grant a standing approval for pushing this branch and updating its pull request.
- **Step 10:** before the pull request is merged.

## What you get

- The bug reproduced, with its triage and severity in `status.md`.
- A regression test that failed before the fix and passes after it.
- The smallest fix, with the cause and its evidence in `implementation.md`, and a list of places the same mistake may exist.
- `code-review.md`, and `security-review.md` if triage called for one.
- qa-engineer's check in the running app.
- The merged pull request, a changelog entry if users will notice, and Deployment notes in `implementation.md` if there are deploy steps; prepare-release combines them into the release's `deployment.md` and `rollback-plan.md`.

Then run [prepare-release](prepare-release.md).

## Related

- Workflow: [bug-fix](../workflows/bug-fix.md)
- Templates: [defect-report](../templates/qa/defect-report.md), [implementation-report](../templates/engineering/implementation-report.md)
- Prompts: [ship-hotfix](ship-hotfix.md), [handle-incident](handle-incident.md), [make-small-change](make-small-change.md)
- Rule: `testing.2`, regression tests
