<script setup>
import { Menu, Search, Plus, Activity } from 'lucide-vue-next'
import { useBoardStore } from '@/stores/board'

defineEmits(['toggle-sidebar', 'open-create'])
const store = useBoardStore()
</script>

<template>
  <header class="flex h-14 shrink-0 items-center justify-between gap-4 border-b border-slate-200 bg-white px-4 lg:px-6">
    <!-- Left: Hamburger + Breadcrumb -->
    <div class="flex items-center gap-3 min-w-0">
      <button
        type="button"
        class="rounded-md p-1.5 text-slate-600 hover:bg-slate-100 lg:hidden"
        @click="$emit('toggle-sidebar')"
      >
        <Menu class="h-5 w-5" />
      </button>

      <div class="flex items-center gap-2 text-sm min-w-0">
        <span class="hidden text-slate-400 sm:inline truncate">
          {{ store.activeWorkspace?.name || 'Workspace' }}
        </span>
        <span class="hidden text-slate-300 sm:inline">/</span>
        <span class="font-semibold text-slate-900 truncate">
          {{ store.activeProject?.name || 'Kanban Board' }}
        </span>
        <span
          v-if="store.activeProject?.key"
          class="hidden rounded bg-slate-100 px-1.5 py-0.5 font-mono text-xs text-slate-600 md:inline"
        >
          {{ store.activeProject.key }}
        </span>
      </div>
    </div>

    <!-- Right: Search + API Health + New Ticket -->
    <div class="flex items-center gap-3">
      <div class="relative hidden sm:block">
        <Search class="pointer-events-none absolute left-2.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
        <input
          v-model="store.searchQuery"
          type="search"
          placeholder="Filter tickets..."
          class="w-48 rounded-lg border border-slate-200 bg-slate-50 py-1.5 pl-8 pr-3 text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:bg-white focus:outline-none lg:w-64"
        />
      </div>

      <!-- /api/health indicator -->
      <button
        type="button"
        title="Check /api/health"
        class="flex items-center gap-1.5 rounded-full border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-medium text-slate-700 hover:bg-slate-100"
        @click="store.checkApiHealth()"
      >
        <Activity class="h-3.5 w-3.5 text-slate-500" />
        <span
          :class="[
            'h-2 w-2 rounded-full',
            store.health.status === 'ok'
              ? 'bg-emerald-500'
              : store.health.status === 'checking'
                ? 'bg-amber-400 animate-pulse'
                : 'bg-rose-500',
          ]"
        />
        <span class="hidden md:inline">
          API: {{ store.health.status === 'ok' ? 'Healthy' : store.health.status }}
        </span>
      </button>

      <button
        type="button"
        class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-3 py-1.5 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 active:bg-indigo-800"
        @click="$emit('open-create')"
      >
        <Plus class="h-4 w-4" />
        <span class="hidden sm:inline">New Ticket</span>
      </button>
    </div>
  </header>
</template>
