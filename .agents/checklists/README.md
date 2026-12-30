# Checklists

This folder holds the lists that roles work through to check work. Each one answers a single question, such as "is this ready to build?" or "can one tenant reach another's data?". Most items name the [rule](../rules/README.md) they check, so a No becomes a finding with that rule's severity. The others name what they check instead: a gate condition, a work item file, or a WCAG success criterion. The [workflows](../workflows/README.md) say when each list is used, and the [templates](../templates/README.md) say where its result is recorded.

A checklist doesn't replace the rules. It covers what a reviewer must look at every time, while each rule file's "How to check" section covers the rest.

GitLab projects check issue ownership and sprint membership during planning and trace criteria to the branch and current CI results at review. See [manage-gitlab](../skills/manage-gitlab/SKILL.md).

## Checklists at a glance

| # | Checklist | Answers | Items | Used in |
| --- | --- | --- | --- | --- |
| 1 | [definition-of-ready](definition-of-ready.md) | Is the work item ready to build? Approved scope, testable requirements, complete design, and a task for every AC | 21 | G2 in feature-development; the start of any build |
| 2 | [definition-of-done](definition-of-done.md) | Is the work item finished? Tested, accepted, reviewed, documented, released and supported by evidence for each outcome | 21 | Closing a work item on every track that ships code |
| 3 | [architecture-review](architecture-review.md) | Does the change keep the application's structure? Modules, layers, boundaries, ADRs, runtime, module interaction, admin panels | 25 | architecture-design; code review of structural changes and refactors |
| 4 | [code-review](code-review.md) | The general review: tenant isolation first, then scope, correctness, Laravel specifics, design, async work and integrations, tests, git and conventions. Has a Small change profile | 37 | G4 on every track that changes code; step 3 of the code-review workflow |
| 5 | [security-review](security-review.md) | Is it secure? Access control, injection, sessions, data, web protections, integrations, infrastructure, accounts and admin panels, tokens and invitations, email, hosts and proxies, production data copies, the supply chain | 51 | G4 when security-reviewer is engaged; step 4 of security-audit |
| 6 | [tenant-isolation](tenant-isolation.md) | Can one tenant read, change, reference or infer another's data? | 29 | Code and security review of tenant-owned data; security-audit; qa-audit; threat models |
| 7 | [api-review](api-review.md) | Does an API change match its contract and the API rules? | 19 | Code review of endpoints; review of an API contract before it's built |
| 8 | [database-migration](database-migration.md) | Are migrations, model changes and data fixes safe to deploy? | 24 | Code review of migrations and models; steps 3 and 7 of database-change |
| 9 | [frontend-review](frontend-review.md) | Does the UI match the design, handle every state, and stay secure and fast? | 23 | Code review of UI; frontend-engineer's own check before handing over |
| 10 | [accessibility](accessibility.md) | Does the screen meet the recorded accessibility target? | 26 | Design review; frontend-engineer's own check; code review of UI; QA acceptance; qa-audit |
| 11 | [test-coverage](test-coverage.md) | Do the tests prove the change, and can they be trusted? | 25 | test-engineer before G3; code review of tests; step 3 of qa-audit |
| 12 | [performance-review](performance-review.md) | Does it stay fast as data and tenants grow? | 19 | Code review of queries, caching and hot paths; design review against budgets |
| 13 | [documentation-review](documentation-review.md) | Can readers use the updated, accurate documentation? | 22 | technical-writer before handing over; all features, approved discovery and review of needed docs, before G6 |
| 14 | [deployment-readiness](deployment-readiness.md) | Can the deploy start safely, and be rolled back? | 23 | Step 5 of release-management (hotfix step 9), before the release's deploys; step 4 of infra-change, for the plan |
| 15 | [release-readiness](release-readiness.md) | Is the release ready to go to the user for a Go? | 19 | Step 5 of release-management; the readiness section of `release.md` before G6 |
| 16 | [ai-review](ai-review.md) | Is an AI feature safe: tenant data in prompts and retrieval, injection, untrusted output, tool confirmations, limits, evals? | 22 | ai-engineer's own check; code and security review of AI features; any change to a prompt or model |
| 17 | [integration-review](integration-review.md) | Are provider clients, webhooks and requests to user-supplied URLs safe and reliable? | 21 | integration-engineer's own check; code and security review of integrations |
| 18 | [billing-review](billing-review.md) | Are subscriptions, payments and entitlements correct, idempotent and audited? | 20 | The building engineer's own check; code and security review of billing |
| 19 | [observability-review](observability-review.md) | Will problems with this change be seen, traced to a tenant, and acted on? | 15 | Code review of logging, errors, jobs, tasks and calls; devops-engineer before release; incident follow-up |
| 20 | [diagram-review](diagram-review.md) | Are the right diagrams present, validated and consistent with the implementation? | 12 | G1, G2 or equivalent design review and affected code review |
| 21 | [project-planning](project-planning.md) | Can the team act on this plan and verify its results? | 7 | Planning, selection, review and reporting |

