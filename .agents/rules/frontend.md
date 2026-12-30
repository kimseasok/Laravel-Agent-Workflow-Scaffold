---
name: frontend
description: How UI design is approved and implemented - Figma and written specifications, one recorded stack, shared components, complete states, accessibility, frontend security, forms, localisation and frontend performance.
applies_to: [orchestrator, engineering-planner, ui-ux-designer, frontend-engineer, backend-engineer, test-engineer, code-reviewer, security-reviewer, qa-engineer]
---

# Frontend

How the customer-facing interface is built. The Filament panels follow `filament.md`, as well as the rules here that apply to them.

**How to read these rules.**

- MUST and MUST NOT are mandatory; breaking one is a finding.
- SHOULD is the default; deviate only with a reason recorded in the work item's `status.md` or in an ADR.
- A rule with neither MUST nor SHOULD is a MUST.
- Cite a rule by its ID, for example `frontend.4`.
- These rules override the defaults in `.agents/roles/`.

**Severity of violations.** Medium by default. High for XSS risks, secrets in bundles, missing server-side authorization in Livewire actions, and accessibility failures that block a task.

## Project decisions

| Decision | Record in |
| --- | --- |
| The customer-facing stack: Blade, Livewire (version), or Inertia with Vue or React. (Filament panels use Livewire. Check the installed stack separately for the customer-facing interface.) | `.agents/context/technology-stack.md` |
| CSS framework and version; component library or design system, and where it lives | `.agents/context/technology-stack.md` |
| The design system's content: brand, design tokens, layouts and breakpoints, shared components, UI patterns, and voice and tone for copy | `.agents/context/design-system.md` |
| UI design mode for customer and admin screens | `.agents/context/design-system.md` |
| Supported browsers and devices | `.agents/context/known-constraints.md` |
| Accessibility target (the default is WCAG 2.2 AA) | `.agents/context/known-constraints.md` |
| Whether the UI is localised, and which locales | `.agents/context/product-context.md` |

## Rules

### Stack and components

- **frontend.1** The customer-facing UI MUST use only the recorded stack. Adding a second framework or a new UI library needs an ADR.
- **frontend.2** Reuse the existing layouts and components. A new reusable element becomes a documented component, not a copy-pasted fragment.
- **frontend.3** Link to routes by name (`route()`, or Ziggy if installed), never with hard-coded URLs.

### States and forms

- **frontend.4** Every screen MUST implement every state in `design.md` that can occur on it: loading, empty, populated, partial, validation error, server error, no permission and success. A state that can't occur is marked N/A in `design.md`, with the reason.
- **frontend.5** Server-side validation is authoritative; client-side validation is only a convenience. Show each error next to its field, keep the user's input, and move focus to the first error.
- **frontend.6** While a submit is in progress, the submit control MUST be disabled, or the action protected against a double submit.
- **frontend.7** A destructive action MUST ask for confirmation, using the copy in `design.md`.

### Accessibility

- **frontend.8** Meet the recorded accessibility target:
  - semantic HTML, and labels bound to inputs;
  - full keyboard operation, visible focus, and focus management for modals and after submit;
  - live regions for content that updates asynchronously;
  - sufficient contrast, and never colour alone to carry meaning;
  - respect for reduced-motion settings.

  *(High when a failure blocks a task.)*

### Security

- **frontend.9** Output MUST be escaped: `{{ }}` in Blade, and the framework's default binding in Vue and React. `{!! !!}`, `v-html` and `dangerouslySetInnerHTML` are allowed only for sanitised HTML, with a comment saying where it was sanitised. Markdown and user-supplied URLs follow `security.9`. *(High.)*
- **frontend.10** Data reaches JavaScript only through `Js::from()` or `@js`, never by string concatenation.
- **frontend.11** Bundles and `VITE_` variables MUST NOT contain secrets or private data; everything in them is public. *(High.)*
- **frontend.12** Livewire:
  - authorize and validate inside every public action;
  - lock properties the client must not change (`#[Locked]`, in Livewire 3 and later);
  - never keep sensitive models or large collections in public properties.

  *(High.)*
- **frontend.13** Inertia props are visible in the page source. Pass only what the page needs, shaped by Resources or arrays, and never hidden attributes.

### Localisation and formatting

- **frontend.14** If the UI is localised, every string goes through translations (`coding-standards.11`). Dates, numbers and money are formatted for the user's locale. Times are converted from UTC to the user's timezone (`database.11`).

### Performance

- **frontend.15** Data for a page MUST be loaded by its controller or component with eager loading (`database.14`), never queried inside Blade views or loops.
- **frontend.16** Images MUST be sized and compressed, and lazy-loaded below the fold. Heavy pages SHOULD split code. Assets are built by Vite with hashed file names, so they can be cached for a long time.
- **frontend.17** In Livewire, keep public properties small, use computed properties for derived data, and add `.live` to `wire:model` only where an immediate update is needed. Debounce it when you do.

### Design approval and delivery

- **frontend.18** Before building a feature UI or changing what users see or do in a bug fix, follow the [UI handoff](../skills/design-ui/SKILL.md#visual-approval). Confirm the recorded mode, including for Filament. Keep the [written specification](../templates/design/ui-design.md) in all modes.
  - `figma-required` requires editable Figma designs. Create or revise them only with permission. `figma-reference` uses supplied designs read-only. Both require a working prototype for multi-screen journeys, independent UX review and the user's explicit approval of the reviewed revision before G2 or the fix. Missing access, unverified evidence or a changed design blocks dependent work. Never silently switch modes.
  - `specification-only` uses the written specification and applicable local diagrams. No Figma call or visual approval is required unless the user requests it.
  - For both Figma modes recheck the approved source before building and at review. An independent reviewer MUST compare the rendered UI with the approved frames at the specified sizes and states on the reviewed commit. Missing evidence or a mismatch blocks G4. Repeat affected checks after changes.

## How to check

- `npm run build` and the configured lint and test scripts pass.
- Pages are checked in a browser at the supported widths, with a keyboard-only pass. Run an automated accessibility check where tooling exists.
- Search the diff for `{!!`, `v-html`, `dangerouslySetInnerHTML` and new `VITE_` variables, and justify each hit.
- Work through `.agents/checklists/frontend-review.md` and `.agents/checklists/accessibility.md`.

## Related

- Rules: `filament.md`, `realtime.md`, `authorization.md`, `security.md`, `performance.md`
- Checklists: `.agents/checklists/frontend-review.md`, `.agents/checklists/accessibility.md`
