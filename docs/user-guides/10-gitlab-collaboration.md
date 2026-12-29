[Tutorial home](README.md)  /  Chapter 10  /  [Troubleshooting](troubleshooting.md)

# Work as a GitLab team

This chapter is optional. Read the installation section before setting up a GitLab project. Come back to the issue example when planning work. A merge request (MR) is GitLab’s name for a pull request.

## Install the templates

**Scaffold terminal** · For a new disposable project, use these commands instead of the installation in chapter 01. Check the preview before running the second command.

```sh
php .agents/scripts/install.php ../market-team --create --gitlab --dry-run
php .agents/scripts/install.php ../market-team --create --gitlab
```

The installation adds three issue templates, a Delivery MR template and `.gitlab/ci/agents.yml`. A new `.gitlab-ci.yml` includes the validation job. For existing CI, [integrate the job](../../.agents/scripts/README.md#installphp) with your stages and MR rules. Run CI Lint in the authorized project and verify the required application tests still run. The job does not deploy anything.

If `.agents/` already exists, review and integrate the [source assets](../../.agents/skills/manage-gitlab/assets/) manually. Never reinstall over project decisions. Use the local templates until they reach the default branch. Record the actual host, required jobs and approvers during [setup](04-project-initialization.md).

## Choose one tracker

| Team arrangement | How to work |
| --- | --- |
| GitLab hosts code only | Keep your existing backlog. Explain the missing GitLab issue in the MR and link the approved source. |
| GitLab owns planning | Set Planning source to `external`. Start Planning agreement with `GitLab` followed by the exact HTTPS project URL. Record the scope, owners, work limits, access and handoff procedure. |
| GitLab tracks work for a different host | Keep the issue in GitLab and check the actual code host’s branch, review and pipeline evidence. |

Check available features and permissions. On Free, use a dated milestone or, if milestones already track releases, a label such as `sprint-11`. Where available on Premium or Ultimate, verify the group iteration, cadence and automatic rollover. Reconcile unfinished cards before selecting them again. Verify independent approval even when the host allows an optional review.

## Walk through issue 42

This is an alternative to the repository plan in chapter 06. Use **Delivery** for the parent issue. Record the full [four acceptance criteria](07-planning-a-feature.md#decide-what-counts-as-success) there. Use **Task** for a child task or keep the task details on the parent. Use **Sprint** for original selection, changes and review decisions.

| Step | Example |
| --- | --- |
| Find the existing issue first | `demo/market#42` · Control product visibility |
| Map a task to its criteria and test | `- T-2 [AC-1, AC-2, AC-3]: Filter both public reads. Backend, TC-1 to TC-3.` |
| Confirm ownership | One accountable assignee and one verified session writer |
| Link the work at delivery intake | `20261229-gl42-product-visibility` on `feat/20261229-gl42-product-visibility` |
| Open the MR after approval | Reference `demo/market#42` neutrally. Include the work ID, all criteria, tests, screenshots where applicable and rollout notes. |

Apply `agent-delivery` to parent cards only. Candidates have no flow label. Use one of `flow-ready`, `flow-active`, `flow-blocked`, `flow-review` or `flow-done` after that. A board move cannot grant acceptance, merge or deployment.

## Try the offline report

**Scaffold terminal** · These commands read the [synthetic issue snapshot](../examples/gitlab-visibility.json). They need no account or network access.

```sh
php .agents/scripts/gitlab.php report https://gitlab.example.test/demo/market --snapshot=docs/examples/gitlab-visibility.json
php .agents/scripts/gitlab.php draft https://gitlab.example.test/demo/market 42 --snapshot=docs/examples/gitlab-visibility.json
```

Expect one item in review under `sprint-11` and release milestone 15. Missing iteration data means access is unverified. The draft should contain AC-1 through AC-4. Replace every placeholder with real evidence before requesting publication. The sample has no recovery checkpoint and cannot authorize a transfer.

## Coordinate a real update

**Agent message** · [GitLab procedure](../../.agents/skills/manage-gitlab/SKILL.md)

```text
Read AGENTS.md and use .agents/skills/manage-gitlab/SKILL.md.
Using the approved tracker, preview the move of our product visibility
issue to review. Check its exact project, writer, revision, sprint and
review evidence. Show the current and proposed fields and any conflict.
Do not edit the issue, claim the writer slot, post or open an MR.
```

> **Agent** — The assignee changed since the preview.
>
> **You** — Stop. Confirm who owns the issue and prepare a new proposal from the current revision.

For changes, [review the sync procedure](../../.agents/scripts/README.md#reconcile-a-change). Require independent review, approval for the specific action and target, a single writer and a fresh read before and after each update. After a timeout, check the issue and history before retrying. Use the connector for iteration assignments.

Before merging, confirm the branch, target, current commit, required jobs, independent approvals and issues GitLab would close. The [trace helper](../../.agents/scripts/README.md#check-the-handoff-and-merge-request) checks only part of that evidence.

**Continue** · [Finish installation](01-getting-started.md#verify-the-copy) · [Plan the issue](07-planning-a-feature.md) · [Transfer it](12-resume-and-recovery.md) · [Prepare a release](11-release-and-deployment.md)
