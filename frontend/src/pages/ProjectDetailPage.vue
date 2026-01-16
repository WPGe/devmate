<template>
  <div class="project-detail-page">
    <!-- Кнопка назад -->
    <RouterLink to="/projects" class="btn-back">
      ← Назад к проектам
    </RouterLink>

    <!-- Загрузка -->
    <div v-if="projectsStore.loading" class="loading-container">
      <LoadingSpinner />
      <p>Загружаем проект...</p>
    </div>

    <!-- Ошибка -->
    <div v-else-if="error" class="error-container">
      <p class="error-message">{{ error }}</p>
      <button @click="loadProject" class="btn btn-primary">
        Попробовать еще раз
      </button>
    </div>

    <!-- Содержимое проекта -->
    <div v-else-if="project" class="project-content">
      <!-- Заголовок и основная информация -->
      <div class="project-header">
        <div class="header-main">
          <div class="difficulty-badge" :class="`difficulty-${project.difficultyLevel}`">
            {{ getDifficultyLabel(project.difficultyLevel) }}
          </div>
          <h1>{{ project.name }}</h1>
          <p class="description">{{ project.description }}</p>

          <!-- Информация о направлении и опыте -->
          <div class="meta-info">
            <div class="meta-item">
              <span class="label">Опыт:</span>
              <span class="value">+{{ project.totalXp }} XP</span>
            </div>
          </div>
        </div>

        <!-- Прогресс (если есть) -->
        <div v-if="project.progress" class="progress-section">
          <ProgressBar :progress="project.progress" />
          <button
              v-if="project.progress.status === 'not_started'"
              @click="startProject"
              class="btn btn-primary btn-lg"
              :disabled="isStarting"
          >
            {{ isStarting ? 'Запускаем...' : 'Начать проект' }}
          </button>
        </div>
      </div>

      <!-- Навыки -->
      <ProjectSkills
          v-if="project.skills && project.skills.length > 0"
          :skills="project.skills"
      />

      <!-- Задачи -->
      <ProjectTasks
          v-if="project.tasks && project.tasks.length > 0"
          :tasks="project.tasks"
      />
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { useProjectsStore } from '@/stores/projects'
import type { Project } from '@/types/project'
import ProjectSkills from '@/components/projects/ProjectSkills.vue'
import ProjectTasks from '@/components/projects/ProjectTasks.vue'
import ProgressBar from '@/components/projects/ProgressBar.vue'
import LoadingSpinner from '@/components/common/LoadingSpinner.vue'
import { RouterLink } from 'vue-router'

const route = useRoute()
const projectsStore = useProjectsStore()

// ============ STATE ============
const project = ref<Project | null>(null)
const error = ref<string | null>(null)
const isStarting = ref(false)

// ============ METHODS ============
const loadProject = async () => {
  try {
    error.value = null
    const projectId = parseInt(route.params.id as string)
    project.value = await projectsStore.fetchProjectById(projectId)
  } catch (err) {
    error.value = projectsStore.error || 'Ошибка при загрузке проекта'
  }
}

const startProject = async () => {
  if (!project.value) return

  try {
    isStarting.value = true
    await projectsStore.startProject(project.value.id)
    // Store уже обновил проект, просто обновляем локальную ссылку
    const projectId = parseInt(route.params.id as string)
    project.value = projectsStore.getProjectById(projectId) || null
  } catch (err) {
    error.value = projectsStore.error || 'Ошибка при запуске проекта'
  } finally {
    isStarting.value = false
  }
}

const getDifficultyLabel = (level: string): string => {
  const labels: Record<string, string> = {
    easy: 'Легко',
    medium: 'Средне',
    hard: 'Сложно',
  }
  return labels[level] || level
}

// ============ LIFECYCLE ============
onMounted(() => {
  loadProject()
})
</script>

<style scoped>
.project-detail-page {
  max-width: 900px;
  margin: 0 auto;
  padding: 0 var(--spacing-md);
}

.btn-back {
  display: inline-block;
  background: none;
  border: none;
  color: var(--color-primary);
  cursor: pointer;
  font-size: 14px;
  padding: 8px 0;
  margin-bottom: 24px;
  transition: color 0.2s;
  text-decoration: none;
}

.btn-back:hover {
  color: var(--color-primary-dark);
}

.loading-container,
.error-container {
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

.btn-primary:hover:not(:disabled) {
  background: var(--color-primary-dark);
}

.btn-primary:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.btn-lg {
  padding: 12px 24px;
  font-size: 16px;
}

.project-content {
  display: flex;
  flex-direction: column;
  gap: 24px;
}

.project-header {
  display: flex;
  justify-content: space-between;
  gap: 32px;
  padding: 20px;
  background: white;
  border-radius: 8px;
  border: 1px solid var(--color-border);
  box-shadow: var(--shadow-sm);
}

.header-main {
  flex: 1;
}

.difficulty-badge {
  display: inline-block;
  padding: 4px 12px;
  border-radius: 4px;
  font-size: 12px;
  font-weight: 600;
  margin-bottom: 16px;
  text-transform: uppercase;
}

.difficulty-easy {
  background: rgba(34, 197, 94, 0.15);
  color: #22c55e;
}

.difficulty-medium {
  background: rgba(245, 158, 11, 0.15);
  color: #f59e0b;
}

.difficulty-hard {
  background: rgba(239, 68, 68, 0.15);
  color: #ef4444;
}

.project-header h1 {
  margin: 0 0 8px 0;
  font-size: 28px;
  color: var(--color-text);
}

.description {
  font-size: 14px;
  color: var(--color-text-light);
  margin: 8px 0 16px 0;
  line-height: 1.6;
}

.meta-info {
  display: flex;
  gap: 32px;
  margin-top: 16px;
  padding-top: 16px;
  border-top: 1px solid var(--color-border);
}

.meta-item {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.meta-item .label {
  font-size: 12px;
  color: var(--color-text-light);
  text-transform: uppercase;
  letter-spacing: 0.05em;
  font-weight: 500;
}

.meta-item .value {
  font-size: 14px;
  font-weight: 600;
  color: var(--color-text);
}

.progress-section {
  display: flex;
  flex-direction: column;
  gap: 16px;
  padding-top: 16px;
  min-width: 250px;
}

@media (max-width: 768px) {
  .project-header {
    flex-direction: column;
  }

  .progress-section {
    min-width: auto;
  }

  .project-header h1 {
    font-size: 20px;
  }

  .meta-info {
    flex-direction: column;
    gap: 12px;
  }
}
</style>
