---
name: feature-development
description: The full route for new or changed behaviour - PRD and specification, the user's scope approval, technical and UI design, plan, build, tests, docs, code and security review, QA acceptance, merge and the user's release decision, through gates G1 to G6.
track: Feature
roles: [orchestrator, product-manager, business-analyst, software-architect, ui-ux-designer, engineering-planner, database-engineer, backend-engineer, frontend-engineer, integration-engineer, ai-engineer, test-engineer, code-reviewer, security-reviewer, qa-engineer, technical-writer, devops-engineer, release-manager]
---

# Feature development

Takes a request for new or changed behaviour from idea to production. It is the Feature track in `.agents/roles/orchestrator.md`, step by step, with the template each step uses.

**Use for.** New behaviour, or a deliberate change to behaviour.

**Not for.**

- Behaviour that differs from what was intended: [bug-fix](bug-fix.md), started with the fix-bug prompt.
- An eligible non-UI change: [small-change](small-change.md), started with the make-small-change prompt.
- A change to scope already approved, or to behaviour already shipped: [change-request](change-request.md), started with the request-change prompt. It re-enters this workflow.
- A new module: [module-development](module-development.md), which uses this workflow for each feature.

## Route

```text
intake → PRD → specification ............................... G1 Scope (the user approves)
→ technical design ∥ UI design → visual approval if needed → plan ....................... G2 Design
→ test plan → build → automated tests ....................... G3 Build
→ docs ∥ deployment notes → code review ∥ security review ... G4 Review
→ QA acceptance ............................................. G5 Acceptance
→ merge → release ........................................... G6 Release (the user approves)
```

## Throughout

