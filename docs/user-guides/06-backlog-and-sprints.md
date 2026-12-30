[Tutorial home](README.md)  /  Chapter 06  /  [Troubleshooting](troubleshooting.md)

# Plan the backlog and a realistic sprint

**Working alone on one request?** If setup recorded on-demand delivery and no shared plan, go to [plan a feature](07-planning-a-feature.md). You can return when you need to coordinate work.

## Decide where the list lives

Read **Delivery planning** in the installed project's [project overview](../../.agents/context/project-overview.md#delivery-planning). Use its mode and one approved source. Changing either is a decision to discuss with the team.

- **Repository plan.** The product backlog lives in the ordered `items` list of a tracked file such as `docs/project/plan.json`. Each sprint uses a `sprints` entry and refers to the same items by ID. JSON lets the checker catch missing links and capacity errors. Read the Markdown report below.
- **External tracker.** Use its native records. [GitLab](11-gitlab-collaboration.md) can hold both the issues and sprint membership. Do not maintain a second editable plan in Git.

**Kanban** teams pull the next ready item within a work limit. **Sprint** teams agree a goal and a time window. **Hybrid** teams reserve capacity for interruptions and count both lanes. Blocked work still occupies a slot.

## Refine one outcome

Start with [plan-project](../../.agents/prompts/plan-project.md) if the goal, major capabilities or milestones are missing. For this example, the goal is to prevent accidental publication. The team will check whether shoppers can see unpublished cards.

**Agent message** · [Refine backlog](../../.agents/prompts/refine-backlog.md)

```text
Read AGENTS.md. Follow the full Prompt in .agents/prompts/refine-backlog.md.
Input: Compare the approved capability map with the existing backlog.
Prioritize merchant control of product visibility. Show dependencies,
acceptance conditions, estimates, owner and risks. Explain what moves down.
Scope: Proposal only. Leave files, branches and tracker records unchanged.
```

> **Agent** — Scheduling depends on reliable manual publication. Should I put both in the first sprint?
>
> **You** — Keep scheduling as a candidate. Show whether the team can finish and review visibility alone.

A preview creates no backlog. When you agree with the order, request the exact update separately. For example, ask to record visibility first and leave scheduling unselected. Require independent review and authorize each external write separately. Keep the assigned IDs.

## Forecast the sprint

Use this step only for sprint or hybrid work. The example assumes the team confirmed these hours after other commitments. Use your own calendar.

**Agent message** · [Plan sprint](../../.agents/prompts/plan-sprint.md)

```text
Read AGENTS.md. Follow the full Prompt in .agents/prompts/plan-sprint.md.
Input: Forecast publishing and hiding one product card, 29 Dec 2026 to
4 Jan 2027. Consider PBI-001 before PBI-002. In hours, the developer
has 8 with 2 reserved, the reviewer 3 with 1 reserved, QA 4 with 1 reserved.
Use actual item estimates. Flag missing estimates and dependencies.
Scope: Proposal only. Do not activate a sprint or start implementation.
```

| Role | Available | Reserve | Planned for PBI-001 | Free after plan |
| --- | ---: | ---: | ---: | ---: |
| Developer | 8 | 2 | 6 | 0 |
| Reviewer | 3 | 1 | 2 | 0 |
| QA | 4 | 1 | 2 | 1 |

The remaining hour belongs to QA. It cannot cover extra development. Scheduling lacks an estimate and depends on visibility, so leave it out.

**Try the report in the scaffold terminal.** This reads [fictional data](../examples/market-plan.json) showing the proposed selection after a sample decision.

```sh
php .agents/scripts/project-plan.php --report docs/examples/market-plan.json
```

Look for `SPRINT-001 · planned`, six of six developer hours and zero releases. No item is eligible for intake yet because the sprint is still planned. In an installed project with a configured repository plan, omit the example path to read the approved source.

## Start, review and close are separate decisions

1. Confirm the goal, dates and exact selection before recording the forecast. Preserve the original scope and dated changes. Use [coordinate-work](../../.agents/prompts/coordinate-work.md) to confirm activation when the sprint starts. Delivery still needs its own request.
2. Ask [project-status](../../.agents/prompts/project-status.md) for a read-only progress report with the date, blockers, owners and next decisions. If the tracker is unavailable, show the gaps and avoid publishing a substitute.
3. At [review-sprint](../../.agents/prompts/review-sprint.md), compare the result with the goal. Keep unfinished work open and return the remaining scope for refinement. A new sprint needs a fresh selection.
4. Use [run-retrospective](../../.agents/prompts/run-retrospective.md) after review. Record the agreed improvement, owner, due date and follow-up item, or why no action is needed. Closing the sprint never releases software.

**Next** · [Plan the selected feature](07-planning-a-feature.md) · [See the planning rules](../../.agents/rules/project-planning.md)
