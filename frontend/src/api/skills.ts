import apiClient from '@/api/client'

export interface SkillProgress {
    status: 'not_started' | 'in_progress' | 'completed'
    completedAt: string | null
    xpEarned: number
}

export interface Skill {
    id: number
    name: string
    description: string
    position: number
    level: number
    isPublished: boolean
    xpReward: number
    createdAt: string
    progress: SkillProgress | null
}

export interface SkillsResponse {
    data: Skill[]
}

export const skillsAPI = {
    // Получить навыки направления с прогрессом
    getSkillsByDirection: (directionId: number, withProgress: boolean = true) =>
        apiClient.get<SkillsResponse>(
            `/directions/${directionId}/skills`,
            { params: { withProgress } }
        ),
}
