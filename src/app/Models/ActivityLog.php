<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    protected $fillable = [
        'pet_id', 'activity_type', 'started_at', 'duration_minutes', 'distance_km', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'distance_km' => 'decimal:2',
        ];
    }

    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class);
    }
}
