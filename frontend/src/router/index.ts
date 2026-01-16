import { createRouter, createWebHistory, RouteRecordRaw } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

// Pages
import LoginPage from '@/pages/LoginPage.vue'
import RegisterPage from '@/pages/RegisterPage.vue'
import DirectionsPage from '@/pages/DirectionsPage.vue'
import SkillsPage from '@/pages/SkillsPage.vue'
import QuestionsPage from '@/pages/QuestionsPage.vue'
import AnswerPage from '@/pages/AnswerPage.vue'
import ProfilePage from '@/pages/ProfilePage.vue'
import NotFoundPage from '@/pages/NotFoundPage.vue'
import ProjectsPage from '@/pages/ProjectsPage.vue'
import ProjectDetailPage from '@/pages/ProjectDetailPage.vue'

const routes: RouteRecordRaw[] = [
    {
        path: '/',
        redirect: () => {
            const authStore = useAuthStore()
            return authStore.isAuthenticated ? '/directions' : '/login'
        },
    },
    {
        path: '/login',
        component: LoginPage,
        meta: { requiresAuth: false },
    },
    {
        path: '/register',
        component: RegisterPage,
        meta: { requiresAuth: false },
    },
    {
        path: '/directions',
        component: DirectionsPage,
        meta: { requiresAuth: true },
    },
    {
        path: '/directions/:id',
        component: SkillsPage,
        meta: { requiresAuth: true },
        name: 'skills',
    },
    {
        path: '/directions/:directionId/skills/:skillId/questions',
        component: QuestionsPage,
        meta: { requiresAuth: true },
        name: 'questions',
    },
    {
        path: '/directions/:directionId/skills/:skillId/questions/:questionId/answer',
        component: AnswerPage,
        meta: { requiresAuth: true },
        name: 'answer',
    },
    {
        path: '/projects',
        component: ProjectsPage,
        meta: { requiresAuth: true },
        name: 'projects',
    },
    {
        path: '/projects/:id',
        component: ProjectDetailPage,
        meta: { requiresAuth: true },
        name: 'project-detail',
    },
    {
        path: '/profile',
        component: ProfilePage,
        meta: { requiresAuth: true },
    },
    {
        path: '/:notFound(.*)',
        component: NotFoundPage,
    },
]

const router = createRouter({
    history: createWebHistory(),
    routes,
})

router.beforeEach(async (to, from, next) => {
    const authStore = useAuthStore()

    if (!authStore.isInitialized) {
        let attempts = 0
        const maxAttempts = 50 // 50 * 100ms = 5 секунд

        while (!authStore.isInitialized && attempts < maxAttempts) {
            await new Promise(resolve => setTimeout(resolve, 100))
            attempts++
        }
    }

    const isAuthenticated = authStore.isAuthenticated

    if (to.meta.requiresAuth && !isAuthenticated) {
        next('/login')
    } else if ((to.path === '/login' || to.path === '/register') && isAuthenticated) {
        next('/directions')
    } else {
        next()
    }
})

export default router
