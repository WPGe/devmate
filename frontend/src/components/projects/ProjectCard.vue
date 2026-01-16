<template>
  <RouterLink :to="`/projects/${project.id}`" class="card">
    <div class="card-header">
      <div class="card-title">
        <h3>{{ project.name }}</h3>
        <span class="difficulty-badge" :class="`difficulty-${project.difficultyLevel}`">
          {{ getDifficultyLabel(project.difficultyLevel) }}
        </span>
      </div>
    </div>

    <p class="description">{{ project.description }}</p>

    <div v-if="project.progress" class="progress-section">
      <div class="progress-header">
        <span class="progress-label">Прогресс</span>
        <span class="progress-percentage">{{ project.progress.completionPercentage }}%</span>
      </div>
      <div class="progress-bar">
        <div
            class="progress-fill"
            :style="{ width: `${project.progress.completionPercentage}%` }"
        />
      </div>
      <span class="progress-count">
        {{ project.progress.completedTasksCount }}/{{ project.progress.totalTasksCount }}
      </span>
    </div>

    <div v-if="project.skills && project.skills.length > 0" class="skills-list">
      <span v-for="skill in project.skills.slice(0, 3)" :key="skill.id" class="skill-tag">
        {{ skill.name }}
      </span>
      <span v-if="project.skills.length > 3" class="skill-tag more">
        +{{ project.skills.length - 3 }}
      </span>
    </div>
  </RouterLink>
</template>

<script setup lang="ts">
import { RouterLink } from 'vue-router'
import type { Project } from '@/types/project'

defineProps<{
  project: Project
}>()

const getDifficultyLabel = (level: string): string => {
  const labels: Record<string, string> = {
    easy: 'Легко',
    medium: 'Средне',
    hard: 'Сложно',
  }
  return labels[level] || level
}
</script>

<style scoped>
.card {
  background: white;
  border: 1px solid #e0e6ed;
  border-radius: 8px;
  padding: 16px;
  margin-bottom: 16px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
  transition: all 0.2s ease;
  display: block;
  text-decoration: none;
  color: inherit;
}

.card:hover {
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  transform: translateY(-2px);
  border-color: #2180a0;
}

.card-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 16px;
  margin-bottom: 12px;
}

.card-title {
  flex: 1;
}

.card-title h3 {
  margin: 0 0 8px 0;
  font-size: 16px;
  color: #2c3e50;
  font-weight: 600;
}

.difficulty-badge {
  display: inline-block;
  padding: 4px 10px;
  border-radius: 4px;
  font-size: 11px;
  font-weight: 600;
  white-space: nowrap;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.difficulty-easy {
  background: #d4edda;
  color: #155724;
}

.difficulty-medium {
  background: #fff3cd;
  color: #856404;
}

.difficulty-hard {
  background: #f8d7da;
  color: #721c24;
}

.description {
  color: #7f8c8d;
  font-size: 13px;
  line-height: 1.5;
  margin: 0 0 12px 0;
}

.card-meta {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 12px;
  padding-bottom: 12px;
  border-bottom: 1px solid #e0e6ed;
  font-size: 12px;
}

.direction {
  color: #7f8c8d;
  font-weight: 500;
}

.xp {
  font-weight: 600;
  color: #2180a0;
}

.progress-section {
  margin-bottom: 12px;
}

.progress-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 6px;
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
  height: 6px;
  background: #e0e6ed;
  border-radius: 3px;
  overflow: hidden;
  margin-bottom: 4px;
}

.progress-fill {
  height: 100%;
  background: linear-gradient(90deg, #2180a0, #3db8c8);
  border-radius: 3px;
  transition: width 0.3s ease;
}

.progress-count {
  font-size: 11px;
  color: #7f8c8d;
}

.skills-list {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
}

.skill-tag {
  display: inline-block;
  padding: 4px 10px;
  background: #e8f4f8;
  color: #2180a0;
  border-radius: 4px;
  font-size: 11px;
  font-weight: 500;
  white-space: nowrap;
}

.skill-tag.more {
  background: #e0e6ed;
  color: #7f8c8d;
}

@media (max-width: 768px) {
  .card {
    padding: 14px;
    margin-bottom: 12px;
  }

  .card-title h3 {
    font-size: 15px;
  }

  .description {
    font-size: 12px;
  }
}
</style>
