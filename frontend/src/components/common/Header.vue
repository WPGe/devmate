<template>
  <header class="header">
    <div class="header-content">
      <div class="logo">
        <RouterLink to="/directions" class="logo-link">
          🚀 EditorLearning
        </RouterLink>
      </div>

      <nav class="nav-menu">
        <RouterLink
            to="/directions"
            :class="['nav-item', { active: isActive('directions') }]"
        >
          🎯 Направления
        </RouterLink>
        <RouterLink
            to="/projects"
            :class="['nav-item', { active: isActive('projects') }]"
        >
          📚 Проекты
        </RouterLink>
      </nav>

      <div class="user-menu">
        <button @click="logout" class="btn-logout">Выход</button>
      </div>
    </div>
  </header>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const route = useRoute()
const authStore = useAuthStore()

const isActive = (name: string): boolean => {
  return route.path.startsWith(`/${name}`)
}

const logout = async () => {
  await authStore.logout()
}
</script>

<style scoped>
.header {
  background: white;
  border-bottom: 1px solid #e0e6ed;
  position: sticky;
  top: 0;
  z-index: 100;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.header-content {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 var(--spacing-md);
  display: flex;
  align-items: center;
  justify-content: space-between;
  height: 60px;
}

.logo-link {
  font-size: 18px;
  font-weight: 700;
  color: #2c3e50;
  text-decoration: none;
  transition: color 0.2s ease;
}

.logo-link:hover {
  color: #2180a0;
}

.nav-menu {
  display: flex;
  gap: 24px;
  flex: 1;
  margin-left: 48px;
}

.nav-item {
  font-size: 14px;
  font-weight: 500;
  color: #7f8c8d;
  text-decoration: none;
  transition: color 0.2s ease;
  padding-bottom: 2px;
  border-bottom: 2px solid transparent;
}

.nav-item:hover {
  color: #2c3e50;
}

.nav-item.active {
  color: #2180a0;
  border-bottom-color: #2180a0;
}

.user-menu {
  display: flex;
  align-items: center;
  gap: 12px;
}

.btn-logout {
  padding: 6px 16px;
  background: #e8f4f8;
  color: #2180a0;
  border: none;
  border-radius: 4px;
  font-size: 13px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s ease;
}

.btn-logout:hover {
  background: #d1e9f0;
  color: #1a6580;
}

@media (max-width: 768px) {
  .header-content {
    height: auto;
    flex-wrap: wrap;
    padding: 12px var(--spacing-md);
  }

  .nav-menu {
    margin-left: 0;
    order: 3;
    flex-basis: 100%;
    gap: 16px;
    margin-top: 12px;
    padding-top: 12px;
    border-top: 1px solid #e0e6ed;
  }

  .nav-item {
    font-size: 13px;
  }
}
</style>