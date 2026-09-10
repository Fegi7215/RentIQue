# RentIQue agent guide

## Stack

- Laravel 13 with PHP 8.3 or newer.
- Vue 3, TypeScript, Inertia 3, Tailwind CSS 4, and Vite Plus.
- Fortify provides authentication and account-management flows.
- `resources/js/app.ts` is the frontend entrypoint; `vite.config.ts` is the Vite configuration.

## Work sequence

1. Read the relevant route, controller, request, model, and page before editing.
2. Keep request validation in Form Request classes and authorization in policies or gates.
3. Keep server-rendered page data in Inertia props and keep page-specific UI in `resources/js/pages`.
4. Reuse components from `resources/js/components` and `resources/js/components/ui` before adding new primitives.
5. Run the narrowest relevant check, then the full checks when the change crosses PHP and TypeScript boundaries.

## Commands

Use the scripts in `composer.json` and `package.json` as the source of truth:

- `composer setup` installs PHP dependencies, creates the local environment, migrates the database, and builds assets.
- `composer dev` starts the configured Laravel development processes.
- `composer lint:check`, `composer types:check`, and `php artisan test` validate PHP changes.
- `npm run check` and `npm run types:check` validate frontend changes.

## Repository conventions

- Use four-space indentation, single-quoted PHP/TypeScript strings where the formatter chooses them, and small focused changes.
- Prefer named routes and Wayfinder-generated client helpers over hard-coded URLs.
- Treat `resources/js/actions`, `resources/js/routes`, and `resources/js/wayfinder` as generated output; regenerate them through the project tooling instead of hand-editing them.
- Keep secrets in `.env`; update `.env.example` when a new variable is required.
- Do not commit `vendor`, `node_modules`, build output, or `.env`.

## Completion bar

A change is complete when its behavior is covered by the nearest appropriate test or check, formatting/type checks pass for touched code, and the final summary names any check that could not run because the host runtime is unsupported.
