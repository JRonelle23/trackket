---
name: laravel-api-feature
description: >-
  Use this skill when adding or modifying Laravel REST API endpoints, database
  migrations, Eloquent models, seeders, or Sanctum-protected routes in Trackket's
  backend directory.
---

# Add or Modify a Laravel API Feature

Follow this workflow to keep Trackket's `/backend` API clean, transactional, and tested.

## Steps

1. **Schema & Migration**
   - Create a timestamped migration in `backend/database/migrations/`.
   - Use foreign key constraints (`cascadeOnDelete()` for owned children, `nullOnDelete()` for optional user references) and composite indexes for ordered Kanban queries.

2. **Eloquent Model**
   - Add or update the model in `backend/app/Models/`.
   - Define `$fillable`, `casts()`, and typed relationship methods (`BelongsTo`, `HasMany`).

3. **Controller & Validation**
   - Place API controllers in `backend/app/Http/Controllers/Api/`.
   - Validate all inputs explicitly and return JSON responses (`200`, `201`, or `204`).
   - Wrap multi-record mutations (e.g., reordering columns or tickets) in `DB::transaction(...)`.

4. **Routing**
   - Register routes in `backend/routes/api.php` (never `routes/web.php` for API endpoints).
   - Apply `auth:sanctum` middleware where authentication is required.

5. **Seeder & Feature Tests**
   - Update `backend/database/seeders/DatabaseSeeder.php` if the feature introduces core starter data.
   - Add feature tests in `backend/tests/Feature/` using `RefreshDatabase`.

## Verification

Run inside `backend/`:
```bash
php artisan route:list --path=api
php artisan test
```
Verify all routes appear as expected and every test passes.
