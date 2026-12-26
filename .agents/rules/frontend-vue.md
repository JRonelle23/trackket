---
description: Frontend conventions for Vue 3, Pinia, Vue Router, Vite, and Tailwind CSS in Trackket.
---

# Trackket Frontend (Vue 3) Rules

- **Components:** Always use `<script setup>` with `defineProps` and `defineEmits`. Keep components focused and composable under `frontend/src/components/` and route-level pages under `frontend/src/views/`.
- **State & API:** Keep HTTP calls in `frontend/src/services/api.js` using relative `/api` paths (with `credentials: 'include'` for Sanctum) and manage reactive state in Pinia stores (`frontend/src/stores/`).
- **Tailwind CSS v4:** Import Tailwind via `@import "tailwindcss";` in `frontend/src/style.css` and `@tailwindcss/vite` in `frontend/vite.config.js`.
- **Vite in Docker:** Keep `server.host: '0.0.0.0'`, `server.strictPort: true`, `server.allowedHosts: true`, and `watch.usePolling: true` so Apache reverse-proxying and Docker bind mounts work reliably.
- **Verification:** Run `npm run build` inside `frontend/` to confirm clean bundling with zero unresolved imports or template errors.
