[Tutorial home](README.md)  /  Reference  /  [Prompt finder](reference.md)

# Troubleshoot a stopped workflow

Start with the last message and the folder where you ran the command. Keep the exact error, removing secrets and personal data. If a live service failed, [start incident handling](../../.agents/prompts/handle-incident.md) immediately.

## Installation

| Symptom | What to do next |
| --- | --- |
| PHP cannot open `.agents/scripts/install.php` | Return to the scaffold root. Look for `.agents/SCAFFOLD`. Check [prerequisites and paths](01-getting-started.md). |
| Destination missing | Check spelling. Use `--create --dry-run` for a new folder. Choose an existing writable parent. Review the path before removing `--dry-run`. |
| Preview succeeded but no folder appeared | Expected. The preview makes no changes. Run the reviewed installation with the same options and destination. |
| Destination already has `.agents/` | Open the project and check for `.agents/scaffold-manifest.json`. Follow the [upgrade guide](../../UPGRADING.md). Preserve decisions and runtime records. See [adding GitLab later](10-gitlab-collaboration.md#install-the-templates). |
| Installer rejects `composer.json` | Check that this is the Laravel project root. Inspect the file and [installer requirements](../../.agents/scripts/README.md#installphp) before retrying. |
| Instructions or an ignore file already exist | Inspect the resulting changes, including the existing project guidance. Keep unrelated work intact. Verify effective ignore rules in Git. |

## Setup

**“No problems” but the agent refuses feature work.** The ordinary check inspects scaffold consistency. The [setup check](04-project-initialization.md#verify-setup) also looks for a real app, approved context and recorded decisions. On a new install, unfinished setup is expected. Start initialization or resume the existing setup ID. Keep explicitly deferred questions visible until you can answer them.

**The agent found the scaffold marker.** Reopen your target folder. Leave the marker in the source repository.

**The agent cannot find `features.md`.** Confirm the exact spelling and path from the project root. [Point to the original input](02-start-with-features.md) or [start an interview](03-start-from-scratch.md). Either path can leave questions open for you.

**A decision or installation is waiting.** Answer the numbered question. Review the proposed tool, version, purpose and target before authorizing installation. A product wish list cannot decide your technology stack.

**Skill copies are missing or stale.** Compare the source and destination and check the [skill copy instructions](../../.agents/scripts/README.md#sync-skillsphp). Confirm the intended destination before replacing local customizations.

## Work in progress

| Symptom | Safe next step |
| --- | --- |
| A hook or Git guard blocks a commit | Check the Git root, effective ignore rules, tracked `.gitignore` or its staged copy and the staged diff. Follow [Git protection](../../.agents/scripts/README.md#git-guardphp). Never force-add ignored records or bypass hooks. |
| No backlog appears | Check the [planning mode and source](06-backlog-and-sprints.md). A proposal writes nothing. An inaccessible external tracker needs access restored. |
| A diagram is blank or the arrows disagree with the text | Keep the design open. Check the [source and local rendering](05-architecture-and-design.md#which-pictures-help), correct the example and ask another reader to trace it again. |
| A reviewer cannot confirm a test or commit | Keep the gate open. Match the report to the exact revision, confirm the test environment is separate and obtain [fresh independent evidence](09-testing-and-review.md). |
| Another session is active, or a clone has no records | [Recover the existing work](12-resume-and-recovery.md) before starting a new session. Ignored files stay on the original machine. |
| GitLab changed since the preview, or an update timed out | Pause writes. Recheck the target, history, ownership and current values. [Reconcile before retrying](10-gitlab-collaboration.md#coordinate-a-real-update). |
| A release check failed | Before deployment, pause the release. For a live failure, [handle the incident](13-maintenance-and-bug-fixes.md) and confirm the rollback authorization. |

**Still unsure?** Paste this message in the project chat.

```text
Read AGENTS.md. Diagnose the last failure without changing anything.
Check the folder, setup status, active writer and last verified step.
Tell me what is missing, which evidence you checked and the smallest
safe next action. Stop before making changes or contacting a service.
```

[Find a prompt](reference.md) · [Back to the tutorial](README.md)
