import apiClient from './client'

export interface LoginRequest {
    email: string
    password: string
}

export interface RegisterRequest {
    email: string
    password: string
    name: string
}

export interface AuthResponse {
    data: {
        token: string
        user: {
            id: number
            email: string
            name: string
            roles: string[]
        }
    }
}

export interface User {
    id: number
    email: string
    name: string
    roles: string[]
    createdAt: string
}

export const authAPI = {
    login: (data: LoginRequest) =>
        apiClient.post<AuthResponse>('/auth/login', data),

    register: (data: RegisterRequest) =>
        apiClient.post<AuthResponse>('/auth/register', data),

    getCurrentUser: () =>
        apiClient.get<{ data: User }>('/auth/me'),

    logout: () => {
        localStorage.removeItem('token')
        return Promise.resolve()
    },
}
