---
name: code-review-report
description: Code review of a change - exactly what was reviewed, the checks run with their results, the checklists applied, every CR-n finding with its rule, severity and suggested fix, re-review results and the verdict. Filled in as code-review.md.
filled_by: [code-reviewer]
output: code-review.md
---

# Code review report

Records what code-reviewer read, ran and found, and the verdict that gate G4 depends on. The owning engineers fix from it, and the re-review closes it.

**When to use.** Every change that reaches review: Feature, Bug, Refactor, Small change, Infra and hotfix work items, a branch or pull request reviewed on its own ([review-changes](../../prompts/review-changes.md)), and uncommitted changes ([audit-uncommitted-changes](../../prompts/audit-uncommitted-changes.md)).

**Save as.** `code-review.md` in the work item folder.

**How to fill it in.**

- Copy the block below into the file named in **Save as**, and replace every `<placeholder>`.
- Keep every heading. If a section does not apply, write "None" and say why.
- Follow [code-review](../../workflows/code-review.md) for the steps, and [record-finding](../../skills/record-finding/SKILL.md) for each finding.
- For Figma work follow [visual comparison](../../skills/design-ui/SKILL.md#build-and-compare). Use `base..head` with full hashes in Reviewed. Include one comparison per approved frame. Otherwise give a reason the comparison does not apply.
- Record the full base and head hashes. For uncommitted changes record the base commit and review time. Exclude working records from the code diff. Read the applicable review evidence separately in the selected store.
- On a delivery track, record CI's result on the head commit. G4 needs an Approve on the commit at the head of the branch, with CI green on it: a new commit needs a re-review, unless it is a record-only commit (`orchestrator.md`, G4).
- Record each check with the exact command and its result. A check that wasn't run says why.
- A finding takes its severity from the rule it breaks. Use the full block from [audit-finding](audit-finding.md) when a row isn't enough.
- A finding that shows how to exploit a security weakness follows `security.1` as a `SEC-n` does ([security-review-report](security-review-report.md)): if it is in released code, or is Medium or Low and so may ship unfixed, its Finding cell says what is wrong but not how to exploit it, and "Held at <restricted place>" for the rest. Link it to the matching `SEC-n`, if there is one.
- A Critical finding goes to the orchestrator at once, and from there to the user.

## Template

````markdown
# Code review: <title>

- Work item: <YYYYMMDD-slug>
- Reviewed: <base>..<head commit, full hash> | uncommitted changes on <base commit> at <time>, including untracked files, leaving out .agents/runtime/
- CI on the head commit: <passed | failed | not finished | no CI>, <run ID or link>
- Inputs read: <applicable sources and records, including brief.md and findings.md for discovery or requirements.md, architecture.md, tasks.md, implementation.md and docs.md for features>
- Checklist profile: <full | Small change profile | Docs review>
- Verdict: <Approve | Changes requested>, on <head commit, full hash>

## Checks run
| Check | Command | Result |
| --- | --- | --- |
| Tests | <command> | <pass / fail, counts> |
| Formatter, check mode | <command> | <result> |
| Static analysis | <command> | <result> |
| Lint | <command> | <result> |

## Checklists
- code-review: <a> yes, <b> N/A (items and reasons), <c> no (finding IDs)
- <area checklist>: <result line>

## Documentation impact review

- <reviewed base and head, independent reviewer, check result and evidence for affected or missing sources, including custom paths and unchanged or excluded topics>
- <evidence of fixes and rechecks, or blockers. Missing required coverage prevents approval>

## Independent reader check
| Document and revision | Reviewer and audience | Task or question | Observed outcome and failure path or limits | Findings and retest |
| --- | --- | --- | --- | --- |
| <path and revision> | <independent reviewer and reader profile> | <what to do or decide> | <observed result, any guess or blocked check> | <finding, disposition, revised evidence> |

## Visual comparison

- Design digest: <approved design digest>
- Visual reviewer: <independent reviewer alias>
- UI implementers: <comma-separated aliases>

| Frame | Result | Evidence |
| --- | --- | --- |
| <mapped node ID> | <Pass, Failed or Blocked> | <safe paired references and observed result> |

## Diagram coverage
<For affected behavior, record the view, reviewed revision, implementation and test references, mismatches and finding IDs. Check exemptions against the diff. If none apply, cite the exclusion.>

## Findings
| ID | Severity | File:line | Rule | Finding | Suggested fix | Status |
| --- | --- | --- | --- | --- | --- | --- |
| CR-1 | Critical / High / Medium / Low | <path:line> | <rule ID> | <what is wrong> | <fix> | open / fixed in <commit> / verified / accepted |

<A full audit-finding block for each finding that needs more than a row.>

## Security review needed
- Needed: <yes | no>
- Sensitive areas the change touches: <areas, or "none">
- Orchestrator told on: <YYYY-MM-DD, or "not needed">

## Re-review
| Date | Range | CI on head | Findings verified | Findings reopened | New findings | Verdict |
| --- | --- | --- | --- | --- | --- | --- |
| <date> | <base>..<head commit> | <result> | <IDs> | <IDs> | <IDs, or none> | <verdict> |
````

## Checks before handoff

- Changed project documents have current [reader evidence](../../checklists/documentation-review.md#reader-checks). A missing check is a finding and prevents approval until the required review occurs.
- The whole change has been read, and the checks have been run.
- The verdict names the commit it applies to, and CI's result on that commit is recorded.
- Every finding has a location, a severity, a rule ID and a suggested fix.
- Once required checks are complete, request changes while any Critical or High finding is open, or any Medium finding is open and not accepted by the user, with linked findings at their higher severity. A finding marked "fixed" stays open until you verify it. Otherwise Approve.
- Each finding's row and its block, if it has one, carry the same status.
- Only the user's acceptance, recorded in `status.md`, sets a finding to "accepted".

## Related

- [Diagram review](../../checklists/diagram-review.md) and [design diagrams](../../skills/design-diagrams/SKILL.md).

- Role: `.agents/roles/code-reviewer.md`
- Workflows: [code-review](../../workflows/code-review.md), [independent-verification](../../workflows/independent-verification.md)
- Checklists: [code-review](../../checklists/code-review.md), and the area checklists the workflow lists
- Templates: [audit-finding.md](audit-finding.md), [security-review-report.md](security-review-report.md)
