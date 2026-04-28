<script setup lang="ts">
import { ref, watch } from 'vue';
import { useTheme } from 'vuetify';

const DRAWER_STORAGE_KEY = 'security:layout:drawer-open';
const RAIL_STORAGE_KEY = 'security:layout:drawer-rail';
const THEME_KEY = 'security:theme';

function readBooleanState(key: string, fallback: boolean) {
  const value = window.localStorage.getItem(key);
  if (value === null) return fallback;
  return value === 'true';
}

const drawer = ref(readBooleanState(DRAWER_STORAGE_KEY, true));
const rail = ref(readBooleanState(RAIL_STORAGE_KEY, false));
const theme = useTheme();

function toggleTheme() {
  const next = theme.global.name.value === 'light' ? 'dark' : 'light';
  const root = document.documentElement;
  root.classList.add('theme-switching');
  theme.global.name.value = next;
  window.localStorage.setItem(THEME_KEY, next);
  requestAnimationFrame(() => {
    requestAnimationFrame(() => root.classList.remove('theme-switching'));
  });
}

const isDark = ref(theme.global.name.value === 'dark');
watch(() => theme.global.name.value, v => { isDark.value = v === 'dark'; });

watch(drawer, value => window.localStorage.setItem(DRAWER_STORAGE_KEY, String(value)));
watch(rail, value => window.localStorage.setItem(RAIL_STORAGE_KEY, String(value)));
</script>

<template>
  <v-layout class="border">
    <v-navigation-drawer v-model="drawer" :rail="rail" width="230">
      <v-list density="compact" nav>
        <v-list-item
          :to="{ name: 'visitors' }"
          prepend-icon="mdi-account-multiple"
          title="Посетители"
        />
        <v-list-item
          :to="{ name: 'departments' }"
          prepend-icon="mdi-bookmark"
          title="Справочники"
        />
      </v-list>

      <template #append>
        <v-list density="compact" nav>
          <v-divider class="mb-2" />
          <v-list-item
            :prepend-icon="isDark ? 'mdi-brightness-6' : 'mdi-brightness-4'"
            :title="isDark ? 'Светлая тема' : 'Тёмная тема'"
            @click="toggleTheme"
          />
        </v-list>
      </template>
    </v-navigation-drawer>

    <v-app-bar class="border-b" elevation="0">
      <v-btn icon="mdi-menu" variant="text" @click.stop="rail = !rail" />
    </v-app-bar>

    <v-main>
      <v-container class="ma-0 pa-8" fluid>
        <slot />
      </v-container>
    </v-main>
  </v-layout>
</template>

<style>
.v-navigation-drawer .v-list-item__spacer {
  width: 8px !important;
}

.v-navigation-drawer {
  position: fixed !important;
  height: 100dvh !important;
}
</style>
