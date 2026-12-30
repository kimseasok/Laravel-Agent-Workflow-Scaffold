[Tutorial home](README.md)  /  Chapter 08  /  [Troubleshooting](troubleshooting.md)

# Review a Figma design before development

You want to see how merchants publish and hide a product card before the team writes code. Start with [project setup](04-project-initialization.md) and the [four visibility criteria](07-planning-a-feature.md#decide-what-counts-as-success). This guide uses fictional IDs and shows the evidence you should expect. Keep the real designs and screenshots accessible only to authorized reviewers.

## Choose how the agent will work

During setup, confirm **UI design mode** in [design-system.md](../../.agents/context/design-system.md#visual-design-agreement). For an existing project, first [merge the new fields](../../UPGRADING.md#prepare-project-files-before-applying). Tell the agent which path to take.

| What you have | Mode | What happens |
| --- | --- | --- |
| You want the agent to design screens in Figma | `figma-required` | The agent reuses approved designs or asks before creating or editing a file. |
| You designed the screens yourself or a designer supplied them | `figma-reference` | The agent inspects the file and any prototype read-only. The owner makes any needed revisions. |
| Your team uses written designs only | `specification-only` | The agent prepares flows, text wireframes, screen states and accessibility notes without Figma. |

For either Figma mode, connect the plugin in your agent tool. Confirm the project, file or destination, library and reviewer access. Share a permitted file or frame link privately. Keep access tokens and private share links out of Git. Installation of this scaffold does not connect an account or authorize edits.

## Start a planning session

If you already started [chapter 07](07-planning-a-feature.md), stay on the same work item. After G1, [try the prototype](#try-the-prototype) when it is ready.

For a new plan, use [plan-feature](../../.agents/prompts/plan-feature.md) in the installed project. Replace the example project and feature with your own.

```text
Read AGENTS.md. Follow the full Prompt in .agents/prompts/plan-feature.md.
Plan product visibility for the merchant catalog. Use the approved brief
and criteria for saving a draft, publishing, hiding and denied access.
Use figma-required and the agreed Merchant UI library. Show me the
proposed target before any write. I will approve scope first and review
the visual design separately. Stop at G2. Write no application code.
```

If you will create the design yourself, use `figma-reference` instead. Supply the authorized file, the frames for each state and the prototype entry for multi-screen journeys. Tell the agent to leave the original untouched. If the request differs from the project's recorded mode, resolve the decision first.

At **G1**, check who may change visibility and what a shopper sees through an old link. After scope approval the designer sketches the journey and checks the available components. With a new product, settle typography, colors, spacing, responsive widths and components first. Approve each requested external action separately, including any new file or library changes.

## Try the prototype

Ask for editable screens using the approved controls, with narrow and wide views. A multi-screen journey needs a working prototype. For a single screen without one, check each state and action directly. The agent records `single-screen` in the handoff.

A second UI/UX Designer checks the frames and tests the prototype before you decide. If the agent cannot start a separate reviewer, pause and open a fresh session. Paste the [review assignment](../../.agents/roles/ui-ux-designer.md#independent-ux-review) the orchestrator prepared. Bring the read-only report back to the same work item. The reviewer cannot approve the design for you.

1. Save “Blue notebook” as a draft. Verify the title and price remain visible to the merchant. Check the empty and validation states.
2. Publish the card and open it as a shopper. Check the listing and detail view.
3. Hide the card. Try the old public link. It should no longer show the product. Confirm the merchant can still edit it.
4. Try a different store's account. Check that it cannot change visibility. Try a failed save and inspect the retained input, retry action and intended keyboard focus.

The prototype illustrates behavior. The server still needs permission checks and tests. Keep the [local user flow diagram](05-architecture-and-design.md) and written notes for states and accessibility.

## Inspect the handoff

Open `design.md` in the [selected work item store](reference.md#where-files-live). This excerpt shows just two views of the hide journey. A complete plan maps every affected screen and visually distinct target. Width is in CSS pixels. Each frame ID opens a specific design within the agreed file.

```markdown
## Screen inventory

| Screen | Route name and path | New or changed | Area | Flows |
| --- | --- | --- | --- | --- |
| Card editor | cards.edit /cards/{card}/edit | Changed | Tenant | Hide |
| Public card | shop.show /shop/{card} | Changed | Tenant | Hide |

## Visual handoff

- Mode: figma-required
- File: external:merchant-ui
- Revision: v42
- Designer: designer-a
- Prototype start: 12:34

| Screen | Criterion | Width | State | Frame |
| --- | --- | --- | --- | --- |
| Card editor | AC-3 | 390 | Published | 12:34 |
| Public card | AC-3 | 390 | Unavailable after hiding | 12:35 |
```

The alias must resolve to the exact file in the approved design documentation. Keep the reviewed version, frame references, mappings and decisions there, for example in `docs/design/visibility.md`. The working record can be local or external.

## Approve or request a change

> **Agent** — The reviewer could hide the card, but the prototype still showed the old public page. The design is waiting for correction.
>
> **You** — Show me the corrected old-link result on both widths. Keep development on hold.

After correction, the reviewer repeats the checks. Inspect the revised frames and prototype yourself. If satisfied, name the file and exact revision in your decision. For example, “I approve the Merchant UI visibility design at v43 for AC-1 through AC-4. Stop after planning.” This is a different version from the excerpt above. The agent must update the references and repeat the checks.

In `status.md`, look for a [dated UX review and user decision](../../.agents/scripts/README.md#ui-decision-log) for the same file, revision and design fingerprint. The UI approval section links to those entries by ID. If the design moves from v42 to v43, keep the old entries and record the new review and decision separately.

At **G2** check that the tasks name the applicable frames and criteria. A successful [local check](../../.agents/scripts/README.md#check-uiphp) only validates the record. It cannot confirm that you opened or approved a design.

## Start development and check the result

Once G2 passes and you want to proceed, [start implementation](09-implementing-a-feature.md) on the same work item. The agent reopens the approved source and checks for changes. It uses the project's Laravel components, assets and tokens. For a Filament panel, verify the actual panel and theme.

At **G4**, open `code-review.md`. Look for a comparison of the rendered application with each approved frame on the reviewed commit. Check the viewport, state, role and paired evidence. A clipped Hide button or missing error state requires correction and a new comparison. At **G5**, QA repeats the journey against the working app with keyboard, permissions and recovery checks.

## When to stop

- **Plugin or access unavailable.** Restore the approved access or ask the file owner to supply the missing source. Resume the same item. A screenshot alone cannot establish an editable source or working prototype.
- **Approval or version mismatch.** Pause implementation. Compare what changed, update the affected references and repeat review and approval. Revisit G1 if the scope changed.
- **No visual changes.** For a backend-only feature, record why the UI step does not apply. Leave the project mode intact.

**Next** · [Check the plan at G2](07-planning-a-feature.md#follow-a-criterion-into-a-task) · [Build the approved feature](09-implementing-a-feature.md) · [Resume an interrupted handoff](13-resume-and-recovery.md)
