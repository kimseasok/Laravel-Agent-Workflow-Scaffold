[Tutorial home](README.md)  /  Chapter 12  /  [Troubleshooting](troubleshooting.md)

# Decide whether to release

A merged feature can still be unavailable to shoppers. This walkthrough follows the [standard release workflow](../../.agents/workflows/release-management.md) for a team with staging and production. Hotfixes use their own route. No example here authorizes work on a live service.

## Prepare the candidate

Replace the work item below with the items you intend to carry. Give the agent a real target and any timing constraints. A first release must account for every merged work item, including any module skeleton.

**Agent message** · [Prepare release](../../.agents/prompts/prepare-release.md)

```text
Read AGENTS.md. Follow the full Prompt in .agents/prompts/prepare-release.md.
Release these work items: .agents/runtime/20261229-product-visibility/
Target: staging, then production
Timing: none known. Check the recorded freeze periods.
Verify the gates and account for every commit. Show the candidate, regression
evidence, rollback triggers, owner and proposed actions. Ask separately
before external actions, including the staging rehearsal. Wait at G6.
This request grants no approval to push, merge, tag or deploy.
```

For a rehearsal only, change the target to `staging only` and stop before any production action. If no staging environment is authorized, report missing evidence. Never infer staging success from local tests.

1. Check the release notes, `deployment.md` and `rollback-plan.md`. Confirm how to recognize failure and who can respond.
2. Verify the candidate commit from the merged release pull request. Check what changed since the last release. An unexplained commit blocks the decision.
3. With separate authorization, use the candidate build for staging regression checks. Try the old public link after hiding a card. Include both the listing and the direct URL.
4. Open `release.md`. One carried item normally holds its own release files. Several items use a release work item that links all of them.

## The release decision

This flowchart summarizes the current [G6 decision and the following steps](../../.agents/workflows/release-management.md#5-readiness-report-release-manager) for a production release. A Go covers only the actions you list. Missing permissions require a separate decision.

```mermaid
flowchart TD
    A["Review candidate and evidence"] --> B{"Your G6 decision"}
    B -->|No-go| C["Record reasons and hold"]
    B -->|Go| D["Confirm authorized actions"]
    D --> E["Release the approved build"]
    E --> F{"Checks pass?"}
    F -->|Yes| G["Record outcome and close"]
    F -->|No| H["Escalate and check rollback approval"]
```

> **Agent** — Listing checks passed. Nobody verified the old URL in staging.
>
> **You** — No-go for this candidate. Keep the failed attempt and assign the missing check.

A No-go preserves its reasons and evidence. Assign the blockers and close the attempt through its close pull request. Merge any fix separately. Restart at step 1 in the same release item with a new candidate. Keep both decisions.

A Go records your words, date and exact action list. Confirm approval for any uncovered tag, hosted release, deployment or shared migration. A production data repair always needs a separate decision after you see its dry-run counts.

## Confirm what actually shipped

Deploy the same approved build through staging and then production within the authorized scope. Check health, key journeys, queues, scheduler, error rate and latency. Compare the result with the recorded triggers. A triggered rollback needs specific approval or a recorded advance approval. Follow the [incident process](14-maintenance-and-bug-fixes.md#when-production-is-affected).

Check the deployment log, post-release results, `current-release.md` and the reviewed close pull request. Confirm that a second reader can access the durable evidence before closure. Report a hold or rollback explicitly. A tag or a Go alone cannot establish what is live.

**Next** · [Maintain the feature](14-maintenance-and-bug-fixes.md) · [Resume an interrupted release](13-resume-and-recovery.md)
