<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StandardVaccinationRule extends Model
{
    protected $fillable = [
        'species',
        'breed_standard_id',
        'rule_key',
        'label_tr',
        'weeks_from_birth',
        'match_keywords',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'match_keywords' => 'array',
        ];
    }

    public function breedStandard(): BelongsTo
    {
        return $this->belongsTo(BreedStandard::class);
    }
}
