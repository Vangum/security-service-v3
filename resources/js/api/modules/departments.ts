import { api } from '@/api/client';
import type { ApiResponse } from '@/api/client';
import { DepartmentController } from '../controllers';
import type { Department } from '@/types/department';

export function useDepartmentsClient() {
    const getDepartments = async (): Promise<ApiResponse<Department[]>> => {
        return api.call<Department[]>(DepartmentController.index());
    };

    const createDepartment = async (payload: { name: string }): Promise<ApiResponse<Department>> => {
        return api.call<Department>(DepartmentController.store(), payload);
    };

    const updateDepartment = async (id: number, payload: { name: string }): Promise<ApiResponse<Department>> => {
        return api.call<Department>(DepartmentController.update(id), payload);
    }

    const deleteDepartment = async (id: number): Promise<void> => {
        await api.call(DepartmentController.destroy(id));
    }

    return { getDepartments, createDepartment, updateDepartment, deleteDepartment };
}
