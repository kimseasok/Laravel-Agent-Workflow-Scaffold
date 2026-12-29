[Tutorial home](README.md)  /  Chapter 02  /  [Troubleshooting](troubleshooting.md)

# Turn a feature list into a first release

Start here after [installation](01-getting-started.md). You have a list with several possible products or releases in it. Your immediate decision is which user problem to tackle first.

## Bring the file into the project

Keep the original intact. Check for sensitive material and share only content authorized for the project. Use the approved documentation location if there is one. In a new project, a convenient location is `docs/product/features.md`. Create the folders and copy the file there using your editor. Avoid overwriting an existing document.

The installer leaves scaffold documents behind. If your specification lives in the scaffold, copy it into the **target** project deliberately. To practice with a short public example, use [the sample feature list](../examples/features.md). Keep the same destination name for either input.

Open the copy in the project. In a long eCommerce specification, find the headings for product visibility, technology suggestions and the minimum viable product (MVP). Compare the priorities across those sections. The short sample uses a table instead. Ask for section names or row labels so you can check the agent’s interpretation.

## Ask for a decision

**Agent message** · [Discover product](../../.agents/prompts/discover-product.md)

```text
Read AGENTS.md. Follow the full Prompt in .agents/prompts/discover-product.md.
Idea: A Cambodian retailer wants to prepare products before shoppers see them.
Question: What is the smallest useful first release? Group the rest by
capability, priority and dependency. Flag conflicting priorities.
Evidence I have: docs/product/features.md
Confirm the file opens and cite the source sections you used. Preserve the
original. Treat proposed technologies and priorities as suggestions.
Show me the brief and findings and wait for my decision at step 6.
Do not implement anything or publish changes without approval.
```

If the file describes just one known feature and the project is already set up, you can go straight to [feature planning](07-planning-a-feature.md). Choose [module planning](05-architecture-and-design.md#when-the-catalog-does-not-exist) for a new domain boundary.

## Narrow the list

> **Agent** — Product status is marked P0. Does every P0 capability have to ship together?
>
> **You** — Start with preparing a product, publishing it and hiding it again. Show what else we need for that journey. Leave scheduling for later.

Here is one possible interpretation. The user still decides the scope.

| Source idea | Proposed treatment | What to check |
| --- | --- | --- |
| Product status and visibility | First slice | Can the merchant correct a mistake without deleting the product? |
| Scheduled publishing | Later | Does anyone need a timed release? |
| Filament or React | Setup question | What does the existing application use, and what does the team prefer? |

The agent should explain dependencies, including whether products and merchant access already exist. A checked box or a priority in a source file cannot establish that code exists.

## Read the two outputs

- `brief.md` is the product requirements document (PRD). Check the user, problem, expected outcome, exclusions and unproven assumptions.
- `findings.md` contains the capability map, roles, priority, constraints and feasibility questions. Check that each decision can be traced to your document or your answer.

If scheduling crept into scope, ask for a revision at step 6. If the file is missing, stop and correct the path before relying on the summary. The agent should return open questions with IDs such as `Q-1`.

**Continue to [save the discovery decision](04-project-initialization.md#finish-discovery)** once the proposal reflects your decision. Skip chapter 03. Detailed acceptance criteria come later.
