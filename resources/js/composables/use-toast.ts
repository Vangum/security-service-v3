import { ref } from 'vue';

export type Toast = {
  id: number;
  title: string;
  text: string;
  tone: 'success' | 'error';
};

let nextId = 0;

export function useToast() {
  const toasts = ref<Toast[]>([]);

  function show(title: string, text: string, tone: Toast['tone'] = 'success') {
    const id = ++nextId;
    toasts.value.unshift({ id, title, text, tone });
    window.setTimeout(() => remove(id), 1800);
  }

  function remove(id: number) {
    toasts.value = toasts.value.filter(t => t.id !== id);
  }

  return { toasts, show, remove };
}