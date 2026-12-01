<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Pet;
use App\Services\Vaccination\VaccinationSchedulePlanner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PetVaccinationScheduleController extends Controller
{
    public function show(Request $request, Pet $pet, VaccinationSchedulePlanner $planner): JsonResponse
    {
        abort_if($pet->user_id !== $request->user()->id, 403);

        return response()->json([
            'pet_id' => $pet->id,
            'species' => $pet->species,
            'birth_date' => $pet->birth_date?->format('Y-m-d'),
            'items' => $planner->buildForPet($pet),
        ]);
    }
}
