<script setup>
import { Bug, CheckSquare, Bookmark, AlertCircle, ArrowUp, Minus, ArrowDown } from 'lucide-vue-next'

const props = defineProps({
  ticket: {
    type: Object,
    required: true,
  },
})

const typeConfig = {
  bug: { icon: Bug, color: 'text-rose-600 bg-rose-50 border-rose-200', label: 'Bug' },
  story: { icon: Bookmark, color: 'text-emerald-600 bg-emerald-50 border-emerald-200', label: 'Story' },
  task: { icon: CheckSquare, color: 'text-sky-600 bg-sky-50 border-sky-200', label: 'Task' },
}

const priorityConfig = {
  urgent: { icon: AlertCircle, color: 'text-rose-600', label: 'Urgent' },
  high: { icon: ArrowUp, color: 'text-amber-600', label: 'High' },
  medium: { icon: Minus, color: 'text-slate-500', label: 'Medium' },
  low: { icon: ArrowDown, color: 'text-slate-400', label: 'Low' },
}

function onDragStart(event) {
  event.dataTransfer.effectAllowed = 'move'
  event.dataTransfer.setData('text/plain', String(props.ticket.id))
}

function getInitials(assignee) {
  if (!assignee) return null
  if (assignee.initials) return assignee.initials
  return assignee.name
    .split(' ')
    .map((p) => p[0])
    .join('')
    .slice(0, 2)
    .toUpperCase()
}
</script>

<template>
  <article
    draggable="true"
    class="group cursor-grab rounded-xl border border-slate-200 bg-white p-3.5 shadow-xs transition-all hover:border-indigo-300 hover:shadow-md active:cursor-grabbing"
    @dragstart="onDragStart"
  >
    <!-- Top row: Key + Issue type -->
    <div class="mb-2 flex items-center justify-between gap-2">
      <span class="font-mono text-xs font-medium text-slate-500">
        {{ ticket.key || `TRK-${ticket.id}` }}
      </span>
      <span
        :class="[
          'inline-flex items-center gap-1 rounded-md border px-1.5 py-0.5 text-[11px] font-medium',
          (typeConfig[ticket.issue_type] || typeConfig.task).color,
        ]"
      >
        <component
          :is="(typeConfig[ticket.issue_type] || typeConfig.task).icon"
          class="h-3 w-3"
        />
        {{ (typeConfig[ticket.issue_type] || typeConfig.task).label }}
      </span>
    </div>

    <!-- Title -->
    <h4 class="text-sm font-medium leading-snug text-slate-900 group-hover:text-indigo-700">
      {{ ticket.title }}
    </h4>

    <!-- Metadata labels -->
    <div
      v-if="ticket.metadata?.labels?.length"
      class="mt-2.5 flex flex-wrap gap-1.5"
    >
      <span
        v-for="label in ticket.metadata.labels"
        :key="label"
        class="rounded bg-slate-100 px-1.5 py-0.5 text-[11px] font-medium text-slate-600"
      >
        {{ label }}
      </span>
    </div>

    <!-- Footer: Priority + Story Points + Assignee -->
    <div class="mt-3 flex items-center justify-between border-t border-slate-100 pt-2.5">
      <div class="flex items-center gap-2">
        <span
          :class="['inline-flex items-center gap-1 text-xs font-medium', (priorityConfig[ticket.priority] || priorityConfig.medium).color]"
          :title="`Priority: ${ticket.priority}`"
        >
          <component
            :is="(priorityConfig[ticket.priority] || priorityConfig.medium).icon"
            class="h-3.5 w-3.5"
          />
          <span class="capitalize">{{ ticket.priority }}</span>
        </span>

        <span
          v-if="ticket.metadata?.story_points"
          class="rounded-full bg-slate-100 px-1.5 py-0.5 text-[11px] font-semibold text-slate-600"
        >
          {{ ticket.metadata.story_points }} pts
        </span>
      </div>

      <div
        v-if="ticket.assignee"
        :title="ticket.assignee.name"
        class="flex h-6 w-6 items-center justify-center rounded-full bg-indigo-100 text-[11px] font-semibold text-indigo-700 ring-2 ring-white"
      >
        {{ getInitials(ticket.assignee) }}
      </div>
    </div>
  </article>
</template>
