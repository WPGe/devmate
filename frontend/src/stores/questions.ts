import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { questionsAPI, type Question } from '@/api/questions'

export const useQuestionsStore = defineStore('questions', () => {
    const questions = ref<Question[]>([])
    const loading = ref(false)
    const error = ref<string | null>(null)
    const currentSkillId = ref<number | null>(null)

    const fetchQuestionsBySkill = async (skillId: number) => {
        console.log(`[Questions] Fetching questions for skill ${skillId}...`)
        loading.value = true
        error.value = null
        currentSkillId.value = skillId
        try {
            const response = await questionsAPI.getQuestionsBySkill(skillId, true)
            questions.value = response.data.data
            console.log(`[Questions] ✅ Loaded ${questions.value.length} questions`)
        } catch (err) {
            error.value = err instanceof Error ? err.message : 'Ошибка при загрузке вопросов'
            console.error('[Questions] ❌ Error fetching questions:', err)
        } finally {
            loading.value = false
        }
    }

    const getQuestionById = (id: number) => {
        return questions.value.find(q => q.id === id)
    }

    // Статистика по вопросам
    const totalQuestions = computed(() => questions.value.length)

    const answeredQuestions = computed(() => {
        return questions.value.filter(q => q.userAnswer !== null).length
    })

    const correctAnswers = computed(() => {
        return questions.value.filter(q => q.userAnswer?.isCorrect).length
    })

    const totalXpReward = computed(() => {
        return questions.value.reduce((sum, q) => sum + q.xpReward, 0)
    })

    const totalXpEarned = computed(() => {
        return questions.value.reduce((sum, q) => sum + (q.userAnswer?.xpEarned || 0), 0)
    })

    const averageScore = computed(() => {
        if (answeredQuestions.value === 0) return 0
        return Math.round((correctAnswers.value / answeredQuestions.value) * 100)
    })

    // Сортировка вопросов по позиции
    const sortedQuestions = computed(() => {
        return [...questions.value].sort((a, b) => a.position - b.position)
    })

    const clearQuestions = () => {
        questions.value = []
        error.value = null
        currentSkillId.value = null
    }

    return {
        questions,
        loading,
        error,
        currentSkillId,
        fetchQuestionsBySkill,
        getQuestionById,
        totalQuestions,
        answeredQuestions,
        correctAnswers,
        totalXpReward,
        totalXpEarned,
        averageScore,
        sortedQuestions,
        clearQuestions,
    }
})
