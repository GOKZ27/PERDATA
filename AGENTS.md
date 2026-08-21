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

# WhatsApp bridge (Baileys) — jalankan di terminal kedua setelah composer dev
cd wa-bridge && npm install        # sekali saja
npm.cmd start                      # scan QR saat pertama kali
```

## Code Style

- **PHP**: Laravel Pint (default config, no `pint.json` at root). PSR-12-ish, 4-space indent.
- **CSS/JS**: Tailwind CSS v4 via `@tailwindcss/vite` plugin. CSS entry: `resources/css/app.css`. JS entry: `resources/js/app.js` (empty). **Gotcha**: the Blade layouts (`layouts/app.blade.php`) also load Tailwind via CDN `<script src="https://cdn.tailwindcss.com">` with inline config. Two Tailwind sources coexist — CDN handles runtime blade styles, Vite handles compiled CSS.
- **EditorConfig**: 4-space indent, LF line endings, UTF-8. YAML uses 2-space indent.

## Testing

- **PHPUnit 12** with `tests/Unit` and `tests/Feature` suites (30 tests).
- Tests use an **in-memory SQLite** database (configured in `phpunit.xml`).
- Feature tests cover auth (`LoginTest`), CRUD + stats endpoints (`CrudApiTest`), and page rendering (`ExampleTest`).
- `composer test` clears config cache before running, which is important for CI-like environments.

## Structure

```
app/
  Http/Controllers/     — LoginController, StatsController, KaryawanController,
                          AbsensiController, OperasionalController, InventarisController,
                          Wa/InboundController (webhook bot WhatsApp)
  Models/               — User, Karyawan, Absensi, Operasional, Inventaris, WaSession, WaLog
  Services/             — AbsensiService (upsert harian bersama web & WA),
                          Wa/PhoneNumber, Wa/WaSessionManager, Wa/WaRouter (otak bot)
  Providers/            — AppServiceProvider
bootstrap/app.php       — App bootstrap (routing, middleware, exceptions; CSRF except api/wa/*)
config/
  perdata.php           — App config (target_pasang_baru_bulanan, wa_bridge_token)
database/
  migrations/           — users/cache/jobs + karyawan, absensi (+unique per day),
                          operasional, inventaris, wa_sessions+wa_logs
  factories/            — UserFactory
  seeders/              — DatabaseSeeder (admin: admin@perdata.id / admin123,
                          karyawan/inventaris hari ini + riwayat 6 hari)
resources/
  css/app.css           — Tailwind v4 entry, custom theme with Instrument Sans
  js/app.js             — JS entry (empty)
  views/
    layouts/app.blade.php      — Single responsive layout (off-canvas sidebar < lg,
                                 glass header with live clock, ambient orbs, CDN Tailwind/Alpine.js)
    layouts/_fx.blade.php      — Presentation effects (count-up .num, card tilt, ripple)
    layouts/_modals.blade.php  — Modal partial (centered overlay; bottom-sheet on small screens)
    dashboard.blade.php        — Dashboard (5 tabs + rekap, uses layouts/app)
    auth/login.blade.php       — Login page (aurora background, canvas network)
routes/
  web.php               — GET /login, POST /login|logout, GET / → dashboard (auth),
                          GET /stats, POST /absensi/quick, PATCH operasional status,
                          POST /api/wa/inbound (webhook bridge, token X-WA-TOKEN),
                          resource karyawan/absensi/operasional/inventaris
  console.php           — Artisan console commands
tests/
  Feature/              — HTTP/integration tests incl. WaInboundTest (bot flows)
  Unit/                 — Pure unit tests (extends PHPUnit\Framework\TestCase)
wa-bridge/              — Node.js Baileys bridge (WA <-> Laravel), sesi login di wa-bridge/auth/
```

## Key Details

- **Single responsive layout** — there is no separate mobile view; `layouts/app.blade.php` adapts (off-canvas sidebar < lg, bottom-sheet modals on small screens). Do not reintroduce device sniffing or `/desktop`/`/mobile` routes.
- **Bot WhatsApp** — teknisi chat nomor WA admin (bridge Baileys lokal, tanpa URL publik). Trigger `/`/`menu` membuka alur interaktif (absensi, ubah status tugas); shortcut langsung: `absen hadir`, `tugas`, `selesai 1`. Sesi percakapan di tabel `wa_sessions` (TTL 10 menit), audit di `wa_logs`. Endpoint `/api/wa/inbound` dilindungi header `X-WA-TOKEN` (`WA_BRIDGE_TOKEN` di .env, sama dengan bridge). Pengirim dikenali dari `karyawan.hp` (normalisasi 62xxx↔08xxx).
- `.npmrc` has `ignore-scripts=true` — npm scripts from packages won't auto-run on install.
- Vite watches `resources/css`, `resources/js`, and Blade templates but **ignores** `storage/framework/views/`.
- Frontend fonts: Instrument Sans (400/500/600) loaded via `bunny` font helper from laravel-vite-plugin.
- No CI workflows, Dockerfile, or pre-commit hooks configured.
- `database/database.sqlite` exists locally but is gitignored (`database/.gitignore` has `*.sqlite*`).
- The `.env` file contains a dev `APP_KEY` — never commit `.env`.
- App locale is Indonesian (`lang="id"` on `<html>`) — UI text and view content are in Bahasa Indonesia.
