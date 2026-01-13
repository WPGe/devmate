<template>
  <div class="not-found">
    <h1>404</h1>
    <p>Страница не найдена</p>
    <RouterLink to="/questions" class="btn btn-primary">
      Вернуться на главную
    </RouterLink>
  </div>
</template>

<script setup lang="ts">
import { RouterLink } from 'vue-router'
</script>

<style scoped>
.not-found {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  min-height: 400px;
  text-align: center;
}

.not-found h1 {
  font-size: 96px;
  margin: 0;
  color: #e74c3c;
}

.not-found p {
  font-size: 24px;
  color: #7f8c8d;
  margin-bottom: 24px;
}

.btn {
  padding: 10px 24px;
  background: #2180a0;
  color: white;
  text-decoration: none;
  border: none;
  border-radius: 6px;
  font-size: 16px;
  cursor: pointer;
  transition: all 0.2s;
}

.btn:hover {
  background: #1a6580;
}
</style>