- The orchestrator runs this workflow. It records every handoff, question, decision and gate in `status.md`, and checks each output against the role's "Done when" list and the template's "Checks before handoff". Checking a gate against the files is not reviewing the work.
- When linked to a backlog, follow [planning across work items](../roles/orchestrator.md#planning-across-work-items). Trace the backlog ID through the brief, stories, tasks, tests and independent acceptance evidence. Report merge and release separately.
- Each role reads its core rule files always, and its area rule files only when the change touches their area ([rules README](../rules/README.md#which-rules-each-role-follows)).
- Missing or conflicting information becomes a `Q-n`. Nobody fills the gap with a guess.
- Ask the user before irreversible or outward-facing actions, using the [approval procedure](../skills/request-approval/SKILL.md#actions-that-need-approval).
- Keep working records in the selected store. Only `git` mode commits them on the work item's branch ([runtime README](../runtime/README.md#where-work-items-live)).
- Reviews and verification come from an agent that didn't write the work: a separate agent, or a new session that wrote none of it.

## Steps

### 1. Intake (orchestrator)

- Restate the request in one paragraph, and confirm it is a Feature.
- Check the documentation index and prior approved material, including discovery or backlog references. Start [Documentation impact](../skills/manage-documentation/SKILL.md#track-documentation-impact) in `status.md` as soon as the record exists.
- Create the branch `feat/<work-item-id>` (orchestrator.md, Branches), the work item folder and `status.md`.

### 2. PRD (product-manager)

- Fill in `brief.md` from `.agents/templates/product/prd.md`.
- The ticked sensitive areas tell the orchestrator to keep security-reviewer involved, and the architect to check whether a threat model is needed.

### 3. Specification (business-analyst)

Fill in `requirements.md` from `.agents/templates/product/feature-specification.md`, with:

- stories (`user-story.md`);
- acceptance criteria (`acceptance-criteria.md`);
- business rules (`business-rule.md`).

Before asking the user, business-analyst applies [design-diagrams](../skills/design-diagrams/SKILL.md) to actors and business decisions in `requirements.md`. The orchestrator checks these views or justified exclusions with [diagram-review](../checklists/diagram-review.md) and logs the result.

Show the user the proposed scope, requirements, affected guides and changes to product facts and terms. After G1, preserve approved scope and requirements at their agreed destinations. Record decisions without claiming unbuilt behavior is live.

**Gate G1 Scope. The user approves.** `brief.md` and `requirements.md` are complete, and their open questions are answered.

### 4. Design (software-architect ∥ ui-ux-designer)

software-architect fills in `architecture.md` from `.agents/templates/architecture/technical-design.md`, and adds:

- an ADR for each significant choice (`adr.md`);
- `api-contract.md` for a new or changed API (`api.13`);
- an event contract for each event another module consumes (`events.11`);
- `threat-model.md` when `security.23` applies, reviewed by security-reviewer before G2;
- `change-impact-analysis.md` when existing behaviour, data or contracts change.

Apply the [visual modeling triggers](../rules/visual-modeling.md#rules) to the design. The orchestrator assigns applicable ER and deployment sections to database-engineer and devops-engineer. It passes their results to the architect, who integrates them with class, sequence, state and component views. The UI designer owns the user flow in `design.md`.

Database changes follow the design steps of [database-change](database-change.md).

If the UI changes, ui-ux-designer fills in `design.md` from `.agents/templates/design/ui-design.md`, reusing what `.agents/context/design-system.md` records. The two designs agree on routes and screen data through the orchestrator: run them one after the other if they can't exchange drafts.

For changed screens, follow [design-ui](../skills/design-ui/SKILL.md#visual-approval). Confirm the mode in `.agents/context/design-system.md`. In either Figma mode map the approved journey to editable responsive frames. Require a working prototype for multi-screen journeys. For a single screen without one, inspect states and interactions directly. Assign [independent UX review](../roles/orchestrator.md#independent-ux-review). The orchestrator shows the user the exact revision and waits for explicit visual approval before planning the build. Record `UX-n` and `DEC-n` in `status.md` for Figma work. On rejection revise and repeat. Preserve the decision and durable references without publishing private links. For a non-UI change record why this step does not apply.

**Who decides an ADR.** The user decides an ADR that sets or changes a project decision recorded in `.agents/context/`, adds a runtime dependency (`architecture.11`), costs money, or can't be undone. These go to the user now. The orchestrator accepts the rest at G2.

### 5. Plan (engineering-planner)

- Fill in `tasks.md` from `.agents/templates/engineering/implementation-plan.md`, with one `implementation-task.md` block per task.
- Name the tasks that change the same files, so that their owners run one after the other.
- Reconcile Documentation impact in `status.md` with requirements, design and decisions. Preserve accepted ADRs and approved design sources. Assign a task, owner and destination for each remaining update. Include guides, contracts, changelog, operations and affected context. A planning stop must identify exactly what remains pending.

Map modeled paths to tasks and test expectations. The orchestrator runs [diagram-review](../checklists/diagram-review.md) on the design and records the evidence. Resolve missing, stale or unvalidated views before passing G2.

**Gate G2 Design. The orchestrator checks:**

- `architecture.md`, `tasks.md`, and `design.md` if the UI changes, are complete;
- every AC maps to at least one task. Map UI tasks to the approved screens, states and applicable frame IDs.
- For UI changes [check-ui.php](../scripts/README.md#check-uiphp) passes with `--plan`. Confirm independent UX review and the user's approval for the current revision in Figma modes. Missing access or evidence blocks G2.
- [check-docs.php](../scripts/README.md#check-docsphp) passes with `--plan` and the orchestrator has verified coverage and each pending task. No blocker or missing destination remains.
- any required threat model is reviewed;
- every ADR the user decides is decided, and the orchestrator has accepted the rest;
- `.agents/checklists/definition-of-ready.md` passes.

### 6. Test plan (test-engineer, qa-engineer)

Fill in `test-plan.md` from `.agents/templates/qa/test-plan.md`, with `test-case.md` blocks for the manual checks.

### 7. Build (task owners)

- Before building UI repeat `--plan` against the current design. Use [the approved visual source](../skills/design-ui/SKILL.md#build-and-compare) and the recorded stack. Stop on drift and revisit step 4.
- Each owner takes their tasks from `tasks.md` in dependency order. Owners may work in parallel on independent tasks with disjoint files. Follow the plan for exclusive access to the Git index and for checks that share mutable test resources. If isolation is uncertain, run those operations one at a time.
- Owners write tests for their own code, commit on the work item branch, and fill in their section of `implementation.md` from `.agents/templates/engineering/implementation-report.md`. An owner running as a separate agent alongside others returns their section, and the orchestrator adds it.
- Once the relevant behavior is built, complete each planned documentation task before G3. The writer and context maintainers update the actual files and return evidence to the orchestrator for `status.md` and the task summary. Step 9 verifies the final result after tests.
- A task that turns out larger than planned, or blocked, goes back to engineering-planner.

### 8. Automated tests (test-engineer)

- Add the tests the plan requires, run the full suite, and fill in `test-report.md` (Part A of `.agents/templates/qa/test-execution-report.md`).
- Defects go to their owners as `BUG-n` (`defect-report.md`). After each fix, re-run the suite.

**Gate G3 Build. The orchestrator checks:**

- every task is done;
- the full suite passes;
- `test-report.md` maps every AC to a test.

### 9. Docs and deployment notes (technical-writer ∥ devops-engineer)

These are written on the work item branch before review, so that they are reviewed with the code and merge with it (`documentation.1`).

- technical-writer reconciles the documentation with the tested behavior, checks the unreleased changelog entry, writes `docs.md` from `.agents/templates/release/docs-report.md`, and drafts the notes with `.agents/templates/release/release-notes.md`.
- The role that changed a fact recorded in `.agents/context/`, such as a package, a module, a term or an accepted ADR, checks the update and corrects any drift in the same change (`documentation.8`, [fill-context](../skills/fill-context/SKILL.md)). code-reviewer reviews it with the code.
- devops-engineer, when `tasks.md` or `implementation.md` lists deploy-affecting items (new env vars, migrations, data fixes, queues or scheduled tasks, runtime or service changes): writes the Deployment notes section of `implementation.md` for the change. When nothing is listed, the owning engineer writes "None beyond the standard pipeline" there. release-management step 3 combines the notes of every work item in the release into its one `deployment.md` and `rollback-plan.md`.

Before review, owners follow [manage-documentation](../skills/manage-documentation/SKILL.md) to publish approved knowledge at durable destinations, then update affected model sources and references alongside the implementation.

Compare the actual change with the approved plan and Documentation impact in `status.md`. Add unexpected changes and resolve every pending row. Check user instructions, permissions, API and event contracts, dependencies, module READMEs, operations, the changelog and index locations. Return evidence for unchanged or inapplicable topics. Run [check-docs.php](../scripts/README.md#check-docsphp) with `--feature` on the committed range. Fix failures before review.

### 10. Review (code-reviewer ∥ security-reviewer)

- Push the branch and open a pull request with the contents `git.8` lists, with the user's approval or under a standing approval. Wait for CI to finish on the pushed commit.
- code-reviewer reviews that commit, docs included, with [code-review](code-review.md), and writes `code-review.md` from `.agents/templates/qa/code-review-report.md`, naming the commit.
- security-reviewer writes `security-review.md` from `.agents/templates/qa/security-review-report.md`.
- Findings go to their owners. The reviewer who raised each one checks the fix, with [independent-verification](independent-verification.md). New commits are reviewed in the same way, and CI runs again.
- A Critical finding goes to the user at once.
- Posting the verdict to the pull request is a separate action: one comment, with the user's approval or under a standing approval. Who gives the git host's own approval is recorded in `.agents/context/repository-map.md`.

**Gate G4 Review. The orchestrator checks:**

- For UI changes the independent reviewer ran `--review` and compared the implementation with the approved specification. Both Figma modes require evidence for every mapped frame on this commit. Hold G4 until differences are resolved.
- the independent reviewer repeated `--feature` for the reviewed range and verified every row, missing updates and exclusions against the code. Record proof in `code-review.md`. Missing or unresolved coverage blocks approval even when no documentation changed.
- the `code-review.md` verdict is Approve, on the commit now at the head of the branch (record-only commits after it don't count, as `orchestrator.md`'s G4 says);
- neither review has an open Critical or High finding;
- every Medium finding is verified, or accepted by the user in `status.md`;
- CI is green on that commit.

### 11. Acceptance (qa-engineer)

In Figma modes replay each multi-screen journey and any supplied prototype in the application. For a single screen without a prototype, test its states and interactions directly. Record frame, revision, viewport and observed outcomes in `qa-report.md`. Reopen affected checks on drift.

- Check every AC and every role in the running app, run the manual cases and regression scope, and fill in `qa-report.md` (Part B of `test-execution-report.md`).
- Each bug goes back through steps 7 to 10 for its fix. qa-engineer then verifies it.

**Gate G5 Acceptance. The orchestrator checks:**

- `qa-report.md` passes every AC;
- no Critical or High `BUG-n` is open;
- the role that raised each Medium bug has verified the fix or the user has accepted the remaining risk in `status.md`. An owner's fix report alone leaves the bug open.

### 12. Merge

Merge the pull request, with the user's approval (`git.9`, `git.10`). Merging after G5 means the code that was accepted is the code that is merged. Before asking, record G5 in `status.md` in the selected store. Commit it only in `git` mode.

### 13. Release (release-manager)

Follow [release-management](release-management.md). The release may carry other work items too. Durable repository updates from here on go in the release pull request or the close pull request ([runtime README](../runtime/README.md#where-work-items-live)).

**Gate G6 Release. The user approves.** `release.md` records the user's Go.

### 14. Close (orchestrator)

- Record in `status.md` what shipped, what was deferred, and which risks the user accepted.
- Check `.agents/checklists/definition-of-done.md`, and that the context files were updated in the work item's own pull request where facts changed (step 9, `documentation.8`). If a missing update is found after merge, keep closure blocked until a linked Docs change through [small-change](small-change.md) repairs it and an independent reviewer verifies the result. The close pull request changes only records and `current-release.md` ([runtime README](../runtime/README.md#where-work-items-live)).

## Loops and stops

| Situation | What happens |
| --- | --- |
| Scope grows beyond `brief.md` | Stop, and follow [change-request](change-request.md) |
| A role finds the design will not work | Back to software-architect. G2 is passed again |
| A requirement is ambiguous | business-analyst clarifies it. If the answer changes what gets built, it goes to the user |
| The same gate fails twice for the same reason | The orchestrator brings it to the user |
| A Critical finding or bug | The orchestrator brings it to the user at once |

## Done when

- G6 has passed and the post-release checks are recorded, or the user stopped the work.
- `status.md` shows the final state, deferred items and accepted risks.

## Related

- Templates: every template in `.agents/templates/`
- Checklists: `.agents/checklists/definition-of-ready.md`, `.agents/checklists/definition-of-done.md`
- Prompts: `.agents/prompts/plan-feature.md`, `.agents/prompts/implement-feature.md`, `.agents/prompts/resume-task.md`
