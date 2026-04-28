<script setup lang="ts">
import { computed, onMounted, ref, watch } from 'vue';
import { useRouter } from 'vue-router';
import { useVisitorsStore } from '@/stores';
import { useToast } from '@/composables/use-toast';
import AppToast from '@/components/AppToast.vue';
import AppEmptyState from '@/components/AppEmptyState.vue';
import type { Visitor, VisitorListParams, VisitorTableItem } from '@/types/visitor';
import type { DataTableHeader } from 'vuetify';

const COLUMNS_KEY = 'security:visitors-table:selected-columns';
const FLASH_KEY = 'security:visitors:flash-toast';
const PER_PAGE_KEY = 'security:visitors-table:items-per-page';

const visitorsStore = useVisitorsStore();
const router = useRouter();
const { toasts, show: showToast, remove: removeToast } = useToast();

const dialog = ref(false);
const confirmDialog = ref(false);
const confirmTarget = ref<VisitorTableItem | null>(null);
const removing = ref(false);
const searchInput = ref('');
const searchQuery = ref('');
const page = ref(1);
const itemsPerPage = ref(readItemsPerPage());
const sortByOptions = ref<Array<{ key: string; order: 'asc' | 'desc' }>>([]);

const SORT_COL_MAP: Record<string, string> = {
  name: 'full_name',
  birthday: 'birth_date',
  position: 'position',
  phone: 'phone',
  remark: 'remark',
};

type ColumnDef = DataTableHeader<VisitorTableItem> & { removable: boolean };

function buildAllColumns(): ColumnDef[] {
  return [
    { title: '№', key: 'id', sortable: false, removable: false },
    { title: 'Дата и время входа', key: 'entry_datetime', sortable: false, removable: true },
    { title: 'Дата и время выхода', key: 'exit_datetime', sortable: false, removable: true },
    { title: 'ФИО', key: 'name', sortable: true, removable: true },
    { title: 'Дата рождения', key: 'birthday', sortable: true, removable: true },
    { title: 'Должность', key: 'position', sortable: true, removable: true },
    { title: 'Отдел', key: 'department', sortable: false, removable: true },
    { title: 'Телефон', key: 'phone', sortable: true, removable: true },
    { title: 'Документ', key: 'document', sortable: false, removable: true },
    { title: 'Замечание', key: 'remark', sortable: true, removable: true },
    { title: 'Действия', key: 'actions', sortable: false, removable: false, align: 'end' },
  ];
}

const allColumns = buildAllColumns();
const selectedKeys = ref(readSelectedKeys());
const draftSelectedKeys = ref([...selectedKeys.value]);
const headers = computed<DataTableHeader<VisitorTableItem>[]>(() =>
  allColumns.filter(c => selectedKeys.value.includes(c.key as string)),
);

function readSelectedKeys() {
  const fallback = allColumns.map(c => c.key as string);
  const raw = window.localStorage.getItem(COLUMNS_KEY);
  if (!raw) return fallback;
  try {
    const parsed = JSON.parse(raw);
    if (!Array.isArray(parsed)) return fallback;
    const valid = fallback.filter(k => parsed.includes(k));
    return valid.includes('id') && valid.includes('actions') ? valid : fallback;
  } catch {
    return fallback;
  }
}

function readItemsPerPage() {
  const value = Number(window.localStorage.getItem(PER_PAGE_KEY));
  return [10, 25, 50, 100].includes(value) ? value : 100;
}

function consumeFlashToast() {
  const raw = window.sessionStorage.getItem(FLASH_KEY);
  if (!raw) return;
  window.sessionStorage.removeItem(FLASH_KEY);
  try {
    const toast = JSON.parse(raw) as { title?: string; text?: string; tone?: string };
    if (toast.title && toast.text) {
      showToast(toast.title, toast.text, (toast.tone as 'success' | 'error') ?? 'success');
    }
  } catch { /* */ }
}

function formatDate(value: string | null) {
  if (!value) return '–';
  return new Intl.DateTimeFormat('ru-RU').format(new Date(value));
}

function formatDateTime(value: string | null) {
  if (!value) return '–';
  return new Intl.DateTimeFormat('ru-RU', {
    day: '2-digit', month: '2-digit', year: 'numeric',
    hour: '2-digit', minute: '2-digit',
  }).format(new Date(value));
}

function formatPhone(value: string | null) {
  if (!value) return '–';
  const digits = value.replace(/\D/g, '');
  if (digits.length !== 11) return value;
  return `+7(${digits.slice(1, 4)})${digits.slice(4, 7)}-${digits.slice(7, 9)}-${digits.slice(9, 11)}`;
}

