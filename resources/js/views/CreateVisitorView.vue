<script setup lang="ts">
import axios from 'axios';
import { computed, onMounted, reactive, ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useDepartmentsStore } from '@/stores';
import { useVisitorsClient } from '@/api';
import { useToast } from '@/composables/use-toast';
import AppToast from '@/components/AppToast.vue';
import type { Visitor } from '@/types/visitor';

const FLASH_KEY = 'security:visitors:flash-toast';

const departmentsStore = useDepartmentsStore();
const route = useRoute();
const router = useRouter();
const { getVisitor, createVisitor, updateVisitor } = useVisitorsClient();
const { toasts, show: showToast, remove: removeToast } = useToast();

const loading = ref(false);
const errors = ref<Record<string, string[]>>({});

const visitorId = computed(() => {
  const id = route.params.id;
  return id ? Number(id) : null;
});
const isEditMode = computed(() => visitorId.value !== null && !Number.isNaN(visitorId.value));
const pageTitle = computed(() => (isEditMode.value ? 'Редактировать посетителя' : 'Добавить посетителя'));

const departmentItems = computed(() =>
  departmentsStore.departments.map(d => ({ title: d.name, value: d.id })),
);

type FormState = {
  full_name: string;
  department_id: number | null;
  birth_date: string;
  position: string;
  phone: string;
  document_type: 'passport' | 'license' | 'other';
  document_data: {
    name: string;
    series: string;
    number: string;
    issued_at: string;
    issued_by: string;
    code: string;
    region: string;
  };
  entry_at: string;
  exit_at: string;
  remark: string;
};

const form = reactive<FormState>({
  full_name: '',
  department_id: null,
  birth_date: '',
  position: '',
  phone: '',
  document_type: 'passport',
  document_data: { name: '', series: '', number: '', issued_at: '', issued_by: '', code: '', region: '' },
  entry_at: '',
  exit_at: '',
  remark: '',
});

let syncingVisitor = false;

function resetDocumentData() {
  Object.assign(form.document_data, { name: '', series: '', number: '', issued_at: '', issued_by: '', code: '', region: '' });
}

function resetForm() {
  form.full_name = '';
  form.department_id = null;
  form.birth_date = '';
  form.position = '';
  form.phone = '';
  form.document_type = 'passport';
  form.entry_at = '';
  form.exit_at = '';
  form.remark = '';
  resetDocumentData();
}

function fieldErrors(path: string) {
  return errors.value[path] ?? [];
}

function formatDateValue(value: string) {
  return value || null;
}

function formatDateTimeValue(value: string) {
  if (!value) return null;
  return value.length === 16 ? `${value.replace('T', ' ')}:00` : value.replace('T', ' ');
}

function formatPhone(value: string): string {
  const digits = value.replace(/\D/g, '').slice(0, 11);
  if (!digits) return '';
  const d = (digits[0] === '7' || digits[0] === '8') ? '7' + digits.slice(1) : '7' + digits.slice(0, 10);
  const p = d.slice(1);
  let result = '+7';
  if (p.length > 0) result += '(' + p.slice(0, Math.min(3, p.length));
  if (p.length >= 3) result += ')';
  if (p.length > 3) result += p.slice(3, Math.min(6, p.length));
  if (p.length >= 6) result += '-';
  if (p.length > 6) result += p.slice(6, Math.min(8, p.length));
  if (p.length >= 8) result += '-';
  if (p.length > 8) result += p.slice(8, 10);
  return result;
}

function formatCode(value: string): string {
  const digits = value.replace(/\D/g, '').slice(0, 6);
  if (digits.length <= 3) return digits;
  return digits.slice(0, 3) + '-' + digits.slice(3);
}

function buildPayload() {
  const doc: Record<string, unknown> = {
    issued_at: formatDateValue(form.document_data.issued_at),
    issued_by: form.document_data.issued_by,
  };
  if (form.document_type === 'passport') {
    doc.series = form.document_data.series;
    doc.number = form.document_data.number;
    doc.code = form.document_data.code.replace(/\D/g, '');
  } else if (form.document_type === 'license') {
    doc.number = form.document_data.number;
    doc.region = form.document_data.region;
  } else {
    doc.name = form.document_data.name;
    doc.number = form.document_data.number;
  }
  return {
    full_name: form.full_name,
    department_id: form.department_id,
    birth_date: formatDateValue(form.birth_date),
    position: form.position,
    phone: form.phone.replace(/\D/g, ''),
    document_type: form.document_type,
    document_data: doc,
    entry_at: formatDateTimeValue(form.entry_at),
    exit_at: formatDateTimeValue(form.exit_at),
    remark: form.remark,
  };
}

