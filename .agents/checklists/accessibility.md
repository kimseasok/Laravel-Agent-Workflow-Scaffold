---
name: accessibility
description: Checks that a screen meets the recorded accessibility target (WCAG 2.2 AA by default) - structure and semantics, forms and errors, keyboard and focus, visual contrast and sizing, dynamic content and motion, custom components - with how to test each.
used_by: [ui-ux-designer, frontend-engineer, qa-engineer, code-reviewer]
used_in: Design review; frontend-engineer's own check; code review of UI changes; QA acceptance and qa-audit
---

# Accessibility

Checks a screen against the accessibility target recorded in `.agents/context/known-constraints.md`. The default target is WCAG 2.2 level AA. The criterion numbers below refer to WCAG 2.2. If a different target is recorded, use its criteria instead. A failure that blocks a task is High (`frontend.8`).

**When to use.**

- ui-ux-designer, when writing accessibility notes in `design.md`.
- frontend-engineer, before handing over.
- code-reviewer and qa-engineer, for every changed screen.

**How to use.**

- Mark every item Yes, No or N/A. An N/A needs a reason; for example, the screen has no form.
- Yes means you tested it, as the methods below describe. An automated scanner alone is not enough; it misses most keyboard and screen reader problems.
- Every No is a finding (`CR-n` in review, `BUG-n` in QA), with its severity: High when it blocks a task (`frontend.8`).
- Record the result in the review or report: `accessibility: <a> yes, <b> N/A (items and reasons), <c> no (finding IDs)`, with the screens and browsers tested.

**Test methods.**

- Use the screen with the keyboard only.
- Use it with a screen reader: VoiceOver on macOS, or NVDA on Windows.
- Zoom to 200% and 400%.
- Run an automated scanner, if the project has one.
- Turn on the operating system's reduced-motion setting.

## Checklist

### Structure and meaning

- [ ] **1.** The page has a unique, descriptive title, and the language is set on `<html>` (2.4.2, 3.1.1).
- [ ] **2.** Headings, lists, tables and landmarks are real HTML elements, in a logical order (1.3.1, 2.4.6).
- [ ] **3.** A skip link, or landmarks, let keyboard users bypass repeated navigation (2.4.1).
- [ ] **4.** Images have alt text that serves the same purpose; decorative images have an empty `alt` (1.1.1).
- [ ] **5.** Controls are real buttons and links, not clickable `div`s (4.1.2).

### Forms and errors

- [ ] **6.** Every input has a visible label bound to it, and instructions where needed (1.3.1, 3.3.2).
- [ ] **7.** Errors are described in text, linked to their field, and focus moves to the first error (3.3.1, `frontend.5`). Where possible, the message says how to fix it (3.3.3).
- [ ] **8.** Personal data fields use the right `autocomplete` values (1.3.5).
- [ ] **9.** Users aren't asked to re-enter information they already gave in the same process (3.3.7).
- [ ] **10.** Sign-in needs no memory or puzzle test: paste and password managers work (3.3.8).
- [ ] **11.** Submissions with legal, financial or data effects can be reviewed, corrected or reversed before they are final (3.3.4, `frontend.7`).
- [ ] **12.** Changing a field doesn't unexpectedly submit the form or move the user elsewhere (3.2.2).

### Keyboard and focus

- [ ] **13.** Everything works with the keyboard alone, with no keyboard traps (2.1.1, 2.1.2).
- [ ] **14.** Focus is always visible (2.4.7), and isn't hidden by sticky headers or footers (2.4.11).
- [ ] **15.** Focus order follows the meaning of the page (2.4.3).
- [ ] **16.** Modals take focus when they open, keep it while open, and return it when they close. After a submit, focus goes somewhere sensible (`frontend.8`).

### Visual

- [ ] **17.** Text contrast is at least 4.5:1, or 3:1 for large text (1.4.3).
- [ ] **18.** Icons, control borders and focus indicators have at least 3:1 contrast (1.4.11).
- [ ] **19.** Colour is never the only way information is shown, for example in statuses, errors and charts (1.4.1).
- [ ] **20.** Content works at 200% text size, and reflows without horizontal scrolling at 320 CSS pixels wide (1.4.4, 1.4.10).
- [ ] **21.** Click and touch targets are at least 24 by 24 CSS pixels, or spaced as WCAG allows (2.5.8).

### Dynamic content and time

- [ ] **22.** Status messages, toasts and content loaded asynchronously are announced through live regions (4.1.3, `frontend.8`). This includes Livewire updates and realtime updates.
- [ ] **23.** Animations respect the reduced-motion setting (`frontend.8`).
- [ ] **24.** Users are warned before a session or form times out, and can extend it, unless the time limit is essential (2.2.1).

### Custom components

- [ ] **25.** Custom widgets (menus, tabs, comboboxes, date pickers) expose the right name, role and state to assistive technology, and follow the expected keyboard pattern (4.1.2).
- [ ] **26.** For Filament and other component libraries, the rendered output was checked; using the library is not assumed to make it accessible.

## Related

- Rule: `frontend.8`
- Checklists: [frontend-review.md](frontend-review.md)
- Template: `.agents/templates/qa/test-case.md`
