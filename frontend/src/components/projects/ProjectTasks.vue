<template>
  <section class="tasks-section">
    <h2>Задачи проекта</h2>
    <div class="tasks-list">
      <div v-for="(task, index) in tasks" :key="task.id" class="task-item">
        <div class="task-number">{{ index + 1 }}</div>
        <div class="task-content">
          <h3>{{ task.title }}</h3>
          <p>{{ task.description }}</p>
        </div>
        <div class="task-status">
          <span class="status-badge">Задача</span>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup lang="ts">
import type { Task } from '@/types/project'

defineProps<{
  tasks: Task[]
}>()
</script>

<style scoped>
.tasks-section {
  padding: 20px;
  background: white;
  border-radius: 8px;
  border: 1px solid var(--color-border);
  box-shadow: var(--shadow-sm);
}

.tasks-section h2 {
  margin: 0 0 16px 0;
  font-size: 18px;
  font-weight: 600;
  color: var(--color-text);
}

.tasks-list {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.task-item {
  display: flex;
  gap: 12px;
  padding: 12px;
  background: var(--color-bg-light);
  border-radius: 6px;
  border-left: 3px solid var(--color-primary);
  transition: all 0.2s;
}

.task-item:hover {
  background: #f0f9fb;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.task-number {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 32px;
  height: 32px;
  min-width: 32px;
  background: var(--color-primary);
  color: white;
  border-radius: 50%;
  font-weight: 600;
  font-size: 14px;
}

.task-content {
  flex: 1;
  min-width: 0;
}

.task-content h3 {
  margin: 0 0 4px 0;
  font-size: 14px;
  font-weight: 600;
  color: var(--color-text);
}

.task-content p {
  margin: 0;
  font-size: 13px;
  color: var(--color-text-light);
  line-height: 1.5;
}

.task-status {
  display: flex;
  align-items: center;
}

.status-badge {
  padding: 4px 12px;
  background: var(--color-border);
  color: var(--color-text-light);
  border-radius: 4px;
  font-size: 12px;
  font-weight: 500;
  white-space: nowrap;
}

@media (max-width: 768px) {
  .task-item {
    flex-direction: column;
    gap: 8px;
  }

  .task-status {
    justify-content: flex-end;
  }
}
</style>
