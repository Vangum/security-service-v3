<script setup lang="ts">
import type { Toast } from '@/composables/use-toast';

defineProps<{
  toasts: Toast[];
}>();

const emit = defineEmits<{
  remove: [id: number];
}>();
</script>

<template>
  <div class="toast-stack">
    <transition-group name="toast-slide">
      <div
        v-for="toast in toasts"
        :key="toast.id"
        class="toast"
        :class="`toast--${toast.tone}`"
      >
        <div class="toast__accent" />
        <div class="toast__body">
          <v-icon class="toast__icon" :class="`toast__icon--${toast.tone}`" size="18">
            {{ toast.tone === 'error' ? 'mdi-close-circle-outline' : 'mdi-check-circle-outline' }}
          </v-icon>
          <div class="toast__text">
            <div class="toast__title">{{ toast.title }}</div>
            <div class="toast__message">{{ toast.text }}</div>
          </div>
          <v-btn
            icon="mdi-close"
            variant="text"
            size="x-small"
            class="toast__close"
            @click="emit('remove', toast.id)"
          />
        </div>
      </div>
    </transition-group>
  </div>
</template>

<style scoped>
.toast-stack {
  position: fixed;
  top: 24px;
  right: 24px;
  z-index: 2000;
  width: min(340px, calc(100vw - 32px));
  pointer-events: none;
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.toast {
  position: relative;
  background: rgb(var(--v-theme-surface));
  border-radius: 10px;
  box-shadow:
    0 4px 6px -1px rgba(0, 0, 0, 0.1),
    0 2px 4px -2px rgba(0, 0, 0, 0.1);
  border: 1px solid rgba(var(--v-theme-on-surface), 0.08);
  pointer-events: auto;
  overflow: hidden;
}

.toast__accent {
  position: absolute;
  left: 0;
  top: 0;
  bottom: 0;
  width: 3px;
  border-radius: 10px 0 0 10px;
}

.toast--success .toast__accent { background: #4ade80; }
.toast--error   .toast__accent { background: #f87171; }

.toast__body {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 12px 10px 12px 18px;
}

.toast__icon { flex-shrink: 0; }
.toast__icon--success { color: #4ade80; }
.toast__icon--error   { color: #f87171; }

.toast__text { flex: 1; min-width: 0; }

.toast__title {
  font-size: 13px;
  font-weight: 600;
  line-height: 1.3;
  color: rgb(var(--v-theme-on-surface));
}

.toast__message {
  font-size: 12px;
  line-height: 1.4;
  color: rgba(var(--v-theme-on-surface), 0.6);
  margin-top: 1px;
}

.toast__close {
  flex-shrink: 0;
  opacity: 0.4;
}

.toast__close:hover { opacity: 1; }

.toast-slide-enter-active,
.toast-slide-leave-active {
  transition: opacity 0.2s ease, transform 0.2s ease;
}

.toast-slide-enter-from,
.toast-slide-leave-to {
  opacity: 0;
  transform: translateX(16px);
}

.toast-slide-move {
  transition: transform 0.2s ease;
}
</style>
