<?php

namespace App\Services\Pet;

use App\Models\BreedStandard;
use App\Models\GrowthCurvePoint;
use App\Models\Pet;
use Carbon\Carbon;

class PetGrowthProfileService
{
    public function resolveBreedStandard(Pet $pet): BreedStandard
    {
        if ($pet->breed_standard_id) {
            return $pet->breedStandard ?? BreedStandard::query()->findOrFail($pet->breed_standard_id);
        }

        return match ($pet->species) {
            'dog' => BreedStandard::query()->where('slug', 'generic_dog_medium')->firstOrFail(),
            'cat' => BreedStandard::query()->where('slug', 'generic_cat')->firstOrFail(),
        };
    }

    /**
     * @return array<string, mixed>
     */
    public function buildProfile(Pet $pet): array
    {
        if (! in_array($pet->species, ['dog', 'cat'], true)) {
            return [
                'message' => 'Bu hayvan türü için (köpek/kedi dışı) veritabanında standart büyüme eğrisi şablonu yok.',
                'species' => $pet->species,
            ];
        }

        $breed = $this->resolveBreedStandard($pet);
        $breed->load('growthCurvePoints');

        $ageWeeks = $pet->birth_date
            ? max(0, (int) $pet->birth_date->diffInWeeks(Carbon::now()))
            : null;

        $sex = $this->normalizeSex($pet->gender);

        $nearest = null;
        if ($ageWeeks !== null) {
            $nearest = $this->nearestGrowthPoint($breed, $ageWeeks, $sex);
        }

        $weightStatus = null;
        if ($nearest && $pet->weight_kg !== null) {
            $w = (float) $pet->weight_kg;
            if ($w < (float) $nearest->weight_kg_min) {
                $weightStatus = 'below_range';
            } elseif ($w > (float) $nearest->weight_kg_max) {
                $weightStatus = 'above_range';
            } else {
                $weightStatus = 'within_range';
            }
        }

        return [
            'resolved_breed' => [
                'id' => $breed->id,
                'slug' => $breed->slug,
                'name_tr' => $breed->name_tr,
                'is_generic_template' => $breed->is_generic_template,
            ],
            'age_weeks' => $ageWeeks,
            'pet_gender_normalized' => $sex,
            'nearest_milestone' => $nearest ? [
                'age_weeks' => $nearest->age_weeks,
                'sex' => $nearest->sex,
                'weight_kg_min' => $nearest->weight_kg_min,
                'weight_kg_max' => $nearest->weight_kg_max,
                'height_cm_min' => $nearest->height_cm_min,
                'height_cm_max' => $nearest->height_cm_max,
                'milestone_tr' => $nearest->milestone_tr,
            ] : null,
            'current_weight_kg' => $pet->weight_kg,
            'weight_vs_reference' => $weightStatus,
            'growth_curve' => $breed->growthCurvePoints->map(fn (GrowthCurvePoint $p) => [
                'age_weeks' => $p->age_weeks,
                'sex' => $p->sex,
                'weight_kg_min' => $p->weight_kg_min,
                'weight_kg_max' => $p->weight_kg_max,
                'height_cm_min' => $p->height_cm_min,
                'height_cm_max' => $p->height_cm_max,
                'milestone_tr' => $p->milestone_tr,
            ])->values()->all(),
            'adult_reference' => [
                'weight_male_kg' => [$breed->adult_weight_male_kg_min, $breed->adult_weight_male_kg_max],
                'weight_female_kg' => [$breed->adult_weight_female_kg_min, $breed->adult_weight_female_kg_max],
                'height_male_cm' => [$breed->height_cm_male_min, $breed->height_cm_male_max],
                'height_female_cm' => [$breed->height_cm_female_min, $breed->height_cm_female_max],
                'life_years' => [$breed->life_expectancy_years_min, $breed->life_expectancy_years_max],
            ],
            'notes_tr' => $breed->growth_notes_tr,
            'disclaimer_tr' => $breed->source_disclaimer_tr,
        ];
    }

    private function normalizeSex(?string $gender): string
    {
        if ($gender === null) {
            return 'unisex';
        }

        $g = mb_strtolower(trim($gender));

        return match (true) {
            in_array($g, ['male', 'erkek', 'm', '♂'], true) => 'male',
            in_array($g, ['female', 'dişi', 'f', 'k', '♀'], true) => 'female',
            default => 'unisex',
        };
    }

    private function nearestGrowthPoint(BreedStandard $breed, int $ageWeeks, string $sex): ?GrowthCurvePoint
    {
        $q = $breed->growthCurvePoints()
            ->whereIn('sex', [$sex, 'unisex']);

        return $q->get()
            ->sortBy(fn (GrowthCurvePoint $p): int => abs($p->age_weeks - $ageWeeks))
            ->first();
    }
}
