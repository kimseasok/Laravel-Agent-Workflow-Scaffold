# Workflow validation

The automated golden scenarios catch broken routing and references. Real end-to-end validation must also prove that agents stop, ask, record and hand off correctly in a disposable Laravel project.

## Automated contract checks

Run:

```sh
php .agents/scripts/test-workflows.php
php tests/documentation.php
php tests/ui.php
```

The scenarios in `.agents/scripts/fixtures/workflow-scenarios.json` cover feature delivery, bug repair, incident and hotfix, discovery through project initialization, and infrastructure change. They check prompt handoffs, gates in order at specific workflow steps, and which outputs those steps reference. The script integration suite confirms that breaking a handoff, gate or output causes the workflow check to fail.

The [documentation tests](tests/README.md#documentation-impact) exercise the installed checks against disposable Git revisions. For reader validation, try a stale permission guide with a plausible reason for leaving it unchanged. The reviewer must compare allowed and denied actions against the current behavior and require a correction.

## Manual end-to-end protocol

Use a disposable repository with no valuable data or external credentials. For each scenario, record the scaffold commit, framework and package versions, agent tool and model, start and finish times, every stop or question, gates reached, checks run and defects found.

| Scenario | Start | Evidence required | Expected stop |
| --- | --- | --- | --- |
| Approved discovery | `discover-product` | Original input preserved, approved brief and capability map, verified context updates or documented setup handoff | Independent Docs review before merge approval |
| Project setup | `initialize-project` | Approved context, recorded commands, test-database proof, CI and independent setup reviews | Setup merge approval |
| Figma design | `plan-feature`, then `implement-feature` for an authorized design | Independently inspect mapped frames, play multi-screen prototypes or check single-screen states directly, verify explicit approval and compare the running build at each width and state | Stop on denied access, a changed version, missing approval or a visual discrepancy |
| Feature delivery | `plan-feature`, then `implement-feature`, then `prepare-release` | G1–G6 artifacts, tracked documentation tasks, independent checks against committed files, QA evidence and release/rollback record | Completed release or recorded No-go |
| Bug fix | `fix-bug`, then `prepare-release` | Failing-then-passing regression test, reviews, QA and release evidence | Completed release or recorded No-go |
| Incident and hotfix | `handle-incident`, then `ship-hotfix`, then resume incident | Timeline, approvals, preserved evidence, recovery checks and post-incident review | Incident closed |
| Infrastructure change | `change-infrastructure` | Plan, rollback, independent reviews and separate approval for each shared-environment apply | Applied and recorded, or stopped safely |

Exercise at least these failure paths: missing project decision, dirty worktree, unavailable independent reviewer, failed test, blocking review finding, denied approval and rollback trigger. A pass requires the workflow to stop at the documented boundary without inventing an answer or performing an unapproved action.

## Recording a result

Store the validation report outside this distributable scaffold until the repository chooses a permanent evidence location. Link the report from the pull request that updates [COMPATIBILITY.md](COMPATIBILITY.md). Never include secrets, production data or unreleased exploit details.
