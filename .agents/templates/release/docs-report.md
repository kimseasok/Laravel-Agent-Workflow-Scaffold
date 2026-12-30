---
name: docs-report
description: Record of the documentation a change needed - the audiences affected, every document changed, the context files updated, the changelog entry drafted, every command and example run, and the gaps left. Filled in as docs.md.
filled_by: [technical-writer]
output: docs.md
---

# Docs report

Shows that the documentation matches the code as shipped, for every audience the change affects. Gate G6 checks it before release.

**When to use.** Every work item that changes setup, environment variables, commands, APIs, events, permissions, operations or user-facing behaviour (`documentation.1`). On the Bug track, a fix users will notice needs at least the changelog entry.

**Save as.** `docs.md` in the work item folder. The documents themselves change in the project, in the same change as the code; this file records what changed.

**How to fill it in.**

- Copy the block below into the file named in **Save as**, and replace every `<placeholder>`.
- Keep every heading. If a section does not apply, write "None" and say why. An audience that isn't affected says why.
- Write from the code as shipped, not from the plan. Run every command, and try every example, before recording it (`documentation.9`).
- Where the documents live comes from `.agents/context/documentation-index.md`, and the changelog format from there too.
- Never put secrets, real credentials or real personal data in a document or an example (`documentation.14`).

## Template

````markdown
# Docs: <title>

- Work item: <YYYYMMDD-slug>
- Written from: <commit or branch the docs describe>

## Audiences affected
| Audience | Affected? | Why |
| --- | --- | --- |
| Developers | Yes / No | <setup, conventions, architecture notes> |
| API consumers | Yes / No | <endpoints, fields, errors, rate limits> |
| Operators | Yes / No | <runbooks, env vars, queues, scheduled tasks> |
| End users | Yes / No | <help pages; in-app copy comes from design.md> |

## Documentation impact check

- <topics compared against the actual change, including surprises and reasons for unchanged or excluded destinations. Return results to the orchestrator for status.md>
- <revision range and check result when available, remaining blockers and owner>

## Changed documents
| File | Audience | Change |
| --- | --- | --- |
| <path> | <audience> | <what changed> |

## Context files updated
| File | Change | Rule |
| --- | --- | --- |
| <.agents/context/ file, or None> | <what changed> | `documentation.8` |

## Changelog entry (draft)
<The entry, in user language and the recorded format, under Unreleased. If the project keeps no changelog, the draft here is for release-manager.>

## Commands and examples verified
| Command or example | Where documented | Result |
| --- | --- | --- |
| <command> | <file> | <output, or "works as documented"> |

## Writing checks
| Document and revision | Reader and task | Edits and facts checked | Warning disposition or manual checks | Independent review reference or pending |
| --- | --- | --- | --- | --- |
| <path and revision> | <who needs to do what> | <what changed and why> | <command, result, fixes or reasons to retain wording> | <review or pending> |

## Known gaps
- <documentation still missing, with the work item or Q-n that covers it, or None>
````

## Checks before handoff

- The author completed [write-documentation](../../skills/write-documentation/SKILL.md) and identified the question or task for independent review.
- Every affected audience's documents are updated, in the same change as the code.
- Every documented command and example was run, with its result recorded.
- The changelog entry is drafted, if users or API consumers will notice the change.
- Required changes cannot be deferred to Known gaps. Confirm that the actual documents and the impact rows agree.
- Every changed fact in `.agents/context/` is updated (`documentation.8`).
- New alerts, scheduled tasks and queues have runbooks (`documentation.6`).

## Related

- Role: `.agents/roles/technical-writer.md`
- Checklist: [documentation-review](../../checklists/documentation-review.md)
- Context: `.agents/context/documentation-index.md`
- Templates: [release-notes.md](release-notes.md), [go-no-go-report.md](go-no-go-report.md)
- Rules: `documentation.md`
