[Tutorial home](README.md)  /  Chapter 14  /  [Troubleshooting](troubleshooting.md)

# Maintain a feature after release

Someone reports that a hidden notebook is still visible. Ask where it happened, when it began, who is affected and which behavior was approved. The answers determine the route.

## When production is affected

If production is degraded, data may be corrupted, a deployment failed or you suspect a breach, start [handle-incident](../../.agents/prompts/handle-incident.md) immediately. Give observed symptoms, time and timezone, affected scope, recent changes, whether a breach is suspected and safe evidence references. Say “unknown” where necessary. Keep sensitive details in the approved restricted location.

The agent should preserve evidence and a timeline, report critical findings immediately and request approval for each production action. Use a recorded advance rollback approval only within its scope. A message to customers needs its own approval. Confirm recovery and capture follow-up work after mitigation.

An incident can hand off a separate bug fix, urgent [hotfix](../../.agents/prompts/ship-hotfix.md) or [data repair](../../.agents/prompts/repair-data.md). At step 7, agree on the route. In a new session, set `Work item` to the **existing fix folder** the incident agent created. The `new` example below is for an unrelated local defect. After the fix, [resume the original incident](../../.agents/prompts/resume-task.md) for recovery and follow-up in steps 8 and 9.

## Reproduce a non-production defect

The following is a synthetic local test case. For a live incident, follow the route above first.

**Agent message** · [Fix a bug](../../.agents/prompts/fix-bug.md)

```text
Read AGENTS.md. Follow the full Prompt in .agents/prompts/fix-bug.md.
Work item: new
What happens: The old product link still shows the card after hiding it.
Expected: AC-3 requires both public paths to hide it, retaining merchant data.
Steps: Publish a synthetic Blue notebook, save its link, hide the card,
then open the link as a shopper.
Where: Local isolated test environment. No production access.
Evidence: The local observation above. Verify it before claiming a cause.
Ask before outward actions. Stop if the test database cannot be verified.
```

Expect a failing regression test before the fix, then a passing test and full suite. Require independent review and acceptance on the corrected revision. Check the bug record and `qa-report.md`. A fix still needs a release to reach production.

## When the request is different

> **Merchant** — Could the card go live automatically tomorrow morning?
>
> **You** — That’s a new capability. Keep manual publication working and propose scheduling separately.

| Request | Next prompt |
| --- | --- |
| Add scheduling as a separate outcome | [Refine the backlog](../../.agents/prompts/refine-backlog.md) or [plan a feature](07-planning-a-feature.md) |
| Change the approved meaning of “Hide” | [Request a change](../../.agents/prompts/request-change.md) and reassess affected gates |
| Fix a wrong validation message or missing translation | [Fix a bug](../../.agents/prompts/fix-bug.md) with a written design in every mode. Include [visual review](08-figma-before-development.md) in Figma modes. |
| Correct an instruction in the merchant guide | [Make a small change](../../.agents/prompts/make-small-change.md) with documentation only and an independent reader |
| Reorganize logic without changing behavior | [Refactor code](../../.agents/prompts/refactor-code.md) and compare against the baseline |

If the observed behavior matches the approved specification, discuss a change instead of inventing a defect. When evidence conflicts, preserve both observations and identify the next check.

**Continue** · [Find another prompt](reference.md) · [Troubleshoot a stop](troubleshooting.md) · [Return to the guide](README.md)
