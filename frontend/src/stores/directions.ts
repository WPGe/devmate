import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { directionsAPI, type Direction } from '@/api/directions'

export const useDirectionsStore = defineStore('directions', () => {
    const directions = ref<Direction[]>([])
    const loading = ref(false)
    const error = ref<string | null>(null)

    const fetchDirections = async () => {
        loading.value = true
        error.value = null
        try {
            const response = await directionsAPI.getAll()
            directions.value = response.data.data
        } catch (err) {
            error.value = err instanceof Error ? err.message : 'Ошибка при загрузке направлений'
            console.error('Error fetching directions:', err)
        } finally {
            loading.value = false
        }
    }

    const getDirectionById = (id: number) => {
        return directions.value.find(d => d.id === id)
    }

    const totalProgress = computed(() => {
        if (directions.value.length === 0) return 0
        const sum = directions.value.reduce((acc, d) => acc + d.userProgressPercentage, 0)
        return Math.round(sum / directions.value.length)
    })

    const completedDirections = computed(() => {
        return directions.value.filter(d => d.userProgressPercentage === 100).length
    })

    return {
        directions,
        loading,
        error,
        fetchDirections,
        getDirectionById,
        totalProgress,
        completedDirections,
    }
})
