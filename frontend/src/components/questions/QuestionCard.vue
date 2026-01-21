<template>
  <div class="question-card" :class="{ answered: question.userAnswer }">
    <!-- Номер и статус -->
    <div class="question-header">
      <div class="position-badge">Вопрос {{ question.position }}</div>
      <div v-if="question.userAnswer" class="answer-status" :class="statusClass">
        {{ statusLabel }}
      </div>
    </div>

    <!-- Тип вопроса -->
    <div class="question-type">{{ questionTypeLabel }}</div>

    <!-- Текст вопроса -->
    <h3 class="question-text">{{ question.question }}</h3>

    <!-- Ответ пользователя (если есть) -->
    <div v-if="question.userAnswer" class="user-answer">
      <div class="user-answer-header">
        <span>Ваш ответ:</span>
        <span class="score">{{ question.userAnswer.xpEarned }} XP</span>
      </div>
      <div class="user-answer-text">{{ question.userAnswer.userAnswer }}</div>

      <div v-if="question.userAnswer.aiFeedback" class="ai-feedback">
        <div class="feedback-label">Обратная связь AI:</div>
        <div class="feedback-text">{{ question.userAnswer.aiFeedback }}</div>
      </div>
    </div>

    <!-- XP Reward -->
    <div class="xp-info">
      <span class="xp-label">Макс. XP:</span>
      <span class="xp-value">{{ question.xpReward }}</span>
    </div>

    <!-- Кнопка действия -->
    <RouterLink
        v-if="!question.userAnswer"
        :to="`/directions/${directionId}/skills/${skillId}/questions/${question.id}/answer`"
        class="btn btn-primary btn-full"
    >
      Ответить
    </RouterLink>
    <RouterLink
        v-else
        :to="`/directions/${directionId}/skills/${skillId}/questions/${question.id}/answer`"
        class="btn btn-secondary btn-full"
    >
      Посмотреть результат
    </RouterLink>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { RouterLink } from 'vue-router'
import type { Skill } from '@/api/skills'
import type { Question } from '@/api/questions'

interface Props {
  question: Question
  skill?: Skill
  directionId: number
  skillId: number
}

const props = defineProps<Props>()

const questionTypeLabel = computed(() => {
  const types: Record<string, string> = {
    'multiple_choice': '📋 Множественный выбор',
    'true_false': '❓ Истина или Ложь',
    'text': '📝 Текстовый ответ',
    'coding': '💻 Код',
  }
  return types[props.question.type] || props.question.type
})

const statusClass = computed(() => {
  if (!props.question.userAnswer) return ''
  return props.question.userAnswer.isCorrect ? 'correct' : 'incorrect'
})

const statusLabel = computed(() => {
  if (!props.question.userAnswer) return ''
  return props.question.userAnswer.isCorrect ? '✓ Правильно' : '✗ Неправильно'
})
</script>

<style scoped>
.question-card {
  background: white;
  border: 1px solid #ecf0f1;
  border-radius: 12px;
  padding: 20px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
  transition: all 0.2s;
  display: flex;
  flex-direction: column;
}

.question-card:hover {
  box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
  transform: translateY(-4px);
}

.question-card.answered {
  border-left: 4px solid #27ae60;
  background: #f0fdf4;
}

/* Заголовок */
.question-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 12px;
}

.position-badge {
  display: inline-block;
  padding: 4px 12px;
  background: #e8f4f8;
  color: #2180a0;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
}

.answer-status {
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 600;
  text-transform: uppercase;
}

.answer-status.correct {
  background: #d4edda;
  color: #155724;
}

.answer-status.incorrect {
  background: #f8d7da;
  color: #721c24;
}

/* Тип вопроса */
.question-type {
  font-size: 12px;
  color: #7f8c8d;
  font-weight: 500;
  margin-bottom: 8px;
}

/* Текст вопроса */
.question-text {
  margin: 0 0 16px 0;
  font-size: 16px;
  color: #2c3e50;
  line-height: 1.5;
  flex-grow: 1;
}

/* Ответ пользователя */
.user-answer {
  margin-bottom: 16px;
  padding: 12px;
  background: #e8f4f8;
  border-radius: 6px;
  border-left: 3px solid #2180a0;
}

.user-answer-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 8px;
  font-size: 12px;
  font-weight: 600;
  color: #2c3e50;
}

.score {
  color: #2180a0;
  font-weight: 700;
}

.user-answer-text {
  font-size: 13px;
  color: #2c3e50;
  line-height: 1.5;
  margin-bottom: 8px;
  padding-bottom: 8px;
  border-bottom: 1px solid rgba(33, 128, 160, 0.2);
}

.ai-feedback {
  font-size: 12px;
}

.feedback-label {
  color: #7f8c8d;
  font-weight: 500;
  margin-bottom: 4px;
}

.feedback-text {
  color: #2c3e50;
  line-height: 1.4;
  font-style: italic;
}

/* XP Info */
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

/* Кнопки */
.btn {
  padding: 10px 0;
  border: none;
  border-radius: 6px;
  font-size: 14px;
  font-weight: 500;
  cursor: pointer;
  text-decoration: none;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s;
  margin-top: auto;
  box-sizing: border-box;
  min-height: 40px;
}

.btn-primary {
  background: #2180a0;
  color: white;
}

.btn-primary:hover {
  background: #1a6580;
}

.btn-secondary {
  background: #f0f0f0;
  color: #2c3e50;
  border: 1px solid #ecf0f1;
}

.btn-secondary:hover {
  background: #e8e8e8;
}

.btn-full {
  width: 100%;
  margin-left: 0;
  margin-right: 0;
}
</style>
