---
name: coding-standards
description: How PHP and frontend code is written - formatting, static analysis, typing, naming, errors, time, debugging leftovers and dependencies.
applies_to: [database-engineer, backend-engineer, frontend-engineer, integration-engineer, ai-engineer, test-engineer, devops-engineer, code-reviewer]
---

# Coding standards

How code is written so that it reads the same everywhere and tools can check it.

**How to read these rules.**

- MUST and MUST NOT are mandatory; breaking one is a finding.
- SHOULD is the default; deviate only with a reason recorded in the work item's `status.md` or in an ADR.
- A rule with neither MUST nor SHOULD is a MUST.
- Cite a rule by its ID, for example `coding-standards.4`.
- These rules override the defaults in `.agents/roles/`.

**Severity of violations.** Low for formatting and naming. Medium for typing, error handling and leftover debug code. High for `env()` outside config files (`coding-standards.9`).

## Project decisions

| Decision | Record in |
| --- | --- |
| PHP version | `.agents/context/technology-stack.md` |
| Whether files declare `strict_types=1` | `.agents/context/technology-stack.md` |
| Pint preset or `pint.json` rules | `pint.json` in the repository |
| Static analysis tool and level (for example Larastan level N) | `.agents/context/technology-stack.md` |
| JavaScript or TypeScript; ESLint and Prettier configuration | `.agents/context/technology-stack.md` |
| Whether the UI is localised | `.agents/context/technology-stack.md` |

## Rules

### Tooling

- **coding-standards.1** PHP MUST be formatted with Pint using the repository's configuration. CI runs `vendor/bin/pint --test`. Formatting is never argued about in review.
- **coding-standards.2** New code MUST NOT add static-analysis errors at the recorded level, with the recorded tool, run in CI on every change. The baseline may only shrink. Every `@phpstan-ignore` carries a reason.
- **coding-standards.3** Frontend code MUST pass the lint, format and type-check scripts in `package.json`, where they exist.
- **coding-standards.4** Whether to declare `strict_types=1` MUST follow the recorded decision, and the choice MUST be the same in every new file.

### Types and structure

- **coding-standards.5** Every parameter, return value and property of the methods and named functions in new code MUST be typed. Closures and arrow functions SHOULD type their parameters, and may leave the return type out, as Laravel's generated code does. Use PHPDoc only for what native types cannot express, such as `@return Collection<int, Invoice>`.
- **coding-standards.6** Fixed sets of values MUST be PHP backed enums, not class constants or magic strings.
- **coding-standards.7** Data passed between layers SHOULD be readonly value objects or DTOs, not loose arrays.
- **coding-standards.8** Methods SHOULD do one thing. Extract a method or class when a method needs comments to explain its sections.

### Laravel usage

- **coding-standards.9** `env()` MUST only be called inside `config/` files. Everywhere else, use `config()`. Once `config:cache` has run, the `.env` file isn't loaded, so `env()` outside config files sees only variables the process environment really has. It usually returns null, but not on every platform, which hides the bug. *(High.)*
- **coding-standards.10** Use `now()`, `today()` or Carbon for time, never `time()`, `date()` or `new DateTime()`, so that tests can freeze time.
- **coding-standards.11** If the UI is localised, every user-facing string MUST go through `__()` or `trans()`.
- **coding-standards.12** Create classes with `php artisan make:*` where a generator exists.

### Naming

- **coding-standards.13** Follow Laravel's naming conventions:

  | Thing | Convention | Example |
  | --- | --- | --- |
  | Model | singular, PascalCase | `Invoice` |
  | Table | plural, snake_case | `invoices` |
  | Pivot table | singular model names, alphabetical | `invoice_tag` |
  | Column | snake_case; `_at` for timestamps, `is_` or `has_` for booleans, `<model>_id` for foreign keys | `paid_at`, `is_active`, `customer_id` |
  | Controller | resource name + `Controller` | `InvoiceController` |
  | Form Request | verb + resource + `Request` | `StoreInvoiceRequest` |
  | Action | verb phrase | `IssueInvoice` |
  | Job | verb phrase | `SendInvoiceReminder` |
  | Event | past tense | `InvoicePaid` |
  | Listener | what it does | `SendPaymentReceipt` |
  | Policy | model + `Policy` | `InvoicePolicy` |
  | Enum | singular | `InvoiceStatus` |
  | Route URI | plural, kebab-case | `/credit-notes` |
  | Route name | dot-separated | `credit-notes.store` |
  | Config key | snake_case | `billing.grace_days` |

- **coding-standards.14** Domain terms MUST match `.agents/context/domain-glossary.md`. One concept has one name.

### Errors

- **coding-standards.15** Never swallow exceptions. No empty `catch` blocks, and no catching `\Throwable` or `\Exception` without rethrowing or reporting it.
- **coding-standards.16** Throw domain-specific exceptions for business failures. Convert them to HTTP responses in the exception handler, not in each controller.

### Cleanliness

- **coding-standards.17** Committed code MUST NOT contain debug calls (`dd()`, `dump()`, `ray()`, `var_dump()`, `console.log()`), commented-out code, or a `TODO` without an issue or work item reference.
- **coding-standards.18** Comments explain why, not what. Delete comments that restate the code.

### Dependencies

- **coding-standards.19** Add dependencies with caret constraints (`^x.y`), and commit `composer.lock` and the npm lock file. Development tools go in `require-dev` or `devDependencies`.

## How to check

- `vendor/bin/pint --test`, the configured static analysis, and `npm run lint` (if it exists) pass.
- Search the diff for `env(` outside `config/`, and for `dd(`, `dump(`, `ray(`, `var_dump(` and `console.log(`. There should be no hits.
- With Pest: `arch()->expect(['dd', 'dump', 'ray', 'var_dump'])->not->toBeUsed();`

## Related

- Rules: `architecture.md`, `testing.md`, `git.md`
- Checklist: `.agents/checklists/code-review.md`
