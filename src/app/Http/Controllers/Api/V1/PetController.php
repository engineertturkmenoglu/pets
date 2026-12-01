<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Pet\StorePetRequest;
use App\Http\Requests\Api\V1\Pet\UpdatePetRequest;
use App\Http\Resources\V1\PetResource;
use App\Models\Pet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PetController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $pets = Pet::query()
            ->where('user_id', $request->user()->id)
            ->orderBy('name')
            ->get();

        return PetResource::collection($pets);
    }

    public function store(StorePetRequest $request): JsonResponse
    {
        $pet = Pet::query()->create([
            ...$request->validated(),
            'user_id' => $request->user()->id,
        ]);

        return (new PetResource($pet))->response()->setStatusCode(201);
    }

    public function show(Request $request, Pet $pet): PetResource
    {
        if ($pet->user_id !== $request->user()->id) {
            abort(403, 'Bu kaydı görüntüleme yetkiniz yok.');
        }

        return new PetResource($pet);
    }

    public function update(UpdatePetRequest $request, Pet $pet): PetResource
    {
        if ($pet->user_id !== $request->user()->id) {
            abort(403, 'Bu kaydı düzenleme yetkiniz yok.');
        }

        $pet->update($request->validated());

        return new PetResource($pet->fresh());
    }

    public function destroy(Request $request, Pet $pet): JsonResponse
    {
        if ($pet->user_id !== $request->user()->id) {
            abort(403, 'Bu kaydı silme yetkiniz yok.');
        }

        $pet->delete();

        return response()->json(null, 204);
    }
}
