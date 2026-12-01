<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeedingLog extends Model
{
    protected $fillable = [
        'pet_id', 'feed_type', 'fed_at', 'amount_grams', 'amount_ml',
        'brand', 'food_name', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'fed_at' => 'datetime',
            'amount_grams' => 'decimal:1',
            'amount_ml' => 'decimal:1',
        ];
    }

    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class);
    }
}
