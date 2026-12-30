[Tutorial home](README.md)  /  Chapter 10  /  [Troubleshooting](troubleshooting.md)

# Check the review before you merge

The build has passed G3. Now verify that a different reader checked the change and that the running application behaves as promised. Keep the branch, work ID and exact commit together.

## Use an independent reviewer

If the agent already assigned independent reviewers, read their reports. Otherwise have the developer finish the handoff and release the active session. Open a **new session that wrote none of the change**. Give it the actual pull request or base-to-head range and the work item location.

**Agent message** · [Review changes](../../.agents/prompts/review-changes.md)

```text
Read AGENTS.md. Follow the full Prompt in .agents/prompts/review-changes.md.
Review these changes: pull request #18 for the branch
feat/20261229-product-visibility. Confirm the exact base and head first.
Work item: .agents/runtime/20261229-product-visibility/
Check the approved criteria, implementation, changed diagrams and documentation.
Run the feature's code and security reviews. After G4, perform independent
QA on the authorized test environment if available. Do not post or merge.
```

When using an external store, supply its authorized reference. Before any tests, verify separation from shared data. On a delivery branch the review concerns the pushed revision, so a missing push approval can block it.

## Read the verdicts

- **G4 review.** Open `code-review.md` and `security-review.md`. Look for approval, required checks on the reviewed commit, an independent reading of changed documents and a comparison of relevant diagrams to the implementation. Use the recorded local equivalent only when there is no CI service.
- **G5 acceptance.** Open `qa-report.md`. The independent tester should exercise each role and criterion in the running app. A missing environment leaves that result unverified.

| Manual case | Try with synthetic data | Expected result |
| --- | --- | --- |
| TC-1 · AC-1 | Save “Blue notebook” as a draft | Only the authorized merchant sees the draft |
| TC-2 · AC-2 | Publish and visit the list and link as a shopper | Both show the saved name and price |
| TC-3 · AC-3 | Hide, refresh the list and reopen the saved URL | No public card remains. Merchant details are intact. |
| TC-4 · AC-4 | Try changing visibility with a disallowed role and a different store account | Neither attempt changes the state |

## If something fails

> **Reviewer** — The list is correct. TC-3 still displays the card through the old link.
>
> **You** — Return AC-3 to its owner. Keep the failed evidence. Have the reviewer verify the fix on the new revision.

Owners correct their work. Repeat the affected build, full tests, review and acceptance checks. The role that raised the issue verifies the fix. Use [verify-implementation](../../.agents/prompts/verify-implementation.md) for a disputed claim, naming the work ID, claim IDs and exact commit. Check `verification.md` for the evidence.

Escalate Critical findings immediately. Open Critical or High findings block the applicable gate. Medium findings need verification or your explicit acceptance of the remaining risk. Keep sensitive details in the authorized restricted location.

## Make the merge decision

If you ran a separate review session, have it finish the reports and release its session. Use [resume-task](../../.agents/prompts/resume-task.md) on the same delivery item to continue to the merge. Keep the review session independent.

Confirm G5 in `status.md` and check the merge still covers the accepted code. A new code push requires fresh evidence. The [G4 rule](../../.agents/roles/orchestrator.md#gates) defines a narrow exception for record-only changes. Approve the specific merge separately from any push, posted comment or release.

**Next** · [Check GitLab evidence](11-gitlab-collaboration.md) if applicable, or [prepare the release](12-release-and-deployment.md).
