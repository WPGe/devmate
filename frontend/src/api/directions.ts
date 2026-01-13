import apiClient from './client'

export interface Direction {
    id: number
    name: string
    description: string
    skillCount: number
    userProgressPercentage: number
    createdAt: string
}

export interface DirectionsResponse {
    data: Direction[]
}

export const directionsAPI = {
    getAll: () =>
        apiClient.get<DirectionsResponse>('/directions'),
}
