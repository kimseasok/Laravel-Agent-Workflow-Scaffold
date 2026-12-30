---
name: ui-design
description: UI and UX design of a change - the existing UI it reuses, user flows, screens with every state, forms, new components, copy, responsive behaviour and accessibility notes. Filled in as the work item's design.md, which frontend-engineer builds from and qa-engineer checks against.
filled_by: [ui-ux-designer]
output: design.md
---

# UI design

Says how users move through the change and what every screen shows in every state, so that frontend-engineer can build it without inventing behaviour, and qa-engineer can check the result against it. The orchestrator checks it at gate G2, together with `architecture.md` and `tasks.md`.

**When to use.**

- Feature work items that change the UI: after G1, in parallel with software-architect's [technical design](../architecture/technical-design.md).
- Bug work items whose fix changes what users see or do. Update only the flows and screens the fix changes, and list them under Scope.

**Save as.** `design.md` in the work item folder. engineering-planner, frontend-engineer, test-engineer, qa-engineer, code-reviewer and technical-writer read it under that name, and the G2 check looks for it.

**How to fill it in.**

- Copy the block below into the file named in **Save as**, and replace every `<placeholder>`.
- Keep every heading. If a section does not apply, write "None" and say why.
- Don't guess. A fact you can't confirm from the request, the code, the work item or `.agents/context/` becomes a `Q-n` in `status.md`.
- Use the IDs and severity scale in `.agents/roles/orchestrator.md`, and cite rules by ID, for example `frontend.7`.
- Follow [visual approval](../../skills/design-ui/SKILL.md#visual-approval). In specification-only mode keep only Mode under Visual handoff. In Figma modes give a safe file alias, stable revision, designer alias and prototype entry frame. Use `single-screen` only for one screen without a prototype. Check its states directly. Mark the completed design `Ready for G2` or `Ready for fix` before fingerprinting. Use plain cells with one unique frame per visual target. Give additional ACs, prototype entries and shared states in the screen notes.
- **Start from what exists.** Reuse the layouts, components and patterns recorded in `.agents/context/design-system.md`, or found in the code. A new component says why no existing one fits (`frontend.2`).
- **Actions come from the permissions matrix** in `requirements.md`. Hiding an action only changes what is shown; the server still enforces the rule (`authorization.2`).
- **Every screen lists all eight states** (`frontend.4`). A state that can't occur on a screen says "N/A" and why, for example "N/A: the page has no data to load".
- **A record from another tenant looks like a record that doesn't exist.** Its No permission state is the not-found page (404), never a forbidden message (`tenancy.9`).
- **Write the copy in full,** in the voice recorded in `design-system.md`, using the terms in `.agents/context/domain-glossary.md`. If the UI is localised, write whole sentences with named placeholders, so that each string can be translated as a unit (`coding-standards.11`).
- **Responsive notes use the breakpoints** recorded in `design-system.md`, for the browsers and devices in `.agents/context/known-constraints.md`.
- **Accessibility notes meet the recorded target,** WCAG 2.2 AA unless `known-constraints.md` says otherwise. Use the [accessibility checklist](../../checklists/accessibility.md) as a pre-check of what the design decides.
- Keep real personal data out of examples and wireframes. Use made-up names and values.

## Template

````markdown
# Design: <title>

- Work item: <YYYYMMDD-slug>
- Status: Draft | Ready for G2 | Passed G2 on <YYYY-MM-DD> | Ready for fix
- Scope: <the whole change | only the flows and screens the fix changes, listed>
- Inputs: requirements.md (<US-n list>, permissions matrix), architecture.md, .agents/context/design-system.md
- Design system: <approved | draft, with open entries raised as Q-n | template, with gaps raised as Q-n>

## Existing UI reused
| Element | Kind | Where it lives | Used on |
| --- | --- | --- | --- |
| <name> | Layout / Component / Pattern | <path, or the design-system.md entry> | <screens> |

## Flows
### Flow 1: <name> (<US-n>)
- Entry point: <where the user starts, and in which role>
- Steps:
  1. <step> (<AC-n>)
- Decision points: <condition → which branch>
- Exits: <success end; cancel>
- Failure paths: <validation error, server error, no permission, conflict → what the user sees>

## User flow diagram
<Connect the routes in the journey. Cite the story and describe permission checks, errors and recovery alongside the screen detail. For each view, give a title, current or proposed status, editable source or stable reference, text explanation and local validation evidence with tool version and revision or digest. Group excluded views with reasons.>

## Screen inventory
| Screen | Route name and path | New or changed | Area | Flows |
| --- | --- | --- | --- | --- |
| <screen> | <route name, path> | New / Changed | Tenant / Central | <Flow n> |

## Visual handoff

- Mode: <figma-required, figma-reference or specification-only>
- File: <external:safe-file-alias>
- Revision: <stable version or snapshot ID>
- Designer: <safe alias>
- Prototype start: <mapped frame ID or single-screen>

| Screen | Criterion | Width | State | Frame |
| --- | --- | --- | --- | --- |
| <exact inventory name> | <AC-n or BUG-n> | <CSS pixels as an integer> | <state> | <node ID such as 12:34> |

## Screens
### <Screen name> (<route name>)
- Purpose: <what the user does here>
- Wireframe:

  ```text
  <text wireframe>
  ```

- Visual references: <approved frame links or safe references, flows, interactions, state coverage, token and component mappings, or specification only>
- Components: <existing component and its path> | New: <name, see New components>
- Data shown: <field, its source (model attribute, or API or prop field in architecture.md), display format>
- Actions and who sees them:

| Action | Roles that see it | Confirmation | Result |
| --- | --- | --- | --- |
| <action> | <roles, from the permissions matrix> | <None, or the confirmation copy for a destructive action (`frontend.7`)> | <what happens, and where the user lands> |

- States:

| State | What the user sees | Copy |
| --- | --- | --- |
| Loading | <skeleton, spinner, disabled controls> | <text, if any> |
| Empty | <no records yet; no results for a filter> | <text, and the next action offered> |
| Populated | <the normal view> | |
| Partial | <some data failed to load or is still arriving, or a list is cut off> | <text> |
| Validation error | <errors beside their fields, input kept, focus on the first error (`frontend.5`)> | <messages: see Forms> |
| Server error | <what is shown, and whether the user's input is kept> | <text> |
| No permission | <forbidden view, or not found for another tenant's record (`tenancy.9`)> | <text> |
| Success | <flash message, redirect or inline confirmation> | <text> |

- Responsive: <what moves, stacks, collapses or hides at each breakpoint in design-system.md>
- Accessibility: <keyboard path and focus order; focus when a modal opens and closes, and after submit; labels and ARIA for custom controls; announcements for content that updates asynchronously; contrast, and never colour alone; reduced motion>

## Forms
### <Form name> (<screen>)
| Order | Field | Label | Input type and `autocomplete` | Required | Help text | Validation messages |
| --- | --- | --- | --- | --- | --- | --- |
| 1 | <field> | <label> | <type; autocomplete value, if personal data> | Yes / No | <text, or None> | <rule, citing BR-n if any → message> |

- While submitting: <how the submit control is disabled, or the action protected against a double submit (`frontend.6`)>
- On error: the user's input is kept, and focus moves to the first error (`frontend.5`)
- On success: <where the user goes, and what they see>

## New components
| Component | Purpose | Why no existing one fits | Props or inputs | States | Accessibility |
| --- | --- | --- | --- | --- | --- |
| <name> | <purpose> | <reason (`frontend.2`)> | <props> | <states> | <role, keyboard behaviour, ARIA> |

## Copy
Every user-facing string, in the voice recorded in design-system.md, using the terms in domain-glossary.md.

| Location | Text | Notes |
| --- | --- | --- |
| <screen and element; translation key, if the UI is localised> | <text> | <placeholders, plural forms> |

## Notifications and emails
<Each email, in-app notification or toast this change sends: when it is sent, to whom, and its copy. Emails and notifications use only the current tenant's data, branding and recipients (`tenancy.16`). Write "None" if there are none.>

## Design system changes
<Components, patterns or tokens this design adds or changes, to be recorded in .agents/context/design-system.md once they are built. Write "None" if there are none.>

## Open questions
- <Q-n: the question, as recorded in status.md>
````

## Checks before handoff

- Check the applicable views, traceability and specific exclusions against [visual modeling](../../rules/visual-modeling.md). Report missing syntax evidence.

- Confirm the project mode and return the source revision and frame coverage for independent review where applicable (`frontend.18`).
- Every story with a UI (`US-n`) has a flow, and every flow names its stories.
- Every screen in the inventory has a section, with all eight states filled in, or "N/A" and why.
- Every action matches the permissions matrix in `requirements.md`.
- Every destructive action has its confirmation copy (`frontend.7`).
- All user-facing copy is written. Nothing says "TBD"; anything undecided is a `Q-n`.
- Every screen has responsive and accessibility notes.
- Every new component says why no existing one fits.
- The data each screen shows matches what `architecture.md` provides. Any mismatch is a `Q-n`.
- Every open question is in `status.md`.

## Related

- [Diagram review](../../checklists/diagram-review.md) and [design diagrams](../../skills/design-diagrams/SKILL.md).

- Role: `.agents/roles/ui-ux-designer.md`. frontend-engineer builds from this document, and qa-engineer checks against it
- Skill: [design-ui](../../skills/design-ui/SKILL.md)
- Context: `.agents/context/design-system.md`, `.agents/context/known-constraints.md`, `.agents/context/domain-glossary.md`
- Checklists: [accessibility](../../checklists/accessibility.md), [frontend-review](../../checklists/frontend-review.md), [definition-of-ready](../../checklists/definition-of-ready.md) (item 11)
- Rules: `frontend.md`, `authorization.2`, `tenancy.9`, `tenancy.16`, `coding-standards.11`
- Templates: [feature-specification.md](../product/feature-specification.md), [technical-design.md](../architecture/technical-design.md), [implementation-plan.md](../engineering/implementation-plan.md)
