export interface Skill {
    id: number
    name: string
    slug: string
}

export interface Task {
    id: number
    title: string
    description: string
    position: number
}

export interface ProjectProgress {
    completedTasksCount: number
    totalTasksCount: number
    completionPercentage: number
    xpEarned: number
    startedAt?: string
    completedAt?: string
    status: 'not_started' | 'in_progress' | 'completed'
}

export interface Direction {
    id: number
    name: string
}

export interface Project {
    id: number
    name: string
    description: string
    difficultyLevel: 'easy' | 'medium' | 'hard'
    direction: Direction
    skills?: Skill[]
    tasks?: Task[]
    taskCount?: number
    progress?: ProjectProgress
    totalXp: number
    createdAt: string
    position: number
}

export interface ProjectsResponse {
    data: Project[]
}

export interface ProjectDetailResponse {
    data: Project
}
