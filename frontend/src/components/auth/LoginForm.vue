<template>
  <form @submit.prevent="handleSubmit" class="form">
    <h2>Вход</h2>

    <div v-if="error" class="alert alert-error">
      {{ error }}
    </div>

    <div class="form-group">
      <label for="email" class="form-label">Email</label>
      <input
          id="email"
          v-model="formData.email"
          type="email"
          class="form-input"
          required
          :disabled="loading"
      />
    </div>

    <div class="form-group">
      <label for="password" class="form-label">Пароль</label>
      <input
          id="password"
          v-model="formData.password"
          type="password"
          class="form-input"
          required
          :disabled="loading"
      />
    </div>

    <button type="submit" class="btn btn-primary" :disabled="loading">
      {{ loading ? 'Загрузка...' : 'Вход' }}
    </button>

    <p class="form-footer">
      Нет аккаунта? <RouterLink to="/register">Зарегистрироваться</RouterLink>
    </p>
  </form>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { RouterLink } from 'vue-router'

const router = useRouter()
const authStore = useAuthStore()

const formData = ref({
  email: '',
  password: '',
})

const loading = ref(false)
const error = ref<string | null>(null)

const handleSubmit = async () => {
  loading.value = true
  error.value = null

  const success = await authStore.login(
      formData.value.email,
      formData.value.password
  )

  if (success) {
    router.push('/questions')
  } else {
    error.value = authStore.error
  }

  loading.value = false
}
</script>

<style scoped>
.form {
  background: white;
  padding: 32px;
  border-radius: 8px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
  max-width: 400px;
  margin: 0 auto;
}

.form h2 {
  margin-top: 0;
  margin-bottom: 24px;
  text-align: center;
}

.form-group {
  margin-bottom: 16px;
}

.form-label {
  display: block;
  margin-bottom: 6px;
  font-weight: 500;
  font-size: 14px;
}

.form-input {
  width: 100%;
  padding: 8px 12px;
  border: 1px solid #ecf0f1;
  border-radius: 6px;
  font-size: 14px;
  box-sizing: border-box;
}

.form-input:focus {
  outline: none;
  border-color: #2180a0;
  box-shadow: 0 0 0 3px rgba(33, 128, 160, 0.1);
}

.btn {
  width: 100%;
  padding: 10px 16px;
  border: none;
  border-radius: 6px;
  font-size: 16px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-primary {
  background: #2180a0;
  color: white;
}

.btn-primary:hover:not(:disabled) {
  background: #1a6580;
}

.btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.form-footer {
  text-align: center;
  margin-top: 16px;
  font-size: 14px;
}

.form-footer a {
  color: #2180a0;
  text-decoration: none;
}

.form-footer a:hover {
  text-decoration: underline;
}

.alert {
  padding: 12px;
  border-radius: 6px;
  margin-bottom: 16px;
  font-size: 14px;
}

.alert-error {
  background: #fee;
  color: #c33;
  border: 1px solid #fcc;
}
</style>
