# Upgrade an installed scaffold

New installations record `.agents/scaffold-manifest.json`, containing hashes of the scaffold-owned files as installed. The upgrade command uses that baseline to avoid overwriting project changes.

## Preview an upgrade

From a newer checkout of this scaffold, run:

```sh
php .agents/scripts/upgrade.php /path/to/laravel-project --dry-run
```

The preview reports files it would update, add or remove. The upgrader preserves local edits when upstream left that file alone and skips files that already match the incoming version. A conflict occurs when the local and incoming versions both differ from the baseline and from each other.

## Apply an upgrade

Review and merge conflicting files, then use one `--keep=.agents/<path>` option per local resolution you want to retain. A file already matching the incoming version needs no option. Preview again with the same options before applying. For an upgrade without conflicts, run:

```sh
php .agents/scripts/upgrade.php /path/to/laravel-project
```

The command validates the upgraded files before it saves the new manifest. If it detects a write or validation failure, it restores the files it already changed and reports any restoration errors. If the process is interrupted, inspect the diff and rerun the preview. Files already matching the incoming version will be skipped.

Automatic upgrades cover scaffold-owned files in `.agents/`, including `.agents/runtime/README.md`. Compare context templates and root instruction sections manually. Run `sync-skills.php` afterward for every generated skills target the project uses.

Review the diff before committing. Re-run the project's setup check and its normal tests when rules, templates, workflows or context formats changed.

## Upgrade a legacy installation

An installation without `.agents/scaffold-manifest.json` has no trustworthy baseline. The command refuses to modify it. Compare the old and new scaffold manually, preserve all project context and runtime records, and create a reviewed baseline before using automated upgrades in the future. Reinstalling over an existing `.agents/` directory is not an upgrade path.
