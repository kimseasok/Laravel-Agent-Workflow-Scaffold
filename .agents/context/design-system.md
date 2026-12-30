---
name: design-system
description: What the UI is built from - where the brand and design tokens are defined, the layouts and breakpoints, the shared component catalogue, UI patterns, icons, voice and tone for copy, email and admin panel styling, and per-tenant branding. ui-ux-designer designs from it, and frontend-engineer builds from it.
status: template
maintained_by: [ui-ux-designer, frontend-engineer]
last_updated: <YYYY-MM-DD>, <work-item>
---

# Design system

The brand, tokens, layouts, components, patterns and voice the UI is built from. ui-ux-designer designs from this file, so that a design reuses what exists. frontend-engineer builds from it (`frontend.2`), and code-reviewer and qa-engineer check changes against it.

This file records where each thing is defined and how it is used. The values themselves, such as colours or spacing, stay in the code or the design source it points to, so that they are never copied here and can't drift apart.

## How to fill it in

- While `status` is `template`, nothing in this file is decided. Agents treat every entry as unknown, and raise a `Q-n` instead of choosing.
- [project-initialization](../workflows/project-initialization.md) fills this file in. For an existing app, read each entry from the code and cite the file: the CSS framework's configuration, the layouts, the component folders. Brand and voice usually come from the user or from brand guidelines. Set `status` to `draft` when it is filled in, and to `approved` when the user approves it.
- Cite a repository file, a durable ADR link from [decision-index.md](decision-index.md), the user's decision (`User, <YYYY-MM-DD>, <work-item>`) or a design source. Give the location of the design file, brand guidelines or component catalogue.
- A value nobody has decided is `Open: <work-item>/Q-n`. An entry that doesn't apply is `N/A: <reason>`, for example "N/A: no Filament panels". Never guess a value.
- Other context files hold the related decisions; don't repeat them here:
  - the CSS framework and version, and the component library: [technology-stack.md](technology-stack.md);
  - supported browsers and devices, and the accessibility target: [known-constraints.md](known-constraints.md);
  - whether the UI is localised, and the locales: [product-context.md](product-context.md);
  - domain terms used in copy: [domain-glossary.md](domain-glossary.md).
- The Rules column names the rule files that depend on each entry, in `.agents/rules/`.
- When a layout, shared component, pattern, token group or voice guideline is added or changed, update this file in the same change (`documentation.8`), and update `last_updated`.
- Link to design sources by their location. Never put access tokens or private share keys in a link (`git.5`), and never use real personal data in examples.

## Sources

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| Where the design system is defined: a design file, brand guidelines, a component catalogue (for example Storybook), or only the code | <value> | <source> | `frontend` |
| UI design mode | <value> | <source> | `frontend` |
| Who approves changes to the brand or the design system | <value> | <source> | `frontend` |

## Visual design agreement

Choose the mode with the user at setup. Use the exact value in Sources. For a project using Figma before development, recommend `figma-required`. Choose `figma-reference` for a supplied, read-only file or `specification-only` for written designs. Missing access never selects a different mode. For a later change record the user's decision through the project decision process and revisit affected plans.

For either Figma mode, use the design system source above to identify the authorized library or project and its safe location. Record token mappings and who can approve reuse or changes. Keep feature-specific frames and approved revisions in the project's [design documentation](documentation-index.md) and point to them from the work item. Never store credentials or private share links.

## Brand

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| The product name as written in the UI, and where the logo files live | <value> | <source> | `frontend` |
| Per-tenant branding: what a tenant can change (for example logo, colours, email sender name), and where those settings are stored | <value, or "N/A: one brand for every tenant"> | <source> | `tenancy`, `frontend` |

## Design tokens

