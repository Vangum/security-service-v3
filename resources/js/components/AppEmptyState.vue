<script setup lang="ts">
defineProps<{
  title: string;
  description?: string;
  addLabel?: string;
  addTo?: object;
}>();

defineEmits<{
  clickAdd: [];
}>();
</script>

<template>
  <div class="empty-state">
    <div class="empty-state__icon-wrap">
      <v-icon size="36" color="medium-emphasis">mdi-alert-circle-outline</v-icon>
    </div>

    <p class="empty-state__title">{{ title }}</p>
    <p v-if="description" class="empty-state__description">{{ description }}</p>

    <router-link v-if="addTo" :to="addTo">
      <v-btn class="px-8" rounded="md" style="height: 40px" variant="flat" color="primary" :text="addLabel ?? 'Добавить'" />
    </router-link>
    <v-btn
      v-else-if="addLabel"
      class="px-8"
      rounded="md"
      style="height: 40px"
      variant="flat"
      color="primary"
      :text="addLabel"
      @click="$emit('clickAdd')"
    />
  </div>
</template>

<style scoped>
.empty-state {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 72px 24px;
  text-align: center;
}

.empty-state__icon-wrap {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 72px;
  height: 72px;
  border-radius: 50%;
  background: rgba(var(--v-theme-on-surface), 0.06);
  margin-bottom: 20px;
}

.empty-state__title {
  font-size: 16px;
  font-weight: 600;
  margin: 0 0 6px;
  color: rgb(var(--v-theme-on-surface));
}

.empty-state__description {
  font-size: 13px;
  margin: 0 0 24px;
  color: rgba(var(--v-theme-on-surface), 0.5);
  max-width: 320px;
  line-height: 1.5;
}
</style>
