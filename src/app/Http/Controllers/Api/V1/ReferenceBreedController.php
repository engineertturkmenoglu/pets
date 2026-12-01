<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\BreedStandard;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReferenceBreedController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $q = BreedStandard::query()->orderBy('species')->orderBy('name_tr');

        if ($request->filled('species')) {
            $q->where('species', $request->query('species'));
        }

        if ($request->boolean('hide_generic')) {
            $q->where('is_generic_template', false);
        }

        $items = $q->get(['id', 'species', 'slug', 'name_tr', 'name_en', 'size_category', 'is_generic_template']);

        return response()->json($items);
    }

    public function show(string $slug): JsonResponse
    {
        $breed = BreedStandard::query()->where('slug', $slug)->with('growthCurvePoints')->firstOrFail();

        return response()->json([
            'breed' => $breed->only([
                'id', 'species', 'slug', 'name_tr', 'name_en', 'size_category',
                'is_generic_template', 'adult_weight_male_kg_min', 'adult_weight_male_kg_max',
                'adult_weight_female_kg_min', 'adult_weight_female_kg_max',
                'height_cm_male_min', 'height_cm_male_max', 'height_cm_female_min', 'height_cm_female_max',
                'life_expectancy_years_min', 'life_expectancy_years_max',
                'growth_notes_tr', 'source_disclaimer_tr',
            ]),
            'growth_curve' => $breed->growthCurvePoints,
        ]);
    }
}
