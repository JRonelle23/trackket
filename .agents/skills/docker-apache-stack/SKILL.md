---
name: docker-apache-stack
description: >-
  Use this skill when building, starting, debugging, or modifying Trackket's
  Docker Compose stack, PHP 8.3 Apache VirtualHost reverse proxy, Vite HMR
  WebSocket tunneling, MySQL, Redis, or queue worker containers.
---

# Docker & Apache Stack Runbook

Use this runbook to operate and troubleshoot the Trackket container stack.

## Architecture Checkpoints

- **`app` (`php:8.3-apache`)**: Serves `/api/*` and `/sanctum/*` from `/var/www/html/public` (`AllowOverride All`), and reverse-proxies `/` plus WebSocket upgrades (`mod_proxy_wstunnel`) to `frontend:5173`.
- **`frontend` (`node:20-alpine`)**: Runs Vite on `0.0.0.0:5173` with `allowedHosts: true` and `watch.usePolling: true`.
- **`db` (`mysql:8.0`) & `redis` (`redis:7-alpine`)**: Exposed internally as `db` and `redis` with healthchecks.
- **`worker`**: Reuses `docker/app/Dockerfile` to run `php artisan queue:work`.

## Standard Startup Sequence

```bash
cp .env.example .env
cp backend/.env.example backend/.env
cp frontend/.env.example frontend/.env
docker compose up -d --build
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
```

## Verification & Troubleshooting

1. **Container health:** `docker compose ps` (confirm `db` and `redis` report `healthy`).
2. **API routing:** `curl -i http://localhost/api/health` should return `200 OK` JSON (not `403` or `404`).
3. **Apache proxy & HMR:** Inspect `docker compose logs app frontend` if WebSocket upgrades fail; verify `docker/app/000-default.conf` has `ProxyPass /api !`, `ProxyPass /sanctum !`, and `RewriteCond %{HTTP:Upgrade} websocket [NC]`.
4. **Permissions:** `docker/app/entrypoint.sh` ensures `storage` and `bootstrap/cache` are writable by `www-data` on startup.
