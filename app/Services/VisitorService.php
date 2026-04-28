<?php

namespace App\Services;

use App\Models\Visitor;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;

class VisitorService
{
    private const SORTABLE = ['full_name', 'birth_date', 'position', 'phone', 'remark', 'created_at'];

    public function index(
        int $page,
        int $perPage,
        string $search = '',
        string $sortBy = 'created_at',
        string $sortDir = 'desc',
    ): LengthAwarePaginator {
        $col = in_array($sortBy, self::SORTABLE, true) ? $sortBy : 'created_at';
        $dir = $sortDir === 'asc' ? 'asc' : 'desc';

        return Visitor::query()
            ->with(['department', 'latestVisit'])
            ->when($search !== '', fn ($q) => $q->where(fn ($inner) => $inner
                ->where('full_name', 'ilike', "%{$search}%")
                ->orWhere('position', 'ilike', "%{$search}%")
                ->orWhereHas('department', fn ($dq) => $dq->where('name', 'ilike', "%{$search}%"))))
            ->orderBy($col, $dir)
            ->paginate($perPage, ['*'], 'page', $page);
    }

    public function store(array $data): Visitor
    {
        $visitor = Visitor::query()->create(Arr::except($data, ['entry_at', 'exit_at']));

        $visitor->visits()->create([
            'entry_at' => $data['entry_at'],
            'exit_at'  => $data['exit_at'] ?? null,
        ]);

        return $visitor->load(['department', 'latestVisit']);
    }

    public function show(Visitor $visitor): Visitor
    {
        return $visitor->load(['department', 'latestVisit']);
    }

    public function update(Visitor $visitor, array $data): Visitor
    {
        $visitor->update(Arr::except($data, ['entry_at', 'exit_at']));

        $latestVisit = $visitor->latestVisit;
        if ($latestVisit) {
            $latestVisit->update([
                'entry_at' => $data['entry_at'],
                'exit_at'  => $data['exit_at'] ?? null,
            ]);
        } else {
            $visitor->visits()->create([
                'entry_at' => $data['entry_at'],
                'exit_at'  => $data['exit_at'] ?? null,
            ]);
        }

        return $visitor->load(['department', 'latestVisit']);
    }

    public function destroy(Visitor $visitor): void
    {
        $visitor->delete();
    }
}