Together they hold 481 numbered items, 5 of them retired, and cite every one of the 441 rules at least once.

Use the small-change profile only for non-UI edits. For feature UI and visible fixes, check [visual approval](../skills/design-ui/SKILL.md#visual-approval) before building. Include the independent rendered comparison in frontend review for both Figma modes.

## When each checklist runs

| Point in the work | Checklists |
| --- | --- |
| Design, up to G2 | diagram-review for scope, design and independent preview inspection. Run definition-of-ready at G2. In design reviews: architecture-review, api-review on an API contract, performance-review against budgets, accessibility on `design.md` |
| G3 Build | test-coverage (test-engineer); frontend-review and accessibility (frontend-engineer's own check); ai-review, integration-review, billing-review and observability-review (the building engineer's own check, where the change touches that area) |
| G4 Review | code-review, starting with item 37 (tenant isolation), plus an area checklist for each area the change touches (see below); security-review and tenant-isolation when security-reviewer is engaged. On the Small change track, code-review's [Small change profile](code-review.md#small-change-profile) instead of the whole list, with no area checklists |
| G5 Acceptance | QA checks for verified Medium fixes or recorded user acceptance. Check accessibility in QA acceptance; UI test cases also point to frontend-review |
| G6 Release | deployment-readiness and release-readiness; release-readiness item 13 needs documentation-review to pass |
| Shared planning | project-planning for the current phase |
| Close | definition-of-done |
| Audits | security-audit: security-review and tenant-isolation. qa-audit: test-coverage, accessibility and tenant-isolation |

At G4, code-reviewer adds an area checklist for each area the change touches. The same table is in [code-review.md](code-review.md#area-checklists) and in step 3 of [the code-review workflow](../workflows/code-review.md):

| The change touches | Add |
| --- | --- |
| API endpoints | api-review |
| Migrations, models or data | database-migration |
| Tenant-owned data | tenant-isolation |
| UI | frontend-review and accessibility |
| Queries, caching or hot paths | performance-review |
| Tests | test-coverage |
| Module structure, layers or dependencies, or a refactor | architecture-review |
| Docs changed or required, including all features and approved discovery | documentation-review |
| A model call, prompt, retrieval or AI tool | ai-review |
| A provider client, webhook, or request to a user-supplied URL | integration-review |
| Subscriptions, payments, entitlements or billing webhooks | billing-review |
| Logging, error handling, jobs, scheduled tasks or queues | observability-review |
| A sensitive area | security-review, run by security-reviewer: code-reviewer tells the orchestrator |
| Changed modeled behavior or diagrams | diagram-review |

## Which checklists each role uses

Taken from each checklist's `used_by` frontmatter.

| Role | Checklists |
| --- | --- |
| [orchestrator](../roles/orchestrator.md) | definition-of-ready, definition-of-done, diagram-review, project-planning |
| [software-architect](../roles/software-architect.md) | architecture-review, tenant-isolation, api-review, performance-review |
| [engineering-planner](../roles/engineering-planner.md) | definition-of-ready, project-planning |
| [ui-ux-designer](../roles/ui-ux-designer.md) | frontend-review, accessibility |
| [database-engineer](../roles/database-engineer.md) | architecture-review, database-migration, performance-review |
| [backend-engineer](../roles/backend-engineer.md) | api-review, performance-review, billing-review, observability-review |
| [frontend-engineer](../roles/frontend-engineer.md) | frontend-review, accessibility, performance-review |
| [integration-engineer](../roles/integration-engineer.md) | integration-review, billing-review |
| [ai-engineer](../roles/ai-engineer.md) | ai-review |
| [test-engineer](../roles/test-engineer.md) | tenant-isolation, test-coverage |
| [code-reviewer](../roles/code-reviewer.md) | architecture-review, code-review, tenant-isolation, api-review, database-migration, frontend-review, accessibility, test-coverage, performance-review, documentation-review, ai-review, integration-review, billing-review, observability-review, diagram-review, project-planning |
| [security-reviewer](../roles/security-reviewer.md) | security-review, tenant-isolation, api-review, database-migration, ai-review, integration-review, billing-review |
| [qa-engineer](../roles/qa-engineer.md) | tenant-isolation, frontend-review, accessibility, test-coverage |
| [devops-engineer](../roles/devops-engineer.md) | architecture-review, database-migration, deployment-readiness, observability-review |
| [technical-writer](../roles/technical-writer.md) | documentation-review |
| [release-manager](../roles/release-manager.md) | definition-of-done, documentation-review, deployment-readiness, release-readiness |

Two roles have no checklist of their own: **product-manager and business-analyst.** Their work is checked through definition-of-ready and gate G1.

## How a checklist file is laid out

| Part | What it holds |
| --- | --- |
| Frontmatter | `name` (matches the file name), `description`, `used_by` (roles), `used_in` (gates and workflow steps) |
| Title and purpose | What the list checks, and for whom |
| When to use | The changes, gates or audits that call for it |
| How to use | How to mark items, what counts as evidence, what a No becomes, and the result line to record |
| Checklist | Numbered items in sections. An item names the rules it checks, for example (`tenancy.9`), or else the gate, file or WCAG criterion it checks. An indented `Check:` line says how to verify it where that isn't obvious |
| Related | The rules, templates, workflows and other checklists it works with |

Items are numbered `**1.**`, `**2.**` and so on through the whole file, not per section, so that a finding or an N/A reason can name an item, for example "code-review 24". Numbers never change. A dropped item keeps its number, with the text *(Retired: <reason>; see item n.)*, and is marked N/A with that reason. A new item takes the next number, even when it belongs in an earlier section; a line at the top of the Checklist section says if it must be checked first, as code-review's item 37 is.

## How to run a checklist

Every file's How to use section says the same four things:

- **Mark every item.** Each item is Yes, No or N/A. An N/A needs a reason, for example "no uploads in this change". Don't skip an item.
- **Yes needs evidence you saw yourself.** That means the code, the config, command output, a test run, or a request you sent. The author's report is not evidence.
- **A No becomes a finding or a gap.** A finding has the severity of the rule it cites, unless the checklist sets a higher one. In definition-of-ready and definition-of-done a No is a gap for the owning role; in the readiness lists it blocks the release (see the table below).
- **Record one result line:** `<checklist>: <a> yes, <b> N/A (items and reasons), <c> no (finding IDs)`.

What a No becomes, and where the line goes:

| Checklist | A No becomes | Result recorded in |
| --- | --- | --- |
| definition-of-ready | A gap, sent back to the role that owns it | `status.md`, with the gate |
| definition-of-done | A gap, sent back to the role that owns it or brought to the user | `status.md` |
| code-review | `CR-n` | `code-review.md`, with one more line for each area checklist used |
| architecture-review | `CR-n` in code review, or a finding for the architect in design review | `code-review.md`, or the design's review notes |
| diagram-review | Planning gap or `CR-n` in review | `status.md` or `code-review.md` |
| api-review | `CR-n`, or `SEC-n` for security items | The review |
| database-migration | `CR-n`, or `SEC-n` for personal or Restricted data | The review |
| performance-review | `CR-n`. A cache key that could serve one tenant's data to another is at least High | The review |
| security-review | `SEC-n`, with an exploit scenario. A Critical goes to the orchestrator at once | `security-review.md` or `audit-report.md` |
| tenant-isolation | `CR-n`, `SEC-n` or `BUG-n`; any cross-tenant path is Critical | The review or report it was run for |
| frontend-review, accessibility | `CR-n` in review, `BUG-n` in QA. An accessibility failure that blocks a task is High | The review or report, with the screens and browsers tested for accessibility |
| test-coverage | `CR-n` in review, `BUG-n` or a test gap in an audit | `test-report.md`, the review or `audit-report.md` |
| project-planning | Return gaps to the planning owner or record a review finding | Planning handoff, review or read-only report |
| documentation-review | `CR-n` in review, or a gap sent back to technical-writer | `docs.md` or the review |
| ai-review, integration-review, billing-review | `CR-n`, or `SEC-n` for security items. Tenant data reaching another tenant, secrets sent to a provider, an unconfirmed destructive AI tool, an SSRF path, or card data on our servers is Critical | The review, or `security-review.md` |
| observability-review | `CR-n`. Secrets or Restricted data in logs are High | The review |
| deployment-readiness | A blocker: no deploy until it's fixed, or the user accepts it and the acceptance is recorded | `release.md` |
| release-readiness | Fixed before the release goes to the user, or shown to the user as an open item with their Go or No-go | `release.md` |

## Choices to confirm

These are defaults the checklists set. They aren't written down in the rules or roles:

| Choice | Where | To change it |
| --- | --- | --- |
| Accessibility items cite WCAG 2.2 AA success criteria, because that's the rules' default target | [accessibility.md](accessibility.md) | Record another target in `.agents/context/known-constraints.md`, then update the criterion numbers |
| Definition-of-ready and definition-of-done results go in `status.md`, because those checks belong to no other role's document | [definition-of-ready.md](definition-of-ready.md), [definition-of-done.md](definition-of-done.md) | Edit their How to use sections |
| A No on either readiness list blocks the release until it's fixed or the user accepts it | [deployment-readiness.md](deployment-readiness.md), [release-readiness.md](release-readiness.md) | Edit their How to use sections |
| A Small change is reviewed against a profile of code-review items, and a whole section may be N/A with one reason | [code-review.md](code-review.md#small-change-profile) | Edit the profile table |

## Rule coverage

Every one of the 441 rules is cited by at least one checklist item that isn't retired. A checklist item is the check made on every change; the rule file's "How to check" section says how to check the rule in more depth.

When a rule is added, add an item for it to the checklist of its area in the same change, after the last item.

## Changing or adding a checklist

1. **Never renumber an item.** Add new items after the last one, and retire dropped ones in place, as [How a checklist file is laid out](#how-a-checklist-file-is-laid-out) says.
2. **Cite the rule behind each item.** If a new item checks behaviour that no rule covers, add the rule to [.agents/rules/](../rules/README.md) first, so a No has a severity. Items that check a gate, a file or a WCAG criterion cite that instead.
3. **Keep the four How to use bullets**, and keep the result line format, so results can be compared across checklists.
4. **Update `used_by` and `used_in`** in the frontmatter, then the tables in this README.
5. **For a new checklist,** link it from the workflow step that runs it, and from the Related section of the templates that record its result.
6. **Don't copy rule text.** Shorten the rule into a check and cite its ID, so that the rule file stays the single source.
