import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { projectsAPI } from '@/api/projects'
import type { Project } from '@/types/project'

export const useProjectsStore = defineStore('projects', () => {
    // ============ STATE ============
    const projects = ref<Project[]>([])
    const loading = ref(false)
    const error = ref<string | null>(null)

    // ============ COMPUTED ============
    const totalProjects = computed(() => projects.value.length)

    const completedProjects = computed(() =>
        projects.value.filter(p => p.progress?.status === 'completed').length
    )

    const inProgressProjects = computed(() =>
        projects.value.filter(p => p.progress?.status === 'in_progress').length
    )

    const averageProgress = computed(() => {
        if (projects.value.length === 0) return 0
        const sum = projects.value.reduce(
            (acc, p) => acc + (p.progress?.completionPercentage ?? 0),
            0
        )
        return Math.round(sum / projects.value.length)
    })

    const fetchProjects = async () => {
        loading.value = true
        error.value = null
        try {
            const response = await projectsAPI.getAll()
            projects.value = response.data.data
        } catch (err) {
            error.value =
                err instanceof Error ? err.message : 'Ошибка при загрузке проектов'
            console.error('Error fetching projects:', err)
        } finally {
            loading.value = false
        }
    }

    const getProjectById = (id: number): Project | undefined => {
        return projects.value.find(p => p.id === id)
    }

    const fetchProjectById = async (id: number) => {
        loading.value = true
        error.value = null
        try {
            const response = await projectsAPI.getById(id)
            const project = response.data.data

            // Обновляем в списке или добавляем новый
            const index = projects.value.findIndex(p => p.id === id)
            if (index !== -1) {
                projects.value[index] = project
            } else {
                projects.value.push(project)
            }

            return project
        } catch (err) {
            error.value =
                err instanceof Error ? err.message : 'Ошибка при загрузке проекта'
            console.error('Error fetching project:', err)
            throw err
        } finally {
            loading.value = false
        }
    }

    const startProject = async (id: number) => {
        try {
            await projectsAPI.start(id)
            // Перезагружаем проект чтобы обновить статус
            await fetchProjectById(id)
        } catch (err) {
            error.value =
                err instanceof Error ? err.message : 'Ошибка при запуске проекта'
            throw err
        }
    }

    // ============ RETURN ============
    return {
        // State
        projects,
        loading,
        error,
        // Computed
        totalProjects,
        completedProjects,
        inProgressProjects,
        averageProgress,
        // Methods
        fetchProjects,
        getProjectById,
        fetchProjectById,
        startProject,
    }
})
