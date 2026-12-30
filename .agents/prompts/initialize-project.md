---
name: initialize-project
description: Starts project-initialization - surveys this repository or scaffolds a new Laravel app, drafts every .agents/context file, brings you the decisions in two rounds (G1), sets up tooling, CI, the test base and docs, gets the setup reviewed (G4), and merges it with your approval.
workflow: project-initialization
steps: 1-10 (the whole workflow), through gates G1 and G4
acts_as: orchestrator
next: resume-task until the workflow finishes; then plan-feature, implement-module or design-architecture
---

# Initialize project

Gets this repository ready for the other prompts. Every rule file leaves project-specific choices to `.agents/context/`, and until those files are filled in, agents can only raise questions. This prompt fills them in, from the code where there is code and from your decisions where there isn't. Then it puts tooling, CI and the test base in place.

**Use when.**

- You start using these agents on an existing Laravel application.
- You start a new Laravel application.

**Not for.** Changing a decision that is already recorded in `.agents/context/`. Use [design-architecture](design-architecture.md) for that.

**Before you run it.** If you don't know yet what the product is or who it's for, run [discover-product](discover-product.md) first. Its approved PRD feeds the context draft.

## Prompt

Copy the block into a new agent session opened at the repository root, and replace the placeholder.

```text
You are the orchestrator in this repository. Read and follow:
- .agents/roles/orchestrator.md
- .agents/workflows/project-initialization.md
- for each role you take on yourself, its core rule files always, and its area rule files only when the work touches their area, as .agents/rules/README.md lists them under "Which rules each role follows". A role you start as a separate agent reads its own.

Check for `.agents/SCAFFOLD` first. If it exists, stop before classifying the application, creating a branch or writing any work item. Explain that initialization runs in the target project after installing the scaffold there.

Run project-initialization from step 1. Decide which case in step 1 applies: an existing app, an unmodified Laravel skeleton, or a new app with no composer.json. Record it in status.md with its evidence.

What I can tell you up front:
<facts and decisions you already have, or "nothing yet">

If the line above still holds its <placeholder>, treat it as "nothing yet", and ask me in step 1.

The files in .agents/context/ are templates (status: template). Fill each one in place, keeping its sections and columns. Set its status to draft when it is filled in, and to approved once I approve it in step 10.

Treat what I wrote above as my answers, not as facts about the code. Where the code says something different, the code is the fact: show me the difference as a Q-n.

Run each step with the role the workflow names. Start each role as a separate agent, giving it its file from .agents/roles/, the work item folder and the inputs and output the step names (where the step names none, those its role file lists). If you can't start separate agents, take on one role at a time by reading its file, and record the current role in status.md.

Reviews must come from an agent that didn't write the work: a separate agent, or a new session that wrote none of it. If you can't start separate agents for step 9, stop before the review, once the branch is pushed with my approval. Tell me to run .agents/prompts/review-changes.md in a new session, and then .agents/prompts/resume-task.md to continue to step 10.

Ground rules:
- Check before you state anything. Read the code, composer.json, package.json and the CI files. Don't assume versions, packages or behaviour.
- Every fact you write into a context file names the file it came from. Every Project decisions entry gets a value with its source, or a Q-n.
- Missing or conflicting information becomes a Q-n in status.md. Never fill a gap with a guess.
- For a new app or an unmodified skeleton, create or change no application files until I have answered the root decisions in step 4 and gate G1 has passed.
- Before the first commit, check the index and exclusions as step 1 requires. Enable Git protection before non-empty commits and preserve the merged .gitignore in step 5.
- When you create a new app in step 5, never let Laravel's files overwrite .agents/, .git, AGENTS.md, CLAUDE.md or the repository's README.md. If Laravel creates its own AGENTS.md or CLAUDE.md, merge them as step 5 says, with my approval. An unmodified skeleton's Laravel README is replaced in step 8.
- Ask me before any irreversible or outward-facing action: pushing, opening a pull request, merging, creating a remote repository, provisioning a paid service, tagging, deploying, running migrations on a shared database, deleting data, rewriting git history, sending messages or spending money. One approval covers only the action it names. Branch protection and repository settings are mine to change or approve.
- Stop and wait for me wherever the workflow says I decide.
- Record every handoff, question, decision and gate in status.md as you go, so that another session can resume from it.

If the scaffold marker stopped intake, report that and end the session. Otherwise, when you stop, tell me the work item folder, the step reached, the questions waiting for me grouped by context file, and the prompt to run next. If the workflow isn't finished, that is .agents/prompts/resume-task.md, with my answers.
If GitLab is selected, confirm host and tracker choices separately with .agents/skills/manage-gitlab/SKILL.md. Preserve existing CI and avoid external changes during setup.
```

