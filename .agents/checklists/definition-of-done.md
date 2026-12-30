---
name: definition-of-done
description: Whether a work item is finished - tasks complete, every acceptance criterion tested and accepted, reviews passed and fixes verified, docs and context updated, merged and released with approval, and status recorded.
used_by: [orchestrator, release-manager]
used_in: Closing a work item, on every track that ships code
---

# Definition of done

A work item is done when it is shipped, proven and recorded, not when the code is written. The orchestrator runs this list when it closes a work item.

**When to use.** When closing a work item on the Feature, Bug, Refactor / chore, Small change or Infra / CI track. On the Docs and Spike tracks, use only the items that apply.

**How to use.**

- Mark every item Yes, No or N/A. An N/A needs a reason; for example, a refactor has no QA step.
- Yes means you saw the evidence yourself, in the work item's files, CI or the repository. A role's report that it is done is not evidence.
- Every No is a gap. Send it back to the role that owns it, or bring it to the user.
- Record the result in `status.md`: `definition-of-done: <a> yes, <b> N/A (items and reasons), <c> no (gaps and owners)`.

## Checklist

### Build and test

- [ ] **1.** Every task in `tasks.md` is done, or marked "Removed" with a reason.
- [ ] **2.** Every AC has a passing automated test, or `test-report.md` says why it can't be automated (`testing.1`).
- [ ] **3.** A bug fix has a regression test that failed before the fix (`testing.2`).
- [ ] **4.** The full suite is green in CI on the merged commit (`testing.13`). Formatting and static analysis are clean (`coding-standards.1`, `coding-standards.2`).

### Review and acceptance

- [ ] **5.** The code review verdict is Approve. No Critical or High security finding is open.
- [ ] **6.** Every Medium finding is verified, or accepted by the user and recorded in `status.md`.
- [ ] **7.** Every fix was verified by the role that raised it (`verification.md`).
- [ ] **8.** Every gate the work item's track lists has passed (`orchestrator.md`, Gates on each track). Feature track: `qa-report.md` passes every AC (G5). Bug track: qa-engineer verified the fix. Small change: carried by the next release.

### Docs and context

- [ ] **9.** Documentation changed in the same change as the code (`documentation.1`), and [documentation-review.md](documentation-review.md) passes, including current independent reader evidence for changed documents (`documentation.19`).
- [ ] **10.** A user-facing change has a changelog entry (`documentation.7`).
- [ ] **11.** `.agents/context/` files are updated where facts changed (`documentation.8`). Accepted ADRs are in `decision-index.md` (`documentation.4`). For features and approved discovery verify every impact row against the delivered documents, including any post-merge repairs.

### Release

- [ ] **12.** The pull request was merged with the user's approval, after the required reviews (`git.9`, `git.10`).
- [ ] **13.** `release.md` records the user's Go, the deploy, and the post-release checks (`deployment.1`, `deployment.15`). Or the user decided to hold the release, and that is recorded.
- [ ] **14.** Every feature flag added has an owner and a removal task (`architecture.14`).

### Close

- [ ] **15.** For linked work, reconcile the planning source and identify pending updates with owners (`project-planning.5`). Record follow-up work as work items for deferred scope, the contract step of an expand and contract, deeper fixes.
- [ ] **16.** `status.md` shows what shipped, what was deferred, and which risks were accepted. No `Q-n` is left open.

### Process

- [ ] **17.** Security findings were rated on the orchestrator's severity scale. Critical and High ones were closed before release, and any sign of a breach started incident-management (`security.24`).
- [ ] **18.** The work item's branch was short-lived, and kept close to the default branch while it was open (`git.2`).
- [ ] **19.** Any test the work item quarantined as flaky names its issue and owner, and is fixed within the recorded time limit (`testing.14`).

### Outcomes

- [ ] **20.** Compare the request and later decisions with Outcomes in `status.md`. Each delivered result has current evidence covering the requested behavior. Each deferral links to the user decision and follow-up (orchestrator, Execution and handoffs).

- [ ] **21.** An independent reader verified durable knowledge, evidence access, recovery and retention. No outstanding preservation gap remains (`documentation.16`, `documentation.17`).

## Related

- Workflows: `.agents/workflows/feature-development.md` (close), `.agents/workflows/release-management.md`
- Checklists: [definition-of-ready.md](definition-of-ready.md), [release-readiness.md](release-readiness.md)
