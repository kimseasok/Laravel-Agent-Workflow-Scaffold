[Tutorial home](README.md)  /  Chapter 03  /  [Troubleshooting](troubleshooting.md)

# Start without a feature list

Start here after [installation](01-getting-started.md). You can begin with no documents, no stack choices and no research. You do need a problem worth exploring before anyone can define a first release.

## If you don’t have an idea yet

**Agent message** · Use this short conversation before opening a work item.

```text
Read AGENTS.md. Help me describe a possible product, in conversation only.
Ask one question at a time. Start with a task I do repeatedly or a problem
I have seen. Ask who experiences it and what a better outcome would be.
Summarize my answers and list what is still unknown. Change no files.
```

> **Agent** — What happened the last time the problem occurred?
>
> **You** — A shop listed a notebook before the price was ready. Customers saw an unfinished listing.
>
> **Agent** — Who needs control over that moment?
>
> **You** — The merchant. Shoppers should see only products the merchant has published.

This is a fictional interview. Use your own observations. If you still cannot identify a user or problem, stop with a list of questions for a potential customer. A made-up customer story would give the agent the wrong starting point.

## Start discovery

Once you have a problem, open the installed project in your agent. If you already have an idea, begin here.

**Agent message** · [Discover product](../../.agents/prompts/discover-product.md)

```text
Read AGENTS.md. Follow the full Prompt in .agents/prompts/discover-product.md.
Idea: A small shop in Cambodia needs to prepare a product card in private,
publish it when ready and hide it again without losing the details.
Question: Who needs this, what is the smallest useful first release,
and which assumptions do we need to test?
Evidence I have: none
Interview me about the people involved, the current process and constraints.
Separate my decisions from unverified assumptions. Show the brief and
findings and wait at step 6. Do not build or publish anything.
```

“None” is a valid answer for evidence. It tells the agent to mark assumptions. It gives no basis for claims about sales, demand or adoption.

## Decide where to stop

| Question from the agent | Example answer | Consequence |
| --- | --- | --- |
| Who can publish? | An authorized merchant for that store | Check both permission and store ownership |
| Can a shopper open an old link after hiding? | No | Test the direct link as well as the listing |
| What can wait? | Scheduling, payments and marketplace support | Keep them outside this feature |

Read `brief.md` for the people, goals and exclusions. Read `findings.md` for capabilities, risks, unknowns and possible next steps. For example, “merchants will publish more often” is still a hypothesis. A reasonable next check is to observe a merchant preparing a card.

Ask for changes if the agent selected a framework package, invented sales figures or skipped the approval pause. You can revise, approve or stop. You do not have to create `features.md` to continue.

**Next** · [Save the discovery decision and initialize the project](04-project-initialization.md#finish-discovery)
