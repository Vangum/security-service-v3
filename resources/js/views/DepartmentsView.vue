<script setup lang="ts">
import { computed, onMounted, ref, watch } from 'vue';
import { useDepartmentsStore } from '@/stores';
import { useToast } from '@/composables/use-toast';
import AppToast from '@/components/AppToast.vue';
import AppEmptyState from '@/components/AppEmptyState.vue';
import type { DataTableHeader } from 'vuetify';
import type { Department } from '@/types/department';

const PER_PAGE_KEY = 'security:departments-table:items-per-page';

const departmentsStore = useDepartmentsStore();
const { toasts, show: showToast, remove: removeToast } = useToast();

const saving = ref(false);
const removing = ref(false);
const searchInput = ref('');
const searchQuery = ref('');
const page = ref(1);
const itemsPerPage = ref(readItemsPerPage());

const dialog = ref(false);
const name = ref('');
const editingDepartment = ref<Department | null>(null);
const errors = ref<{ name?: string[] }>({});

const formMode = computed(() => (editingDepartment.value ? 'update' : 'create'));
const dialogTitle = computed(() =>
  formMode.value === 'create' ? 'Добавить элемент справочника' : 'Редактировать элемент справочника',
);
const submitLabel = computed(() => (formMode.value === 'create' ? 'Добавить' : 'Сохранить'));
const canSubmit = computed(() => name.value.trim().length > 0);

const confirmDialog = ref(false);
const confirmTarget = ref<Department | null>(null);

const headers: DataTableHeader<Department>[] = [
  { title: 'ID', key: 'id', width: '120px' },
  { title: 'Название', key: 'name' },
  { title: 'Действия', key: 'actions', sortable: false, align: 'end' },
];

function readItemsPerPage() {
  const value = Number(window.localStorage.getItem(PER_PAGE_KEY));
  return [10, 25, 50, 100].includes(value) ? value : 100;
}

function applySearch() {
  searchQuery.value = searchInput.value.trim();
}

function openCreate() {
  errors.value = {};
  editingDepartment.value = null;
  name.value = '';
  dialog.value = true;
}

function openUpdate(item: Department) {
  errors.value = {};
  editingDepartment.value = item;
  name.value = item.name;
  dialog.value = true;
}

function closeDialog() {
  dialog.value = false;
  editingDepartment.value = null;
  errors.value = {};
  name.value = '';
}

async function submit() {
  const value = name.value.trim();
  if (!value) return;
  const target = editingDepartment.value;
  saving.value = true;
  try {
    if (target) {
      if (value === target.name) { closeDialog(); return; }
      await departmentsStore.editDepartment(target.id, { name: value });
      showToast('Успешно', 'Отдел обновлён');
    } else {
      await departmentsStore.addDepartment({ name: value });
      showToast('Успешно', 'Отдел добавлен');
    }
    errors.value = {};
    closeDialog();
  } catch (e: any) {
    if (e.response?.status === 422) {
      errors.value = e.response.data.errors ?? {};
    } else {
      showToast('Ошибка', 'Не удалось сохранить отдел', 'error');
    }
  } finally {
    saving.value = false;
  }
}

function openRemove(item: Department) {
  confirmTarget.value = item;
  confirmDialog.value = true;
}

async function confirmRemove() {
  if (!confirmTarget.value) return;
  removing.value = true;
  try {
    await departmentsStore.removeDepartment(confirmTarget.value.id);
    confirmDialog.value = false;
    confirmTarget.value = null;
    showToast('Успешно', 'Отдел удалён');
  } catch (e: any) {
    confirmDialog.value = false;
    confirmTarget.value = null;
    if (e.response?.status === 422) {
      const message =
        Object.values(e.response.data.errors ?? {}).flat().join(' ') ||
        'Невозможно удалить данный элемент, так как он связан с другой сущностью';
      showToast('Ошибка', message, 'error');
    } else {
      showToast('Ошибка', 'Не удалось удалить отдел', 'error');
    }
  } finally {
    removing.value = false;
  }
}

onMounted(() => departmentsStore.fetchDepartments());

watch(searchQuery, () => { page.value = 1; });
watch(searchInput, value => { if (!value) searchQuery.value = ''; });
watch(itemsPerPage, value => window.localStorage.setItem(PER_PAGE_KEY, String(value)));
</script>

