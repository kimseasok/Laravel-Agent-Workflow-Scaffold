---
name: code-review
description: Reviews a diff, branch or uncommitted changes for correctness and rule compliance - define the scope, run the checks, read the whole change against the requirements, rules and checklists, record findings, give a verdict, and verify each fix.
track: Every track that changes code, at gate G4; Spike when a review is requested on its own
roles: [orchestrator, code-reviewer, security-reviewer, database-engineer, backend-engineer, frontend-engineer, integration-engineer, ai-engineer, test-engineer, devops-engineer]
---

# Code review

Checks a change before it merges: that it does what the requirements say, follows the rules, and won't cause defects. code-reviewer reads and runs the code but never edits it, which keeps the review independent.

**Use for.**

- Gate G4 on every track that merges a change: code, configuration, migrations, CI or docs. Pull requests that hold only records (records-only, release and close pull requests), and a hotfix's merge-back whose fix matches the reviewed diffs, need no review (`git.9`).
- Reviewing fixes to findings.
- A review the user asks for on its own: a branch, a pull request or uncommitted changes.

**Not for.**

- A security audit of a whole module or application: [security-audit](security-audit.md), with the audit-module prompt.
- Checking behaviour in the running app: that is acceptance testing, in [feature-development](feature-development.md) or [qa-audit](qa-audit.md).

## Route

```text
scope → checks → read the whole change → findings → verdict → fixes by owners → re-review → verdict updated
```

## Throughout

