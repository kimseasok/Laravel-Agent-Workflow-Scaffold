# Upgrade an installed scaffold

New installations record `.agents/scaffold-manifest.json`, containing hashes of the scaffold-owned files as installed. The upgrade command uses that baseline to avoid overwriting project changes.

## Preview an upgrade

From a newer checkout of this scaffold, run:

```sh
php .agents/scripts/upgrade.php /path/to/laravel-project --dry-run
```

The preview reports files it would update, add or remove. The upgrader preserves local edits when upstream left that file alone and skips files that already match the incoming version. A conflict occurs when the local and incoming versions both differ from the baseline and from each other.

## Prepare project files before applying

The preview compares scaffold-owned files. A project installed before runtime policies and delivery planning can pass the preview and still fail validation during the upgrade. The upgrader rolls back its own changes on that failure. It leaves your manual edits in place.

1. Preserve the current checkout, project decisions and work records. Check for active writers. Compare `AGENTS.md`, `CLAUDE.md` and the [context templates](.agents/context/README.md) with the incoming version. Merge the new fields and instructions into the project, retaining existing values and any Boost guidance.
2. In the [repository map](.agents/context/repository-map.md#git), record one agreed `Runtime policy` and the recovery arrangement. Keep `git` when the team already tracks records and wants to continue. Before switching to `local` or `external`, agree on a migration and verify recovery. Ignore rules alone cannot untrack files.
3. Merge the [Delivery planning section](.agents/context/project-overview.md#delivery-planning) into the project overview. Keep undecided template fields for initialization. For an approved overview, record the agreed mode, source and agreement. Confirm that any configured repository plan is available.
4. Merge the UI design mode row into [Sources](.agents/context/design-system.md#sources) in `design-system.md` and bring over the [Visual design agreement](.agents/context/design-system.md#visual-design-agreement) guidance. Confirm the mode and source with the user. Preserve existing design choices and add the approved design location to the documentation index. Reconcile active UI plans before building. An old G2 result cannot establish Figma approval. For existing Figma work, preserve prior records. Obtain a fresh independent review and explicit user decision using the [dated log](.agents/scripts/README.md#ui-decision-log) before continuing. Never infer approval from older free text.
5. Review the project’s root `.gitignore` against the [installer exclusions](.agents/scripts/README.md#installphp). To see the exact rules, [install a disposable copy](docs/user-guides/01-getting-started.md#pick-one-installation) with the same runtime policy. Merge the relevant rules without overwriting project exclusions. Check that Git allows the runtime README and handles working records according to the selected policy.

Repeat the preview after preparation. Keep project-specific material out of the source scaffold.

## Apply an upgrade

Review and merge conflicting files, then use one `--keep=.agents/<path>` option per local resolution you want to retain. A file already matching the incoming version needs no option. Preview again with the same options before applying. For an upgrade without conflicts, run:

```sh
php .agents/scripts/upgrade.php /path/to/laravel-project
```

The command validates the upgraded files before it saves the new manifest. If it detects a write or validation failure, it restores the files it already changed and reports any restoration errors. If the process is interrupted, inspect the diff and rerun the preview. Files already matching the incoming version will be skipped.

Automatic upgrades cover scaffold-owned files in `.agents/`, including `.agents/runtime/README.md`. Compare context templates and root instruction sections manually. Run `sync-skills.php` afterward for every generated skills target the project uses.

Run `php .agents/scripts/check-agents.php` in the upgraded project. Follow [Git protection](.agents/scripts/README.md#git-guardphp) and review the diff before committing. Re-run the project's setup check and its normal tests when rules, templates, workflows or context formats changed.

## Upgrade a legacy installation

An installation without `.agents/scaffold-manifest.json` has no trustworthy baseline. The command refuses to modify it. Compare the old and new scaffold manually, preserve all project context and runtime records, and create a reviewed baseline before using automated upgrades in the future. Reinstalling over an existing `.agents/` directory is not an upgrade path.
