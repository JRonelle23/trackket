# Trackket

Unified project management and work OS web application combining visual Kanban boards, customizable team workflows, and agile issue tracking.

## Architecture

- **Backend (`/backend`)**: Laravel RESTful API (PHP 8.3+ in Docker) with Laravel Sanctum for SPA/API authentication.
- **Frontend (`/frontend`)**: Vue 3 (`<script setup>`), Vite, Pinia, Vue Router, and Tailwind CSS.
- **Database & Cache**: MySQL 8.0 and Redis (cache & background queue workers).
- **Reverse Proxy (`app`)**: PHP 8.3 Apache (`php:8.3-apache`) with `mod_rewrite`, `mod_proxy`, `mod_proxy_http`, and `mod_proxy_wstunnel`. Routes `/api/*` and `/sanctum/*` to Laravel while reverse-proxying all other traffic and Vite HMR WebSockets to the `frontend` container.

## Repository Structure

```text
trackket/
├── backend/                  # Laravel API application
├── frontend/                 # Vue 3 + Vite + Tailwind CSS SPA
├── docker/
│   ├── app/
│   │   ├── Dockerfile        # PHP 8.3 + Apache + Composer + PHP extensions
│   │   └── 000-default.conf  # Apache VirtualHost & WebSocket reverse proxy
│   └── frontend/
│       └── Dockerfile        # Node 20 Vite dev server
├── docker-compose.yml        # app, frontend, db, redis, worker services
└── .env.example              # Docker Compose environment variables
```

## Quick Start (Docker)

1. **Copy environment files:**
   ```bash
   cp .env.example .env
   cp backend/.env.example backend/.env
   cp frontend/.env.example frontend/.env
   ```

2. **Build and start all containers:**
   ```bash
   docker compose up -d --build
   ```

3. **Generate Laravel application key, run migrations, and seed starter data:**
   ```bash
   docker compose exec app php artisan key:generate
   docker compose exec app php artisan migrate --seed
   ```

4. **Access the application:**
   - **Web App (via Apache reverse proxy):** http://localhost
   - **API Health Check:** http://localhost/api/health

## Useful Docker Commands

```bash
# View container status
docker compose ps

# Follow logs across all services
docker compose logs -f

# Run backend test suite
docker compose exec app php artisan test

# Stop containers
docker compose down
```
