# RentIQue

RentIQue is a Laravel 13 application using the official Vue starter kit:

- Laravel 13 / PHP 8.3+
- Vue 3 + TypeScript + Inertia 3
- Tailwind CSS 4 + Vite Plus
- Fortify authentication

## Local setup

One-time Laragon setup:

1. Select PHP 8.3+ from `Menu > PHP > Version`.
2. Select `Menu > Tools > Path > Add Laragon to Path`.
3. Restart PowerShell or VS Code so it picks up the new PATH.

After that, normal terminals use Laragon's PHP, Composer, and Node.js. Run:

```powershell
composer setup
npm run dev
```

In a second terminal, start the Laravel server with `php artisan serve`, or use
the application’s `composer dev` script to run the configured development
processes together.

The current repository is scaffolded with Laravel 13 and requires PHP 8.3+.
The Laragon setup above selects the supported runtime for this project.

## Quality checks

```powershell
composer lint:check
composer types:check
npm run check
npm run types:check
php artisan test
```

See [AGENTS.md](AGENTS.md) for the project conventions used by coding agents.
