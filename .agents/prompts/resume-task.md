---
name: resume-task
description: Picks up a work item in a new session - reads its status.md, checks the recorded state against the repository and files rather than trusting it, reports any gaps, then continues the workflow it names from the next step.
workflow: the workflow named in the work item's status.md
steps: from the step after the last one recorded as done
acts_as: orchestrator
next: whatever the workflow reaches next
---

# Resume task

Continues a work item that another session started: after a break, a lost session, or a stop to get your answer. It doesn't trust the record. It checks the recorded state against the repository and the work item files, and tells you about any gap before going on.

**Use when.**

- A session ended partway through a workflow.
- You've answered the questions a session stopped on.
- A review or verification ran in a separate session, and the work item should continue.

**Not for.** Starting new work. Use the prompt for that workflow, listed in [the workflows README](../workflows/README.md).

## Prompt

Copy the block into a new agent session opened at the repository root, and replace the placeholder.

```text
You are the orchestrator in this repository. Read and follow:
- .agents/roles/orchestrator.md
- the workflow that the work item's status.md names, in .agents/workflows/
- for each role you take on yourself, its core rule files always, and its area rule files only when the work touches their area, as .agents/rules/README.md lists them under "Which rules each role follows". A role you start as a separate agent reads its own.
- the files .agents/context/README.md lists for each role you take on yourself

If any file in .agents/context/ still has status: template in its frontmatter, the project isn't set up. Continue only if the work item is one AGENTS.md (Start here, step 3) allows before setup: project initialization, product discovery, an incident, a fix the incident handed on, the release that carries such fixes, or a review or audit. Otherwise stop and tell me to run .agents/prompts/initialize-project.md first.

The work item is .agents/runtime/<work-item>/.
My answers since the last session: <answers to open Q-n, decisions, or "none">

If I didn't name a work item, list the work items on the current branch (the folders in .agents/runtime/) and on every other local branch (git ls-tree -d --name-only BRANCH .agents/runtime/, for each BRANCH). For each, give its branch, and from its status.md the track, workflow, Step, Next, Waiting for user, last gate passed and open questions. Ask me which to resume.

Before you continue:
1. If git status shows changes outside .agents/runtime/, stop and ask me what they are before you switch branches. Don't commit, stash or discard them. Record the git status output in the work item's status.md once you can.
2. Check out the work item's branch, the one its folder is on. Read status.md and every file in the folder. If status.md names another active session that started less than a day ago, stop and ask me. Otherwise set Active session to this one. If it lists Agents running, check `git status` for changes to their files: while those still change, the agents are still working, so don't start a role that writes the same files. Ask me whether they have stopped before you start one again.
3. Check the recorded state against the evidence, rather than trusting status.md:
   - the branch and commits it names exist;
   - the files it says were written exist, and meet the "Done when" list of the role that wrote them;
   - the conditions of the last gate it says passed still hold, including the full test suite if G3 or a later gate passed;
   - findings and bugs marked "fixed" or "verified" have the evidence the workflow requires.
4. Record my answers above against their Q-n, and any decision in status.md.
5. Tell me in a few lines where the work stands, and anything that didn't match the record.

If anything didn't match the record, or a question for me is still open, stop there and wait for me. Otherwise continue the workflow from the next step, and say which step that is.

Run each step with the role the workflow names. Start each role as a separate agent, giving it its file from .agents/roles/, the work item folder and the inputs and output the step names (where the step names none, those its role file lists). If you can't start separate agents, take on one role at a time by reading its file, and record the current role in status.md.

Reviews, QA acceptance and verification must come from an agent that didn't write the work: a separate agent, or a new session that wrote none of it. If you can't start separate agents for them, stop before them, and tell me which prompt to run in a new session: .agents/prompts/review-changes.md for gate G4, for re-reviewing fixes to review findings, and for the QA acceptance for G5; or .agents/prompts/verify-implementation.md for checking bug fixes and claims.

Ground rules:
- Check before you state anything. Read the code, composer.json, package.json and .agents/context/. Don't assume versions, packages or behaviour.
- Redo no step that the evidence shows is done. Don't skip a step that the evidence doesn't support.
- Missing or conflicting information becomes a Q-n in status.md. Never fill a gap with a guess.
- Run tests only against the test database the project configures. If you can't confirm that it's separate from any shared database, ask me first.
- Ask me before any irreversible or outward-facing action: pushing, opening a pull request, merging, tagging, deploying, running migrations on a shared database, deleting data, rewriting git history, sending messages or spending money. An approval given in an earlier session covers only the action it named; ask again for anything new. A standing approval recorded in status.md, or a G6 Go recorded with its list in release.md, still counts, within the limits .agents/skills/request-approval/SKILL.md sets.
- Stop and wait for me wherever the workflow says I decide.
- Record every handoff, question, decision and gate in status.md as you go, so that another session can resume from it.

When you stop, set Active session back to none, update Step, Next and Waiting for user in status.md, and tell me: the work item folder, the last gate passed, the questions waiting for me, and the prompt to run next.
```

## Placeholders

| Placeholder | What to put |
| --- | --- |
| `<work-item>` | The work item folder name, `<YYYYMMDD>-<slug>`. Leave the placeholder in to get a list of work items on every local branch to choose from |
| `<answers to open Q-n, ...>` | Your answers, each with its `Q-n`, for example "Q-3: monthly and yearly plans only". Or "none" |

## Where you'll be asked

- **Before anything continues:** if the record doesn't match the repository, the working tree has changes outside `.agents/runtime/`, another session is active on the work item, or a question is still open.
- **Then:** wherever the workflow puts a decision with you, and before every irreversible or outward-facing action.

## What you get

- A short account of where the work stands, checked against the evidence.
- Any mismatch between the record and the repository, recorded in `status.md`.
- The workflow continued from the right step, to its next stop.

## Related

- Workflows: every workflow in [.agents/workflows/](../workflows/README.md). The one to follow is named in `status.md`
- Workflow: [independent-verification](../workflows/independent-verification.md), which covers checking a claimed state when work is resumed
- Role: [orchestrator](../roles/orchestrator.md), whose `status.md` format this prompt reads
