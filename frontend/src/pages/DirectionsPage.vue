<template>
  <div class="directions-page">
    <div class="page-header">
      <h1>🎮 Твои направления</h1>
      <div class="stats">
        <span class="stat">
          <strong>{{ totalDirections }}</strong> направлений
        </span>
        <span class="stat">
          <strong>{{ completedCount }}</strong> завершено
        </span>
        <span class="stat progress-stat">
          Средний прогресс: <strong>{{ averageProgress }}%</strong>
        </span>
      </div>
    </div>

    <div v-if="loading" class="loading">
      <LoadingSpinner />
    </div>

    <div v-else-if="directionsStore.directions.length > 0" class="directions-list">
      <DirectionCard
          v-for="direction in directionsStore.directions"
          :key="direction.id"
          :direction="direction"
      />
    </div>

    <div v-else class="empty-state">
      <p>📭 Направлений не найдено</p>
      <p class="empty-text">Попробуйте позже или свяжитесь с поддержкой</p>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed, onMounted } from 'vue'
import { useDirectionsStore } from '@/stores/directions'
import DirectionCard from '@/components/directions/DirectionCard.vue'
import LoadingSpinner from '@/components/common/LoadingSpinner.vue'

const directionsStore = useDirectionsStore()

const loading = computed(() => directionsStore.loading)

const totalDirections = computed(() => directionsStore.directions.length)

const completedCount = computed(() => directionsStore.completedDirections)

const averageProgress = computed(() => directionsStore.totalProgress)

onMounted(() => {
  directionsStore.fetchDirections()
})
</script>

<style scoped>
.directions-page {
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
  color: #2c3e50;
}

.stats {
  display: flex;
  gap: 24px;
  flex-wrap: wrap;
  font-size: 14px;
  color: #7f8c8d;
}

.stat {
  display: flex;
  align-items: center;
  gap: 4px;
}

.stat strong {
  color: #2c3e50;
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

.directions-list {
  /* Каждая карточка рендерится с margin-bottom */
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

.empty-text {
  font-size: 14px;
  margin-top: 8px !important;
}
</style>
