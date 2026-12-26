<script setup>
import { ref } from 'vue'
import KanbanColumn from '@/components/KanbanColumn.vue'
import { useBoardStore } from '@/stores/board'

const store = useBoardStore()

const showModal = ref(false)
const form = ref({
  title: '',
  issue_type: 'task',
  priority: 'medium',
  columnId: null,
})

function openCreateModal() {
  form.value = {
    title: '',
    issue_type: 'task',
    priority: 'medium',
    columnId: store.columns[0]?.id || null,
  }
  showModal.value = true
}

async function submitCreate() {
  if (!form.value.title.trim() || !form.value.columnId) return
  await store.addTicket(form.value.columnId, {
    title: form.value.title,
    issue_type: form.value.issue_type,
    priority: form.value.priority,
  })
  showModal.value = false
}

function handleMoveTicket({ ticketId, targetColumnId }) {
  store.moveTicket(ticketId, targetColumnId)
}

function handleQuickAdd({ columnId, title }) {
  store.addTicket(columnId, { title })
}

defineExpose({ openCreateModal })
</script>

<template>
  <div class="flex h-full flex-col">
    <!-- Board sub-header -->
    <div class="flex flex-wrap items-center justify-between gap-2 px-4 py-3 lg:px-6">
      <div>
        <h1 class="text-lg font-semibold text-slate-900">
          {{ store.activeProject?.name || 'Kanban Board' }}
        </h1>
        <p class="text-xs text-slate-500">
          {{ store.activeProject?.description || 'Drag cards across workflow stages to update status.' }}
        </p>
      </div>
    </div>

    <!-- Columns -->
    <div class="flex-1 overflow-x-auto px-4 pb-6 lg:px-6">
      <div class="flex h-full min-h-[28rem] items-start gap-4">
        <KanbanColumn
          v-for="column in store.filteredColumns"
          :key="column.id"
          :column="column"
          @move-ticket="handleMoveTicket"
          @add-ticket="handleQuickAdd"
        />
      </div>
    </div>

    <!-- Create Ticket Modal -->
    <div
      v-if="showModal"
      class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4"
      @click.self="showModal = false"
    >
      <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
        <h2 class="text-base font-semibold text-slate-900">Create New Ticket</h2>
        <form class="mt-4 space-y-4" @submit.prevent="submitCreate">
          <div>
            <label class="block text-xs font-medium text-slate-700">Title</label>
            <input
              v-model="form.title"
              type="text"
              required
              placeholder="e.g., Implement sprint velocity chart"
              class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none"
            />
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-xs font-medium text-slate-700">Issue Type</label>
              <select
                v-model="form.issue_type"
                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none"
              >
                <option value="task">Task</option>
                <option value="bug">Bug</option>
                <option value="story">Story</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-medium text-slate-700">Priority</label>
              <select
                v-model="form.priority"
                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none"
              >
                <option value="low">Low</option>
                <option value="medium">Medium</option>
                <option value="high">High</option>
                <option value="urgent">Urgent</option>
              </select>
            </div>
          </div>

          <div>
            <label class="block text-xs font-medium text-slate-700">Column</label>
            <select
              v-model="form.columnId"
              class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none"
            >
              <option v-for="col in store.columns" :key="col.id" :value="col.id">
                {{ col.name }}
              </option>
            </select>
          </div>

          <div class="flex justify-end gap-2 pt-2">
            <button
              type="button"
              class="rounded-lg px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100"
              @click="showModal = false"
            >
              Cancel
            </button>
            <button
              type="submit"
              class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
            >
              Create Ticket
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>