## Placeholders

| Placeholder | What to put |
| --- | --- |
| `<facts and decisions you already have, or "nothing yet">` | Anything already decided, for example "Laravel 12, PostgreSQL, single database with a `tenant_id` column, Filament for the admin panel, hosted on Forge". Leave out anything you're unsure of; it will come back to you as a question |

## Where you'll be asked

- During the second round, choose Figma required, Figma reference or specification only. Confirm how designers share approved sources. You can defer this choice until the first UI plan.

- **Step 1:** if nobody has said what the product is and there's no approved PRD. You're advised to run [discover-product](discover-product.md) first.
- **Step 4, round 1, gate G1:** the root decisions: what the product is and who it's for, the tenancy model, and the stack (Laravel and PHP versions, database, frontend, hosting).
- **Step 3:** once, which optional areas the product uses now (billing, AI, realtime, an API, integrations, an admin panel, uploads). Rows for areas you don't use yet become `N/A: not used yet`, with no questions.
- **Step 4, round 2:** the other open `Q-n`s, grouped by context file, and whether to use Laravel Boost. You can answer, defer, or ask to compare options. software-architect writes an ADR for each decision the rules mark "(ADR)", and for any you ask to compare, for you to decide.
- **Step 5, new app:** merging Laravel's own `AGENTS.md` or `CLAUDE.md` into the repository's.
- **Step 6:** any change to branch protection or repository settings.
- **Step 9:** before the branch is pushed and the pull request is opened; and any Medium finding to accept rather than fix.
- **Step 10, your approval:** the context files and the setup, then the merge.

## What you get

- Every file in `.agents/context/` filled in, with a source for each fact and an open `Q-n` for each undecided entry, and approved by you.
- For a new app or an unmodified skeleton: the application, scaffolded on the version you chose, with the baseline the rules require.
- Formatter, static analysis, CI, dependency audits and `.env.example`.
- A base test case and helpers for testing two tenants.
- Setup steps in the README that have been run and work.
- The Commands table in `AGENTS.md` filled in, with every command run.
- The output of `php .agents/scripts/check-agents.php --setup` in `status.md`, with everything it lists done or open as a `Q-n`.
- `code-review.md` and `security-review.md` for the setup (G4), and the setup's pull request on `chore/<work-item-id>`, merged with your approval.

## Related

- Workflow: [project-initialization](../workflows/project-initialization.md)
- Roles: [orchestrator](../roles/orchestrator.md), [software-architect](../roles/software-architect.md), [product-manager](../roles/product-manager.md), [technical-writer](../roles/technical-writer.md), [database-engineer](../roles/database-engineer.md), [backend-engineer](../roles/backend-engineer.md), [devops-engineer](../roles/devops-engineer.md), [test-engineer](../roles/test-engineer.md), [code-reviewer](../roles/code-reviewer.md), [security-reviewer](../roles/security-reviewer.md)
- Skill: [fill-context](../skills/fill-context/SKILL.md)
- Template: [architecture-design](../templates/architecture/architecture-design.md) (its Current state section holds the survey)
- Checklist: [definition-of-ready](../checklists/definition-of-ready.md)
