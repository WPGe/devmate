<template>
  <div class="spinner-container">
    <div class="spinner"></div>
    <p>Загрузка...</p>
  </div>
</template>

<script setup lang="ts">
// Компонент не требует скрипта
</script>

<style scoped>
.spinner-container {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 16px;
}

.spinner {
  border: 4px solid #ecf0f1;
  border-top-color: #2180a0;
  border-radius: 50%;
  width: 40px;
  height: 40px;
  animation: spin 0.8s linear infinite;
}

@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

p {
  color: #7f8c8d;
  font-size: 14px;
  margin: 0;
}
</style>
