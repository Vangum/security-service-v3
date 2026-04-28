import { defineStore } from 'pinia';
import { ref } from 'vue';
import { useDepartmentsClient } from '@/api';
import type { Department } from '@/types/department';

export const useDepartmentsStore = defineStore('departments', () => {
  const { getDepartments, createDepartment, updateDepartment, deleteDepartment } = useDepartmentsClient();

  const departments = ref<Department[]>([]);
  const loading = ref(false);
  const initialized = ref(false);

  const fetchDepartments = async () => {
      loading.value = true;
      try {
          const response = await getDepartments();
          if (response.status === 'ok') {
              departments.value = response.data;
          }
      } finally {
          loading.value = false;
          initialized.value = true;
      }
  };

    const addDepartment = async (payload: { name: string }) => {
        const response = await createDepartment(payload);
        if (response.status === 'ok') {
            departments.value.unshift(response.data);
        }
    };

  const editDepartment = async (id: number, payload: { name: string }) => {
    const response = await updateDepartment(id, payload);
    if (response.status === 'ok') {
        const index = departments.value.findIndex(dept => dept.id === id);
        if (index !== -1) {
            departments.value[index] = response.data;
        }
    }
  };

  const removeDepartment = async (id: number) => {
    await deleteDepartment(id);
    departments.value = departments.value.filter(dept => dept.id !== id);
  };

  return { departments, loading, initialized, fetchDepartments, addDepartment, editDepartment, removeDepartment };
});
