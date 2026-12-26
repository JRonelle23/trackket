---
name: vue-kanban-component
description: >-
  Use this skill when creating or updating Vue 3 components, Pinia stores,
  Kanban drag-and-drop interactions, or Tailwind CSS views in Trackket's
  frontend directory.
---

# Build a Vue 3 Kanban UI Feature

Follow this workflow when extending Trackket's `/frontend` application.

## Steps

1. **API Client First**
   - Add any new backend endpoint calls to `frontend/src/services/api.js` using the shared `request()` helper (`credentials: 'include'`, `Accept: application/json`).

2. **Pinia Store Action**
   - Add reactive state, computed selectors, and actions in `frontend/src/stores/board.js` (or a new store in `frontend/src/stores/`).
   - For Kanban drag-and-drop or quick-add interactions, apply optimistic state updates before/alongside the API call.

3. **Vue Component (`<script setup>`)**
   - Create reusable UI components in `frontend/src/components/` and route views in `frontend/src/views/`.
   - Use Tailwind CSS utility classes and ensure mobile responsiveness (collapsible sidebar, horizontal scroll for Kanban columns).

4. **Routing**
   - Register new views in `frontend/src/router/index.js` if adding a top-level page.

## Verification

Run inside `frontend/`:
```bash
npm run build
```
Confirm the Vite production bundle compiles cleanly with zero errors.
