import apiClient from '@/api/client'
import type { UserAnswer } from '@/api/questions'

export interface SubmitAnswerRequest {
    userAnswer: string
}

export interface SubmitAnswerResponse {
    data: UserAnswer
}

export const answersAPI = {
    // Отправить ответ на вопрос
    submitAnswer: (questionId: number, userAnswer: string) =>
        apiClient.post<SubmitAnswerResponse>(
            `/questions/${questionId}/answers`,
            { userAnswer }
        ),
}
