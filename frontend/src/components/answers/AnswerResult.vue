<template>
  <div class="result-container">
    <div :class="['result-section', resultClass]">
      <div class="result-icon">
        {{ isCorrect ? '✓' : '✗' }}
      </div>
      <div class="result-text">
        <h2>{{ isCorrect ? 'Правильно!' : 'Неправильно' }}</h2>
        <p v-if="!isCorrect">
          Ты дал неправильный ответ. Посмотри правильный ответ ниже.
        </p>
      </div>
    </div>

    <div class="answers-comparison">
      <div class="answer-box">
        <h3>Твой ответ:</h3>
        <div class="answer-content">
          {{ userAnswer }}
        </div>
      </div>

      <div class="answer-box">
        <h3>Правильный ответ:</h3>
        <div class="answer-content correct">
          {{ correctAnswer }}
        </div>
      </div>
    </div>

    <div v-if="explanation" class="explanation-section">
      <h3>Объяснение:</h3>
      <p>{{ explanation }}</p>
    </div>

    <div class="action-buttons">
      <button @click="$emit('answer-again')" class="btn btn-primary">
        Ответить заново
      </button>
      <button @click="$emit('back-to-questions')" class="btn btn-secondary">
        Вернуться к вопросам
      </button>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'

interface Props {
  isCorrect: boolean
  userAnswer: string
  correctAnswer: string
  explanation?: string
}

defineProps<Props>()

defineEmits<{
  'answer-again': []
  'back-to-questions': []
}>()

const resultClass = computed(() =>
    props.isCorrect ? 'result-correct' : 'result-incorrect'
)
</script>

<style scoped>
.result-container {
  max-width: 800px;
  margin: 0 auto;
}

.result-section {
  display: flex;
  gap: 20px;
  align-items: center;
  padding: 24px;
  border-radius: 8px;
  margin-bottom: 24px;
  color: white;
}

.result-correct {
  background: linear-gradient(135deg, #27ae60, #2ecc71);
}

.result-incorrect {
  background: linear-gradient(135deg, #e74c3c, #ec7063);
}

.result-icon {
  font-size: 48px;
  font-weight: bold;
}

.result-text h2 {
  margin: 0 0 8px 0;
  font-size: 24px;
}

.result-text p {
  margin: 0;
  font-size: 14px;
  opacity: 0.9;
}

.answers-comparison {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 16px;
  margin-bottom: 24px;
}

.answer-box {
  background: white;
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.answer-box h3 {
  margin: 0 0 12px 0;
  font-size: 14px;
  font-weight: 600;
  color: #2c3e50;
}

.answer-content {
  background: #f5f5f5;
  padding: 12px;
  border-radius: 6px;
  font-family: monospace;
  font-size: 13px;
  line-height: 1.5;
  word-break: break-word;
  white-space: pre-wrap;
}

.answer-content.correct {
  background: #d5f4e6;
  color: #27ae60;
}

.explanation-section {
  background: white;
  padding: 20px;
  border-radius: 8px;
  margin-bottom: 24px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.explanation-section h3 {
  margin: 0 0 12px 0;
  font-size: 14px;
  font-weight: 600;
}

.explanation-section p {
  margin: 0;
  color: #7f8c8d;
  line-height: 1.6;
}

.action-buttons {
  display: flex;
  gap: 12px;
  justify-content: center;
}

.btn {
  padding: 10px 24px;
  border: none;
  border-radius: 6px;
  font-size: 16px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-primary {
  background: #2180a0;
  color: white;
}

.btn-primary:hover {
  background: #1a6580;
}

.btn-secondary {
  background: #ecf0f1;
  color: #2c3e50;
}

.btn-secondary:hover {
  background: #d5dbdb;
}
</style>
