import apiClient from '@/api/client'

export interface UserAnswer {
    id: number
    userAnswer: string
    isCorrect: boolean
    xpEarned: number
    aiScore: number
    aiFeedback: string
    aiExplanation: string
    answeredAt: string
}

export interface Question {
    id: number
    skillId: number
    type: 'multiple_choice' | 'text' | 'coding'
    question: string
    options: string[] | null
    position: number
    xpReward: number
    createdAt: string
    userAnswer: UserAnswer | null
}

export interface QuestionsResponse {
    data: Question[]
}

export const questionsAPI = {
    // Получить вопросы по навыку с прогрессом
    getQuestionsBySkill: (skillId: number, withProgress: boolean = true) =>
        apiClient.get<QuestionsResponse>(
            `/skills/${skillId}/questions`,
            { params: { withProgress } }
        ),
}
