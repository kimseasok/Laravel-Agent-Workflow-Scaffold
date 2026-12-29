---
name: estimate-work
description: Forecast effort and available capacity for backlog selection, sprint changes or an interrupted plan.
---

# Estimate work

**Use when** working on refinement, forecasting and replanning.

**Not for** overriding the approved delivery mode or starting delivery without authorization.

## Source of truth

Follow [planning rules](../../rules/project-planning.md), [project management](../../workflows/project-management.md), the [project plan](../../templates/product/project-plan.md) and [planning checks](../../checklists/project-planning.md).

## Procedure

Get the team’s unit and actual availability. Keep task sizes such as S/M/L separate unless a documented conversion exists. If input is unknown, return a range with assumptions or an explicit question. Leave an unsupported forecast unconfirmed.

1. Use verified availability after leave, support shifts and other commitments. Return missing inputs to the orchestrator. Subtract the agreed reserve for unplanned work once. Keep scheduled support hours out of that reserve. Include scarce test, review and deployment skills. Avoid double-counting a person in two roles.
2. Estimate the primary owner’s demand and each contributor’s allocation. Use comparable completed work if available. Include verification, coordination and uncertainty. Compare each contributor’s total to their own net capacity. Check sequencing as well as arithmetic.
3. When demand exceeds capacity, show a smaller slice or a lower-priority item to defer. Never shrink an estimate to force a fit. Recheck changed allocations and preserve the original forecast.

For example, eight hours available with two reserved leaves six for planned work. A six-hour task and a two-hour review for the same person exceed that limit by two hours. Spare time on another team does not resolve that conflict.

## Handoff check

Return the basis, units, assumptions, reserve, allocations, bottleneck and remaining capacity by owner. Identify what would change the forecast.

## Related skills

- [manage-gitlab](../manage-gitlab/SKILL.md) for selected GitLab projects.
- [manage-project](../manage-project/SKILL.md)
- [manage-backlog](../manage-backlog/SKILL.md)
- [manage-sprint](../manage-sprint/SKILL.md)
- [report-progress](../report-progress/SKILL.md)