function applyVisitor(visitor: Visitor) {
  syncingVisitor = true;
  form.full_name = visitor.full_name;
  form.department_id = visitor.department_id;
  form.birth_date = visitor.birth_date ? visitor.birth_date.slice(0, 10) : '';
  form.position = visitor.position ?? '';
  form.phone = formatPhone(visitor.phone ?? '');
  form.document_type = (visitor.document_type ?? 'passport') as FormState['document_type'];
  resetDocumentData();
  const d = visitor.document_data;
  if (d) {
    form.document_data.name = typeof d.name === 'string' ? d.name : '';
    form.document_data.series = typeof d.series === 'string' ? d.series : '';
    form.document_data.number = typeof d.number === 'string' ? d.number : '';
    form.document_data.issued_at = typeof d.issued_at === 'string' ? d.issued_at.slice(0, 10) : '';
    form.document_data.issued_by = typeof d.issued_by === 'string' ? d.issued_by : '';
    form.document_data.code = typeof d.code === 'string' ? formatCode(d.code) : '';
    form.document_data.region = typeof d.region === 'string' ? d.region : '';
  }
  const visit = visitor.latest_visit;
  form.entry_at = visit?.entry_at ? visit.entry_at.replace(' ', 'T').slice(0, 16) : '';
  form.exit_at = visit?.exit_at ? visit.exit_at.replace(' ', 'T').slice(0, 16) : '';
  form.remark = visitor.remark ?? '';
  window.setTimeout(() => { syncingVisitor = false; }, 0);
}

async function loadVisitor() {
  if (!isEditMode.value || !visitorId.value) return;
  loading.value = true;
  try {
    const visitor = await getVisitor(visitorId.value);
    applyVisitor(visitor);
  } catch {
    showToast('Ошибка', 'Не удалось загрузить посетителя', 'error');
  } finally {
    loading.value = false;
  }
}

async function handleSubmit() {
  errors.value = {};
  loading.value = true;
  try {
    const payload = buildPayload();
    if (isEditMode.value && visitorId.value) {
      const result = await updateVisitor(visitorId.value, payload as any);
      if (result.status !== 'ok') throw new Error('error');
      window.sessionStorage.setItem(FLASH_KEY, JSON.stringify({ title: 'Успешно', text: 'Посетитель обновлён' }));
    } else {
      await createVisitor(payload as any);
      window.sessionStorage.setItem(FLASH_KEY, JSON.stringify({ title: 'Успешно', text: 'Посетитель добавлен' }));
    }
    await router.push({ name: 'visitors' });
  } catch (error) {
    if (axios.isAxiosError(error) && error.response?.status === 422) {
      errors.value = (error.response.data.errors as Record<string, string[]> | undefined) ?? {};
    } else {
      showToast('Ошибка', 'Не удалось сохранить посетителя', 'error');
    }
  } finally {
    loading.value = false;
  }
}

watch(
  () => form.document_type,
  () => {
    ['series', 'number', 'issued_at', 'issued_by', 'code', 'region', 'name'].forEach(k => {
      delete errors.value[`document_data.${k}`];
    });
  },
);

onMounted(() => {
  if (!departmentsStore.departments.length) departmentsStore.fetchDepartments();
  loadVisitor();
});
</script>

