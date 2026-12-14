---
name: change-impact-analysis
description: What a change to existing behaviour, structure or data will affect - modules, data, contracts, jobs, tenants, users and consumers - with evidence for every claim, compatibility during deploy, risks, required tests and a recommendation.
filled_by: [software-architect, engineering-planner]
output: change-impact-analysis.md
---

# Change impact analysis

Finds everything a change to existing code could affect before work starts, so that nothing breaks unnoticed. Every "not affected" needs evidence, just like every "affected".

**When to use.** Before planning a change to something that already shipped:

- a change request to existing behaviour;
- a refactor;
- a database change to existing tables;
- a change to a published API or event;
- a dependency upgrade.

software-architect writes it when the structure changes. Otherwise engineering-planner writes it.

**Save as.** `change-impact-analysis.md` in the work item folder.

**How to fill it in.**

- Copy the block below into the file named in **Save as**, and replace every `<placeholder>`.
- Keep every row of the Affected areas table.
- Don't guess. For each area, record how you checked: the search you ran, the files you read, the tests you found. "Probably not affected" is not an answer; check it or raise a `Q-n`.
- Use the IDs and severity scale in `.agents/roles/orchestrator.md`, and cite rules by ID, for example `api.11`.

## Template

````markdown
# Change impact analysis: <title>

- Work item: <YYYYMMDD-slug>
- Track: Feature | Bug | Refactor | Infra
- Change: <what changes, and why>

## Affected areas
| Area | Affected? | Details | How checked |
| --- | --- | --- | --- |
| Modules and their public APIs | Yes / No | | <search, files> |
| Database tables, migrations and models | | | |
| Existing data and backfills | | | |
| API endpoints and their consumers (`api.11`) | | | |
| Events and their consumers (`events.12`) | | | |
| Queued jobs already in the queue (old payloads) | | | |
| Scheduled tasks | | | |
| Realtime channels and payloads | | | |
| Filament resources and actions | | | |
| Screens and components | | | |
| Integrations and webhooks | | | |
| AI prompts, tools and evals | | | |
| Billing, plans and entitlements | | | |
| Policies, roles and permissions | | | |
| Tenancy: all tenants, some, or central data | | | |
| Config, env vars and feature flags | | | |
| Caches (keys to invalidate) | | | |
| Docs, runbooks and changelog | | | |
| Existing tests | | | |

## Who is affected
| Who | How | Needs to be told? |
| --- | --- | --- |
| <tenants, roles, API consumers, other modules, operators> | <effect> | Yes / No |

## Compatibility during deploy
<What happens while old and new code run side by side: old code against the new schema (`database.4`), jobs serialised by the old code, cached data, clients on the old API.>

## Reversibility
<What can be rolled back, and what cannot: dropped data, sent emails, external calls.>

## Risks
| Risk | Severity | Mitigation |
| --- | --- | --- |
| <risk> | Critical / High / Medium / Low | <mitigation> |

## Tests
- Existing tests that cover the affected areas: <tests>
- New tests needed: <regression, compatibility, tenant isolation>

## Recommendation
Proceed | Proceed with conditions: <conditions> | Needs a decision from the user: <Q-n>

## Open questions
- Q-<n>: <question>
````

## Checks before handoff

- Every row of the Affected areas table is answered, with how it was checked.
- Compatibility during deploy and reversibility are stated.
- Every risk rated Medium or above has a mitigation.
- The recommendation follows from the findings.

## Related

- Templates: `.agents/templates/architecture/technical-design.md`, [implementation-plan.md](implementation-plan.md), `.agents/templates/release/rollback-plan.md`
- Rules: `api.11`, `events.12`, `database.4`, `domain-boundaries.md`, `deployment.7`
