<template>
  <div class="app">
    <!-- Спиннер пока инициализируется -->
    <div v-if="!authStore.isInitialized" class="initialization-loading">
      <LoadingSpinner />
    </div>

    <!-- Основной контент после инициализации -->
    <div v-else class="app-content">
      <Header v-if="authStore.isAuthenticated" />
      <main class="main">
        <RouterView />
      </main>
      <Footer v-if="authStore.isAuthenticated" />
    </div>
  </div>
</template>

<script setup lang="ts">

import { useAuthStore } from '@/stores/auth'
import Header from '@/components/common/Header.vue'
import Footer from '@/components/common/Footer.vue'
import LoadingSpinner from '@/components/common/LoadingSpinner.vue'
import { RouterView } from 'vue-router'

const authStore = useAuthStore()
</script>

<style scoped>
.app {
  display: flex;
  flex-direction: column;
  min-height: 100vh;
  background: #f5f5f5;
}

.initialization-loading {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  background: #f5f5f5;
}

.app-content {
  display: flex;
  flex-direction: column;
  min-height: 100vh;
}

.main {
  flex: 1;
  padding: 20px;
  max-width: 1200px;
  margin: 0 auto;
  width: 100%;
}
</style>
