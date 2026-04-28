import type { RouteRecordRaw } from 'vue-router';

const routes: RouteRecordRaw[] = [
  {
    path: '/',
    redirect: { name: 'visitors' },
  },
  {
    path: '/visitors',
    name: 'visitors',
    component: () => import('@/views/VisitorView.vue'),
    meta: { title: 'Посетители' },
  },
  {
    path: '/visitors/create',
    name: 'visitorsCreate',
    component: () => import('@/views/CreateVisitorView.vue'),
    meta: { title: 'Добавить посетителя' },
  },
  {
    path: '/visitors/:id/edit',
    name: 'visitorsEdit',
    component: () => import('@/views/CreateVisitorView.vue'),
    meta: { title: 'Редактировать посетителя' },
  },
  {
    path: '/departments',
    name: 'departments',
    component: () => import('@/views/DepartmentsView.vue'),
    meta: { title: 'Справочники' },
  },
];

export default routes;
