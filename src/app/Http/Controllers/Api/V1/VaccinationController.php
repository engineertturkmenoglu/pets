<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Vaccination\StoreVaccinationRequest;
use App\Http\Resources\V1\VaccinationResource;
use App\Models\Pet;
use App\Models\Vaccination;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class VaccinationController extends Controller
{
    public function index(Request $request, Pet $pet): AnonymousResourceCollection
    {
        abort_if($pet->user_id !== $request->user()->id, 403);

        $items = Vaccination::query()
            ->where('pet_id', $pet->id)
            ->orderByDesc('administered_date')
            ->orderByDesc('id')
            ->get();

        return VaccinationResource::collection($items);
    }

    public function store(StoreVaccinationRequest $request, Pet $pet): JsonResponse
    {
        abort_if($pet->user_id !== $request->user()->id, 403);

        $v = Vaccination::query()->create([
            ...$request->validated(),
            'pet_id' => $pet->id,
        ]);

        return (new VaccinationResource($v))->response()->setStatusCode(201);
    }
}
