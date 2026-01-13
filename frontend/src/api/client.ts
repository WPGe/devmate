import axios, { AxiosInstance } from 'axios'

class APIClient {
    private client: AxiosInstance

    constructor(baseURL: string = 'http://localhost:8080/api/v1') {
        this.client = axios.create({
            baseURL,
            headers: {
                'Content-Type': 'application/json',
            },
        })

        // Добавляем токен к каждому запросу
        this.client.interceptors.request.use((config) => {
            const token = localStorage.getItem('token')
            if (token) {
                config.headers.Authorization = `Bearer ${token}`
            }
            return config
        })

        // Обработка ошибок
        this.client.interceptors.response.use(
            (response) => response,
            (error) => {
                if (error.response?.status === 401) {
                    // Токен истёк, очищаем и редирект на логин
                    localStorage.removeItem('token')
                    window.location.href = '/login'
                }
                return Promise.reject(error)
            }
        )
    }

    get<T = any>(url: string) {
        return this.client.get<T>(url)
    }

    post<T = any>(url: string, data?: any) {
        return this.client.post<T>(url, data)
    }

    put<T = any>(url: string, data?: any) {
        return this.client.put<T>(url, data)
    }

    delete<T = any>(url: string) {
        return this.client.delete<T>(url)
    }
}

export default new APIClient()