- For a GitLab MR use [manage-gitlab](../skills/manage-gitlab/SKILL.md). Verify the source and target projects and branches, linked criteria, full diff, required jobs and independent reviews against the current revision. Inspect issues that merge would close and flag unintended effects. Report findings privately to the orchestrator. Posting a review needs separate approval.
- The orchestrator runs this workflow. It records every handoff, question, decision and gate in `status.md`, and checks each output against the role's "Done when" list and the template's "Checks before handoff".
- code-reviewer reads its core rule files always, and its area rule files only when the change touches their area ([rules README](../rules/README.md#which-rules-each-role-follows)). When unsure whether the change touches an area, it reads the file.
- The review comes from an agent that didn't write the change: a separate agent, or a new session that wrote none of it. Without separate agents, such a session may act as code-reviewer, then security-reviewer, then qa-engineer in turn, each with its own report.
- Missing or conflicting information becomes a `Q-n`. Nobody fills the gap with a guess: a suspected problem without evidence is a question, not a finding.
- code-reviewer does not edit the code, push, or merge. It runs formatters in check mode only, so that the working tree doesn't change.

## Steps

### 1. Scope (code-reviewer)

- Record exactly what is reviewed:
  - a diff `<base>..<head>`, with the head commit's full hash; or
  - for uncommitted changes, the base commit, `git status` and `git diff` at a stated time, including untracked files, but leaving out `.agents/runtime/`.
- For changed project documentation, independently try the task or explain the decision using [write-documentation](../skills/write-documentation/SKILL.md). Record reader evidence in `code-review.md` before approval. Report confusing instructions or missing required evidence as at least Medium (`documentation.19`). Recheck changed passages on the new revision.
- Look for missing changes even if the diff contains no documentation. For discovery and feature delivery independently rerun [check-docs.php](../scripts/README.md#check-docsphp) on the reviewed range. Compare the approved sources, tasks, committed changes and actual destinations with every impact row. Check custom locations, unchanged claims and exclusions. Record the range, result and gaps in `code-review.md`.
- Verify durable documents and evidence independently of the working folder (`documentation.15` to `documentation.17`). Run `php .agents/scripts/check-agents.php` and inspect custom or restricted locations separately.
- Read relevant model sources and exclusions separately as evidence, even when excluded from the code diff or stored outside Git. Record the source path, section and digest alongside the reviewed code revision. If a later records-only change alters the source, meaning or applicability, independently repeat the affected diagram checks before relying on them. Reopen affected decisions if behavior changes. This does not require full G4 on a records-only pull request.
- On a delivery track, record whether CI has finished on the head commit, and its result. G4 needs it green on the commit that was reviewed.
- Read the work item's `requirements.md`, `architecture.md`, `tasks.md` and `implementation.md`, if they exist.
- For a review requested on its own: if the change belongs to a work item, because its branch is that work item's branch or its folder names it, use that work item. Otherwise the orchestrator creates one with track Spike. Don't switch branches during the review. Only in `git` mode, commit its folder afterwards on a `docs/` branch ([runtime README](../runtime/README.md#where-work-items-live)); for a review of uncommitted changes it is left uncommitted, and the user decides.

### 2. Checks (code-reviewer)

Run the tests, the formatter in check mode, static analysis and the linters the project has configured, as the Commands table in `AGENTS.md` records them. Record the exact commands and results in `code-review.md`, filled in from `.agents/templates/qa/code-review-report.md`.

The review changes no code. A command whose only writes are generated, git-ignored files, such as a frontend build, may be run for evidence. Clear any cache a probe leaves, for example `php artisan config:clear` after `config:cache`, because tests must not run with cached config (`testing.17`). Afterwards, `git status` outside `.agents/runtime/` must be as it was when the review started: clean for a committed range, the same uncommitted changes for a review of uncommitted work.

### 3. Read the whole change (code-reviewer)

Read every changed line, and the code around it. Check the change:

- against the ACs and the technical design;
- against the rules for the areas it touches, cited by ID;
- against `.agents/checklists/code-review.md`, plus the checklists for the areas touched:

| Area touched | Checklist |
| --- | --- |
| API endpoints | `.agents/checklists/api-review.md` |
| Migrations, models or data | `.agents/checklists/database-migration.md` |
| Tenant-owned data | `.agents/checklists/tenant-isolation.md` |
| UI | `.agents/checklists/frontend-review.md`, `.agents/checklists/accessibility.md` |
| Queries, caching or hot paths | `.agents/checklists/performance-review.md` |
| Tests | `.agents/checklists/test-coverage.md` |
| Module structure, layers or dependencies, or a refactor | `.agents/checklists/architecture-review.md` |
| Docs changed or required, including all features and approved discovery | `.agents/checklists/documentation-review.md` |
| Changed diagrams or modeled behavior | [diagram-review](../checklists/diagram-review.md), including implementation drift |
| A model call, prompt, retrieval or AI tool | `.agents/checklists/ai-review.md` |
| A provider client, webhook, or request to a user-supplied URL | `.agents/checklists/integration-review.md` |
| Subscriptions, payments, entitlements or billing webhooks | `.agents/checklists/billing-review.md` |
| Logging, error handling, jobs, scheduled tasks or queues | `.agents/checklists/observability-review.md` |

On the Small change track, use the [Small change profile](../checklists/code-review.md#small-change-profile) of `.agents/checklists/code-review.md` instead of the whole list, with no area checklists. The change's own tests and documentation need no area checklists. If the diff changes visible UI, stop and reroute it under [small-change eligibility](small-change.md#eligibility). If the change needs any other area checklist, or touches a sensitive area, it isn't a small change: tell the orchestrator.

If the change touches a sensitive area and security-reviewer isn't involved yet, tell the orchestrator.

For feature UI and visible fixes compare the built UI with `design.md`. Apply [frontend review](../checklists/frontend-review.md) and [visual comparison](../skills/design-ui/SKILL.md#build-and-compare). In Figma modes reopen the current source, verify the user's decision and exercise the approved states in a running build. Record paired evidence per frame. Run [check-ui.php](../scripts/README.md#check-uiphp) with `--review`. An uncommitted preview cannot establish G4 evidence.

### 4. Findings (code-reviewer)

- Record each finding as a `CR-n` row in `code-review.md`, with:
  - its location;
  - its severity, taken from the rule it breaks;
  - the rule ID;
  - a suggested fix.
- Use the full block from `.agents/templates/qa/audit-finding.md` when a row isn't enough.
- A Critical finding goes to the orchestrator at once, and from there to the user.

### 5. Verdict (code-reviewer)

Require current UI evidence when applicable (`frontend.18`). Block approval on a failed check or visual mismatch. Require complete documentation coverage and reader evidence for changed documentation before approval. A failed impact check, unresolved row or missing update prevents approval. Once required checks are complete, request changes while any Critical or High finding is open, or any Medium finding is open and not accepted by the user. Otherwise Approve. Low findings may stay open. The verdict names the commit it applies to; a new commit needs the re-review in step 7, unless it is a record-only commit (`orchestrator.md`, G4).

### 6. Fixes (owning engineers)

The orchestrator sends each finding to the role that owns the code. The owner fixes it and reports the commit. The orchestrator marks the finding "fixed in <commit>" in its row and its block: the review files belong to the reviewers, and a role agent writes only its own files. The finding stays open until the re-review verifies it.

### 7. Re-review (code-reviewer)

- The orchestrator starts code-reviewer again for this: the same agent if the tool can continue it, otherwise a new one. It gives the reviewer `code-review.md`, the findings to check and the new head commit.
- Check each fix, and the code around it, with [independent-verification](independent-verification.md)'s methods. New code a fix adds, such as a class, route or middleware, is reviewed in full, as in step 3.
- Record the results in `code-review.md`, not in `verification.md`: set each finding to "verified", or reopen it, and add a row to its Re-review table.
- For UI changes keep prior evidence in Re-review, refresh the Reviewed range and Visual comparison, then repeat `--review` for the new head.
- Update the verdict, naming the new head commit. security-reviewer re-reviews its own findings the same way, in `security-review.md`. G4 waits for both re-reviews.
- If the re-review finds a new problem of the same kind as a fixed finding, such as another call that drops the tenant scope, the fix covered a case, not the kind. Raise it, and say so in the finding: the owner fixes the kind, for example from a sweep of the framework's methods (`tenancy.5`), and says in its report how it knows the list is complete.

Posting the verdict to the pull request is a separate action for the orchestrator: one comment, with the user's approval or under a standing approval recorded in `status.md`. Who gives the git host's own approval is recorded in `.agents/context/repository-map.md`.

## Done when

- The whole change has been read, and the checks have been run and recorded.
- Every finding has a location, a severity, a rule or reason, and a suggested fix.
- The verdict follows the rule in step 5, and names the commit it applies to. On the delivery tracks, an Approve on the head commit (record-only commits after it don't count, as `orchestrator.md`'s G4 says), with CI green on it, counts toward G4.

## Related

- Role: `.agents/roles/code-reviewer.md`
- Template: `.agents/templates/qa/audit-finding.md`
- Rules: all of `.agents/rules/`, cited by ID
- Prompts: `.agents/prompts/review-changes.md`, `.agents/prompts/audit-uncommitted-changes.md`
