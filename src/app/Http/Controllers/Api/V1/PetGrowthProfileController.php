<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Pet;
use App\Services\Pet\PetGrowthProfileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PetGrowthProfileController extends Controller
{
    public function show(Request $request, Pet $pet, PetGrowthProfileService $growth): JsonResponse
    {
        abort_if($pet->user_id !== $request->user()->id, 403);

        return response()->json($growth->buildProfile($pet));
    }
}
