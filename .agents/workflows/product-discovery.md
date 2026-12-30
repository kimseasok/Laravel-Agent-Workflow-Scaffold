---
name: product-discovery
description: Turns an idea for a product, product area or module into an approved PRD - the problem, users, goals, metrics, candidate capabilities, feasibility and risks - and records the result in the product context.
track: Spike
roles: [orchestrator, product-manager, business-analyst, software-architect]
---

# Product discovery

Works out what to build, and why, before anyone designs or builds it. The user reviews the PRD and findings. Once approved, the PRD and capability map give later work a starting point. Projects that have completed setup also update their product context.

**Use for.**

- A new product, or a new product area or module.
- A request too vague to scope as one feature.

**Not for.**

- A feature with a clear problem and users: use [feature-development](feature-development.md), with the plan-feature prompt.
- Choosing the stack or structure: use [architecture-design](architecture-design.md), with the design-architecture prompt.

## Route

```text
intake → gather what is known → PRD → capability map → feasibility → user decision
  revise → revisit the affected steps
  stop → record the decision and stop
  approve → preserve documents → update configured context → propose next work → review and merge
```

## Throughout

- The orchestrator runs this workflow. It records every handoff, question, decision and approval in `status.md`, and checks each output against the role's "Done when" list and the template's "Checks before handoff".
- Each role reads its core rule files always, and its area rule files only when the work touches their area ([rules README](../rules/README.md#which-rules-each-role-follows)).
- Missing or conflicting information becomes a `Q-n`. Nobody fills the gap with a guess: no invented users, numbers or market facts.
- Leave application code and the user's source material unchanged. Use the selected work item store for drafts. After approval, preserve the approved documents at the agreed destination in step 7. Update only context files that have already been filled in.
- Approved documents and context updates are committed on the branch `docs/<work-item-id>`, and merge through a pull request when the work closes ([runtime README](../runtime/README.md#where-work-items-live)). Pushing, opening the pull request and merging each need the user's approval, or a standing approval recorded in `status.md`.

## Steps

### 1. Intake (orchestrator)

- Restate the idea in one paragraph, and the question discovery must answer.
- For discovery before setup, apply the Git root, exclusion and approved empty initial commit checks in [initialization step 1](project-initialization.md#1-intake-orchestrator) without creating a Setup item. Enable [Git protection](../scripts/README.md#git-guardphp) before any non-empty commit. Include the reviewed root `.gitignore` in the first non-empty commit if it is still untracked. Keep unrelated changes out.
- Create the branch `docs/<work-item-id>` (orchestrator.md, Branches), the work item folder and `status.md`, with track Spike.

### 2. Gather what is known (product-manager)

- Read `.agents/context/project-overview.md`, `product-context.md` and `domain-glossary.md`, and any existing code, docs and earlier work items.
- Ask the orchestrator to start [Documentation impact](../skills/manage-documentation/SKILL.md#track-documentation-impact) in `status.md`. Identify the owners and durable destinations for scope, capabilities, product facts and terms. Keep drafts in the selected store.
- List what is known, with its source, and what is not. Each unknown that matters becomes a `Q-n` for the user.

### 3. PRD (product-manager)

- Fill in `brief.md` from `.agents/templates/product/prd.md`, covering the whole product area.
- Use the evidence the user has given. Where there is none, say so.
- Tick the sensitive areas the product will touch. They decide later security review and threat models.

### 4. Capability map (business-analyst)

In `findings.md`, the Spike's findings note, filled in from `.agents/templates/orchestration/spike-findings.md`:

- the candidate capabilities, each with a priority, mapped to the PRD's scope items;
- the user roles, and a first outline of who may do what;
- the domain terms, and what each one means;
- the areas each capability touches: tenancy, billing and entitlements, AI, integrations, realtime, personal data.

Stories and acceptance criteria are not written here; each feature gets them later.

### 5. Feasibility (software-architect)

Add to `findings.md`:

- constraints and risks the product implies;
- the project decisions it will need, such as the tenancy model, billing provider or AI provider, each as a `Q-n` or a recommended [architecture-design](architecture-design.md) work item.

The architect does not make those decisions here.

### 6. The user's approval

- The orchestrator presents `brief.md` and `findings.md`, proposed document and context changes, and every open `Q-n`.
- The user approves, asks for changes, or stops the work. Record the decision in `status.md`.

### 7. Record and propose (orchestrator)

- Confirm the destination with the user if the documentation index is still a template. Preserve the approved PRD and capability map there with stable references for initialization. Confirm interim recovery, retention and ownership in the selected store before closing a pre-setup item.
- After approval, product-manager and business-analyst reconcile each changed fact with `.agents/context/project-overview.md`, `product-context.md` and `domain-glossary.md` (`documentation.8`). Record sources and reasons for unchanged files. Before setup leave templates untouched and identify the durable inputs for initialization instead.
- Update the documentation index for new locations after setup. Complete Documentation impact in `status.md`. Commit approved documents and context updates. Run [check-docs.php](../scripts/README.md#check-docsphp) in `--discovery` mode on the committed change before review. Require independent checks of each row, including template exclusions, in `code-review.md` before Docs approval.
- For a configured backlog propose [refinement](../prompts/refine-backlog.md) using stable links to the approved outcomes. Before setup retain the capability map for initialization. Never assume sprint commitments.
- The orchestrator proposes the next work items, for example [project-initialization](project-initialization.md), [architecture-design](architecture-design.md) or one [feature-development](feature-development.md) item per capability. The user chooses which to start.
- Obtain approval separately to push and open the pull request. Require the [Docs review](small-change.md) on this branch (`git.9`) before asking to merge.

## Done when

- `brief.md` is approved by the user, or the user stopped the work.
- `findings.md` lists capabilities, roles, terms, feasibility notes and the decisions still needed.
- If the user stopped, `status.md` records that decision. No approval is implied.
- If the user approved, `status.md` lists the proposed next work items. The approved documents and any updates to configured context are reviewed and merged. Context templates remain untouched until initialization.

## Related

- Templates: `.agents/templates/product/prd.md`, `.agents/templates/orchestration/spike-findings.md`
- Roles: `.agents/roles/product-manager.md`, `.agents/roles/business-analyst.md`, `.agents/roles/software-architect.md`
- Rules: `documentation.8`, `security.23`
- Prompt: `.agents/prompts/discover-product.md`
