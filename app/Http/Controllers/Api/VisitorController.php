<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\VisitorRequest;
use App\Models\Visitor;
use App\Services\VisitorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VisitorController extends Controller
{
    public function __construct(private readonly VisitorService $service) {}

    public function index(Request $request): JsonResponse
    {
        $perPage = in_array((int) $request->get('per_page'), [10, 25, 50, 100], true)
            ? (int) $request->get('per_page')
            : 100;

        $paginator = $this->service->index(
            page: max(1, (int) $request->get('page', 1)),
            perPage: $perPage,
            search: (string) $request->get('search', ''),
            sortBy: (string) $request->get('sort_by', 'created_at'),
            sortDir: (string) $request->get('sort_dir', 'desc'),
        );

        return response()->json([
            'status' => 'ok',
            'data' => [
                'items' => $paginator->items(),
                'meta' => [
                    'current_page' => $paginator->currentPage(),
                    'last_page'    => $paginator->lastPage(),
                    'total'        => $paginator->total(),
                    'per_page'     => $paginator->perPage(),
                ],
            ],
        ]);
    }

    public function store(VisitorRequest $request): JsonResponse
    {
        $visitor = $this->service->store($request->validated());
        return response()->json(['status' => 'ok', 'data' => $visitor], 201);
    }

    public function show(Visitor $visitor): JsonResponse
    {
        return response()->json(['status' => 'ok', 'data' => $this->service->show($visitor)]);
    }

    public function update(VisitorRequest $request, Visitor $visitor): JsonResponse
    {
        $updated = $this->service->update($visitor, $request->validated());
        return response()->json(['status' => 'ok', 'data' => $updated]);
    }

    public function destroy(Visitor $visitor): JsonResponse
    {
        $this->service->destroy($visitor);
        return response()->json(['status' => 'ok']);
    }
}
