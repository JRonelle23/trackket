---
description: Backend conventions for Laravel 12 API endpoints, Sanctum auth, migrations, and PHPUnit tests in Trackket.
---

# Trackket Backend (Laravel) Rules

- **API Responses:** Return consistent JSON payloads (`['data' => ...]` for resources/collections, `201` on creation, `204` on deletion).
- **Domain Hierarchy:** Preserve the relational chain `Workspace -> Project -> BoardColumn -> Ticket`, with cascading deletes on parent records and `nullOnDelete()` on user foreign keys (`owner_id`, `assignee_id`, `reporter_id`).
- **Ticket Invariants:**
  - `issue_type` must be one of `Ticket::ISSUE_TYPES` (`task`, `bug`, `story`).
  - `priority` must be one of `Ticket::PRIORITIES` (`low`, `medium`, `high`, `urgent`).
  - `metadata` is cast to `array` (JSON column) for extensible custom fields.
- **Sanctum Auth:** Keep `statefulApi()` enabled in `backend/bootstrap/app.php` and `supports_credentials => true` in `backend/config/cors.php`.
- **Testing:** Run `php artisan test` in `backend/` (uses in-memory SQLite per `phpunit.xml`) and ensure all feature tests pass before completing backend work.
