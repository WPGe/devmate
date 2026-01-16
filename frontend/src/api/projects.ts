import apiClient from './client'
import type { Project, ProjectsResponse, ProjectDetailResponse } from '@/types/project'

export interface ProjectsAPI {
    getAll: () => Promise<{ data: ProjectsResponse }>
    getById: (id: number) => Promise<{ data: ProjectDetailResponse }>
    start: (id: number) => Promise<void>
}

export const projectsAPI: ProjectsAPI = {
    getAll: () => apiClient.get('/projects'),

    getById: (id: number) => apiClient.get(`/projects/${id}`),

    start: (id: number) => apiClient.post(`/projects/${id}/start`),
}