<template>
  <h1 class="text-headline-medium font-weight-semibold mt-0 mb-8">{{ pageTitle }}</h1>

  <div style="max-width: 820px">
    <v-form @submit.prevent="handleSubmit">
      <v-row>
        <v-col cols="12" md="6">
          <v-text-field
            v-model="form.full_name"
            :counter="150"
            maxlength="150"
            :error-messages="fieldErrors('full_name')"
            label="ФИО *"
            variant="outlined"
            density="compact"
          />
        </v-col>

        <v-col cols="12" md="6">
          <v-select
            v-model="form.department_id"
            :items="[{ title: 'Не выбрано', value: null }, ...departmentItems]"
            :loading="departmentsStore.loading"
            :error-messages="fieldErrors('department_id')"
            label="Отдел"
            variant="outlined"
            density="compact"
            item-title="title"
            item-value="value"
          />
        </v-col>

        <v-col cols="12" md="6">
          <v-text-field
            v-model="form.birth_date"
            type="date"
            :error-messages="fieldErrors('birth_date')"
            label="Дата рождения *"
            variant="outlined"
            density="compact"
          />
        </v-col>

        <v-col cols="12" md="6">
          <v-text-field
            v-model="form.position"
            :counter="150"
            maxlength="150"
            :error-messages="fieldErrors('position')"
            label="Должность *"
            variant="outlined"
            density="compact"
          />
        </v-col>

        <v-col cols="12" md="6">
          <v-text-field
            :model-value="form.phone"
            :error-messages="fieldErrors('phone')"
            label="Номер телефона *"
            variant="outlined"
            density="compact"
            placeholder="+7(___) ___-__-__"
            @update:model-value="form.phone = formatPhone($event)"
          />
        </v-col>
      </v-row>

      <div class="text-subtitle-1 font-weight-semibold my-6">Документ, удостоверяющий личность *</div>

      <v-radio-group v-model="form.document_type" :error-messages="fieldErrors('document_type')" inline class="doc-type-group">
        <v-radio label="Паспорт" value="passport" color="primary" />
        <v-radio label="Водительское удостоверение" value="license" color="primary" />
        <v-radio label="Прочее" value="other" color="primary" />
      </v-radio-group>

      <div class="doc-fields">
        <v-row v-if="form.document_type === 'passport'">
          <v-col cols="12" md="6">
            <v-text-field v-model="form.document_data.series" :error-messages="fieldErrors('document_data.series')" label="Серия *" variant="outlined" density="compact" />
          </v-col>
          <v-col cols="12" md="6">
            <v-text-field v-model="form.document_data.number" :error-messages="fieldErrors('document_data.number')" label="Номер *" variant="outlined" density="compact" />
          </v-col>
          <v-col cols="12" md="6">
            <v-text-field v-model="form.document_data.issued_at" type="date" :error-messages="fieldErrors('document_data.issued_at')" label="Дата выдачи *" variant="outlined" density="compact" />
          </v-col>
          <v-col cols="12" md="6">
            <v-text-field v-model="form.document_data.issued_by" :counter="250" maxlength="250" :error-messages="fieldErrors('document_data.issued_by')" label="Кем выдан *" variant="outlined" density="compact" />
          </v-col>
          <v-col cols="12" md="6">
            <v-text-field
              :model-value="form.document_data.code"
              :error-messages="fieldErrors('document_data.code')"
              label="Код подразделения *"
              placeholder="000-000"
              variant="outlined"
              density="compact"
              @update:model-value="form.document_data.code = formatCode($event)"
            />
          </v-col>
        </v-row>

        <v-row v-else-if="form.document_type === 'license'">
          <v-col cols="12" md="6">
            <v-text-field v-model="form.document_data.number" :error-messages="fieldErrors('document_data.number')" label="Серия и номер *" variant="outlined" density="compact" />
          </v-col>
          <v-col cols="12" md="6">
            <v-text-field v-model="form.document_data.issued_at" type="date" :error-messages="fieldErrors('document_data.issued_at')" label="Дата выдачи *" variant="outlined" density="compact" />
          </v-col>
          <v-col cols="12" md="6">
            <v-text-field v-model="form.document_data.region" :counter="150" maxlength="150" :error-messages="fieldErrors('document_data.region')" label="Регион *" variant="outlined" density="compact" />
          </v-col>
          <v-col cols="12" md="6">
            <v-text-field v-model="form.document_data.issued_by" :counter="250" maxlength="250" :error-messages="fieldErrors('document_data.issued_by')" label="Кем выдан *" variant="outlined" density="compact" />
          </v-col>
        </v-row>

        <v-row v-else>
          <v-col cols="12" md="6">
            <v-text-field v-model="form.document_data.name" :counter="150" maxlength="150" :error-messages="fieldErrors('document_data.name')" label="Название документа *" variant="outlined" density="compact" />
          </v-col>
          <v-col cols="12" md="6">
            <v-text-field v-model="form.document_data.number" :error-messages="fieldErrors('document_data.number')" label="Серия и номер *" variant="outlined" density="compact" />
          </v-col>
          <v-col cols="12" md="6">
            <v-text-field v-model="form.document_data.issued_at" type="date" :error-messages="fieldErrors('document_data.issued_at')" label="Дата выдачи *" variant="outlined" density="compact" />
          </v-col>
          <v-col cols="12" md="6">
            <v-text-field v-model="form.document_data.issued_by" :counter="250" maxlength="250" :error-messages="fieldErrors('document_data.issued_by')" label="Кем выдан *" variant="outlined" density="compact" />
          </v-col>
        </v-row>
      </div>

      <v-row>
        <v-col cols="12" md="6">
          <v-text-field v-model="form.entry_at" type="datetime-local" :error-messages="fieldErrors('entry_at')" label="Дата и время входа *" variant="outlined" density="compact" />
        </v-col>
        <v-col cols="12" md="6">
          <v-text-field v-model="form.exit_at" type="datetime-local" :error-messages="fieldErrors('exit_at')" label="Дата и время выхода *" variant="outlined" density="compact" />
        </v-col>
        <v-col cols="12">
          <v-textarea v-model="form.remark" :counter="256" maxlength="256" :error-messages="fieldErrors('remark')" label="Замечание" variant="outlined" density="compact" rows="3" />
        </v-col>
      </v-row>

      <v-row class="mt-4">
        <v-col cols="12" class="d-flex align-center ga-3">
          <v-btn type="submit" class="px-8" rounded="md" style="height: 40px" text="Сохранить" variant="flat" color="primary" :loading="loading" :disabled="loading" />
          <v-btn class="px-8" rounded="md" style="height: 40px" text="Отмена" variant="tonal" :disabled="loading" @click="router.push({ name: 'visitors' })" />
          <span class="text-caption ml-4 text-medium-emphasis">* — обязательные для заполнения поля</span>
        </v-col>
      </v-row>
    </v-form>
  </div>

  <AppToast :toasts="toasts" @remove="removeToast" />
</template>

<style scoped>
.doc-fields {
  min-height: 260px;
}

.doc-type-group :deep(.v-selection-control-group) {
  display: flex;
  justify-content: space-between;
  gap: 16px;
}
</style>
