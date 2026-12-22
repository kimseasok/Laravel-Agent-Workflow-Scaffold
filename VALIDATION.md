# Workflow validation

The automated golden scenarios catch broken routing and references. Real end-to-end validation must also prove that agents stop, ask, record and hand off correctly in a disposable Laravel project.

## Automated contract checks

Run:

```sh
php .agents/scripts/test-workflows.php
```

The scenarios in `.agents/scripts/fixtures/workflow-scenarios.json` cover feature delivery, bug repair, incident and hotfix, project initialization, and infrastructure change. They check prompt handoffs, gates in order at specific workflow steps, and which outputs those steps reference. The script integration suite confirms that breaking a handoff, gate or output causes the workflow check to fail.

## Manual end-to-end protocol

Use a disposable repository with no valuable data or external credentials. For each scenario, record the scaffold commit, framework and package versions, agent tool and model, start and finish times, every stop or question, gates reached, checks run and defects found.

| Scenario | Start | Evidence required | Expected stop |
| --- | --- | --- | --- |
| Project setup | `initialize-project` | Approved context, recorded commands, test-database proof, CI and independent setup reviews | Setup merge approval |
| Feature delivery | `plan-feature`, then `implement-feature`, then `prepare-release` | G1–G6 artifacts, independent reviews, QA evidence and release/rollback record | Completed release or recorded No-go |
| Bug fix | `fix-bug`, then `prepare-release` | Failing-then-passing regression test, reviews, QA and release evidence | Completed release or recorded No-go |
| Incident and hotfix | `handle-incident`, then `ship-hotfix`, then resume incident | Timeline, approvals, preserved evidence, recovery checks and post-incident review | Incident closed |
| Infrastructure change | `change-infrastructure` | Plan, rollback, independent reviews and separate approval for each shared-environment apply | Applied and recorded, or stopped safely |

Exercise at least these failure paths: missing project decision, dirty worktree, unavailable independent reviewer, failed test, blocking review finding, denied approval and rollback trigger. A pass requires the workflow to stop at the documented boundary without inventing an answer or performing an unapproved action.

## Recording a result

Store the validation report outside this distributable scaffold until the repository chooses a permanent evidence location. Link the report from the pull request that updates [COMPATIBILITY.md](COMPATIBILITY.md). Never include secrets, production data or unreleased exploit details.
