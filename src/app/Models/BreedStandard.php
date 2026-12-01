<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BreedStandard extends Model
{
    protected $fillable = [
        'species',
        'slug',
        'name_tr',
        'name_en',
        'size_category',
        'is_generic_template',
        'adult_weight_male_kg_min',
        'adult_weight_male_kg_max',
        'adult_weight_female_kg_min',
        'adult_weight_female_kg_max',
        'height_cm_male_min',
        'height_cm_male_max',
        'height_cm_female_min',
        'height_cm_female_max',
        'life_expectancy_years_min',
        'life_expectancy_years_max',
        'growth_notes_tr',
        'source_disclaimer_tr',
    ];

    protected function casts(): array
    {
        return [
            'is_generic_template' => 'boolean',
            'adult_weight_male_kg_min' => 'decimal:2',
            'adult_weight_male_kg_max' => 'decimal:2',
            'adult_weight_female_kg_min' => 'decimal:2',
            'adult_weight_female_kg_max' => 'decimal:2',
            'height_cm_male_min' => 'integer',
            'height_cm_male_max' => 'integer',
            'height_cm_female_min' => 'integer',
            'height_cm_female_max' => 'integer',
            'life_expectancy_years_min' => 'integer',
            'life_expectancy_years_max' => 'integer',
        ];
    }

    public function growthCurvePoints(): HasMany
    {
        return $this->hasMany(GrowthCurvePoint::class)->orderBy('age_weeks')->orderBy('sex');
    }

    public function pets(): HasMany
    {
        return $this->hasMany(Pet::class);
    }
}
