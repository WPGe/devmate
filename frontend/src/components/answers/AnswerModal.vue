<template>
  <div class="modal-overlay">
    <div class="modal-content">
      <!-- Закрытие модального окна -->
      <button class="close-btn" @click="closeModal" aria-label="Закрыть">
        ✕
      </button>

      <!-- Информация о вопросе -->
      <div class="question-info">
        <div class="question-type">{{ questionTypeLabel }}</div>
        <h2 class="question-title">{{ question.question }}</h2>
        <p class="xp-reward">Максимум XP: <strong>{{ question.xpReward }}</strong></p>
      </div>

      <!-- Форма ответа -->
      <form @submit.prevent="handleSubmit" class="answer-form">
        <!-- Множественный выбор -->
        <div v-if="question.type === 'multiple_choice' && question.options" class="form-group">
          <label class="form-label">Выберите ответ:</label>
          <div class="options-list">
            <label v-for="(option, index) in question.options" :key="index" class="radio-option">
              <input
                  v-model="selectedOption"
                  type="radio"
                  :value="option"
                  name="answer"
                  required
                  :disabled="submitting"
              />
              <span class="option-text">{{ option }}</span>
            </label>
          </div>
        </div>

        <!-- Истина / Ложь -->
        <div v-else-if="question.type === 'true_false'" class="form-group">
          <label class="form-label">Выберите ответ:</label>
          <div class="options-list">
            <label class="radio-option true-false-option">
              <input
                  v-model="selectedOption"
                  type="radio"
                  value="true"
                  name="answer"
                  required
                  :disabled="submitting"
              />
              <span class="option-text">✓ Да</span>
            </label>
            <label class="radio-option true-false-option">
              <input
                  v-model="selectedOption"
                  type="radio"
                  value="false"
                  name="answer"
                  required
                  :disabled="submitting"
              />
              <span class="option-text">✗ Нет</span>
            </label>
          </div>
        </div>

        <!-- Текстовый ответ -->
        <div v-else class="form-group">
          <label for="user-answer" class="form-label">Ваш ответ:</label>
          <textarea
              id="user-answer"
              v-model="userAnswer"
              class="textarea"
              placeholder="Введите ваш ответ здесь..."
              rows="6"
              required
              :disabled="submitting"
          ></textarea>
          <div class="char-count">{{ userAnswer.length }} символов</div>
        </div>

        <!-- Сообщение об ошибке -->
        <div v-if="error" class="error-message">
          {{ error }}
        </div>

        <!-- Кнопки -->
        <div class="form-actions">
          <button
              type="button"
              class="btn btn-secondary"
              @click="closeModal"
              :disabled="submitting"
          >
            Отмена
          </button>
          <button
              type="submit"
              class="btn btn-primary"
              :disabled="submitting || !isFormValid"
          >
            <span v-if="submitting" class="spinner"></span>
            {{ submitting ? 'Отправляю...' : 'Отправить ответ' }}
          </button>
        </div>
      </form>

      <!-- Результат после отправки -->
      <div v-if="submitted && currentAnswer" class="result-section">
        <div class="result-header" :class="currentAnswer.isCorrect ? 'correct' : 'incorrect'">
          <div class="result-icon">
            {{ currentAnswer.isCorrect ? '✓' : '✗' }}
          </div>
          <div class="result-text">
            {{ currentAnswer.isCorrect ? 'Правильно!' : 'Неправильно' }}
          </div>
          <div class="result-score">
            {{ currentAnswer.xpEarned }} / {{ question.xpReward }} XP
          </div>
        </div>

        <div class="feedback-section">
          <div class="feedback-item">
            <h4 class="feedback-title">Ваш ответ:</h4>
            <p class="feedback-content">{{ currentAnswer.userAnswer }}</p>
          </div>

          <div class="feedback-item">
            <h4 class="feedback-title">Обратная связь AI:</h4>
            <p class="feedback-content">{{ currentAnswer.aiFeedback }}</p>
          </div>

          <div v-if="currentAnswer.aIExplanation" class="feedback-item">
            <h4 class="feedback-title">Объяснение:</h4>
            <p class="feedback-content">{{ currentAnswer.aIExplanation }}</p>
          </div>
        </div>

        <div class="result-actions">
          <RouterLink
              :to="`/directions/${directionId}/skills/${skillId}/questions`"
              class="btn btn-primary"
          >
            Вернуться к вопросам
          </RouterLink>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import { useRouter, RouterLink } from 'vue-router'
