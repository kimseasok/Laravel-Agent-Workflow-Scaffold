# Compatibility and evidence

This file separates what the scaffold has demonstrated from what its portable rules are designed to support. A compatibility claim is not considered proven until the named command or manual scenario has run against that version.

## Current evidence

| Area | Demonstrated | Evidence or limit |
| --- | --- | --- |
| Maintenance scripts | PHP 8.1 and PHP 8.5 | The scaffold CI runs every dependency-free checker and test on both versions. |
| Installer | Fresh Laravel 13 application | Dry-run and real installation passed on Laravel 13.47.0 and again on Laravel 13.48.0 with PHP 8.3.35. The rebuilt app passed its two baseline tests in SQLite memory. The 161 installed scaffold-manifest hashes matched the current source files. |
| Laravel Boost | Boost 2 on Laravel 13 | The integration-marker and preserved-block behaviour has been exercised. |
| Initialization workflow | Laravel 13.48.0, disposable local setup | The rebuilt setup passed guarded CI and independent reviews. The user approved all 12 context files and the local fast-forward. The readiness checker still reported 52 rows reserved for deferred or later decisions. |
| Feature delivery | Laravel 13.48.0, rebuilt Team Checklist | The rebuilt feature passed independent code and security review, all 21 functional acceptance criteria, and post-merge CI with 26 tests and 201 assertions. The original feature-planning artifacts were lost during a restart. |
| Release management and resume | Laravel 13.48.0, local simulation | The approved 0.1.0 simulation passed 21 post-release HTTP checks on the pinned candidate. Teardown preserved SQLite. A separate No-go persisted across a fresh verification session. |
| Standalone bug fix | Completed local workflow in a Laravel 13.48.0 clone | Independent reproduction, failed-then-passing regression, review and live QA passed. The approved merge and 0.1.1 simulation on `96692b4` passed 27 tests with 205 assertions and 11 loopback HTTP checks. |
| Incident and hotfix | Completed local workflow in a Laravel 13.48.0 clone | Preserved evidence of the readiness failure, restored the known-good artifact and verified the fix. Independent staging and the final simulation on `3761379` each passed 23 HTTP checks. Merge-back CI passed, and the incident records closed at `d929fa4`. |
| Infrastructure change | Reviewed, merged and applied in a private Laravel 13.48.0 clone | A synthetic missing extension stopped CI at the new platform check. The prior baseline passed full CI. The approved apply of `c37e2bc` passed both platform checks and 26 tests with 201 assertions. The records-only close merge awaits approval. |
| Workflow stops | Structural checks and live disposable exercises | Observed stops for a missing decision, dirty worktree, unavailable reviewer, failed test, blocking review finding, and denied approval. A failed health check also triggered local rollback and preserved SQLite. |
| Laravel 11.57.2 | Installer, fresh-app baseline and adapted Checklist on PHP 8.3.35 | Dry-run and real installs, 165 installed Markdown checks and two baseline tests passed. An independently reviewed synchronous queue adapter restored caller context on success and failure. Candidate `a5a55ed` passed 26 guarded tests, 204 assertions and 21 independent loopback checks. Exact-candidate CI still fails its locked audit on the newest stable Laravel 11 release returned by Composer. Laravel 11 is past its [upstream security support window](https://laravel.com/docs/12.x/releases#support-policy). |
| Laravel 12.77.0 | Installer, adapted Checklist and reviewed setup drafts on PHP 8.3.35 | Dry-run and real installs, 165 installed Markdown checks and both SQLite baseline tests passed. The adapted candidate passed 26 guarded tests with 201 assertions and a clean locked audit. The documented setup commands passed and all 12 context drafts were reconciled. Independent loopback QA passed 22 checks, including a rejected tokenless form with zero writes. Formal setup approval, local merge and workflow validation remain open. |

Version-sensitive framework statements in the rules currently name Laravel 13.46 where their implementation details were inspected. Project initialization requires a fresh sweep of the installed framework, and the same sweep is required after a Laravel major upgrade.

## Compatibility protocol

For every Laravel major version claimed as supported:

1. Create a disposable fresh application for that major version.
2. Run the installer in dry-run and real modes, then run `check-agents.php` and `check-agents.php --setup`.
3. Run initialization through every step, including the installed-version framework sweep, CI, test database proof and setup review.
4. Run the scenarios in [VALIDATION.md](VALIDATION.md) through their stated stopping point with independent review sessions.
5. Record the exact Laravel, PHP, first-party package and Boost versions, the commit tested, the commands and results.
6. Update the table above only from that recorded evidence.

Package-specific statements are verified against the installed version during initialization. The scaffold does not infer compatibility from a version constraint alone.
