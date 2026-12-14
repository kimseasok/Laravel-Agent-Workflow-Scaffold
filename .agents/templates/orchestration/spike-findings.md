---
name: spike-findings
description: The findings note of a Spike - the question, how it was investigated, the evidence, what was found and what stays unknown, options, the decisions still needed and the proposed next work items. Product discovery adds a capability map and feasibility notes. Filled in as findings.md.
filled_by: [business-analyst, software-architect]
output: findings.md
---

# Spike findings

Answers a question with evidence, so that the user can decide what to do next. A Spike ships no code: its result is this note, and the work items it proposes.

**When to use.**

- Every Spike that has no other output document: a question to answer, a technical investigation or a prototype that will be thrown away. The role closest to the question leads it ([orchestrator.md](../../roles/orchestrator.md), Tracks).
- [product-discovery](../../workflows/product-discovery.md): business-analyst fills in the capability map (step 4), and software-architect the feasibility notes (step 5).
- Not for a structural or stack decision, which has its own document (`architecture-design.md`), or an audit (`audit-report.md`).

**Save as.** `findings.md` in the work item folder.

**How to fill it in.**

- Copy the block below into the file named in **Save as**, and replace every `<placeholder>`.
- Keep every heading. If a section does not apply, write "None" and say why. Delete the "Product discovery only" sections in other Spikes.
- Don't guess. A finding states its evidence: a file and line, a command and its output, a document, or the user's words. Where there is no evidence, the finding says "unknown", and how to find out.
- A Spike doesn't make project decisions. Each decision it needs becomes a `Q-n`, or a proposed [architecture-design](../../workflows/architecture-design.md) work item.
- Code written to try something out is not merged. Say where it is, and that it is throwaway.
- Use the IDs and severity scale in `.agents/roles/orchestrator.md`, and cite rules by ID.

## Template

````markdown
# Findings: <question or topic>

- Work item: <YYYYMMDD-slug>
- Led by: <role>
- Status: Draft | Presented to the user on <date> | Accepted on <date>
- Time box: <the limit agreed at intake, and whether it held>

## Question
<The question the Spike answers, as agreed at intake, and why it matters now.>

## Method
<What was read, run, measured or tried, and what was out of scope. Throwaway code: where it is.>

## Findings
| # | Finding | Evidence | Confidence |
| --- | --- | --- | --- |
| 1 | <what was found> | <file:line, command and output, document, or the user's words> | High / Medium / Low |

## Still unknown
- <what the Spike could not settle, and how to find out>

## Options
| Option | Pros | Cons | Effort and risk |
| --- | --- | --- | --- |
| <option> | | | |

## Recommendation
<The option the leading role recommends, and why. The user decides.>

## Capability map (Product discovery only)
| Capability | Priority | PRD scope item | Roles | Areas touched |
| --- | --- | --- | --- | --- |
| <capability> | Must / Should / Could | <item in brief.md> | <roles> | <tenancy, billing and entitlements, AI, integrations, realtime, personal data> |

### Who may do what (first outline)
| Role | May | May not |
| --- | --- | --- |
| <role> | <actions> | <actions> |

### Domain terms
| Term | Meaning |
| --- | --- |
| <term> | <meaning> |

## Feasibility (Product discovery only)
- Constraints and risks the product implies: <list>
- Project decisions it will need: <each as a Q-n, or a proposed architecture-design work item>

## Decisions needed
- <Q-n: the decision, and who makes it>

## Proposed next work items
| Work item | Workflow | Why |
| --- | --- | --- |
| <title> | <workflow> | <the finding it follows from> |
````

## Checks before handoff

- The question is the one agreed at intake. If it changed, the change is in `status.md`.
- Every finding has evidence, or says "unknown" and how to find out.
- No project decision is made here. Each one is a `Q-n` or a proposed work item.
- Every open question is in `status.md`.

## Related

- Workflows: [product-discovery](../../workflows/product-discovery.md), [architecture-design](../../workflows/architecture-design.md)
- Role: `.agents/roles/orchestrator.md`, Tracks (Spike)
- Templates: [prd.md](../product/prd.md), [architecture-design.md](../architecture/architecture-design.md)