function formatDocument(visitor: Visitor) {
  const names: Record<string, string> = { passport: 'Паспорт', license: 'Водительское удостоверение' };
  const customName =
    typeof visitor.document_data?.name === 'string' ? visitor.document_data.name.trim() : '';
  const title = visitor.document_type
    ? visitor.document_type === 'other'
      ? customName || 'Прочее'
      : names[visitor.document_type] ?? visitor.document_type
    : '–';
  let series =
    typeof visitor.document_data?.series === 'string' ? visitor.document_data.series.trim() : '';
  const number =
    typeof visitor.document_data?.number === 'string' ? visitor.document_data.number.trim() : '';
  if (visitor.document_type === 'passport' && /^\d{4}$/.test(series)) {
    series = `${series.slice(0, 2)} ${series.slice(2)}`;
  }
  return { title, details: [series, number].filter(Boolean).join(' ') };
}

const visitors = computed<VisitorTableItem[]>(() =>
  visitorsStore.visitors.map(v => ({
    id: v.id,
    entry_datetime: v.latest_visit?.entry_at ?? null,
    exit_datetime: v.latest_visit?.exit_at ?? null,
    name: v.full_name,
    birthday: v.birth_date,
    position: v.position ?? '–',
    department: v.department?.name ?? '–',
    phone: formatPhone(v.phone),
    document: formatDocument(v),
    remark: v.remark?.trim() ? v.remark : '–',
  })),
);

function buildParams(): VisitorListParams {
  const sort = sortByOptions.value[0];
  return {
    page: page.value,
    perPage: itemsPerPage.value,
    search: searchQuery.value || undefined,
    sortBy: sort ? (SORT_COL_MAP[sort.key] ?? 'created_at') : 'created_at',
    sortDir: sort?.order ?? 'desc',
  };
}

function doFetch() {
  visitorsStore.fetchVisitors(buildParams());
}

let skipNextOptionsFetch = true;

function handleOptionsUpdate(opts: { page: number; itemsPerPage: number; sortBy: Array<{ key: string; order: 'asc' | 'desc' }> }) {
  page.value = opts.page;
  itemsPerPage.value = opts.itemsPerPage;
  sortByOptions.value = opts.sortBy;
  if (skipNextOptionsFetch) {
    skipNextOptionsFetch = false;
    return;
  }
  doFetch();
}

function openDialog() {
  draftSelectedKeys.value = [...selectedKeys.value];
  dialog.value = true;
}

function saveDialog() {
  selectedKeys.value = [...draftSelectedKeys.value];
  dialog.value = false;
}

function resetColumns() {
  selectedKeys.value = allColumns.map(c => c.key as string);
  draftSelectedKeys.value = [...selectedKeys.value];
}

function applySearch() {
  searchQuery.value = searchInput.value.trim();
  page.value = 1;
  doFetch();
}

function edit(id: number) {
  router.push({ name: 'visitorsEdit', params: { id } });
}

function openRemove(item: VisitorTableItem) {
  confirmTarget.value = item;
  confirmDialog.value = true;
}

async function confirmRemove() {
  if (!confirmTarget.value) return;
  removing.value = true;
  try {
    await visitorsStore.removeVisitor(confirmTarget.value.id);
    confirmDialog.value = false;
    confirmTarget.value = null;
    showToast('Успешно', 'Посетитель удалён');
    doFetch();
  } catch {
    showToast('Ошибка', 'Не удалось удалить посетителя', 'error');
  } finally {
    removing.value = false;
  }
}

consumeFlashToast();

onMounted(() => doFetch());

watch(searchInput, value => {
  if (!value) {
    searchQuery.value = '';
    page.value = 1;
    doFetch();
  }
});
watch(selectedKeys, value => {
  window.localStorage.setItem(COLUMNS_KEY, JSON.stringify(value));
}, { deep: true });
watch(itemsPerPage, value => {
  window.localStorage.setItem(PER_PAGE_KEY, String(value));
});
</script>

