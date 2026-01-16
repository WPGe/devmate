<template>
  <div class="progress-container">
    <div class="progress-header">
      <h3>Прогресс</h3>
      <div class="progress-percentage">
        <span class="percentage-value">{{ progress.completionPercentage }}%</span>
      </div>
    </div>

    <div class="progress-bar-section">
      <div class="progress-bar">
        <div class="progress-fill" :style="{ width: `${progress.completionPercentage}%` }" />
      </div>
      <p class="progress-text">
        {{ progress.completedTasksCount }} / {{ progress.totalTasksCount }} задач завершено
      </p>
    </div>

    <div class="progress-details">
      <div class="detail-item">
        <span class="label">Статус:</span>
        <span class="value" :class="`status-${progress.status}`">
          {{ getStatusLabel(progress.status) }}
        </span>
      </div>
      <div class="detail-item">
        <span class="label">Опыт:</span>
        <span class="value">+{{ progress.xpEarned }} XP</span>
      </div>
      <div v-if="progress.startedAt" class="detail-item">
        <span class="label">Начато:</span>
        <span class="value">{{ formatDate(progress.startedAt) }}</span>
      </div>
      <div v-if="progress.completedAt" class="detail-item">
        <span class="label">Завершено:</span>
        <span class="value">{{ formatDate(progress.completedAt) }}</span>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { ProjectProgress } from '@/types/project'

defineProps<{
  progress: ProjectProgress
}>()

const getStatusLabel = (status: string): string => {
  const labels: Record<string, string> = {
    not_started: 'Не начинался',
    in_progress: 'В процессе',
    completed: 'Завершен',
  }
  return labels[status] || status
}

const formatDate = (dateString: string): string => {
  const date = new Date(dateString)
  return date.toLocaleDateString('ru-RU', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  })
}
</script>

<style scoped>
.progress-container {
  padding: 16px;
  background: #f0f9fb;
  border-radius: 8px;
}

.progress-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 16px;
}

.progress-header h3 {
  margin: 0;
  font-size: 14px;
  font-weight: 600;
  color: var(--color-text);
}

.progress-percentage {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 48px;
  height: 48px;
  background: var(--color-primary);
  color: white;
  border-radius: 50%;
  font-weight: 600;
}

.percentage-value {
  font-size: 16px;
}

.progress-bar-section {
  margin-bottom: 16px;
}

.progress-bar {
  width: 100%;
  height: 8px;
  background: var(--color-border);
  border-radius: 4px;
  overflow: hidden;
  margin-bottom: 8px;
}

.progress-fill {
  height: 100%;
  background: linear-gradient(90deg, var(--color-primary), var(--color-primary-light));
  transition: width 0.3s ease;
  border-radius: 4px;
}

.progress-text {
  margin: 0;
  font-size: 12px;
  color: var(--color-text-light);
}

.progress-details {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
  gap: 12px;
}

.detail-item {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.detail-item .label {
  font-size: 12px;
  color: var(--color-text-light);
  text-transform: uppercase;
  letter-spacing: 0.05em;
  font-weight: 500;
}

.detail-item .value {
  font-size: 13px;
  font-weight: 600;
  color: var(--color-text);
}

.value.status-not_started {
  color: var(--color-text-light);
}

.value.status-in_progress {
  color: #f59e0b;
}

.value.status-completed {
  color: #22c55e;
}

@media (max-width: 768px) {
  .progress-details {
    grid-template-columns: 1fr;
  }
}
</style>
