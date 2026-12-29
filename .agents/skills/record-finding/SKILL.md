---
name: record-finding
description: Writes up a code review finding (CR-n), security finding (SEC-n) or defect (BUG-n) - with evidence, location, the rule it breaks and the severity that rule sets, a scenario or reproduction steps, and a suggested fix - and moves it through open, fixed, verified or accepted. Use when a review, test, checklist or audit finds a problem, and when a finding's status changes.
---

# Record a finding

A finding is only useful if its owner can act on it and its raiser can verify the fix. That needs evidence, a location, the rule broken, and a severity nobody has to argue about.

**Use when.**

- A review, test, checklist item or audit finds a problem.
- A finding is fixed, verified or accepted.

**Not for.** A suspicion without evidence. That is a `Q-n` in `status.md` ([manage-work-item](../manage-work-item/SKILL.md)), not a finding.

## Source of truth

If this skill and these files disagree, the files win.

- [audit-finding](../../templates/qa/audit-finding.md): the full `CR-n` and `SEC-n` block
- [defect-report](../../templates/qa/defect-report.md): the `BUG-n` block
- [orchestrator.md](../../roles/orchestrator.md#severity): the severity scale
- [The rules README](../../rules/README.md): how a rule's severity is set

## Which ID

| You are | Use | Recorded in |
| --- | --- | --- |
| code-reviewer | `CR-n` | `code-review.md`: a row, or the full block when a row isn't enough |
| security-reviewer | `SEC-n` | `security-review.md`, or `audit-report.md` in an audit |
| test-engineer or qa-engineer | `BUG-n` | `test-report.md`, `qa-report.md` or `audit-report.md` |

Number within the work item, and never reuse an ID.

## Steps

1. **Get the evidence first.** That means a code excerpt at `file:line`, a command with its output, a request and its response, or reproduction steps. Redact personal data, secrets and tokens.
2. **Name the rule it breaks,** by ID, for example `tenancy.9`. If no rule covers it, write "none" and say why it matters.
3. **Set the severity from the rule:**
   - a severity marked on the rule itself, such as *(High.)*, applies first;
   - otherwise use the file's "Severity of violations" section, including the cases that raise it;
   - if no rule applies, use the scale in `orchestrator.md`.

   Any path that lets one tenant read or change another tenant's data is Critical. If another review's finding describes the same defect, link the two; both take the higher severity, and you judge your verdict or result with it.
4. **Show how it fails:**
   - `CR-n`: the scenario that fails. A `CR-n` that shows how to exploit a security weakness is restricted as a `SEC-n` is, below;
   - `SEC-n`: the exploit, step by step. Where `security.1` restricts it, write it only in the restricted place the user named, and here only where it is held;
   - `BUG-n`: the steps, the expected result citing `AC-n`, `BR-n` or `design.md`, and the actual result. For an exploitable security flaw in released code, the steps and evidence go only in the restricted place, as for a `SEC-n`.
5. **Suggest a fix** specific enough to act on. For a `BUG-n`, name the regression test that must fail before the fix (`testing.2`).
6. **Raise a Critical at once.** Tell the orchestrator now, and the orchestrator tells the user.

## Status

| Status | Set by | When |
| --- | --- | --- |
| open | The raiser | On recording |
| fixed | The orchestrator, from the owner's report | After the fix, naming the commit, in the finding's row and its block. The report belongs to the reviewer, so an owner running as a separate agent reports the commit rather than editing it |
| verified | The role that raised it | After checking the fix and the code around it ([verify-claim](../verify-claim/SKILL.md)) |
| accepted | Only the user | When the user decides not to fix it. Record the date and reason, and record it in `status.md` under Decisions, approvals and accepted risks |

A finding stays open until it is verified or accepted: "fixed" alone doesn't close it, for a verdict, a gate or a release. Critical and High findings block release. A Medium finding blocks release unless it is verified, or the user accepts it. Keep the row and the block of a finding at the same status.

## Handoff check

Match the ID, severity and status across the summary and detail. For a verification, cite the checked revision and result. For an accepted risk, point to the user decision. Keep restricted details out of both locations.

## Related skills

- [apply-rules](../apply-rules/SKILL.md): finding the rule and its severity.
- [run-checklist](../run-checklist/SKILL.md): each No on a review checklist is a finding.
- [verify-claim](../verify-claim/SKILL.md): verifying a fix.