import { useAnswersStore } from '@/stores/answers'
import type { Question } from '@/api/questions'
import type { Skill } from '@/api/skills'

interface Props {
  question: Question
  skill?: Skill
  directionId: number
  skillId: number
}

const props = defineProps<Props>()
const emit = defineEmits<{
  submitted: []
}>()

const router = useRouter()
const answersStore = useAnswersStore()

const userAnswer = ref('')
const selectedOption = ref('')
const submitted = ref(false)

const submitting = computed(() => answersStore.submitting)
const error = computed(() => answersStore.error)
const currentAnswer = computed(() => answersStore.currentAnswer)

const questionTypeLabel = computed(() => {
  const types: Record<string, string> = {
    'multiple_choice': '📋 Множественный выбор',
    'true_false': '❓ Истина или Ложь',
    'text': '📝 Текстовый ответ',
    'coding': '💻 Код',
  }
  return types[props.question.type] || props.question.type
})

const isFormValid = computed(() => {
  if (props.question.type === 'multiple_choice' || props.question.type === 'true_false') {
    return selectedOption.value.length > 0
  }
  return userAnswer.value.trim().length > 0
})

const handleSubmit = async () => {
  try {
    let answer: string

    if (props.question.type === 'multiple_choice' || props.question.type === 'true_false') {
      answer = selectedOption.value
    } else {
      answer = userAnswer.value
    }

    await answersStore.submitAnswer(props.question.id, answer)
    submitted.value = true
  } catch (err) {
    console.error('Error submitting answer:', err)
  }
}

const closeModal = () => {
  router.back()
}
</script>

<style scoped>
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
  z-index: 1000;
}

.modal-content {
  background: white;
  border-radius: 12px;
  padding: 40px;
  max-width: 600px;
  width: 100%;
  max-height: 90vh;
  overflow-y: auto;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
  position: relative;
}

.close-btn {
  position: absolute;
  top: 16px;
  right: 16px;
  background: none;
  border: none;
  font-size: 24px;
  color: #7f8c8d;
  cursor: pointer;
  transition: all 0.2s;
  padding: 0;
  width: 32px;
  height: 32px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 6px;
}

.close-btn:hover {
  background: #f5f5f5;
  color: #2c3e50;
}

/* Информация о вопросе */
.question-info {
  margin-bottom: 32px;
  padding-bottom: 24px;
  border-bottom: 1px solid #ecf0f1;
}

