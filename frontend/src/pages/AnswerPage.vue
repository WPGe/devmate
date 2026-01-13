<template>
  <div class="answer-page">
    <!-- Заголовок -->
    <div class="page-header">
      <RouterLink
          :to="`/directions/${directionId}/skills/${skillId}/questions`"
          class="back-link"
      >
        ← Назад к вопросам
      </RouterLink>

      <h1>{{ skill?.name || 'Ответить на вопрос' }}</h1>
    </div>

    <!-- Модальное окно с формой ответа -->
    <AnswerModal
        v-if="question"
        :question="question"
        :skill="skill"
        :direction-id="directionId"
        :skill-id="skillId"
        @submitted="handleAnswerSubmitted"
    />
  </div>
</template>

<script setup lang="ts">
import { computed, onMounted } from 'vue'
import { useRoute, RouterLink, useRouter } from 'vue-router'
import { useSkillsStore } from '@/stores/skills'
import { useQuestionsStore } from '@/stores/questions'
import AnswerModal from '@/components/answers/AnswerModal.vue'

const route = useRoute()
const router = useRouter()
const skillsStore = useSkillsStore()
const questionsStore = useQuestionsStore()

const directionId = computed(() => parseInt(route.params.directionId as string))
const skillId = computed(() => parseInt(route.params.skillId as string))
const questionId = computed(() => parseInt(route.params.questionId as string))

const skill = computed(() => {
  return skillsStore.getSkillById(skillId.value)
})

const question = computed(() => {
  return questionsStore.getQuestionById(questionId.value)
})

const handleAnswerSubmitted = async () => {
  console.log('[AnswerPage] Answer submitted successfully')
  // Перезагружаем вопросы с обновленным прогрессом
  await questionsStore.fetchQuestionsBySkill(skillId.value)
  // Возвращаемся на страницу вопросов
  await router.push(`/directions/${directionId.value}/skills/${skillId.value}/questions`)
}

onMounted(async () => {
  // Если вопросы не загружены - загружаем
  if (questionsStore.questions.length === 0) {
    await questionsStore.fetchQuestionsBySkill(skillId.value)
  }

  // Если навыки не загружены - загружаем
  if (skillsStore.skills.length === 0) {
    await skillsStore.fetchSkillsByDirection(directionId.value)
  }
})
</script>

<style scoped>
.answer-page {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 20px;
}

.page-header {
  position: absolute;
  top: 20px;
  left: 20px;
  max-width: 1000px;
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
  margin: 0;
  font-size: 20px;
  color: #2c3e50;
}
</style>
