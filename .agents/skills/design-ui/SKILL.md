---
name: design-ui
description: Design and review UI in Figma required, Figma reference or specification-only mode. Coordinate prototype review, user approval and rendered comparisons. Survey the existing UI. Specify the flows, screens, states, forms, copy, responsive behavior and accessibility in design.md before G2. Use when a Feature work item changes the UI after G1, or when a bug fix changes what users see or do.
---

# Design a UI change

`design.md` defines behavior and points to the approved visual source. Frontend and QA use both in Figma modes. If a screen, state or message is missing from it, someone invents it later. This skill is the order of work that keeps a design complete, and built from the UI the project already has.

**Use when.** ui-ux-designer is engaged:

- Feature track, when the UI changes: after G1, in parallel with software-architect.
- Bug track, when the fix changes what users see or do.

**Not for.**

- Building the UI: frontend-engineer builds it from `design.md`.
- Choosing a frontend framework or UI library: that needs an ADR (`frontend.1`), prepared by software-architect.
- Changing requirements: raise a `Q-n`. business-analyst owns `requirements.md`.
- Filling in `.agents/context/design-system.md` on its own: use [fill-context](../fill-context/SKILL.md). A design only lists the changes it needs.

## Source of truth

If this skill and these files disagree, the files win.

- [ui-ux-designer.md](../../roles/ui-ux-designer.md): responsibilities, boundaries and the Done when list
- [The ui-design template](../../templates/design/ui-design.md): the shape of `design.md`, and its checks before handoff
- [The frontend rules](../../rules/frontend.md), with `authorization.2`, `tenancy.9`, `tenancy.16` and `coding-standards.11`
- [design-system.md](../../context/design-system.md), and the browsers, devices and accessibility target in [known-constraints.md](../../context/known-constraints.md)
- [The accessibility checklist](../../checklists/accessibility.md)

## Steps

