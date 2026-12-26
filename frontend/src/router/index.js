import { createRouter, createWebHistory } from 'vue-router'
import BoardView from '@/views/BoardView.vue'

const routes = [
  {
    path: '/',
    name: 'board',
    component: BoardView,
  },
  {
    path: '/projects/:projectId',
    name: 'project-board',
    component: BoardView,
  },
]

export default createRouter({
  history: createWebHistory(),
  routes,
})
