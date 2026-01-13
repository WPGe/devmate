<template>
  <div class="profile-page">
    <h1>👤 Профиль</h1>

    <div v-if="user" class="profile-container">
      <div class="user-info">
        <h2>Информация о пользователе</h2>
        <div class="info-grid">
          <div class="info-item">
            <label>Имя:</label>
            <span>{{ user.name }}</span>
          </div>
          <div class="info-item">
            <label>Email:</label>
            <span>{{ user.email }}</span>
          </div>
          <div class="info-item">
            <label>Роли:</label>
            <span>{{ user.roles.join(', ') }}</span>
          </div>
          <div class="info-item">
            <label>Дата создания:</label>
            <span>{{ formatDate(user.createdAt) }}</span>
          </div>
        </div>
      </div>

      <div class="statistics">
        <h2>Статистика</h2>
        <div class="stats-grid">
          <div class="stat-card">
            <div class="stat-value">{{ totalQuestions }}</div>
            <div class="stat-label">Всего вопросов</div>
          </div>
          <div class="stat-card">
            <div class="stat-value">{{ correctCount }}</div>
            <div class="stat-label">Правильные</div>
          </div>
          <div class="stat-card">
            <div class="stat-value">{{ percentage }}%</div>
            <div class="stat-label">Правильность</div>
          </div>
          <div class="stat-card">
            <div class="stat-value">{{ incorrectCount }}</div>
            <div class="stat-label">Неправильные</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useAnswersStore } from '@/stores/answers'
import { useQuestionsStore } from '@/stores/questions'

const authStore = useAuthStore()
const answersStore = useAnswersStore()
const questionsStore = useQuestionsStore()

const user = computed(() => authStore.user)

const totalQuestions = computed(() => questionsStore.questions.length)

const correctCount = computed(() => {
  let count = 0
  for (const answer of answersStore.answers.values()) {
    if (answer.isCorrect) count++
  }
  return count
})

const incorrectCount = computed(() => {
  let count = 0
  for (const answer of answersStore.answers.values()) {
    if (!answer.isCorrect) count++
  }
  return count
})

const percentage = computed(() => {
  if (totalQuestions.value === 0) return 0
  return Math.round((correctCount.value / totalQuestions.value) * 100)
})

const formatDate = (dateString: string) => {
  return new Date(dateString).toLocaleDateString('ru-RU', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  })
}
</script>

<style scoped>
.profile-page {
  max-width: 1000px;
  margin: 0 auto;
}

.profile-page h1 {
  margin-bottom: 32px;
  font-size: 32px;
}

.profile-container {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 24px;
}

.user-info,
.statistics {
  background: white;
  padding: 24px;
  border-radius: 8px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.user-info h2,
.statistics h2 {
  margin: 0 0 20px 0;
  font-size: 18px;
}

.info-grid {
  display: grid;
  grid-template-columns: 1fr;
  gap: 16px;
}

.info-item {
  display: flex;
  justify-content: space-between;
  padding-bottom: 12px;
  border-bottom: 1px solid #ecf0f1;
}

.info-item:last-child {
  border-bottom: none;
}

.info-item label {
  font-weight: 500;
  color: #2c3e50;
}

.info-item span {
  color: #7f8c8d;
}

.stats-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 16px;
}

.stat-card {
  background: linear-gradient(135deg, #2180a0, #3db8c8);
  color: white;
  padding: 20px;
  border-radius: 8px;
  text-align: center;
}

.stat-value {
  font-size: 32px;
  font-weight: bold;
  margin-bottom: 8px;
}

.stat-label {
  font-size: 12px;
  opacity: 0.9;
}

@media (max-width: 768px) {
  .profile-container {
    grid-template-columns: 1fr;
  }

  .stats-grid {
    grid-template-columns: 1fr 1fr;
  }
}
</style>
