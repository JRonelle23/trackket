const API_BASE = import.meta.env.VITE_API_BASE_URL || '/api'

async function request(path, options = {}) {
  const response = await fetch(`${API_BASE}${path}`, {
    credentials: 'include',
    headers: {
      Accept: 'application/json',
      'Content-Type': 'application/json',
      ...(options.headers || {}),
    },
    ...options,
  })

  if (!response.ok) {
    const message = await response.text()
    throw new Error(message || `Request failed with status ${response.status}`)
  }

  if (response.status === 204) {
    return null
  }

  return response.json()
}

export const api = {
  checkHealth() {
    return request('/health')
  },
  getWorkspaces() {
    return request('/workspaces')
  },
  getProjectBoard(projectId) {
    return request(`/projects/${projectId}/board`)
  },
  createTicket(payload) {
    return request('/tickets', {
      method: 'POST',
      body: JSON.stringify(payload),
    })
  },
  moveTicket(ticketId, payload) {
    return request(`/tickets/${ticketId}/move`, {
      method: 'PATCH',
      body: JSON.stringify(payload),
    })
  },
}
