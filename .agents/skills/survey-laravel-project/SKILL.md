---
name: survey-laravel-project
description: Establishes facts about this Laravel project from its own files - PHP and Laravel versions, packages, drivers and services, frontend, tests and the test database, CI, environments and directory structure - each with the file it came from. Use in step 2 of project-initialization, and when a work item's context file, design or review needs a version, package, driver or behaviour established from the code.
---

# Survey the Laravel project

Turns the ground rule "check before you state anything" into steps. Every fact gets the file it came from. A fact the files don't settle becomes a question, not a guess.

**Use when.**

- You are about to state a version, a package, a driver, or how something behaves.
- [project-initialization](../../workflows/project-initialization.md), step 2, asks for the survey of the current state.
- A context file, a technical design or a review needs a fact from the code.
- A prompt asks you to confirm that tests use a database separate from any shared one.

**Not for.** Deciding anything. The survey records what is there. Choices go to the user, or through an ADR.

## Source of truth

If this skill and these files disagree, the files win.

- [project-initialization](../../workflows/project-initialization.md), step 2
- [architecture-design template](../../templates/architecture/architecture-design.md), Current state section
- [technology-stack](../../context/technology-stack.md), [repository-map](../../context/repository-map.md) and [domain-map](../../context/domain-map.md): the facts they ask for

## Safety

- **Read; don't change.** Don't install or update dependencies, run migrations, build or clear caches, or run any command that writes. If `vendor/` or `node_modules/` is missing, work from the files and say so. Installing them needs the user's go-ahead.
- **Keep secrets out.** Prefer `.env.example` to `.env`. If you must read an env file, record only key names and non-secret values such as a driver name. Never copy a password, key or token into any file or report (`git.5`).
- **Run tests only where the step says so.** Read `phpunit.xml` to find the test database. A survey doesn't run the suite unless its workflow step asks for it, as project-initialization step 2 does, and then only after confirming that the suite uses a test database separate from any shared one, and that no config is cached.
- **Artisan, read-only and local.** Run only read-only commands such as `php artisan --version` or `php artisan route:list`, and only if the app can boot without reaching a shared database or an external service. Don't run `php artisan migrate:status` or similar against a shared database.

## Where to look

| Fact | Look in | Notes |
| --- | --- | --- |
| PHP version | `composer.json`, `require.php` for the constraint. CI files, Dockerfiles or the hosting configuration for the version that runs | Record both if they differ |
| Laravel version | `composer.lock`, package `laravel/framework` | `composer.json` holds only a constraint |
| Composer packages | `composer.json` `require` and `require-dev`, with installed versions from `composer.lock` | Direct dependencies, for the Installed packages table in technology-stack.md |
| npm packages and frontend stack | `package.json` and its lock file, `vite.config.*`, plus `livewire/livewire` or `inertiajs/inertia-laravel` in `composer.json` | |
| Drivers: database, cache, queue, session, broadcasting, mail, filesystem | The defaults in `config/*.php`, and the key names in `.env.example` | A config default can be overridden per environment. Record which env key controls it |
| Bootstrap: middleware, exception handling, scheduling | The Laravel 11 skeleton: `bootstrap/app.php` and `routes/console.php`. Older skeletons: `app/Http/Kernel.php`, `app/Console/Kernel.php`, `app/Exceptions/Handler.php` | An upgraded app can keep the older layout. Check which files exist before citing one |
| Routes | `routes/*.php`; `php artisan route:list` | |
| UI: layouts, shared components and design tokens | Blade: `resources/views/layouts/`, `resources/views/components/`, `app/View/Components/`. Livewire: `app/Livewire/`, `resources/views/livewire/`. Inertia: the pages, layouts and components folders under `resources/js/`. The CSS framework's configuration | Folder names vary by starter kit. For design-system.md |
| Tenancy | A tenancy package in `composer.json` and its config file, the tenant model, global scopes, Filament panel tenancy | |
| Admin panels | Filament panel providers (by default under `app/Providers/Filament/`), and the Filament version in `composer.lock` | |
| Tests | `phpunit.xml`, `tests/Pest.php`, `pestphp/pest` in `require-dev`, the folders under `tests/` | |
| Test database | The `<env>` entries in `phpunit.xml`, such as `DB_CONNECTION` and `DB_DATABASE`, and `.env.testing` if it exists | Tells you whether tests run against a database separate from any shared one. If it isn't clear, it isn't confirmed |
| Code quality tools | `pint.json`, `phpstan.neon` or `phpstan.neon.dist`, `rector.php`, ESLint and Prettier configuration, `composer.json` `scripts` | |
| CI and deployment | `.github/workflows/`, `.gitlab-ci.yml`, `bitbucket-pipelines.yml`, Dockerfiles, deploy scripts | |
| Structure and patterns | `app/`, `composer.json` `autoload.psr-4`, `database/migrations/` | Describe what exists, such as modules, actions and services, with one example path each |
| Git | `git branch -a`, `git tag`, `git log --oneline -20` | Read-only |

## Steps

1. **Name the facts you need, and why.** For a narrow question, check only what it needs. A full survey is for project initialization.
2. **Read the sources** in the table. Cite each fact as `path` with its key, or `path:line`.
3. **Compare sources that can disagree,** such as a constraint and the lock file, or a config default and an env key. Record both, and say which applies where.
4. **Turn every gap into a question.** Anything the files don't settle becomes a `Q-n` in `status.md` ([manage-work-item](../manage-work-item/SKILL.md)).
5. **Put the facts where the task needs them:** the Current state section, the Source column of a context file ([fill-context](../fill-context/SKILL.md)), or the design.

## Output

- Facts, each with its source.
- `Q-n`s for what the files don't settle.
- What couldn't be checked, and why. For example: "`vendor/` is missing, so `route:list` wasn't run."

## Handoff check

Distinguish a declared version range, the locked version and the running version. Report which sources were available and any mismatch, without inferring runtime behavior from a manifest alone.

## Related skills

- [fill-context](../fill-context/SKILL.md): writing the facts into `.agents/context/`.
- [apply-rules](../apply-rules/SKILL.md): when a fact settles, or leaves open, a project decision.
- [design-ui](../design-ui/SKILL.md): surveying the existing UI before a design.
