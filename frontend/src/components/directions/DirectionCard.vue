<template>
  <div class="card">
    <div class="card-header">
      <div class="card-title">
        <h3>{{ direction.name }}</h3>
        <span class="skill-count">
          {{ direction.skillCount }} навыков
        </span>
      </div>
      <RouterLink
          :to="`/directions/${direction.id}`"
          class="btn btn-primary btn-small"
      >
        Перейти
      </RouterLink>
    </div>

    <p class="description">{{ direction.description }}</p>

    <div class="progress-section">
      <div class="progress-header">
        <span class="progress-label">Прогресс</span>
        <span class="progress-percentage">{{ direction.userProgressPercentage }}%</span>
      </div>
      <div class="progress-bar">
        <div
            class="progress-fill"
            :style="{ width: `${direction.userProgressPercentage}%` }"
        ></div>
      </div>
    </div>

    <div class="card-footer">
      <span class="created-date">
        Создано: {{ formatDate(direction.createdAt) }}
      </span>
    </div>
  </div>
</template>

<script setup lang="ts">
import { RouterLink } from 'vue-router'
import type { Direction } from '@/api/directions'

interface Props {
  direction: Direction
}

defineProps<Props>()

const formatDate = (dateString: string): string => {
  const date = new Date(dateString)
  return date.toLocaleDateString('ru-RU', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
  })
}
</script>

<style scoped>
.card {
  background: white;
  border: 1px solid #ecf0f1;
  border-radius: 8px;
  padding: 20px;
  margin-bottom: 16px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
  transition: all 0.2s;
}

.card:hover {
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  transform: translateY(-2px);
}

.card-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 12px;
}

.card-title {
  flex: 1;
}

.card-title h3 {
  margin: 0 0 8px 0;
  font-size: 18px;
  color: #2c3e50;
}

.skill-count {
  display: inline-block;
  padding: 4px 12px;
  background: #e8f4f8;
  color: #3498db;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 500;
}

.description {
  color: #7f8c8d;
  font-size: 14px;
  line-height: 1.5;
  margin: 0 0 16px 0;
}

.progress-section {
  margin: 16px 0;
}

.progress-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 8px;
  font-size: 12px;
}

.progress-label {
  color: #7f8c8d;
  font-weight: 500;
}

.progress-percentage {
  color: #2180a0;
  font-weight: 600;
}

.progress-bar {
  width: 100%;
  height: 8px;
  background: #ecf0f1;
  border-radius: 4px;
  overflow: hidden;
}

.progress-fill {
  height: 100%;
  background: linear-gradient(90deg, #2180a0, #3db8c8);
  border-radius: 4px;
  transition: width 0.3s ease;
}

.card-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-top: 12px;
  border-top: 1px solid #ecf0f1;
  font-size: 12px;
  color: #7f8c8d;
}

.created-date {
  font-size: 12px;
}

.btn {
  padding: 8px 16px;
  border: none;
  border-radius: 6px;
  font-size: 14px;
  font-weight: 500;
  cursor: pointer;
  text-decoration: none;
  display: inline-block;
  transition: all 0.2s;
}

.btn-primary {
  background: #2180a0;
  color: white;
}

.btn-primary:hover {
  background: #1a6580;
}

.btn-small {
  padding: 6px 12px;
  font-size: 13px;
}
</style>
