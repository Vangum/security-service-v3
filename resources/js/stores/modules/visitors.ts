import { defineStore } from 'pinia';
import { ref } from 'vue';
import { useVisitorsClient } from '@/api';
import type { Visitor, VisitorListParams } from '@/types/visitor';

export const useVisitorsStore = defineStore('visitors', () => {
  const { getVisitors, deleteVisitor } = useVisitorsClient();

  const visitors = ref<Visitor[]>([]);
  const total = ref(0);
  const loading = ref(false);
  const initialized = ref(false);

  const fetchVisitors = async (params: VisitorListParams) => {
    loading.value = true;
    try {
      const response = await getVisitors(params);
      if (response.status === 'ok' && response.data) {
        visitors.value = response.data.items;
        total.value = response.data.meta.total;
      }
    } finally {
      loading.value = false;
      initialized.value = true;
    }
  };

  const removeVisitor = async (id: number) => {
    await deleteVisitor(id);
  };

  return { visitors, total, loading, initialized, fetchVisitors, removeVisitor };
});
