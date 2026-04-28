<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DepartmentRequest;
use App\Models\Department;
use App\Services\DepartmentService;
use Illuminate\Http\JsonResponse;

class DepartmentController extends Controller
{
    public function __construct(private readonly DepartmentService $service) {}

    public function index(): JsonResponse
    {
        return response()->json(['status' => 'ok', 'data' => $this->service->index()]);
    }

    public function store(DepartmentRequest $request): JsonResponse
    {
        $department = $this->service->store($request->validated()['name']);
        return response()->json(['status' => 'ok', 'data' => $department], 201);
    }

    public function update(DepartmentRequest $request, Department $department): JsonResponse
    {
        $department = $this->service->update($department->id, $request->validated()['name']);
        return response()->json(['status' => 'ok', 'data' => $department]);
    }

    public function destroy(Department $department): JsonResponse
    {
        $this->service->destroy($department->id);
        return response()->json(['status' => 'ok']);
    }
}
