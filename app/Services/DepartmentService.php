<?php

namespace App\Services;

use App\Models\Department;
use App\Models\Visitor;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

class DepartmentService
{
    public function index(): Collection
    {
        return Department::query()->latest()->get();
    }

    public function store(string $name): Department
    {
        return Department::query()->create(['name' => $name]);
    }

    public function update(int $id, string $name): Department
    {
        $department = Department::query()->findOrFail($id);
        $department->update(['name' => $name]);
        return $department->fresh();
    }

    public function destroy(int $id): void
    {
        if (Visitor::query()->where('department_id', $id)->exists()) {
            throw ValidationException::withMessages([
                'department' => ['Невозможно удалить данный элемент, так как он связан с другой сущностью'],
            ]);
        }

        Department::query()->whereKey($id)->delete();
    }
}