# Contributing

Thank you for improving the Laravel Agent Workflow Scaffold. This repository contains the scaffold itself, not a Laravel application. Contributions should keep it portable, internally consistent and safe to install into other repositories.

## Before you start

1. Read [AGENTS.md](AGENTS.md), especially **Maintaining the scaffold** and **Which instruction wins**.
2. Read the **Changing or adding** section in the README of every `.agents/` folder your change touches.
3. Check [COMPATIBILITY.md](COMPATIBILITY.md) and [VALIDATION.md](VALIDATION.md) for the scaffold's current evidence and limits. Do not present an untested workflow as proven.
4. Keep the change focused. Put unrelated corrections in separate branches and pull requests.

Substantial changes to workflows, gates, role ownership or rule semantics should explain the problem and proposed behaviour before implementation, so maintainers can evaluate their effect across the scaffold.

## Create a branch

Do not commit directly to the default branch. Use a branch named `<type>/<YYYYMMDD>-<short-slug>`, choosing the type that matches the change:

- `docs` for documentation-only changes;
- `fix` for corrections;
- `chore` for scaffold maintenance;
- `feat` for a new scaffold capability.

The scaffold creates no `.agents/runtime/` work item for its own maintenance.

## Preserve scaffold invariants

- Keep `.agents/SCAFFOLD` in this repository. The installer deliberately leaves it out of project copies.
- Leave every file in `.agents/context/` at `status: template`. Do not run `initialize-project` in this repository.
- Leave the Commands table in `AGENTS.md` unfilled. Installed projects fill it with their own commands.
- Never renumber or reuse a rule ID. Keep every existing link and rule reference resolving.
- Edit source skills only in `.agents/skills/`. Do not add generated `.claude/skills/` copies to the scaffold.
- Keep real credentials, secrets, tokens, personal data and production data out of changes, examples and test fixtures.
- Do not include unreleased vulnerability exploit details in commits, pull requests or public issues.

## Change the right files

Each `.agents/` folder README defines how files of that kind are maintained. Follow it exactly. When you add, rename, remove or materially change a scaffold file:

1. Update the affected folder README in the same change.
2. Update cross-references in prompts, workflows, roles, templates and checklists where the folder README requires them.
3. Run the register builder so `.agents/register.md` reflects the file set.
4. Update the root README when installation, first use, prompt selection or contributor behaviour changes.

Rules, workflows and prompts are different layers. Put a requirement in a rule, an ordered route in a workflow, and only the session entry instructions in a prompt. Do not duplicate a source of truth when a link will do.

## Validate the change

Run these commands from the repository root:

```sh
php .agents/scripts/build-register.php
php .agents/scripts/test-scripts.php
php .agents/scripts/test-workflows.php
php .agents/scripts/check-agents.php
php .agents/scripts/build-register.php --check
php tests/scaffold.php
php tests/documentation.php
php tests/ui.php
php tests/planning.php
php tests/gitlab.php
php tests/guides.php
```

`check-agents.php` must report no problems, and the register check must report that `register.md` is up to date.

The [scaffold CI workflow](.github/workflows/scaffold.yml) checks the committed register without rebuilding it first. For changes to routing, prompts, roles or gates, also use the [decision exercise and scoring procedure](tests/README.md). Keep evaluation responses outside the repository.

For diagram changes, run the [diagram tools](.agents/scripts/README.md#diagram-tools) and `php tests/diagrams.php` using approved local renderers. Open the delivered previews and record the independent visual check.

Also test the behaviour you changed:

- For installer changes, run both `install.php --dry-run` and a real installation against a disposable Git repository.
- For skill changes, test `sync-skills.php` with its default target and with `--target=<folder>` when target handling changed.
- For script changes, exercise both the successful path and the failure the change is meant to detect.
- For documentation changes, run every documented command and try every example that can be executed locally.

Do not use a real application, shared database, production service or repository containing valuable data as a disposable test target.

## Submit the change

A pull request should state:

- the problem being solved;
- the files and scaffold layers affected;
- any behaviour or compatibility change;
- the checks and scenarios run, with their results;
- any known limit that remains;
- whether installed projects need a manual update, especially when context templates changed.

Keep generated output, local configuration, credentials and unrelated formatting out of the pull request. A maintainer may ask for an independent review when the contribution changes security rules, approval boundaries, release gates or tenant-isolation requirements.

## Report a security problem

This repository does not yet include a `SECURITY.md` reporting route. Do not publish exploit details in an issue or pull request. Use a private channel provided by the repository owner or hosting service. A public report may describe the affected area and request private contact without giving reproduction details.

## License

This project is distributed under the [MIT License](LICENSE). Contributions accepted into the repository are distributed under the same license.