1. **Check the inputs.**
   - For a feature use the G1-approved stories, ACs, permissions, edge cases and notifications in `requirements.md`. For a fix use confirmed behavior and the reproduction or approved incident evidence available before the fix.
   - Confirm the [UI design mode](../../context/design-system.md#sources) and its source. If missing, conflicting, deferred or still a template, ask through the orchestrator and hold dependent work. Record gaps in brand, audience or voice as questions.
   - Read the browsers, devices and accessibility target in `known-constraints.md`, the locales in `product-context.md`, and the terms in `domain-glossary.md`.
2. **Survey the existing UI.** Read the code; don't assume the stack or the folder names. Use [survey-laravel-project](../survey-laravel-project/SKILL.md) for the stack itself, then find:
   - the layouts and shared components. Typical places: `resources/views/layouts/`, `resources/views/components/` and `app/View/Components/` for Blade; `app/Livewire/` and `resources/views/livewire/` for Livewire; the pages, layouts and components folders under `resources/js/` for Inertia, whose names vary by starter kit; Filament resources and themes for admin panels;
   - the CSS framework's configuration, and where its tokens are defined;
   - the screens closest to the one you're designing, and how they handle forms, tables, empty states, modals and flash messages;
   - the routes around them, and their names (`php artisan route:list`, which is read-only).

   Record what you'll reuse under "Existing UI reused". Anything you find that `design-system.md` doesn't record goes under "Design system changes".
3. **Agree the boundaries with software-architect.** The two designs run in parallel, so neither can wait for the other. Write down what the design assumes, and return it in your report as proposals. The orchestrator compares them with `architecture.md` before G2, and sends any mismatch back to both roles. Agree the routes, the data each screen gets, and how it gets there (controller, Livewire component, Inertia props or API). If a screen needs data `architecture.md` doesn't provide, raise a `Q-n`. Don't design around the gap.
4. **Write the flows.** One for each story that has a UI: entry point and role, steps, decision points, exits and failure paths. Cite the `US-n`, and the `AC-n` each step satisfies.
5. **List the screens.** Each new or changed screen, with its route name, whether it belongs to a tenant or the central area, and the flows that use it.
6. **Specify each screen.**
   - Its purpose, a text wireframe, its components (existing ones first) and the data it shows, with the source of each field.
   - Its actions, and who sees each one, taken from the permissions matrix. Hiding an action is not authorization (`authorization.2`), so the design never relies on it.
   - All eight states (`frontend.4`). For a record from another tenant, the No permission state is the not-found page, never a forbidden message (`tenancy.9`). A state that can't occur says "N/A" and why.
7. **Design the forms.** Give the field order, labels, input types, `autocomplete` values for personal data, required markers, help text, and a message for each validation rule, citing the `BR-n` where there is one. Say how a double submit is prevented (`frontend.6`). On error, the user's input is kept and focus moves to the first error (`frontend.5`).
8. **Write the copy.**
   - Write every string in full, in the voice recorded in `design-system.md`, using the glossary's terms.
   - Confirmation copy for a destructive action says what will be lost (`frontend.7`).
   - If the UI is localised, write whole sentences with named placeholders, so that each can be translated as one string (`coding-standards.11`).
   - Emails and notifications use only the current tenant's data, branding and recipients (`tenancy.16`).
9. **Say how each screen responds** at the breakpoints in `design-system.md`, for the browsers and devices in `known-constraints.md`: what moves, stacks, collapses or hides.
10. **Write the accessibility notes** for each screen to the recorded target (WCAG 2.2 AA by default). Apply the [accessibility checklist](../../checklists/accessibility.md) to what the design decides. Specify headings, landmarks, labels, error handling, focus order, modal and submit focus, contrast, color, announcements and motion. Leave checks that need the running app to frontend and QA.
11. **Add new components only where nothing existing fits.** For each one, say why (`frontend.2`), and give its props, states and accessibility. List it under "Design system changes", so that it is recorded in `design-system.md` once built.
12. **Check and hand over.** Complete [visual approval](#visual-approval) before the planning handoff. Go through the template's "Checks before handoff", then the role's Done when list. Fix each gap, or record it as a `Q-n`. Hand over to the orchestrator, which logs it in `status.md` ([manage-work-item](../manage-work-item/SKILL.md)). engineering-planner plans from `design.md`, and the orchestrator checks it at G2.

**For visible fixes, including hotfixes,** update only the affected flows and screens. List them under Scope in `design.md`. Use the pre-fix review in place of G2. Keep incident details restricted.

## Visual approval

Apply `frontend.18` to customer and admin UI. Preserve entry, success, denial and recovery in the written specification in every mode. Keep required [local user flow diagrams](../../rules/visual-modeling.md) alongside clickable journeys. If a request changes no UI, record the reason and skip this procedure.

### Choose the path

- **Specification only** (`specification-only`). Keep the screen inventory, text wireframes, states and design checks. Fill just Mode in Visual handoff and run the [plan check](../../scripts/README.md#check-uiphp). Continue through normal planning and QA without Figma.
- **Figma reference** (`figma-reference`). Inspect only the supplied file, frames and prototype. Request missing views, fixes or permission from the user through the orchestrator. Do not edit the source, fork it, upload anything or create a version.
- **Figma required** (`figma-required`). Reuse verified designs when possible. For new work agree on the destination and obtain approval for the exact outward action and target. The orchestrator handles approved writes under [request-approval](../request-approval/SKILL.md). A role agent returns its proposed work and `NEEDS APPROVAL` lines. Confirm what already exists after a timeout before retrying. Never infer publication, sharing, commenting, library updates or asset uploads from a design request.

In either Figma mode confirm the plugin, authorized account, access to the right file and library, and reviewer access. Follow the available plugin skills and their session instructions. Use synthetic data. Keep private links, secrets and restricted images in the approved store. If a required capability, reliable revision or read permission is missing, report the specific gap and stop. Only the user's recorded decision can change the mode.

### Prepare the visual source

1. Walk the approved journey as each affected role. Agree on information hierarchy and low-fidelity layouts first. On a new app without existing components, confirm the visual direction and starter tokens with the user.
2. Inspect nearby screens, components, variants, styles, assets and variables. Map them to project tokens and shared components. Check Code Connect mappings where available. For approved edits use `figma-use` with `figma-generate-design` for editable frames, text and instances. Use `figma-generate-library` for authorized reusable components. Explain missing matches and keep unrelated screens intact.
3. Prepare high-fidelity frames at the project's supported widths. Show meaningful loading, empty, populated, partial, validation, error, denied and success states. Explain impossible or visually identical states in the screen notes. Map every materially distinct view to a frame. Inspect actual renders for overflow, contrast, spacing, text length and visible focus.
4. For a journey across screens require a working prototype, including cancellation, errors and return paths. For one screen with no prototype, record `single-screen` and check its states and interactions directly. Test any supplied prototype. Use `figma-add-prototyping` with `figma-use` only for authorized edits. Inspect interactions and play through each path. In reference mode ask the owner to repair missing interactions. A static sequence cannot demonstrate a working transition.
5. In `design.md` fill [Visual handoff](../../templates/design/ui-design.md). Use one safe file alias that resolves to the exact authorized file and a stable, observable version or reproducible snapshot ID. Include the component mappings, starting frames for each flow and checks in the screen notes. Keep reviewed references and decisions at the indexed durable destination, for example `docs/design/`. Add a `design` row to Documentation impact. For feature UI assess `ui` at `.agents/context/design-system.md`. At review report Updated or Unchanged with evidence, even when existing components still fit. Do not depend on temporary export URLs.

### Review and decision

1. Run [check-ui.php](../../scripts/README.md#check-uiphp) with `--fingerprint` on the completed specification marked `Ready for G2` or `Ready for fix`. The orchestrator assigns a [separate UI/UX Designer](../../roles/orchestrator.md#independent-ux-review) to open the exact source and check every mapped frame. Play multi-screen journeys and any supplied prototype. On a single screen without one, trace actions and states directly. Check actions against permissions, supported widths, copy, accessibility, recovery and component feasibility. Record the observed results, limitations and revision. Resolve and recheck issues before requesting approval.
2. The orchestrator shows the user the exact revision, accessible previews or private links, interactions and review findings. Ask for approval of that design only. Wait for the user's decision. G1, a resolved comment, the brand owner's approval or silence cannot substitute. On revisions repeat the affected review. A planning-only request ends at G2.
3. Append the [dated review and decision](../../scripts/README.md#check-uiphp) under Decisions in `status.md`. Point UI approval to the latest `UX-n` and `DEC-n` records. Record rejections and withdrawals immediately. A new review invalidates earlier approval. Only mark Approved after explicit approval. Verify the current source independently and run `--plan`. No implementation before this passes and all other build prerequisites are met.

### Build and compare

Read the live source again before building, on resume and at review. Confirm the file alias still resolves to the same file and compare its current version, frame content, variables and interactions with what the user approved. A changed revision, mapping, requirement or design invalidates affected evidence. Hold the work, preserve history, reassess scope and repeat review and approval before continuing. Recheck G2 if affected.

For each approved node use `figma-design-to-code` and the plugin's `get_design_context` with a screenshot. Retrieve missing screenshots or child details before coding. Check actual assets, variables and component mappings. Implement behavior and responsive layout on the recorded Laravel stack. Reuse Blade, Livewire, Inertia or Filament components where appropriate. Keep authorization on the server. Never ship a screenshot as the page, temporary asset URLs or an unapproved framework.

At G4 a reviewer independent of design and implementation opens the running build at the reviewed commit. Compare each frame with the same viewport, state, role, locale and synthetic data. Inspect layout, typography, colors, spacing, clipping, assets, focus and interactions. Record paired safe evidence and observations per frame in `code-review.md`. Return differences for correction. Repeat comparisons for the reviewed head and run `--review`. At acceptance, QA checks behavior, responsive layouts, keyboard and assistive technology against the same approved revision. Screenshots alone cannot prove accessibility.

## After G2

- If frontend-engineer can't build something as designed, they raise a `Q-n` rather than change the design. Answer it through the orchestrator and update `design.md`. The orchestrator records the change, reopens affected gates and obtains renewed design approval in Figma modes.
- Each item under "Design system changes" that was built is recorded in `design-system.md` on the work item's branch, before review, so that it is reviewed with the code (feature-development step 9, [fill-context](../fill-context/SKILL.md), `documentation.8`).

## Handoff check

Walk the proposed flow as each affected role. Trace entry, success, denial and recovery to the permissions matrix and screen states. Flag any state the frontend engineer would have to invent.

## Related skills

- [Design diagrams](../design-diagrams/SKILL.md) for selecting and checking applicable visual models.

- [survey-laravel-project](../survey-laravel-project/SKILL.md): the stack, before surveying the UI.
- [fill-template](../fill-template/SKILL.md): saving and filling in `design.md`.
- [run-checklist](../run-checklist/SKILL.md): when the accessibility check is recorded as a checklist result.
- [fill-context](../fill-context/SKILL.md): recording design system changes in `design-system.md`.
