import { api, type ApiResponse } from '@/api/client';
import type { Visitor, VisitorListParams, VisitorListResponse, VisitorPayload } from '@/types/visitor';
import { VisitorController } from '@/api/controllers.ts';

export function useVisitorsClient() {
  const getVisitors = async (params: VisitorListParams): Promise<ApiResponse<VisitorListResponse>> => {
    return api.call<VisitorListResponse>(VisitorController.index(), {
      page: params.page,
      per_page: params.perPage,
      search: params.search || undefined,
      sort_by: params.sortBy || undefined,
      sort_dir: params.sortDir || undefined,
    });
  };

  const getVisitor = async (id: number): Promise<Visitor> => {
    const response = await api.call<Visitor>({ url: `/api/visitors/${id}`, method: 'get' });
    if (response.status !== 'ok' || !response.data) throw new Error('Не удалось загрузить посетителя');
    return response.data;
  };

  const createVisitor = async (payload: VisitorPayload): Promise<ApiResponse<Visitor>> => {
    return api.call<Visitor>(VisitorController.store(), payload);
  };

  const updateVisitor = async (id: number, payload: VisitorPayload): Promise<ApiResponse<Visitor>> => {
    return api.call<Visitor>({ url: `/api/visitors/${id}`, method: 'put' }, payload);
  };

  const deleteVisitor = async (id: number): Promise<void> => {
    await api.call({ url: `/api/visitors/${id}`, method: 'delete' });
  };

  return { getVisitors, getVisitor, createVisitor, updateVisitor, deleteVisitor };
}
