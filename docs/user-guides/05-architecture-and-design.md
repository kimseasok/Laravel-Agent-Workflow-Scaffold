[Tutorial home](README.md)  /  Chapter 05  /  [Troubleshooting](troubleshooting.md)

# Choose the smallest design step you need

Start after [setup](04-project-initialization.md). Before requesting a design, find out how the project handles products today. An architecture decision record (ADR) explains a choice, its alternatives and its consequences.

## Check what already exists

**Agent message** · Read-only orientation

```text
Read AGENTS.md. In this project, which module owns products and who
may publish them? Check the domain map, decisions, code and tests.
Cite what you found, flag missing pieces and recommend the next prompt.
Do not change files, create a work item or implement anything.
```

| What you learn | What to do |
| --- | --- |
| Catalog already owns products and permissions are clear | Skip directly to [planning work](06-backlog-and-sprints.md) or [planning a feature](07-planning-a-feature.md) |
| Ownership or another project-wide decision is unresolved | Ask for an architecture decision below |
| The project needs a new Catalog module | Agree the boundary, then use the module route below |

## When a decision affects several features

**Agent message** · [Design architecture](../../.agents/prompts/design-architecture.md)

```text
Read AGENTS.md. Follow the full Prompt in .agents/prompts/design-architecture.md.
Decision: Where should the rule for public product visibility live?
Scope: One concern, shared between the catalog and storefront.
Known constraints: Respect existing store isolation and approved technology.
Compare options, show who owns the rule and identify the denied paths.
Do not add packages or implement a feature. Bring project decisions to me.
```

> **Agent** — A storefront filter could hide drafts on the listing. Who checks a direct product link?
>
> **You** — Compare that option with a shared catalog rule. Show how each handles both reads.

Look for `architecture-design.md` with the alternatives and proposed ADR. You decide a change to recorded policy, a new runtime dependency, spending or an irreversible choice. Check that accepted decisions appear in the decision index and have an accessible permanent source. If only one option appears, ask what was ruled out and why.

## When the catalog does not exist

[Implement module](../../.agents/prompts/implement-module.md) can build and merge a skeleton. Choose it only when you want that work. To discuss the boundary without building, use the architecture prompt above.

**Agent message** · For a separately authorized new module

```text
Read AGENTS.md. Follow the full Prompt in .agents/prompts/implement-module.md.
Name: Catalog
Purpose: Own the store's products and access to their public details.
Priority: Product cards and visibility first, scheduled publishing later.
Product background: Use the approved product brief in the documentation index.
Ask me to approve module scope and the module decision. Build only the
approved skeleton. Return the individual features for later planning.
```

Expect registration, a public interface, boundary tests, a module guide and updated project maps. Confirm the review and merge before relying on the skeleton. It still needs a release. Inspect the actual files before assuming it includes product tables or working screens.

## Which pictures help?

Use the [visual modeling rules](../../.agents/rules/visual-modeling.md#rules) for every affected view. Several roles can call for a use case view. A new boundary calls for a component view. A schema change calls for an entity relationship diagram. A lifecycle change needs a state diagram, as in [the visibility example](07-planning-a-feature.md#what-can-change-state).

Ask for strict UML explicitly when required. The [diagram skill](../../.agents/skills/design-diagrams/SKILL.md) distinguishes formal UML from informal flowcharts. Check editable sources, rendered SVG and PNG and independent visual review. Request corrections for clipped text, missing denials or an arrow that contradicts a business rule.

**Next** · [Organize the backlog](06-backlog-and-sprints.md) or [plan one feature directly](07-planning-a-feature.md)
