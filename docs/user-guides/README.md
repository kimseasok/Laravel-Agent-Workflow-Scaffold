# Build your first Laravel feature with an agent

A merchant needs to prepare a product without accidentally showing it to shoppers. Follow one example from the first conversation to a release decision. Along the way, you’ll see what to type, when to stop and how to check the result.

**Start with [01 · Install and open the right folder](01-getting-started.md).** If the workflow is already installed, choose the row that matches your situation.

| Starting point | Continue here |
| --- | --- |
| I have a specification, backlog or `features.md` | [02 · Decide what belongs in the first release](02-start-with-features.md) |
| I have no document, or I’m still working out the idea | [03 · Start with a conversation](03-start-from-scratch.md) |
| I already know the product, its users and the first outcome | [04 · Set up the project](04-project-initialization.md) |
| Someone started work and the session stopped | [12 · Recover the work item](12-resume-and-recovery.md) |

Look for **Documentation impact** in the discovery or feature record. The [planning guide](07-planning-a-feature.md) shows how to follow pending work and the [implementation guide](08-implementing-a-feature.md) shows what to check before approval.

## Two ways into the same project

This flowchart shows the current [product discovery process](../../.agents/workflows/product-discovery.md) for an unclear product. Take one starting path. Review the brief and findings together. You can request changes or stop at the decision point.

```mermaid
flowchart TD
    A["Read a feature list"] --> C["Draft the product brief"]
    B["Describe a problem"] --> C
    C --> D{"Approve the scope?"}
    D -->|Revise| E["Answer open questions"]
    E --> C
    D -->|Yes| F["Save approved documents"]
    F --> G["Set up the project"]
```

## Follow the feature

| Step | What you’ll have at the end |
| --- | --- |
| [04 · Initialize the project](04-project-initialization.md) | Confirmed project decisions, tested commands and a reviewed setup |
| [05 · Choose a design path](05-architecture-and-design.md) | A decision on whether you need architecture work or a module first |
| [06 · Plan work together](06-backlog-and-sprints.md) | An optional backlog, sprint forecast or on-demand route |
| [07 · Plan one feature](07-planning-a-feature.md) | Observable acceptance criteria, design and tasks |
| [08 · Build the approved feature](08-implementing-a-feature.md) | Implementation and tests matched to each criterion |
| [09 · Review and accept](09-testing-and-review.md) | Independent evidence and a merge decision |
| [10 · Work in GitLab](10-gitlab-collaboration.md) | Optional team setup, issue links and a safe handoff. Read this before installation if you use GitLab. |
| [11 · Release safely](11-release-and-deployment.md) | A release decision and evidence to check after deployment |
| [12 · Resume or transfer](12-resume-and-recovery.md) | One verified writer and a confirmed next step, at any stage |
| [13 · Maintain the feature](13-maintenance-and-bug-fixes.md) | The right route for a defect, new request or incident |

## What you can practice

Try the installation, file checks and [offline GitLab example](10-gitlab-collaboration.md#try-the-offline-report) locally. Later chapters illustrate a project with agreed requirements, a test environment and a repository host. The dates, identifiers, effort estimates and dialogues are examples. Replace them with your own evidence. No sample approval applies to your project.

Keep the project open in your editor and this guide in a second tab. The installer leaves the tutorial and example files in the scaffold.

[All prompts, records and approval gates](reference.md) · [Something went wrong](troubleshooting.md) · [Back to the project overview](../../README.md)
