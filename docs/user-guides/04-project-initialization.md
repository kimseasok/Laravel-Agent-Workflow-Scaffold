[Tutorial home](README.md)  /  Chapter 04  /  [Troubleshooting](troubleshooting.md)

# Turn the decision into a working project

Both [the feature list](02-start-with-features.md) and [the conversation](03-start-from-scratch.md) lead here. If the product is already clear and you skipped discovery, bring the agreed user, problem and outcome to setup. If you already have a verified setup, continue to [design](05-architecture-and-design.md).

## Finish discovery

At [discovery step 6](../../.agents/workflows/product-discovery.md#6-the-users-approval), review the product brief and findings together. Decide whether to approve, request changes or stop. Answer outstanding questions by ID. If your session ended, [resume the same discovery item](13-resume-and-recovery.md) before starting setup.

Once you approve, step 7 preserves the approved brief and capability map. If the documentation index is still a template, agree their location with the agent. This walkthrough uses two **example project paths**.

| File | What a teammate should find |
| --- | --- |
| `docs/product/brief.md` | The accepted first outcome, exclusions and assumptions |
| `docs/product/capabilities.md` | The map of capabilities, their order, constraints and decisions still needed |

Look for **Documentation impact** in `status.md`. Before setup, the scope and capability rows should point to the approved documents. The overview, product and terms rows should explain what initialization will pick up. In a configured project, check the actual context updates or the reason each file still applies.

Ask another reader to open the documents without your local working records. Keep `features.md` intact if you supplied it. The agent leaves unfilled context templates for initialization. Confirm how to recover the discovery records, then finish documentation review and the separately authorized push, pull request and merge. A GitLab pull request is called a merge request (MR).

If there is no remote, report publication as pending and agree on hosting before continuing any step that needs it. Creating a remote requires your approval. A draft on your laptop cannot prove a merge.

## Start a separate setup session

Use the actual document paths from discovery. If you skipped it, replace both paths with your agreed product description and sources.

**Agent message** · [Initialize project](../../.agents/prompts/initialize-project.md)

```text
Read AGENTS.md. Follow the full Prompt in .agents/prompts/initialize-project.md.
What I can tell you up front: Read docs/product/brief.md and
docs/product/capabilities.md. The first outcome is merchant control of
product visibility. Check the actual project before recommending tools.
Ask about undecided architecture, tenancy, testing and planning choices.
Keep source documents and existing CI intact. Ask before installing tools,
creating remotes, pushing or merging. Show the setup checks and any blockers.
```

## Expect two rounds of decisions

1. **Product and platform.** Confirm who uses the product, how stores are isolated, model locations, Laravel and PHP versions, database, frontend and hosting. Ask for trade-offs if you don’t know. A preferred tool in a feature list still needs a decision.
2. **Remaining questions.** Confirm tooling, documentation locations, approvals, recovery and planning. Choose [on-demand or team planning](06-backlog-and-sprints.md) here. The simplest option for one feature is on-demand with no backlog. If you need GitLab, check [the team guide](11-gitlab-collaboration.md) before deciding.

> **Agent** — The specification suggests Filament or React. Which is approved?
>
> **You** — Check what’s installed first. Compare the choices for our merchant screen. Ask me before adding a dependency.

The agent records technical choices in the project context and significant decisions in an architecture decision record (ADR). At setup gate G1, all root decisions need answers. You can explicitly defer other questions. Deferred questions remain visible and may block readiness.

## Verify setup

The [setup workflow](../../.agents/workflows/project-initialization.md) distinguishes an existing application, an unmodified skeleton and a new app. For a new app it creates Laravel separately and merges files carefully. Existing applications keep their structure. Confirm the test database is isolated before running any tests.

Expect an updated project README, an actual commands table in `AGENTS.md`, a documentation index and a reviewed setup branch. An independent code and security review with passing checks is required at G4. You then decide whether to approve the setup and context. Merge is a separate decision.

**Project terminal** · The agent runs this at final approval. You can repeat it.

```sh
php .agents/scripts/check-agents.php --setup
```

“Ready” indicates approved context, no open entries and recorded commands. By default, the checker compares skill copies only if `.claude/` exists. Confirm the tests, review and merge separately.

If the checker lists work, distinguish [unfinished setup](troubleshooting.md#setup) from questions you explicitly deferred. Finish missing setup work and repeat the review. Deferred questions can remain open as `Q-n` entries. Resolve them before any decision that depends on them.

**Next** · [Decide whether the product needs a new module](05-architecture-and-design.md)
