import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { authAPI, type User } from '@/api/auth'
import { useRouter } from 'vue-router'

export const useAuthStore = defineStore('auth', () => {
    const router = useRouter()
    const user = ref<User | null>(null)
    const token = ref<string | null>(localStorage.getItem('token'))
    const loading = ref(false)
    const error = ref<string | null>(null)
    const isInitialized = ref(false)

    const isAuthenticated = computed(() => !!token.value && !!user.value)

    // Инициализация store при загрузке приложения
    const initializeAuth = async () => {
        if (isInitialized.value) {
            console.log('[Auth] Already initialized')
            return
        }

        // Проверяем есть ли токен в localStorage
        const storedToken = localStorage.getItem('token')

        if (storedToken) {
            token.value = storedToken
            try {
                const response = await authAPI.getCurrentUser()
                user.value = response.data.data
            } catch (err) {
                logout()
            }
        } else {
            console.log('[Auth] No token found, user is not authenticated')
        }

        isInitialized.value = true
    }

    const login = async (email: string, password: string) => {
        loading.value = true
        error.value = null
        try {
            const response = await authAPI.login({ email, password })
            token.value = response.data.data.token
            user.value = response.data.data.user

            localStorage.setItem('token', token.value)
            router.push('/directions')
        } catch (err) {
            error.value = err instanceof Error ? err.message : 'Ошибка при входе'
        } finally {
            loading.value = false
        }
    }

    const register = async (email: string, password: string, name: string) => {
        loading.value = true
        error.value = null
        try {
            const response = await authAPI.register({ email, password, name })
            token.value = response.data.data.token
            user.value = response.data.data.user

            localStorage.setItem('token', token.value)
            router.push('/directions')
        } catch (err) {
            error.value = err instanceof Error ? err.message : 'Ошибка при регистрации'
            console.error('[Auth] Register error:', err)
        } finally {
            loading.value = false
        }
    }

    const logout = () => {
        user.value = null
        token.value = null
        localStorage.removeItem('token')
        router.push('/login')
    }

    const getCurrentUser = async () => {
        if (!token.value) return

        try {
            const response = await authAPI.getCurrentUser()
            user.value = response.data.data
        } catch (err) {
            console.error('[Auth] Error fetching current user:', err)
            logout()
        }
    }

    return {
        user,
        token,
        loading,
        error,
        isAuthenticated,
        isInitialized,
        initializeAuth,
        login,
        register,
        logout,
        getCurrentUser,
    }
})
