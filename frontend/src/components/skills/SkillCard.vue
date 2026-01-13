<template>
  <div class="skill-card" :class="{ [statusClass]: true }">
    <!-- Статус -->
    <div class="status-badge" :class="statusClass">
      {{ statusLabel }}
    </div>

    <!-- Заголовок -->
    <h3 class="skill-name">{{ skill.name }}</h3>

    <!-- Уровень -->
    <div class="level-badge">Level {{ skill.level }}</div>

    <!-- Описание -->
    <p class="skill-description">{{ skill.description }}</p>

    <!-- Награда XP -->
    <div class="xp-info">
      <span class="xp-label">XP Reward:</span>
      <span class="xp-value">{{ skill.xpReward }}</span>
    </div>

    <!-- Прогресс (если есть) -->
    <div v-if="skill.progress && skill.progress.status !== 'not_started'" class="progress-info">
      <div class="progress-bar">
        <div
            class="progress-fill"
            :style="{ width: `${progressPercent}%` }"
        ></div>
      </div>
      <div class="progress-text">
        <span>{{ skill.progress.xpEarned }}/{{ skill.xpReward }} XP</span>
      </div>
    </div>

    <!-- Дата завершения (если завершено) -->
    <div v-if="skill.progress?.completedAt" class="completed-date">
      ✓ Завершено {{ formatDate(skill.progress.completedAt) }}
    </div>

    <!-- Кнопка действия -->
    <RouterLink
        :to="`/directions/${directionId}/skills/${skill.id}/questions`"
        class="btn btn-primary btn-full"
    >
      Начать
    </RouterLink>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { RouterLink } from 'vue-router'
import type { Skill } from '@/api/skills'

interface Props {
  skill: Skill
  directionId: number
}

const props = defineProps<Props>()

// ✅ Используем деструктурированные props
const statusClass = computed(() => {
  if (!props.skill.progress) return 'not-started'
  return `${props.skill.progress.status}`
})

const statusLabel = computed(() => {
  if (!props.skill.progress) return 'Не начинать'
  switch (props.skill.progress.status) {
    case 'completed':
      return '✓ Завершено'
    case 'in_progress':
      return '⊘ В процессе'
    default:
      return 'Не начинать'
  }
})

const progressPercent = computed(() => {
  if (!props.skill.progress) return 0
  return Math.round((props.skill.progress.xpEarned / props.skill.xpReward) * 100)
})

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
.skill-card {
  background: white;
  border: 1px solid #ecf0f1;
  border-radius: 12px;
  padding: 20px;
  position: relative;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
  transition: all 0.2s;
  display: flex;
  flex-direction: column;
  box-sizing: border-box;
  overflow: hidden;
}

.skill-card:hover {
  box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
  transform: translateY(-4px);
}

.skill-card.completed {
  border-left: 4px solid #27ae60;
  background: #f0fdf4;
}

.skill-card.in_progress {
  border-left: 4px solid #f39c12;
  background: #fffbf0;
}

.skill-card.not_started {
  border-left: 4px solid #bdc3c7;
}

/* Статус бейдж */
.status-badge {
  position: absolute;
  top: 12px;
  right: 12px;
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 600;
  text-transform: uppercase;
}

.status-badge.completed {
  background: #d4edda;
  color: #155724;
}

.status-badge.in_progress {
  background: #fff3cd;
  color: #856404;
}

.status-badge.not_started {
  background: #e2e3e5;
  color: #383d41;
}

/* Содержимое */
.skill-name {
  margin: 0 0 8px 0;
  font-size: 18px;
  color: #2c3e50;
  padding-right: 80px;
}

.level-badge {
  display: inline-block;
  padding: 4px 8px;
  background: #e8f4f8;
  color: #2180a0;
  border-radius: 4px;
  font-size: 12px;
  font-weight: 500;
  margin-bottom: 12px;
}

.skill-description {
  color: #7f8c8d;
  font-size: 14px;
  line-height: 1.5;
  margin: 0 0 16px 0;
  flex-grow: 1;
}

.xp-info {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px;
  background: #f5f5f5;
  border-radius: 6px;
  margin-bottom: 12px;
  font-size: 13px;
}

.xp-label {
  color: #7f8c8d;
  font-weight: 500;
}

.xp-value {
  color: #2180a0;
  font-weight: 600;
}

/* Прогресс */
.progress-info {
  margin-bottom: 12px;
}

.progress-bar {
  width: 100%;
  height: 6px;
  background: #ecf0f1;
  border-radius: 3px;
  overflow: hidden;
  margin-bottom: 6px;
}

.progress-fill {
  height: 100%;
  background: linear-gradient(90deg, #2180a0, #3db8c8);
  transition: width 0.3s ease;
}

.progress-text {
  font-size: 12px;
  color: #7f8c8d;
  text-align: right;
}

.completed-date {
  font-size: 12px;
  color: #27ae60;
  font-weight: 500;
  margin-bottom: 12px;
}

/* Кнопка */
.btn {
  padding: 10px 0;           /* ← УБРАЛ горизонтальный padding */
  border: none;
  border-radius: 6px;
  font-size: 14px;
  font-weight: 500;
  cursor: pointer;
  text-decoration: none;
  display: flex;             /* ← ДОБАВИЛ flex */
  align-items: center;       /* ← центровка по вертикали */
  justify-content: center;   /* ← центровка по горизонтали */
  transition: all 0.2s;
  margin-top: auto;
  box-sizing: border-box;
  min-height: 40px;          /* ← высота вместо padding */
}

.btn-primary {
  background: #2180a0;
  color: white;
}

.btn-primary:hover {
  background: #1a6580;
}

.btn-full {
  width: calc(100% + 40px);
  margin-left: -20px;
  margin-right: -20px;
  margin-bottom: -20px;
  border-radius: 0 0 12px 12px;
  padding: 0;                /* ← УБРАЛ padding */
}
</style>
