<script setup>
import { onMounted, ref } from 'vue'
import AppSidebar from '@/components/AppSidebar.vue'
import TopNavbar from '@/components/TopNavbar.vue'
import { useBoardStore } from '@/stores/board'

const store = useBoardStore()
const mobileSidebarOpen = ref(false)
const viewRef = ref(null)

onMounted(async () => {
  await Promise.all([store.checkApiHealth(), store.loadWorkspaces()])
})

function handleOpenCreate() {
  viewRef.value?.openCreateModal?.()
}
</script>

<template>
  <div class="flex h-screen overflow-hidden bg-slate-50">
    <!-- Mobile backdrop -->
    <div
      v-if="mobileSidebarOpen"
      class="fixed inset-0 z-20 bg-slate-900/50 lg:hidden"
      @click="mobileSidebarOpen = false"
    />

    <AppSidebar
      :mobile-open="mobileSidebarOpen"
      @close="mobileSidebarOpen = false"
    />

    <div class="flex min-w-0 flex-1 flex-col overflow-hidden">
      <TopNavbar
        @toggle-sidebar="mobileSidebarOpen = !mobileSidebarOpen"
        @open-create="handleOpenCreate"
      />

      <main class="flex-1 overflow-hidden">
        <router-view v-slot="{ Component }">
          <component :is="Component" ref="viewRef" />
        </router-view>
      </main>
    </div>
  </div>
</template>
