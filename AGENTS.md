# Trackket Agent Guidelines

Trackket is a unified project management and work OS monorepo combining visual Kanban boards, customizable team workflows, and agile issue tracking.

## Repository Layout

- `/backend` — Laravel 12 REST API (PHP 8.3+ target in Docker) with Laravel Sanctum.
- `/frontend` — Vue 3 (`<script setup>`), Vite, Pinia, Vue Router, and Tailwind CSS v4.
- `/docker` — Dockerfiles and Apache VirtualHost config (`docker/app/000-default.conf`).
- `/docs/logs` — Timestamped session and architectural decision logs.
- `/.agents` — Project-specific agent rules and on-demand skills.

## Core Conventions

1. **API & Routing Boundary:**
   - All backend endpoints live under `/api/*` (defined in `backend/routes/api.php`) or `/sanctum/*`.
   - Apache (`docker/app/000-default.conf`) serves `/api/*` and `/sanctum/*` from Laravel and reverse-proxies all other paths (plus Vite HMR WebSockets) to `frontend:5173`.
2. **Backend Standards:**
   - Use Eloquent models with explicit `$fillable` and `casts()` methods.
   - Validate all controller inputs via `$request->validate(...)` or Form Requests.
   - Wrap multi-row ordering updates (such as Kanban card moves) in `DB::transaction(...)`.
   - Always add or update PHPUnit feature tests in `backend/tests/Feature/` when changing API behavior.
3. **Frontend Standards:**
   - Use Vue 3 Composition API with `<script setup>` exclusively.
   - Centralize API calls in `frontend/src/services/api.js` and shared state in Pinia stores (`frontend/src/stores/`).
   - Style with Tailwind CSS utility classes; avoid ad-hoc custom CSS unless necessary.
4. **Verification Before Finishing:**
   - Backend: run `php artisan test` inside `backend/`.
   - Frontend: run `npm run build` (or `npm.cmd run build` on Windows PowerShell when script execution is restricted) inside `frontend/`.
   - Never commit `.env` files; update `.env.example` files when introducing new environment variables.
