---
name: design-ui
description: Designs a UI change as ui-ux-designer - surveying the existing layouts, components and patterns first, then writing the flows, screen inventory, every state of every screen, forms, copy, responsive behaviour and accessibility notes into design.md from its template, and checking it before gate G2. Use when a Feature work item changes the UI after G1, or when a bug fix changes what users see or do.
---

# Design a UI change

`design.md` is what frontend-engineer builds from and qa-engineer checks against. If a screen, state or message is missing from it, someone invents it later. This skill is the order of work that keeps a design complete, and built from the UI the project already has.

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
   - `requirements.md` has passed G1. You need its stories, ACs, permissions matrix, edge cases and notifications.
   - Read `design-system.md`. If its status is `template`, or an entry you need says `Open:`, work from what the code shows, and raise a `Q-n` for each gap that affects the design. Brand and voice come from the user, never from a guess.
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
   - Its purpose, a text wireframe (the role file has an example), its components (existing ones first) and the data it shows, with the source of each field.
   - Its actions, and who sees each one, taken from the permissions matrix. Hiding an action is not authorization (`authorization.2`), so the design never relies on it.
   - All eight states (`frontend.4`). For a record from another tenant, the No permission state is the not-found page, never a forbidden message (`tenancy.9`). A state that can't occur says "N/A" and why.
7. **Design the forms.** Give the field order, labels, input types, `autocomplete` values for personal data, required markers, help text, and a message for each validation rule, citing the `BR-n` where there is one. Say how a double submit is prevented (`frontend.6`). On error, the user's input is kept and focus moves to the first error (`frontend.5`).
8. **Write the copy.**
   - Write every string in full, in the voice recorded in `design-system.md`, using the glossary's terms.
   - Confirmation copy for a destructive action says what will be lost (`frontend.7`).
   - If the UI is localised, write whole sentences with named placeholders, so that each can be translated as one string (`coding-standards.11`).
   - Emails and notifications use only the current tenant's data, branding and recipients (`tenancy.16`).
9. **Say how each screen responds** at the breakpoints in `design-system.md`, for the browsers and devices in `known-constraints.md`: what moves, stacks, collapses or hides.
10. **Write the accessibility notes** for each screen, to the recorded target (WCAG 2.2 AA by default). Then go through the [accessibility checklist](../../checklists/accessibility.md) as a pre-check: for each item the design decides, such as headings and landmarks, labels, error handling, focus order, focus around modals and after submit, contrast and colour, announcements and motion, make sure `design.md` says how it is met. Items that can only be tested on a built screen are left to frontend-engineer and qa-engineer.
11. **Add new components only where nothing existing fits.** For each one, say why (`frontend.2`), and give its props, states and accessibility. List it under "Design system changes", so that it is recorded in `design-system.md` once built.
12. **Check and hand over.** Go through the template's "Checks before handoff", then the role's Done when list. Fix each gap, or record it as a `Q-n`. Hand over to the orchestrator, which logs it in `status.md` ([manage-work-item](../manage-work-item/SKILL.md)). engineering-planner plans from `design.md`, and the orchestrator checks it at G2.

**On the Bug track,** update only the flows and screens the fix changes, and list them under Scope in `design.md`.

## After G2

- If frontend-engineer can't build something as designed, they raise a `Q-n` rather than change the design. Answer it through the orchestrator and update `design.md`; the orchestrator logs the change in `status.md`.
- Each item under "Design system changes" that was built is recorded in `design-system.md` on the work item's branch, before review, so that it is reviewed with the code (feature-development step 9, [fill-context](../fill-context/SKILL.md), `documentation.8`).

## Handoff check

Walk the proposed flow as each affected role. Trace entry, success, denial and recovery to the permissions matrix and screen states. Flag any state the frontend engineer would have to invent.

## Related skills

- [Design diagrams](../design-diagrams/SKILL.md) for selecting and checking applicable visual models.

- [survey-laravel-project](../survey-laravel-project/SKILL.md): the stack, before surveying the UI.
- [fill-template](../fill-template/SKILL.md): saving and filling in `design.md`.
- [run-checklist](../run-checklist/SKILL.md): when the accessibility check is recorded as a checklist result.
- [fill-context](../fill-context/SKILL.md): recording design system changes in `design-system.md`.
