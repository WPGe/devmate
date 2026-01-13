<template>
  <div class="skills-page">
    <!-- Заголовок -->
    <div class="page-header">
      <RouterLink to="/directions" class="back-link">
        ← Назад к направлениям
      </RouterLink>

      <h1>{{ direction?.name || 'Навыки' }}</h1>
      <p class="description">{{ direction?.description }}</p>
    </div>

    <!-- Статистика -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-value">{{ skillsStore.totalSkills }}</div>
        <div class="stat-label">Всего навыков</div>
      </div>
      <div class="stat-card completed">
        <div class="stat-value">{{ skillsStore.completedSkills }}</div>
        <div class="stat-label">Завершено</div>
      </div>
      <div class="stat-card in-progress">
        <div class="stat-value">{{ skillsStore.inProgressSkills }}</div>
        <div class="stat-label">В процессе</div>
      </div>
      <div class="stat-card xp">
        <div class="stat-value">{{ skillsStore.totalXpEarned }}/{{ skillsStore.totalXpReward }}</div>
        <div class="stat-label">XP заработано</div>
      </div>
    </div>

    <!-- Общий прогресс -->
    <div class="overall-progress">
      <div class="progress-header">
        <span class="progress-label">Общий прогресс по направлению</span>
        <span class="progress-percentage">{{ skillsStore.averageProgress }}%</span>
      </div>
      <div class="progress-bar">
        <div
            class="progress-fill"
            :style="{ width: `${skillsStore.averageProgress}%` }"
        ></div>
      </div>
    </div>

    <!-- Список навыков -->
    <div v-if="skillsStore.loading" class="loading">
      <LoadingSpinner />
    </div>

    <div v-else-if="skillsStore.sortedSkills.length > 0" class="skills-list">
      <SkillCard
          v-for="skill in skillsStore.sortedSkills"
          :key="skill.id"
          :skill="skill"
          :direction-id="directionId"
      />
    </div>

    <div v-else class="empty-state">
      <p>📭 Навыки не найдены</p>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed, onMounted } from 'vue'
import { useRoute, RouterLink } from 'vue-router'
import { useDirectionsStore } from '@/stores/directions'
import { useSkillsStore } from '@/stores/skills'
import SkillCard from '@/components/skills/SkillCard.vue'
import LoadingSpinner from '@/components/common/LoadingSpinner.vue'

const route = useRoute()
const directionsStore = useDirectionsStore()
const skillsStore = useSkillsStore()

const directionId = computed(() => parseInt(route.params.id as string))

const direction = computed(() => {
  return directionsStore.getDirectionById(directionId.value)
})

onMounted(async () => {
  // Если направления не загружены - загружаем
  if (directionsStore.directions.length === 0) {
    await directionsStore.fetchDirections()
  }

  // Загружаем навыки для этого направления
  await skillsStore.fetchSkillsByDirection(directionId.value)
})
</script>

<style scoped>
.skills-page {
  max-width: 1000px;
  margin: 0 auto;
  padding: 0 var(--spacing-md);
}

.page-header {
  margin-bottom: 32px;
  padding-top: 20px;
}

.back-link {
  display: inline-block;
  color: #2180a0;
  text-decoration: none;
  margin-bottom: 16px;
  font-size: 14px;
  font-weight: 500;
  transition: all 0.2s;
}

.back-link:hover {
  color: #1a6580;
  transform: translateX(-4px);
}

.page-header h1 {
  margin: 0 0 8px 0;
  font-size: 32px;
  color: #2c3e50;
}

.description {
  color: #7f8c8d;
  font-size: 16px;
  margin: 0;
  line-height: 1.5;
}

/* Статистика */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 16px;
  margin-bottom: 32px;
}

.stat-card {
  background: white;
  border: 1px solid #ecf0f1;
  border-radius: 8px;
  padding: 20px;
  text-align: center;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
  transition: all 0.2s;
}

.stat-card:hover {
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  transform: translateY(-2px);
}

.stat-card.completed {
  border-left: 4px solid #27ae60;
}

.stat-card.in-progress {
  border-left: 4px solid #f39c12;
}

.stat-card.xp {
  border-left: 4px solid #3498db;
}

.stat-value {
  font-size: 28px;
  font-weight: 600;
  color: #2180a0;
  margin-bottom: 8px;
}

.stat-label {
  font-size: 14px;
  color: #7f8c8d;
  font-weight: 500;
}

/* Общий прогресс */
.overall-progress {
  background: white;
  border: 1px solid #ecf0f1;
  border-radius: 8px;
  padding: 20px;
  margin-bottom: 32px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.progress-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 12px;
}

.progress-label {
  font-size: 14px;
  font-weight: 500;
  color: #2c3e50;
}

.progress-percentage {
  font-size: 16px;
  font-weight: 600;
  color: #2180a0;
}

.progress-bar {
  width: 100%;
  height: 10px;
  background: #ecf0f1;
  border-radius: 5px;
  overflow: hidden;
}

.progress-fill {
  height: 100%;
  background: linear-gradient(90deg, #2180a0, #3db8c8);
  border-radius: 5px;
  transition: width 0.3s ease;
}

/* Список навыков */
.skills-list {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 20px;
  margin-bottom: 40px;
}

.loading {
  display: flex;
  justify-content: center;
  padding: 60px 20px;
}

.empty-state {
  text-align: center;
  padding: 60px 20px;
  color: #7f8c8d;
}

.empty-state p {
  margin: 0;
  font-size: 18px;
}

/* Responsive */
@media (max-width: 768px) {
  .stats-grid {
    grid-template-columns: repeat(2, 1fr);
  }

  .page-header h1 {
    font-size: 24px;
  }

  .skills-list {
    grid-template-columns: 1fr;
  }
}
</style>
