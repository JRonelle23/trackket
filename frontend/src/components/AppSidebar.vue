<script setup>
import { Layers, FolderKanban, X } from 'lucide-vue-next'
import { useBoardStore } from '@/stores/board'

defineProps({
  mobileOpen: {
    type: Boolean,
    default: false,
  },
})

const emit = defineEmits(['close'])
const store = useBoardStore()

function handleSelectProject(projectId) {
  store.selectProject(projectId)
  emit('close')
}
</script>

<template>
  <aside
    :class="[
      'fixed inset-y-0 left-0 z-30 flex w-64 flex-col border-r border-slate-200 bg-slate-900 text-slate-100 transition-transform duration-200 lg:static lg:translate-x-0',
      mobileOpen ? 'translate-x-0' : '-translate-x-full',
    ]"
  >
    <!-- Brand -->
    <div class="flex h-14 items-center justify-between border-b border-slate-800 px-4">
      <div class="flex items-center gap-2.5">
        <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-500 font-bold text-white shadow-sm">
          T
        </div>
        <div>
          <span class="text-base font-semibold tracking-tight text-white">Trackket</span>
          <span class="ml-1.5 rounded bg-indigo-500/20 px-1.5 py-0.5 text-[10px] font-medium text-indigo-300">
            OS
          </span>
        </div>
      </div>
      <button
        type="button"
        class="rounded-md p-1 text-slate-400 hover:bg-slate-800 hover:text-white lg:hidden"
        @click="emit('close')"
      >
        <X class="h-5 w-5" />
      </button>
    </div>

    <!-- Workspaces & Projects -->
    <nav class="flex-1 space-y-6 overflow-y-auto px-3 py-4">
      <div v-for="workspace in store.workspaces" :key="workspace.id" class="space-y-1.5">
        <div class="flex items-center gap-2 px-2 text-xs font-semibold uppercase tracking-wider text-slate-400">
          <Layers class="h-3.5 w-3.5 text-slate-500" />
          <span class="truncate">{{ workspace.name }}</span>
        </div>

        <div class="space-y-0.5">
          <button
            v-for="project in workspace.projects || []"
            :key="project.id"
            type="button"
            :class="[
              'flex w-full items-center justify-between rounded-lg px-2.5 py-2 text-left text-sm transition-colors',
              store.activeProjectId === project.id
                ? 'bg-indigo-600 text-white font-medium shadow-sm'
                : 'text-slate-300 hover:bg-slate-800 hover:text-white',
            ]"
            @click="handleSelectProject(project.id)"
          >
            <span class="flex items-center gap-2.5 truncate">
              <FolderKanban class="h-4 w-4 shrink-0 opacity-80" />
              <span class="truncate">{{ project.name }}</span>
            </span>
            <span
              :class="[
                'ml-2 rounded px-1.5 py-0.5 text-[10px] font-mono',
                store.activeProjectId === project.id
                  ? 'bg-indigo-500/50 text-indigo-100'
                  : 'bg-slate-800 text-slate-400',
              ]"
            >
              {{ project.key }}
            </span>
          </button>
        </div>
      </div>
    </nav>

    <!-- Footer status -->
    <div class="border-t border-slate-800 p-3 text-xs text-slate-400">
      <div class="flex items-center justify-between">
        <span>Mode</span>
        <span
          :class="[
            'rounded-full px-2 py-0.5 text-[11px] font-medium',
            store.usingMockFallback
              ? 'bg-amber-500/15 text-amber-300'
              : 'bg-emerald-500/15 text-emerald-300',
          ]"
        >
          {{ store.usingMockFallback ? 'Local Preview' : 'API Connected' }}
        </span>
      </div>
    </div>
  </aside>
</template>
