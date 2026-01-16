<template>
  <section class="skills-section">
    <h2>Навыки проекта</h2>
    <div class="skills-grid">
      <div v-for="skill in skills" :key="skill.id" class="skill-item">
        <div class="skill-icon">💡</div>
        <div class="skill-content">
          <h3>{{ skill.name }}</h3>
          <p class="skill-slug">{{ skill.slug }}</p>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup lang="ts">
import type { Skill } from '@/types/project'

defineProps<{
  skills: Skill[]
}>()
</script>

<style scoped>
.skills-section {
  padding: 20px;
  background: white;
  border-radius: 8px;
  border: 1px solid var(--color-border);
  box-shadow: var(--shadow-sm);
}

.skills-section h2 {
  margin: 0 0 16px 0;
  font-size: 18px;
  font-weight: 600;
  color: var(--color-text);
}

.skills-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
  gap: 12px;
}

.skill-item {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px;
  background: var(--color-bg-light);
  border-radius: 6px;
  border: 1px solid var(--color-border);
  transition: all 0.2s;
}

.skill-item:hover {
  background: #f0f9fb;
  border-color: var(--color-primary);
}

.skill-icon {
  font-size: 20px;
  min-width: 2rem;
  text-align: center;
}

.skill-content {
  flex: 1;
  min-width: 0;
}

.skill-content h3 {
  margin: 0 0 4px 0;
  font-size: 14px;
  font-weight: 600;
  color: var(--color-text);
}

.skill-slug {
  margin: 0;
  font-size: 12px;
  color: var(--color-text-light);
}

@media (max-width: 768px) {
  .skills-grid {
    grid-template-columns: 1fr;
  }
}
</style>
