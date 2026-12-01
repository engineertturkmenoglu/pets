<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\StandardVaccinationRule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StandardVaccinationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $q = StandardVaccinationRule::query()->orderBy('sort_order')->orderBy('weeks_from_birth');

        if ($request->filled('species')) {
            $q->where('species', $request->query('species'));
        }

        $items = $q->get(['id', 'species', 'rule_key', 'label_tr', 'weeks_from_birth', 'sort_order']);

        return response()->json($items);
    }
}
