import { defineStore } from 'pinia'
import { ref } from 'vue'
import { answersAPI, type SubmitAnswerRequest } from '@/api/answers'
import type { UserAnswer } from '@/api/questions'

export const useAnswersStore = defineStore('answers', () => {
    const submitting = ref(false)
    const error = ref<string | null>(null)
    const currentAnswer = ref<UserAnswer | null>(null)

    const submitAnswer = async (questionId: number, userAnswer: string) => {
        console.log(`[Answers] Submitting answer for question ${questionId}...`)
        submitting.value = true
        error.value = null

        try {
            const response = await answersAPI.submitAnswer(questionId, userAnswer)
            currentAnswer.value = response.data.data
            console.log(`[Answers] ✅ Answer submitted`)
            return response.data.data
        } catch (err) {
            error.value = err instanceof Error ? err.message : 'Ошибка при отправке ответа'
            console.error('[Answers] ❌ Error submitting answer:', err)
            throw err
        } finally {
            submitting.value = false
        }
    }

    const clearAnswer = () => {
        currentAnswer.value = null
        error.value = null
    }

    return {
        submitting,
        error,
        currentAnswer,
        submitAnswer,
        clearAnswer,
    }
})
