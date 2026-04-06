---
name: copilot-instructions
description: "Workspace instructions for the TecnologiaWeb2 Laravel project. Use when: running dev, testing, adding migrations, updating frontend, writing API routes, creating resources."
---

# TecnologiaWeb2 — Workspace Instructions

Brief guidance for common tasks, conventions, and commands used across this Laravel + Vite project.

1) Project overview
- Stack: Laravel (PHP), Vite (frontend), TailwindCSS, Pest for tests.
- Layout: Models in `app/Models`, controllers in `app/Http/Controllers`, views in `resources/views`.

2) Key commands
- Setup: `composer run setup` (installs deps, copies env, runs migrations/seeds)
- Dev: `composer run dev` (local server + frontend dev)
- Frontend dev: `npm run dev`
- Build frontend: `npm run build`
- Tests: `composer run test` (uses Pest / `php artisan test`)
- Artisan: `php artisan serve`, `php artisan migrate`, `php artisan make:model` etc.

3) Architecture & conventions
- Routes: `routes/web.php` for web views, `routes/api.php` for API endpoints.
- Use `apiResource`/`resource` routes for controllers managing models.
- Factories & seeders: `database/factories`, `database/seeders`.
- Tests: use `tests/Unit` and `tests/Feature` with Pest conventions.

4) Code style & language
- Follow PSR-12 for PHP code. Keep code clear and idiomatic.
- Comments and user-facing texts may be in Spanish — prefer concise messages.

5) Common workflows
- Add Model + Migration: `php artisan make:model Name -m`
- Run migrations locally: `php artisan migrate`
- Run only backend tests: `composer run test` or `php artisan test --filter=Name`

6) Notes & pitfalls
- Prefer `php artisan test` or `composer run test` (Pest-enabled) over invoking `phpunit` directly.
- Avoid using a global `applyTo: "**"` in per-file instructions; this workspace file already targets relevant folders.

If you'd like, I can (A) place these instructions under `.github/` instead of the root, (B) extend sections with examples (routes, controller templates), or (C) add file-specific instructions for `resources/views` and `app/Models`.
