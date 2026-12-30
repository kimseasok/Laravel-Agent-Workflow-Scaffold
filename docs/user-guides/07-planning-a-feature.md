[Tutorial home](README.md)  /  Chapter 07  /  [Troubleshooting](troubleshooting.md)

# Plan one feature before writing code

You have agreed to plan product visibility. The example assumes Catalog has a home in the project and merchant identity is available. [Resolve a missing module](05-architecture-and-design.md) first. For a [GitLab issue](11-gitlab-collaboration.md), include its qualified reference and confirm the writer before intake.

## Give the agent one outcome

**Agent message** · [Plan feature](../../.agents/prompts/plan-feature.md)

```text
Read AGENTS.md. Follow the full Prompt in .agents/prompts/plan-feature.md.
Request: Let an authorized merchant save a draft product card, publish it
and hide it again without losing its details. Shoppers should see published
cards only, both in listings and through direct links.
Background: Use the approved catalog scope in the documentation index.
Exclude scheduling and checkout. Check permissions and store isolation.
Wait for my scope approval at G1. Stop at G2. Write no application code.
```

Add the actual backlog ID if you use one. The agent should return a dated work ID and a branch such as `feat/20261229-product-visibility`. Record the actual ID. You will need it for the next session.

## Decide what counts as success

At **G1**, you approve the feature brief and specification. Open `brief.md` and `requirements.md` in the selected work item store. The feature brief concerns this slice of the product. The specification contains testable acceptance criteria (ACs).

> **Agent** — Should hiding a product delete its details?
>
> **You** — No. Return it to draft. The original public link must stop showing the product.

Here is an illustrative agreement for a synthetic “Blue notebook” card.

| Criterion | What must be observable |
| --- | --- |
| AC-1 | An authorized merchant saves the name and price as a draft. Shoppers cannot find it in the list or open it by link. |
| AC-2 | After publication, shoppers can see the same name and price in the listing and on the product page. |
| AC-3 | After hiding, neither public path shows the card. The merchant can still edit its original name and price. |
| AC-4 | An unauthorized account or a merchant from another store cannot change visibility. The card keeps its previous state. |

Inspect the actor permissions and business decisions, including denial paths. Ask the agent to resolve unclear conditions before G1. If the scope changes after approval, use [request-change](../../.agents/prompts/request-change.md).

After G1, check the proposed screen states. In either Figma mode, follow [chapter 08 to review the prototype](08-figma-before-development.md) on this work item. The agent needs your design approval before G2. In `specification-only` mode or for work without UI changes, skip chapter 08 and continue below.

## What can change state?

This **proposed state diagram** illustrates AC-1 through AC-4. Draft is the initial saved state. Only authorized merchants for the owning store can publish or hide. Denied actions leave the current state unchanged. There is no deletion or terminal state in this slice.

```mermaid
stateDiagram-v2
    direction LR
    [*] --> Draft : Save card
    Draft --> Published : Publish
    Published --> Draft : Hide
```

At **G2**, the orchestrating agent checks the technical design in `architecture.md`, any screen changes in `design.md` and the task plan in `tasks.md`. Review the actual [required diagrams](05-architecture-and-design.md#which-pictures-help) for your project. This example shows just the lifecycle.

## Follow a criterion into a task

| Task in `tasks.md` | Owner | Criteria |
| --- | --- | --- |
| T-1 · Save drafts, publish and hide for authorized merchants of the owning store | Backend engineer | AC-1, AC-2, AC-3, AC-4 |
| T-2 · Apply visibility on both public reads, including after hiding | Backend engineer | AC-1, AC-2, AC-3 |
| T-3 · Provide merchant controls and show the current status | Frontend engineer | AC-1, AC-2, AC-3, AC-4 |

Each task should name its dependencies and completion checks. Trace AC-3 from the hide control (T-3) through the state change (T-1) to both public reads (T-2). If the plan covers only the list, send it back for the old-link check. An invisible button alone cannot establish AC-4.

Check **Documentation impact** in `status.md` alongside the plan. For example, if hiding a card changes the merchant guide, expect a row naming the guide, the writer and the task that will update it. A pending update can pass G2 when it has a destination, owner and task. An unanswered question about where the guide belongs blocks that handoff.

**Stop here for planning only.** The handoff should show the ID, last verified gate, unresolved questions and next prompt. If G2 is pending, [resume the plan](13-resume-and-recovery.md).

**Next** · Once G2 passes and you want the work built, [start implementation in chapter 09](09-implementing-a-feature.md).
