---
name: frontend-review
description: Checks UI changes - the recorded stack and shared components, every designed state, forms and double submits, frontend security in Blade, Livewire and Inertia, localisation, frontend performance, Filament panels, and the match with design.md.
used_by: [code-reviewer, frontend-engineer, ui-ux-designer, qa-engineer]
used_in: Code review of UI changes; frontend-engineer's own check before handing over
---

# Frontend review

Checks that a UI change matches `design.md`, works in every state, and is safe and fast on the project's stack: Blade, Livewire, Inertia or Filament, as recorded. Accessibility has its own list: [accessibility.md](accessibility.md).

**When to use.** Every change to views, components, pages, CSS, JavaScript or Filament resources.

**How to use.**

- Mark every item Yes, No or N/A. An N/A needs a reason; for example, the project doesn't use Inertia.
- Yes means you saw the evidence yourself: the code, the running page, or the test. The author's report is not evidence.
- Every No is a finding (`CR-n`, `SEC-n` for security items, or `BUG-n` in QA), with the severity of the rule it breaks.
- Record the result in the review or report: `frontend-review: <a> yes, <b> N/A (items and reasons), <c> no (finding IDs)`.

## Checklist

### Stack and components

- [ ] **1.** Only the recorded stack is used. A new framework or UI library has an ADR (`frontend.1`).
- [ ] **2.** Existing layouts and components are reused, as listed in `.agents/context/design-system.md`. A new reusable element is a documented component, added to that file's catalogue (`frontend.2`).
- [ ] **3.** Links use named routes, never hard-coded URLs (`frontend.3`).
- [ ] **4.** Lint, format and type-check scripts pass (`coding-standards.3`).

### Matches the design

- [ ] **5.** Every screen implements every state in `design.md`: loading, empty, populated, partial, validation error, server error, no permission, success (`frontend.4`).
- [ ] **6.** Copy, components and responsive behaviour match `design.md`. Record deviations in `implementation.md`. For Figma work check the [comparison](../skills/design-ui/SKILL.md#build-and-compare) for every approved frame and repeat `--review` on this head. Hold G4 on any gap (`frontend.18`).

### Forms and actions

- [ ] **7.** Server-side validation decides. Errors show next to their fields, input is kept, and focus moves to the first error (`frontend.5`).
- [ ] **8.** A submit can't be sent twice while one is in progress (`frontend.6`).
- [ ] **9.** Destructive actions ask for confirmation, with the copy from `design.md` (`frontend.7`).

### Security

- [ ] **10.** Output is escaped. Raw HTML appears only when sanitised, with a comment saying where (`frontend.9`).
- [ ] **11.** Data reaches JavaScript only through `Js::from()` or `@js` (`frontend.10`).
- [ ] **12.** No secrets or private data in bundles or `VITE_` variables (`frontend.11`, `realtime.11`).
- [ ] **13.** Livewire actions authorize and validate, protected properties are locked, and public properties hold no sensitive models or large collections (`frontend.12`).
- [ ] **14.** Inertia props carry only what the page needs, with no hidden attributes (`frontend.13`, `authorization.11`).
- [ ] **15.** Hiding a button or field is backed by a server-side check (`authorization.2`).

### Localisation

- [ ] **16.** If the UI is localised:
  - strings go through translations (`frontend.14`, `coding-standards.11`);
  - dates, numbers and money are formatted for the locale;
  - times are converted from UTC.

### Performance

- [ ] **17.** Page data is loaded by its controller or component, with eager loading. No queries run in views or loops (`frontend.15`, `performance.7`).
- [ ] **18.** Images are sized, compressed and lazy-loaded below the fold. Heavy pages split code (`frontend.16`).
- [ ] **19.** Livewire:
  - public properties are small;
  - derived data uses computed properties;
  - `.live` is used only where needed, and debounced (`frontend.17`);
  - heavy components load lazily (`performance.13`).

### Filament (when the change touches panels)

- [ ] **20.** Actions are authorized when they run, not only hidden (`filament.6`). Custom pages and widgets check access (`filament.7`).
- [ ] **21.** Closures call module actions for business operations (`filament.11`).
- [ ] **22.** Tables paginate, eager-load, and search and sort on indexed columns (`filament.13`). Uploads set disk, visibility, types, size and a tenant directory (`filament.14`).
- [ ] **23.** Styling uses a Filament theme, not vendor CSS overrides (`filament.17`). Code matches the installed major version (`filament.1`).

## Related

- Rules: `frontend.md`, `filament.md`
- Checklists: [accessibility.md](accessibility.md), [tenant-isolation.md](tenant-isolation.md), [performance-review.md](performance-review.md)
- Role: `.agents/roles/frontend-engineer.md`
