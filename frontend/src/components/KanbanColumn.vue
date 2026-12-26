<script setup>
import { ref } from 'vue'
import { Plus } from 'lucide-vue-next'
import TicketCard from './TicketCard.vue'

const props = defineProps({
  column: {
    type: Object,
    required: true,
  },
})

const emit = defineEmits(['move-ticket', 'add-ticket'])

const isDragOver = ref(false)
const showQuickAdd = ref(false)
const newTitle = ref('')

function onDragOver() {
  isDragOver.value = true
}

function onDragLeave() {
  isDragOver.value = false
}

function onDrop(event) {
  isDragOver.value = false
  const rawId = event.dataTransfer.getData('text/plain')
  const ticketId = Number(rawId)
  if (ticketId) {
    emit('move-ticket', {
      ticketId,
      targetColumnId: props.column.id,
    })
  }
}

function submitQuickAdd() {
  if (!newTitle.value.trim()) return
  emit('add-ticket', {
    columnId: props.column.id,
    title: newTitle.value.trim(),
  })
  newTitle.value = ''
  showQuickAdd.value = false
}
</script>

<template>
  <section
    :class="[
      'flex h-full w-80 shrink-0 flex-col rounded-2xl border bg-slate-100/80 transition-colors',
      isDragOver ? 'border-indigo-400 bg-indigo-50/50' : 'border-slate-200/80',
    ]"
    @dragover.prevent="onDragOver"
    @dragleave="onDragLeave"
    @drop.prevent="onDrop"
  >
    <!-- Column Header -->
    <div class="flex items-center justify-between px-3.5 py-3">
      <div class="flex items-center gap-2">
        <span
          class="h-2.5 w-2.5 rounded-full"
          :style="{ backgroundColor: column.color || '#64748b' }"
        />
        <h3 class="text-sm font-semibold text-slate-800">
          {{ column.name }}
        </h3>
        <span class="rounded-full bg-slate-200/80 px-2 py-0.5 text-xs font-medium text-slate-600">
          {{ column.tickets?.length || 0 }}
        </span>
      </div>

      <button
        type="button"
        title="Quick add ticket"
        class="rounded-md p-1 text-slate-500 hover:bg-slate-200/70 hover:text-slate-800"
        @click="showQuickAdd = !showQuickAdd"
      >
        <Plus class="h-4 w-4" />
      </button>
    </div>

    <!-- Quick Add Form -->
    <form
      v-if="showQuickAdd"
      class="mx-3 mb-2 rounded-xl border border-slate-200 bg-white p-2.5 shadow-xs"
      @submit.prevent="submitQuickAdd"
    >
      <input
        v-model="newTitle"
        type="text"
        placeholder="Ticket title..."
        autofocus
        class="w-full rounded-md border border-slate-200 px-2.5 py-1.5 text-sm focus:border-indigo-500 focus:outline-none"
      />
      <div class="mt-2 flex justify-end gap-1.5">
        <button
          type="button"
          class="rounded-md px-2.5 py-1 text-xs font-medium text-slate-600 hover:bg-slate-100"
          @click="showQuickAdd = false"
        >
          Cancel
        </button>
        <button
          type="submit"
          class="rounded-md bg-indigo-600 px-2.5 py-1 text-xs font-medium text-white hover:bg-indigo-700"
        >
          Add
        </button>
      </div>
    </form>

    <!-- Cards -->
    <div class="flex-1 space-y-2.5 overflow-y-auto px-3 pb-3">
      <TicketCard
        v-for="ticket in column.tickets"
        :key="ticket.id"
        :ticket="ticket"
      />

      <div
        v-if="!column.tickets || column.tickets.length === 0"
        class="flex h-24 items-center justify-center rounded-xl border border-dashed border-slate-300 text-xs text-slate-400"
      >
        Drop tickets here
      </div>
    </div>
  </section>
</template>
