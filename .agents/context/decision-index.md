---
name: decision-index
description: Every accepted architecture decision record (ADR), with its status - accepted, superseded or deprecated - when and by whom it was decided, and the context files it changed.
status: template
maintained_by: [software-architect]
last_updated: <YYYY-MM-DD>, <work-item>
---

# Decision index

The list of architecture decisions this project has accepted. Before proposing a structural change, software-architect checks here for an existing decision ([architecture-design](../workflows/architecture-design.md), step 2). Each ADR itself lives in the work item that made it.

Use the durable ADR path from documentation-index.md for each entry. Retain the work item ID for attribution.

## How to fill it in

- While `status` is `template`, the index is empty and nothing is decided.
- [project-initialization](../workflows/project-initialization.md) lists any decisions already recorded in the repository, and the ADRs its own step 4 accepts. After that, every accepted ADR is added in the same change that accepts it (`documentation.4`). Set `status` to `draft` when it is filled in, and to `approved` when the user approves it.
- Keep the durable link alongside the identifier. The identifier alone cannot retrieve the decision without the working record.
- Refer to an ADR as `<work-item>/ADR-n`, unless [documentation-index.md](documentation-index.md) records a different place and numbering for ADRs.
- Status is Accepted, Superseded by `<work-item>/ADR-n`, or Deprecated. Never edit an accepted ADR to reverse it; write a new one that supersedes it (`architecture.13`), and update both rows.
- Update `last_updated` with each change.

## Decisions

Newest first.

| ADR | Durable link | Title | Status | Decided on | Decided by | Context files changed |
| --- | --- | --- | --- | --- | --- | --- |
| <`<work-item>/ADR-n`> | <canonical ADR> | <title> | <Accepted, Superseded by `<work-item>/ADR-n`, or Deprecated> | <YYYY-MM-DD> | <the user, or the orchestrator (architecture-design step 6)> | <files> |

## Decisions made before this index

Decisions that were already in effect when the project started using these agents, but were never written as ADRs. Each one stays here until an ADR records it.

| Decision | Where it shows | Source |
| --- | --- | --- |
| <decision> | <files, or "agreed but not yet in the code"> | <source> |
