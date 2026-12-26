import { defineStore } from 'pinia'
import { computed, ref } from 'vue'
import { api } from '@/services/api'

const MOCK_WORKSPACES = [
  {
    id: 1,
    name: 'Acme Product Org',
    slug: 'acme-product',
    projects: [
      { id: 1, name: 'Trackket Core OS', key: 'TRK', description: 'Unified Kanban & issue tracking engine' },
      { id: 2, name: 'Mobile Companion', key: 'MOB', description: 'iOS & Android field client' },
    ],
  },
  {
    id: 2,
    name: 'Platform Engineering',
    slug: 'platform-eng',
    projects: [
      { id: 3, name: 'Cloud Infrastructure', key: 'INF', description: 'Docker, CI/CD, and observability' },
    ],
  },
]

const MOCK_COLUMNS = [
  {
    id: 1,
    name: 'Backlog',
    slug: 'backlog',
    color: '#64748b',
    position: 0,
    tickets: [
      {
        id: 101,
        key: 'TRK-101',
        title: 'Design customizable workflow transition rules',
        issue_type: 'story',
        priority: 'medium',
        position: 0,
        board_column_id: 1,
        assignee: { id: 1, name: 'Alex Rivera', initials: 'AR' },
        metadata: { labels: ['workflow', 'architecture'], story_points: 5 },
      },
    ],
  },
  {
    id: 2,
    name: 'To Do',
    slug: 'todo',
    color: '#3b82f6',
    position: 1,
    tickets: [
      {
        id: 102,
        key: 'TRK-102',
        title: 'Configure Sanctum SPA cookie authentication flow',
        issue_type: 'task',
        priority: 'high',
        position: 0,
        board_column_id: 2,
        assignee: { id: 2, name: 'Sam Chen', initials: 'SC' },
        metadata: { labels: ['security', 'api'], story_points: 3 },
      },
    ],
  },
  {
    id: 3,
    name: 'In Progress',
    slug: 'in-progress',
    color: '#f59e0b',
    position: 2,
    tickets: [
      {
        id: 103,
        key: 'TRK-103',
        title: 'Build drag-and-drop Kanban board column persistence',
        issue_type: 'story',
        priority: 'urgent',
        position: 0,
        board_column_id: 3,
        assignee: { id: 1, name: 'Alex Rivera', initials: 'AR' },
        metadata: { labels: ['frontend', 'kanban'], story_points: 8 },
      },
    ],
  },
  {
    id: 4,
    name: 'Review',
    slug: 'review',
    color: '#8b5cf6',
    position: 3,
    tickets: [
      {
        id: 104,
        key: 'TRK-104',
        title: 'Fix Apache mod_proxy_wstunnel WebSocket HMR header',
        issue_type: 'bug',
        priority: 'high',
        position: 0,
        board_column_id: 4,
        assignee: { id: 3, name: 'Jordan Lee', initials: 'JL' },
        metadata: { labels: ['docker', 'apache'], story_points: 2 },
      },
    ],
  },
  {
    id: 5,
    name: 'Done',
    slug: 'done',
    color: '#10b981',
    position: 4,
    tickets: [
      {
        id: 105,
        key: 'TRK-105',
        title: 'Initialize Trackket monorepo and Docker Compose stack',
        issue_type: 'task',
        priority: 'medium',
        position: 0,
        board_column_id: 5,
        assignee: { id: 2, name: 'Sam Chen', initials: 'SC' },
        metadata: { labels: ['devops'], story_points: 3 },
      },
    ],
  },
]