<template>
  <h1 class="text-headline-medium font-weight-semibold mt-0 mb-8">Справочник</h1>

  <template v-if="departmentsStore.initialized && departmentsStore.departments.length === 0 && !searchQuery">
    <AppEmptyState
      title="Отделы не добавлены"
      description="Здесь будет отображаться список отделов"
      add-label="Добавить отдел"
      @click-add="openCreate"

    />
  </template>

  <template v-else-if="departmentsStore.initialized">
    <div class="d-flex align-center justify-space-between mb-8">
      <div class="d-flex align-center ga-2">
        <v-text-field
          v-model="searchInput"
          style="width: 420px"
          density="compact"
          placeholder="Поиск по названию"
          :counter="150"
          maxlength="150"
          variant="outlined"
          clearable
          hide-details
          @keydown.enter.prevent="applySearch"
        />
        <v-btn rounded="md" style="height: 40px" variant="flat" color="primary" @click="applySearch">
          <v-icon size="x-large">mdi-magnify</v-icon>
        </v-btn>
      </div>

      <v-btn
        class="px-8" rounded="md" style="height: 40px"
        text="Добавить" variant="flat" color="primary"
        @click="openCreate"
      />
    </div>

    <v-sheet border rounded>
      <v-data-table
        v-model:page="page"
        :headers="headers"
        :items="departmentsStore.departments"
        :items-per-page="itemsPerPage"
        :items-per-page-options="[10, 25, 50, 100]"
        :search="searchQuery"
        item-value="id"
        :loading="departmentsStore.loading"
        fixed-header
        height="calc(100vh - 360px)"
      >
        <template #item.actions="{ item }">
          <div class="d-flex ga-4 justify-end">
            <v-btn @click="openUpdate(item)" variant="tonal" color="indigo-accent-3" icon="mdi-pencil" size="small" rounded="sm" />
            <v-btn @click="openRemove(item)" variant="tonal" color="red-darken-1" icon="mdi-delete" size="small" rounded="sm" />
          </div>
        </template>

        <template #no-data>
          <div class="d-flex flex-column align-center justify-center py-12">
            <v-icon size="46" color="medium-emphasis">mdi-alert-circle</v-icon>
            <p class="text-body-large mt-4 mb-0">Элементы справочника не найдены</p>
          </div>
        </template>
      </v-data-table>
    </v-sheet>
  </template>

  <v-dialog v-model="dialog" max-width="600" @keydown.enter.prevent="submit">
    <v-card rounded="lg" style="box-shadow: 0 4px 24px 0 rgba(0,0,0,0.3)">
      <v-card-title class="d-flex justify-space-between align-center pl-6 pt-4 mb-2">
        <p class="text-title-large ma-0">{{ dialogTitle }}</p>
        <v-btn icon="mdi-close" variant="text" color="grey" @click="closeDialog" />
      </v-card-title>

      <v-card-text class="px-6">
        <v-form @submit.prevent="submit">
          <v-text-field
            v-model="name"
            :error-messages="errors.name"
            :counter="150"
            maxlength="150"
            variant="outlined"
            label="Название *"
            autofocus
            required
          />
        </v-form>
      </v-card-text>

      <v-card-actions class="px-6 pb-5">
        <v-btn class="px-8" rounded="md" style="height: 40px" text="Отмена" variant="tonal" @click="closeDialog" />
        <v-btn
          class="px-8" rounded="md" style="height: 40px"
          :text="submitLabel" variant="flat" color="primary"
          :loading="saving" :disabled="!canSubmit"
          @click="submit"
        />
      </v-card-actions>
    </v-card>
  </v-dialog>

  <v-dialog v-model="confirmDialog" max-width="600" @keydown.enter.prevent="confirmRemove">
    <v-card rounded="lg" style="box-shadow: 0 4px 24px 0 rgba(0,0,0,0.3)">
      <v-card-title class="d-flex justify-space-between align-center pl-6 pt-4">
        <p class="text-title-large ma-0">Удалить элемент?</p>
        <v-btn icon="mdi-close" variant="text" color="grey" @click="confirmDialog = false" />
      </v-card-title>
      <v-card-text>Собираетесь удалить отдел ({{ confirmTarget?.name }}) из системы?</v-card-text>
      <v-card-actions class="px-6 pb-5">
        <v-spacer />
        <v-btn
          class="px-8" rounded="md" style="height: 40px"
          text="Нет" variant="tonal" :disabled="removing"
          @click="confirmDialog = false"
        />
        <v-btn
          class="px-8" rounded="md" style="height: 40px"
          text="Да" variant="flat" color="red-darken-1"
          :loading="removing" :disabled="!confirmTarget"
          @click="confirmRemove"
        />
      </v-card-actions>
    </v-card>
  </v-dialog>

  <AppToast :toasts="toasts" @remove="removeToast" />
</template>