<template>
  <h1 class="text-headline-medium font-weight-semibold mt-0 mb-8">Посетители</h1>

  <template v-if="visitorsStore.initialized && visitorsStore.total === 0 && !searchQuery">
    <AppEmptyState
      title="Посетители не добавлены"
      description="Здесь будет отображаться список посетителей"
      add-label="Добавить посетителя"
      :add-to="{ name: 'visitorsCreate' }"
    />
  </template>

  <template v-else-if="visitorsStore.initialized">
  <div class="d-flex align-center justify-space-between mb-8">
    <div class="d-flex align-center ga-6">
      <v-dialog v-model="dialog" width="440" scrollable>
        <template #activator>
          <v-btn
            class="px-8"
            rounded="md"
            style="height: 40px"
            text="Настройка таблицы"
            variant="tonal"
            color="primary"
            @click="openDialog"
          />
        </template>

        <v-card rounded="lg" style="box-shadow: 0 4px 24px 0 rgba(0,0,0,0.3)">
          <v-card-title class="d-flex justify-space-between align-center pl-6 pt-4 mb-2">
            <p class="text-title-large ma-0">Настройка отображения колонок</p>
            <v-btn icon="mdi-close" variant="text" color="grey" @click="dialog = false" />
          </v-card-title>

          <v-card-text class="px-4" style="height: 300px">
            <v-checkbox
              v-for="col in allColumns"
              :key="col.key"
              v-model="draftSelectedKeys"
              :label="col.title"
              :value="col.key"
              :disabled="col.removable === false"
              hide-details
            />
          </v-card-text>

          <v-card-actions class="px-6 pb-5">
            <v-btn
              class="px-8" rounded="md" style="height: 40px"
              text="Отмена" variant="tonal"
              @click="dialog = false"
            />
            <v-btn
              class="px-8" rounded="md" style="height: 40px"
              text="Сохранить" variant="flat" color="primary"
              @click="saveDialog"
            />
          </v-card-actions>
        </v-card>
      </v-dialog>

      <div class="d-flex align-center ga-2">
        <v-text-field
          v-model="searchInput"
          style="width: 420px"
          density="compact"
          placeholder="Поиск"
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
    </div>

    <router-link :to="{ name: 'visitorsCreate' }">
      <v-btn class="px-8" rounded="md" style="height: 40px" text="Добавить" variant="flat" color="primary" />
    </router-link>
  </div>

  <v-expand-transition>
    <div v-if="selectedKeys.length < allColumns.length">
      <v-btn
        class="mb-2 reset-columns-btn"
        rounded="md"
        density="compact"
        text="ПОКАЗАТЬ ВСЕ КОЛОНКИ"
        variant="text"
        block
        border
        @click="resetColumns"
      />
    </div>
  </v-expand-transition>

  <v-sheet border rounded>
    <v-data-table-server
      :page="page"
      v-model:items-per-page="itemsPerPage"
      class="visitor-table text-caption"
      :headers="headers"
      :items="visitors"
      :items-length="visitorsStore.total"
      :items-per-page-options="[10, 25, 50, 100]"
      item-value="id"
      :loading="visitorsStore.loading"
      fixed-header
      height="calc(100vh - 360px)"
      :hover="visitors.length > 0"
      @update:options="handleOptionsUpdate"
    >
      <template #item.entry_datetime="{ item }">{{ formatDateTime(item.entry_datetime) }}</template>
      <template #item.exit_datetime="{ item }">{{ formatDateTime(item.exit_datetime) }}</template>
      <template #item.birthday="{ item }">{{ formatDate(item.birthday) }}</template>

      <template #item.document="{ item }">
        <div class="document-cell">
          <div>{{ item.document.title }}</div>
          <div v-if="item.document.details" class="document-cell__details">{{ item.document.details }}</div>
        </div>
      </template>

      <template #item.actions="{ item }">
        <div class="d-flex ga-4 justify-end">
          <v-btn @click="edit(item.id)" variant="tonal" color="indigo-accent-3" icon="mdi-pencil" size="small" rounded="sm" />
          <v-btn @click="openRemove(item)" variant="tonal" color="red-darken-1" icon="mdi-delete" size="small" rounded="sm" />
        </div>
      </template>

      <template #no-data>
        <div class="d-flex flex-column align-center justify-center py-12">
          <v-icon size="46" color="medium-emphasis">mdi-alert-circle</v-icon>
          <p class="text-body-large mt-4 mb-0">
            {{ searchQuery ? 'Посетители не найдены' : 'Посетители не добавлены' }}
          </p>
        </div>
      </template>
    </v-data-table-server>
  </v-sheet>
  </template>

  <v-dialog v-model="confirmDialog" max-width="600" @keydown.enter.prevent="confirmRemove">
    <v-card rounded="lg" style="box-shadow: 0 4px 24px 0 rgba(0,0,0,0.3)">
      <v-card-title class="d-flex justify-space-between align-center pl-6 pt-4">
        <p class="text-title-large ma-0">Собираетесь удалить элемент из системы?</p>
        <v-btn icon="mdi-close" variant="text" color="grey" @click="confirmDialog = false" />
      </v-card-title>
      <v-card-text>{{ confirmTarget?.name || 'Без имени' }}</v-card-text>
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

<style scoped>
.document-cell {
  display: flex;
  flex-direction: column;
  gap: 2px;
}

.document-cell__details {
  font-size: 12px;
  line-height: 1.3;
}

.visitor-table :deep(th) { font-size: 12px; }
.visitor-table :deep(td) { font-size: 12px; line-height: 1.25; }

.reset-columns-btn :deep(.v-btn__content) {
  font-size: 11px;
  letter-spacing: 0.5px;
}
</style>