export const useBoardStore = defineStore('board', () => {
  const workspaces = ref([])
  const activeWorkspaceId = ref(null)
  const activeProjectId = ref(null)
  const columns = ref([])
  const searchQuery = ref('')
  const loading = ref(false)
  const usingMockFallback = ref(false)
  const health = ref({
    status: 'checking',
    service: 'trackket-api',
    timestamp: null,
  })

  const activeWorkspace = computed(() =>
    workspaces.value.find((w) => w.id === activeWorkspaceId.value) || workspaces.value[0] || null
  )

  const activeProject = computed(() => {
    for (const ws of workspaces.value) {
      const found = (ws.projects || []).find((p) => p.id === activeProjectId.value)
      if (found) return found
    }
    return activeWorkspace.value?.projects?.[0] || null
  })

  const filteredColumns = computed(() => {
    const q = searchQuery.value.trim().toLowerCase()
    if (!q) return columns.value
    return columns.value.map((col) => ({
      ...col,
      tickets: (col.tickets || []).filter(
        (t) =>
          t.title.toLowerCase().includes(q) ||
          (t.key && t.key.toLowerCase().includes(q)) ||
          (t.issue_type && t.issue_type.toLowerCase().includes(q))
      ),
    }))
  })

  async function checkApiHealth() {
    health.value = { ...health.value, status: 'checking' }
    try {
      const data = await api.checkHealth()
      health.value = {
        status: data.status || 'ok',
        service: data.service || 'trackket-api',
        timestamp: data.timestamp || new Date().toISOString(),
      }
    } catch {
      health.value = {
        status: 'offline',
        service: 'trackket-api',
        timestamp: null,
      }
    }
  }

  async function loadWorkspaces() {
    loading.value = true
    try {
      const data = await api.getWorkspaces()
      workspaces.value = data.data || data
      usingMockFallback.value = false
    } catch {
      workspaces.value = structuredClone(MOCK_WORKSPACES)
      usingMockFallback.value = true
    } finally {
      loading.value = false
    }

    if (workspaces.value.length > 0 && !activeWorkspaceId.value) {
      activeWorkspaceId.value = workspaces.value[0].id
      const firstProject = workspaces.value[0].projects?.[0]
      if (firstProject) {
        await selectProject(firstProject.id)
      }
    }
  }

  async function selectProject(projectId) {
    activeProjectId.value = projectId
    for (const ws of workspaces.value) {
      if ((ws.projects || []).some((p) => p.id === projectId)) {
        activeWorkspaceId.value = ws.id
        break
      }
    }

    loading.value = true
    try {
      if (usingMockFallback.value) {
        columns.value = structuredClone(MOCK_COLUMNS)
      } else {
        const data = await api.getProjectBoard(projectId)
        columns.value = data.columns || []
      }
    } catch {
      columns.value = structuredClone(MOCK_COLUMNS)
      usingMockFallback.value = true
    } finally {
      loading.value = false
    }
  }

  async function moveTicket(ticketId, targetColumnId, targetPosition = null) {
    let movedTicket = null
    for (const col of columns.value) {
      const idx = col.tickets.findIndex((t) => t.id === ticketId)
      if (idx !== -1) {
        ;[movedTicket] = col.tickets.splice(idx, 1)
        break
      }
    }

    if (!movedTicket) return

    const targetCol = columns.value.find((c) => c.id === targetColumnId)
    if (!targetCol) return

    const insertAt =
      targetPosition === null || targetPosition > targetCol.tickets.length
        ? targetCol.tickets.length
        : Math.max(0, targetPosition)

    movedTicket.board_column_id = targetColumnId
    targetCol.tickets.splice(insertAt, 0, movedTicket)

    targetCol.tickets.forEach((t, i) => {
      t.position = i
    })

    if (!usingMockFallback.value) {
      try {
        await api.moveTicket(ticketId, {
          board_column_id: targetColumnId,
          position: insertAt,
        })
      } catch {
        // Optimistic UI remains responsive; reload on next sync if needed
      }
    }
  }

  async function addTicket(columnId, { title, issue_type = 'task', priority = 'medium' }) {
    const col = columns.value.find((c) => c.id === columnId)
    if (!col || !title.trim()) return

    const projectKey = activeProject.value?.key || 'TRK'
    const nextNumber =
      columns.value.reduce((acc, c) => acc + c.tickets.length, 0) + 101

    if (usingMockFallback.value) {
      col.tickets.push({
        id: Date.now(),
        key: `${projectKey}-${nextNumber}`,
        title: title.trim(),
        issue_type,
        priority,
        position: col.tickets.length,
        board_column_id: columnId,
        assignee: { id: 1, name: 'Alex Rivera', initials: 'AR' },
        metadata: { labels: ['new'] },
      })
      return
    }

    const created = await api.createTicket({
      project_id: activeProjectId.value,
      board_column_id: columnId,
      title: title.trim(),
      issue_type,
      priority,
    })
    col.tickets.push(created.data || created)
  }

  return {
    workspaces,
    activeWorkspaceId,
    activeProjectId,
    activeWorkspace,
    activeProject,
    columns,
    filteredColumns,
    searchQuery,
    loading,
    usingMockFallback,
    health,
    checkApiHealth,
    loadWorkspaces,
    selectProject,
    moveTicket,
    addTicket,
  }
})