Where each group of tokens is defined: a file and the part of it, or a design source. For Tailwind CSS, that is usually `tailwind.config.*`, or the `@theme` block in the main CSS file in version 4. Check which the project uses.

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| Colours, including the semantic ones (for example primary, success, warning, danger and focus) | <value> | <source> | `frontend` |
| Colour pairs checked for contrast against the accessibility target, and where that check is recorded | <value> | <source> | `frontend` |
| Typography: fonts, sizes and weights, and how fonts are loaded | <value> | <source> | `frontend` |
| Spacing, sizing, radius and shadow scales | <value> | <source> | `frontend` |
| Dark mode: whether it is supported, and how it is switched | <value> | <source> | `frontend` |
| Motion: durations and easing, and how reduced-motion settings are respected (`frontend.8`) | <value> | <source> | `frontend` |

## Layouts and breakpoints

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| The breakpoints the UI is designed for, with their names and widths | <value> | <source> | `frontend` |

### Layouts

The page layouts screens are built on. The path is the source.

| Layout | Used for | Where it lives | Area |
| --- | --- | --- | --- |
| <for example "app layout"> | <for example "signed-in pages in a tenant"> | <path, for example a Blade layout component or an Inertia layout> | <Tenant / Central / Guest> |

## Component catalogue

The shared components a design reuses first (`frontend.2`). If the project keeps its catalogue elsewhere, such as in Storybook, name it under Sources and list here only what that catalogue doesn't cover. Add a new reusable component in the same change that builds it.

| Component | Use for | Where it lives | Variants and states | Accessibility notes |
| --- | --- | --- | --- | --- |
| <for example `<x-button>`> | <purpose> | <path> | <variants; disabled and loading states> | <keyboard behaviour, ARIA> |

## UI patterns

How the UI handles situations that recur. A design follows these, or records why it doesn't. Name the component or an example screen for each.

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| Form validation errors: where they appear, any summary, and where focus goes (`frontend.5`) | <value> | <source> | `frontend` |
| Required and optional field markers | <value> | <source> | `frontend` |
| Tables and lists: pagination, sorting, filtering and bulk actions | <value> | <source> | `frontend` |
| Empty states | <value> | <source> | `frontend` |
| Loading: skeletons, spinners, disabled controls | <value> | <source> | `frontend` |
| Confirming destructive actions (`frontend.7`) | <value> | <source> | `frontend` |
| Flash messages and toasts, and how screen readers are told about them | <value> | <source> | `frontend` |
| Modals and slide-overs: when each is used, and how focus is handled | <value> | <source> | `frontend` |
| Error pages: forbidden (403), not found (404), expired session (419), too many requests (429), server error (500) and maintenance (503) | <value> | <source> | `frontend` |
| How dates, numbers and money are displayed, in the user's locale and timezone (`frontend.14`) | <value> | <source> | `frontend` |

## Icons and images

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| Icon set, and how icons are included | <value> | <source> | `frontend` |
| Images: sizes, formats, and where the app's own images live (`frontend.16`) | <value> | <source> | `frontend` |

## Voice and tone

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| Voice and tone, for example plain, direct, and addressing the user as "you" | <value> | <source> | `frontend` |
| Capitalisation of headings, buttons and labels, for example sentence case | <value> | <source> | `frontend` |
| Words to use and avoid. Domain terms come from domain-glossary.md | <value> | <source> | `frontend` |
| How error messages are written, for example what happened and how to fix it | <value> | <source> | `frontend` |
| How translation keys are named, if the UI is localised (`coding-standards.11`) | <value, or "N/A: not localised"> | <source> | `coding-standards`, `frontend` |

## Emails and admin panels

| Decision | Value | Source | Rules |
| --- | --- | --- | --- |
| Email layout and styling: the mail views or theme used, and where they live. They carry only the current tenant's branding (`tenancy.16`) | <value> | <source> | `tenancy`, `frontend` |
| Filament theme: the default theme or a custom one built with Vite (`filament.17`), where it lives, and whether it shares the customer-facing tokens | <value, or "N/A: no Filament panels"> | <source> | `filament` |
