<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HealthRecord extends Model
{
    protected $fillable = [
        'pet_id',
        'type',
        'record_date',
        'title',
        'notes',
        'weight_kg',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'record_date' => 'date',
            'weight_kg' => 'decimal:3',
            'metadata' => 'array',
        ];
    }

    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class);
    }
}
