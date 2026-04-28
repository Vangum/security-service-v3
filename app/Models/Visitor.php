<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Visitor extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'full_name',
        'birth_date',
        'position',
        'phone',
        'department_id',
        'document_type',
        'document_data',
        'remark',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'document_data' => 'array',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function visits(): HasMany
    {
        return $this->hasMany(VisitorVisit::class);
    }

    public function latestVisit(): HasOne
    {
        return $this->hasOne(VisitorVisit::class)->latestOfMany('entry_at');
    }
}
