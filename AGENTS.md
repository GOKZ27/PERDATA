# AGENTS.md

## Project

PERDATA — Laravel 13 app (PHP 8.3+) running on Laragon (Windows). SQLite database, Tailwind CSS v4, Vite 8, laravel-vite-plugin. Uses the modern `bootstrap/app.php` structure (no `app/Http/Kernel.php`).

## Commands

```bash
# Full setup (install deps, generate key, migrate, build frontend)
composer setup

# Dev server (Artisan + Vite combined)
composer dev

# Run all tests (clears config cache first, then PHPUnit)
composer test

# Run a single test class
php artisan test --filter=ExampleTest

# Run a single test method
php artisan test --filter="test_that_true_is_true"

# Lint (Laravel Pint — no config file at project root, uses defaults)
./vendor/bin/pint

# Build frontend only
npm run build

# Migrate
php artisan migrate
php artisan migrate:fresh --seed   # reset and seed
```

## Code Style

- **PHP**: Laravel Pint (default config, no `pint.json` at root). PSR-12-ish, 4-space indent.
- **CSS/JS**: Tailwind CSS v4 via `@tailwindcss/vite` plugin. CSS entry: `resources/css/app.css`. JS entry: `resources/js/app.js` (empty). **Gotcha**: the Blade layouts (`layouts/app.blade.php`, `layouts/mobile_app.blade.php`) also load Tailwind via CDN `<script src="https://cdn.tailwindcss.com">` with inline config. Two Tailwind sources coexist — CDN handles runtime blade styles, Vite handles compiled CSS.
- **EditorConfig**: 4-space indent, LF line endings, UTF-8. YAML uses 2-space indent.

## Testing

- **PHPUnit 12** with `tests/Unit` and `tests/Feature` suites.
- Tests use an **in-memory SQLite** database (configured in `phpunit.xml`).
- `RefreshDatabase` trait is available but commented out in the example tests — uncomment when tests touch the database.
- `composer test` clears config cache before running, which is important for CI-like environments.

## Structure

```
app/
  Http/Controllers/     — Controllers (only base Controller.php exists)
  Models/               — Eloquent models (only User.php)
  Providers/            — AppServiceProvider
bootstrap/app.php       — App bootstrap (routing, middleware, exceptions)
config/                 — Standard Laravel config files
database/
  migrations/           — 3 default migrations (users, cache, jobs)
  factories/            — UserFactory
  seeders/              — DatabaseSeeder
resources/
  css/app.css           — Tailwind v4 entry, custom theme with Instrument Sans
  js/app.js             — JS entry (empty)
  views/
    layouts/app.blade.php          — Desktop-first layout (sidebar + mobile bottom-nav, CDN Tailwind/Alpine.js)
    layouts/_modals.blade.php      — Modal partial for app layout (desktop centered overlay / mobile bottom-sheet)
    layouts/mobile_app.blade.php   — Mobile-first layout (blue gradient header, floating pill bottom-nav, max-w-md)
    layouts/_mobile_modals.blade.php — Bottom-sheet modals for mobile layout
    dashboard.blade.php            — Desktop dashboard (5 tabs, uses layouts/app)
    mobile_dashboard.blade.php     — Mobile dashboard (BCA-style: hero card, grid menu, card list, uses layouts/mobile_app)
routes/
  web.php               — GET / → mobile_dashboard, GET /legacy → dashboard
  console.php           — Artisan console commands
tests/
  Feature/              — HTTP/integration tests (extends Tests\TestCase)
  Unit/                 — Pure unit tests (extends PHPUnit\Framework\TestCase)
```

## Key Details

- `.npmrc` has `ignore-scripts=true` — npm scripts from packages won't auto-run on install.
- Vite watches `resources/css`, `resources/js`, and Blade templates but **ignores** `storage/framework/views/`.
- Frontend fonts: Instrument Sans (400/500/600) loaded via `bunny` font helper from laravel-vite-plugin.
- No CI workflows, Dockerfile, or pre-commit hooks configured.
- `database/database.sqlite` exists locally but is gitignored (`database/.gitignore` has `*.sqlite*`).
- The `.env` file contains a dev `APP_KEY` — never commit `.env`.
- App locale is Indonesian (`lang="id"` on `<html>`) — UI text and view content are in Bahasa Indonesia.
