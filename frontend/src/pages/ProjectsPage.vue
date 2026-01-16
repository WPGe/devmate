<template>
  <div class="projects-page">
    <div class="page-header">
      <h1>🎯 Твои проекты</h1>
      <div class="stats">
        <span class="stat">
          <strong>{{ projectsStore.totalProjects }}</strong> проектов
        </span>
        <span class="stat">
          <strong>{{ projectsStore.completedProjects }}</strong> завершено
        </span>
        <span class="stat progress-stat">
          Средний прогресс: <strong>{{ projectsStore.averageProgress }}%</strong>
        </span>
      </div>
    </div>

    <!-- Загрузка -->
    <div v-if="projectsStore.loading" class="loading">
      <LoadingSpinner />
    </div>

    <!-- Ошибка -->
    <div v-else-if="projectsStore.error" class="error-state">
      <p class="error-message">{{ projectsStore.error }}</p>
      <button @click="projectsStore.fetchProjects()" class="btn btn-primary">
        Попробовать еще раз
      </button>
    </div>

    <!-- Список проектов -->
    <div v-else-if="projectsStore.projects.length > 0" class="projects-list">
      <ProjectCard
          v-for="project in projectsStore.projects"
          :key="project.id"
          :project="project"
      />
    </div>

    <!-- Пусто -->
    <div v-else class="empty-state">
      <p>📭 Проектов не найдено</p>
      <p class="empty-text">Попробуйте позже или свяжитесь с поддержкой</p>
    </div>
  </div>
</template>

<script setup lang="ts">
import { onMounted } from 'vue'
import { useProjectsStore } from '@/stores/projects'
import ProjectCard from '@/components/projects/ProjectCard.vue'
import LoadingSpinner from '@/components/common/LoadingSpinner.vue'

const projectsStore = useProjectsStore()

onMounted(() => {
  projectsStore.fetchProjects()
})
</script>

<style scoped>
.projects-page {
  max-width: 1000px;
  margin: 0 auto;
  padding: 0 var(--spacing-md);
}

.page-header {
  margin-bottom: 32px;
  padding-top: 20px;
}

.page-header h1 {
  margin: 0 0 16px 0;
  font-size: 32px;
  color: var(--color-text);
}

.stats {
  display: flex;
  gap: 24px;
  flex-wrap: wrap;
  font-size: 14px;
  color: var(--color-text-light);
}

.stat {
  display: flex;
  align-items: center;
  gap: 4px;
}

.stat strong {
  color: var(--color-text);
  font-weight: 600;
}

.progress-stat {
  display: flex;
  align-items: center;
  gap: 4px;
  padding: 6px 12px;
  background: #e8f4f8;
  border-radius: 6px;
  color: #2180a0;
}

.progress-stat strong {
  color: #2180a0;
}

.loading {
  display: flex;
  justify-content: center;
  padding: 60px 20px;
}

.projects-list {
  /* Каждая карточка рендерится с margin-bottom */
}

.empty-state {
  text-align: center;
  padding: 60px 20px;
  color: var(--color-text-light);
}

.empty-state p {
  margin: 0;
  font-size: 18px;
}

.empty-text {
  font-size: 14px;
  margin-top: 8px !important;
}

.error-state {
  text-align: center;
  padding: 60px 20px;
  color: var(--color-text-light);
}

.error-message {
  color: var(--color-error);
  margin-bottom: 16px;
  font-size: 16px;
}

.btn {
  padding: 8px 16px;
  border: none;
  border-radius: 6px;
  font-size: 14px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-primary {
  background: var(--color-primary);
  color: white;
}

.btn-primary:hover {
  background: var(--color-primary-dark);
}
</style>
