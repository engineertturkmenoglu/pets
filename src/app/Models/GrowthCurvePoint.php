<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GrowthCurvePoint extends Model
{
    protected $fillable = [
        'breed_standard_id',
        'sex',
        'age_weeks',
        'weight_kg_min',
        'weight_kg_max',
        'height_cm_min',
        'height_cm_max',
        'milestone_tr',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'weight_kg_min' => 'decimal:3',
            'weight_kg_max' => 'decimal:3',
            'height_cm_min' => 'decimal:2',
            'height_cm_max' => 'decimal:2',
        ];
    }

    public function breedStandard(): BelongsTo
    {
        return $this->belongsTo(BreedStandard::class);
    }
}
