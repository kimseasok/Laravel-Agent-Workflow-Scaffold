[Tutorial home](README.md)  /  Chapter 09  /  [Troubleshooting](troubleshooting.md)

# Build the approved feature

Begin only after [the planning handoff](07-planning-a-feature.md) confirms G2 and you want implementation to start. Use the **same work item**. If you have a list of proposed tasks but no approved design, return to planning.

## Start the implementation session

Open the installed project in a fresh session. Replace the example ID with the **folder name** reported at G2. For a GitLab-linked item, keep its `gl` issue number in that name.

**Agent message** · [Implement feature](../../.agents/prompts/implement-feature.md)

```text
Read AGENTS.md. Follow the full Prompt in .agents/prompts/implement-feature.md.
Work item: 20261229-product-visibility
Recheck ownership and G2 against the actual files. Build only the approved
tasks. Verify the test database is isolated before running tests.
Show how every criterion was tested, including the old public link after hiding.
Use independent review and QA. Ask me before each external action or merge.
Stop at the workflow's merge boundary. Do not release.
```

The prompt covers build, review, acceptance and merge. When the agent can run independent roles, these can happen in one coordinated workflow. You only need a separate review session if the agent stops for one. Read [the review guide](10-testing-and-review.md) before granting merge approval.

In either Figma mode, confirm the [approved design revision](08-figma-before-development.md#approve-or-request-a-change) still matches the current source. If it changed, return to visual review.

## Follow the work

| Checkpoint | Open in the work item | What to look for |
| --- | --- | --- |
| Before changes | `test-plan.md` | Public listing and link, permitted and denied roles, isolated test data |
| During implementation | `implementation.md` | Completed task IDs, actual changed paths and any deviations |
| G3 build check | `test-report.md` | Full suite result and a test for each criterion |
| Before review | `docs.md` and applicable deployment notes | Updated user instructions, design changes and release considerations |

The application code, tests and migrations belong in the Laravel project. [Working records](reference.md#where-files-live) follow the selected storage policy. Use the commands verified in the project's `AGENTS.md`. Framework and package choices determine the actual test commands.

Open the guide named in **Documentation impact**. Can a merchant tell what happens to an old link after the card is hidden? Check the product rules, terminology and changelog too. The reviewer compares each row with the committed change and repeats the [documentation check](../../.agents/scripts/README.md#check-docsphp). If the guide still promises access through the old link, request a correction before G4, even if the command passed.

## Check a result yourself

Trace **AC-3 → T-3, T-1 and T-2 → automated test → manual check TC-3**. An automated test could publish a synthetic card, save its URL, hide the card, and request the old URL as a shopper. It should also check that the merchant still sees the saved details.

> **Agent** — The suite passed, but the only hide test checks the listing.
>
> **You** — Add the missing old-link case for AC-3. Rerun the full suite and update the evidence before G3.

If a requested extra such as scheduled publishing appears during the build, pause that part. Use [request-change](../../.agents/prompts/request-change.md) to assess scope. If the session stops unexpectedly, [recover it](13-resume-and-recovery.md) instead of starting a second build.

**Next** · [Inspect the review and acceptance evidence](10-testing-and-review.md)
