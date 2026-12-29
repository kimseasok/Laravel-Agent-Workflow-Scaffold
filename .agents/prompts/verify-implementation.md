---
name: verify-implementation
description: Starts independent-verification - checks each claim about a work item (tasks done, tests passing, findings and bugs fixed, behaviour as specified) with evidence the verifier produces itself, records the results and gives a verdict.
workflow: independent-verification
steps: 1-6 (the whole workflow)
acts_as: orchestrator
next: the fixes for anything not verified; or resume-task for the work item
---

# Verify implementation

Makes sure that "done" and "fixed" are true. A role that didn't do the work checks each claim, using evidence it produces itself: by running the command, reading the code or reproducing the behaviour. The author's report doesn't count as evidence, and the verifier changes nothing.

**Use when.**

- A work item says it's done, and you want that checked before a gate or a release.
- Fixes to bugs (`BUG-n`) need verifying, and the build session couldn't start a separate verifier. Fixes to code or security review findings are re-reviewed by their reviewer instead, with [review-changes](review-changes.md), because G4 needs the review's verdict on the new head commit ([code-review](../workflows/code-review.md), step 7).
- Work was done in another session, and you want to know what really holds.

**Not for.**

- Looking for new problems in code. Use [review-changes](review-changes.md) for that.
- Checking a gate's conditions. The orchestrator does that from the records in every workflow; it needs no separate session.

**Run it in a new session.** The verifier must not be the author of the work, or of the claims. A new session that did none of the work counts as independent, and can verify for several verifier roles in turn.

## Prompt

Copy the block into a new agent session opened at the repository root, and replace each placeholder.

```text
You are the orchestrator in this repository. Read and follow:
- .agents/roles/orchestrator.md
- .agents/workflows/independent-verification.md
- for each role you take on yourself, its core rule files always, and its area rule files only when the work touches their area, as .agents/rules/README.md lists them under "Which rules each role follows". A role you start as a separate agent reads its own.
- the files .agents/context/README.md lists for each role you take on yourself, if they are filled in

The work item is .agents/runtime/<work-item>/. Follow the Active session instructions in .agents/templates/orchestration/work-item-status.md before writing. If another session owns the record and you cannot take over, stop and ask me without changing it.
Claims to check: <"all", or a list such as T-3, T-4, CR-2, BUG-1, AC-5>
Commit to verify: <a commit hash or branch, or "the head of the work item branch">

Run independent-verification from step 1. Collect the claims from the work item files, with their sources. Then assign each one a verifier by the table in step 2.

Start each verifier as a separate agent, giving it its role file from .agents/roles/, the work item folder, its claims and the commit. Start it from the claims and the repository, not from the author's working notes. If you can't start separate agents, take on each verifier role yourself, one at a time, by reading its file. In either case, you must not have written any of the work or the claims under check; if you did, stop and tell me.

Ground rules:
- Change nothing: no code, tests, data or other roles' files. Write only verification.md and status.md, and, as step 4 says, set to "verified" the findings and bugs your own role raised. A command whose only writes are generated, git-ignored files, such as a frontend build, may be run for evidence; clear any cache a probe leaves (testing.17).
- Check out nothing that would disturb uncommitted work. If the working tree has changes outside .agents/runtime/, or isn't at the commit to verify, stop and ask me how to proceed. Changes inside .agents/runtime/ are work item records, and don't count.
- Run formatters and linters in check mode only.
- Each claim gets Verified, Not verified, or Could not verify with the reason, and its evidence: the exact command and its output, the file and line, or the steps reproduced. "Verified" without evidence isn't allowed. For a security flaw whose fix isn't released yet, record that the scenario was repeated and its result, not how to exploit it (security.1).
- Run tests only against the test database the project configures. If you can't confirm that it's separate from any shared database, ask me first.
- Use the running app only in an environment the work item or I have named. Copy no real personal data, secrets or tokens into the work item.
- Missing or conflicting information becomes a Q-n in status.md. Never fill a gap with a guess.
- Record every handoff, question and result in status.md as you go.

When you stop, clear Active session only if this session owns the record. Tell me: the work item folder, the verdict, each claim that was not verified or could not be verified with its reason, and who should act on it.
```

## Placeholders

| Placeholder | What to put |
| --- | --- |
| `<work-item>` | The work item folder name, `<YYYYMMDD>-<slug>` |
| `<"all", or a list ...>` | Which claims to check. "All" means every task marked done, what `implementation.md` says was built, the results in `test-report.md`, and every finding and bug marked "fixed" |
| `<a commit hash or branch, ...>` | The exact code to check claims against |

## Where you'll be asked

- **If the working tree has changes outside `.agents/runtime/`,** or isn't at the commit to verify.
- **Before the tests run:** if the test database can't be confirmed as separate.
- **Could not verify:** when the obstacle is access or test data that only you can provide.

## What you get

- A new round in `verification.md`. Each claim has a result, its evidence and the verifier's role.
- A verdict: Verified, Verified with exceptions, or Not verified. The orchestrator uses it when deciding a gate.
- Findings and bugs that were verified, set to "verified" by the role that raised them.
- A list of the claims that failed, each with the role that should act on it.

Continue the work item with [resume-task](resume-task.md), which routes the failed claims to their owners.

## Related

- Workflow: [independent-verification](../workflows/independent-verification.md)
- Template: [independent-verification](../templates/qa/independent-verification.md)
- Rule: `testing.10`, tests must be able to fail
