# Ivy Roots — Agent Instructions

## Project

- PHP library for Ivy CMS.
- Follow the PHP version declared in `composer.json`.
- PSR-4: `Ivy\` → `src/`.
- This is not a Laravel application. It uses selected Illuminate components.
- Prefer existing project abstractions and dependencies.

## Source Structure

The `src/` directory contains several top-level modules. Each module has its own `AGENTS.md` with specific instructions:

- `src/Plugin/AGENTS.md`
- `src/Setting/AGENTS.md`
- `src/Shared/AGENTS.md`
- `src/Template/AGENTS.md`
- `src/User/AGENTS.md`

Read the relevant module instructions before modifying code in that module. Follow the existing architecture and conventions.

## Shared Code

- If logic can be shared across modules, put it in src/Shared/ (e.g. src/Shared/Infrastructure/Registry/Registry.php).
- Otherwise, keep it in its own module.
- Avoid duplication; prefer one shared implementation over per-module copies.

## Development Rules

- Inspect existing implementations and callers before making changes.
- Follow PSR-4, existing PHP style, types, and naming conventions.
- Respect layer boundaries: Domain, Application, Infrastructure, Presentation.
- Preserve existing APIs unless a change is required.
- Treat request data, external responses, and filesystem paths as untrusted.
- Preserve authentication, authorization, validation, and filesystem security checks.
- Check `composer.json` before changing dependencies.
- Do not add Laravel or unnecessary dependencies.
- Make focused changes; avoid speculative code and unrelated refactoring.
- Verify that existing code is active before extending or replacing it.

## Verification

- Composer changes: `composer validate --strict`
- PHP changes: `vendor/bin/phpstan analyse src/ --level=8`
- Formatting: `vendor/bin/pint`
- Run relevant existing tests when available.
- Never claim checks passed unless they were executed.

## Reporting

Briefly report changes, modified files, verification results, and remaining issues.