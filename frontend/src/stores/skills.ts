import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { skillsAPI, type Skill } from '@/api/skills'

export const useSkillsStore = defineStore('skills', () => {
    const skills = ref<Skill[]>([])
    const loading = ref(false)
    const error = ref<string | null>(null)

    const fetchSkillsByDirection = async (directionId: number) => {
        console.log(`[Skills] Fetching skills for direction ${directionId}...`)
        loading.value = true
        error.value = null
        try {
            const response = await skillsAPI.getSkillsByDirection(directionId, true)
            skills.value = response.data.data
            console.log(`[Skills] ✅ Loaded ${skills.value.length} skills`)
        } catch (err) {
            error.value = err instanceof Error ? err.message : 'Ошибка при загрузке навыков'
            console.error('[Skills] ❌ Error fetching skills:', err)
        } finally {
            loading.value = false
        }
    }

    const getSkillById = (id: number) => {
        return skills.value.find(s => s.id === id)
    }

    // Статистика по навыкам
    const totalSkills = computed(() => skills.value.length)

    const completedSkills = computed(() => {
        return skills.value.filter(s => s.progress?.status === 'completed').length
    })

    const inProgressSkills = computed(() => {
        return skills.value.filter(s => s.progress?.status === 'in_progress').length
    })

    const notStartedSkills = computed(() => {
        return skills.value.filter(s => !s.progress || s.progress.status === 'not_started').length
    })

    const totalXpReward = computed(() => {
        return skills.value.reduce((sum, skill) => sum + skill.xpReward, 0)
    })

    const totalXpEarned = computed(() => {
        return skills.value.reduce((sum, skill) => sum + (skill.progress?.xpEarned || 0), 0)
    })

    const averageProgress = computed(() => {
        if (totalSkills.value === 0) return 0
        return Math.round((completedSkills.value / totalSkills.value) * 100)
    })

    // Сортировка навыков по позиции
    const sortedSkills = computed(() => {
        return [...skills.value].sort((a, b) => a.position - b.position)
    })

    const clearSkills = () => {
        skills.value = []
        error.value = null
    }

    return {
        skills,
        loading,
        error,
        fetchSkillsByDirection,
        getSkillById,
        totalSkills,
        completedSkills,
        inProgressSkills,
        notStartedSkills,
        totalXpReward,
        totalXpEarned,
        averageProgress,
        sortedSkills,
        clearSkills,
    }
})