.question-type {
  font-size: 12px;
  color: #7f8c8d;
  font-weight: 500;
  margin-bottom: 8px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.question-title {
  margin: 0 0 12px 0;
  font-size: 20px;
  color: #2c3e50;
  line-height: 1.6;
}

.xp-reward {
  margin: 0;
  font-size: 14px;
  color: #2180a0;
}

/* Форма */
.answer-form {
  margin-bottom: 24px;
}

.form-group {
  margin-bottom: 24px;
}

.form-label {
  display: block;
  margin-bottom: 12px;
  font-size: 14px;
  font-weight: 600;
  color: #2c3e50;
}

/* Множественный выбор */
.options-list {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.radio-option {
  display: flex;
  align-items: center;
  padding: 12px;
  border: 1px solid #ecf0f1;
  border-radius: 6px;
  cursor: pointer;
  transition: all 0.2s;
}

.radio-option:hover {
  background: #f9f9f9;
  border-color: #2180a0;
}

.radio-option input[type="radio"] {
  margin-right: 12px;
  cursor: pointer;
  width: 18px;
  height: 18px;
}

.radio-option input[type="radio"]:disabled {
  cursor: not-allowed;
  opacity: 0.6;
}

.option-text {
  cursor: pointer;
  font-size: 14px;
  color: #2c3e50;
}

/* Стили для истина/ложь */
.true-false-option {
  font-weight: 500;
  background: #f9f9f9;
}

.true-false-option:hover {
  background: #f0f9fb;
}

.true-false-option input[type="radio"]:checked ~ .option-text {
  font-weight: 600;
}

.option-text {
  font-size: 14px;
  color: #2c3e50;
  transition: all 0.2s;
}

.radio-option input[type="radio"]:checked {
  accent-color: #2180a0;
}

.radio-option input[type="radio"]:checked ~ .option-text {
  color: #2180a0;
  font-weight: 500;
}

/* Текстовый ответ */
.textarea {
  width: 100%;
  padding: 12px;
  border: 1px solid #ecf0f1;
  border-radius: 6px;
  font-size: 14px;
  font-family: inherit;
  resize: vertical;
  transition: all 0.2s;
  box-sizing: border-box;
}

.textarea:focus {
  outline: none;
  border-color: #2180a0;
  box-shadow: 0 0 0 3px rgba(33, 128, 160, 0.1);
}

.textarea:disabled {
  background: #f5f5f5;
  cursor: not-allowed;
}

.char-count {
  font-size: 12px;
  color: #7f8c8d;
  margin-top: 6px;
  text-align: right;
}

/* Сообщение об ошибке */
.error-message {
  padding: 12px;
  background: #f8d7da;
  border: 1px solid #f5c6cb;
  border-radius: 6px;
  color: #721c24;
  font-size: 13px;
  margin-bottom: 16px;
}

/* Кнопки */
.form-actions {
  display: flex;
  gap: 12px;
  justify-content: flex-end;
}

.btn {
  padding: 10px 20px;
  border: none;
  border-radius: 6px;
  font-size: 14px;
  font-weight: 500;
  cursor: pointer;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  transition: all 0.2s;
  min-height: 40px;
}

.btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.btn-primary {
  background: #2180a0;
  color: white;
}

.btn-primary:hover:not(:disabled) {
  background: #1a6580;
}

.btn-secondary {
  background: #f0f0f0;
  color: #2c3e50;
  border: 1px solid #ecf0f1;
}

.btn-secondary:hover:not(:disabled) {
  background: #e8e8e8;
}

.spinner {
  display: inline-block;
  width: 14px;
  height: 14px;
  border: 2px solid rgba(255, 255, 255, 0.3);
  border-radius: 50%;
  border-top-color: white;
  animation: spin 0.8s linear infinite;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

/* Результат */
.result-section {
  padding-top: 24px;
  border-top: 1px solid #ecf0f1;
}

.result-header {
  display: flex;
  align-items: center;
  gap: 16px;
  padding: 20px;
  border-radius: 8px;
  margin-bottom: 24px;
}

.result-header.correct {
  background: #d4edda;
  border: 1px solid #c3e6cb;
}

.result-header.incorrect {
  background: #f8d7da;
  border: 1px solid #f5c6cb;
}

.result-icon {
  font-size: 32px;
  font-weight: 700;
  min-width: 40px;
  text-align: center;
}

.result-header.correct .result-icon {
  color: #155724;
}

.result-header.incorrect .result-icon {
  color: #721c24;
}

.result-text {
  font-size: 16px;
  font-weight: 600;
  color: #2c3e50;
}

.result-header.correct .result-text {
  color: #155724;
}

.result-header.incorrect .result-text {
  color: #721c24;
}

.result-score {
  margin-left: auto;
  font-size: 16px;
  font-weight: 700;
  color: #2180a0;
}

/* Обратная связь */
.feedback-section {
  margin-bottom: 24px;
}

.feedback-item {
  margin-bottom: 16px;
  padding: 16px;
  background: #f9f9f9;
  border-radius: 6px;
  border-left: 3px solid #2180a0;
}

.feedback-title {
  margin: 0 0 8px 0;
  font-size: 13px;
  font-weight: 600;
  color: #2c3e50;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.feedback-content {
  margin: 0;
  font-size: 14px;
  color: #2c3e50;
  line-height: 1.6;
  white-space: pre-wrap;
  word-wrap: break-word;
}

/* Действия результата */
.result-actions {
  display: flex;
  justify-content: center;
}

/* Responsive */
@media (max-width: 768px) {
  .modal-content {
    padding: 24px;
  }

  .close-btn {
    top: 12px;
    right: 12px;
  }

  .question-title {
    font-size: 18px;
  }

  .form-actions {
    flex-direction: column-reverse;
  }

  .btn {
    width: 100%;
    justify-content: center;
  }

  .result-header {
    flex-direction: column;
    text-align: center;
  }

  .result-score {
    margin-left: 0;
  }
}
</style>
