<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\StandardCareSchedule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StandardCareScheduleController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $q = StandardCareSchedule::query()->orderBy('sort_order')->orderBy('care_type');

        if ($request->filled('species')) {
            $q->where('species', $request->query('species'));
        }

        return response()->json($q->get());
    }
}
