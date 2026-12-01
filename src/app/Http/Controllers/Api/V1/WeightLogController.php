<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Pet;
use App\Models\WeightLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WeightLogController extends Controller
{
    private function syncPetWeightFromLatestWeightLog(Pet $pet): void
    {
        $latest = WeightLog::query()
            ->where('pet_id', $pet->id)
            ->orderByDesc('measured_at')
            ->orderByDesc('id')
            ->first();

        $pet->update(['weight_kg' => $latest?->weight_kg]);
    }

    public function index(Request $request, Pet $pet): JsonResponse
    {
        abort_if($pet->user_id !== $request->user()->id, 403);

        $items = WeightLog::query()
            ->where('pet_id', $pet->id)
            ->orderBy('measured_at')
            ->get();

        return response()->json(['data' => $items]);
    }

    public function store(Request $request, Pet $pet): JsonResponse
    {
        abort_if($pet->user_id !== $request->user()->id, 403);

        $data = $request->validate([
            'measured_at' => ['required', 'date'],
            'weight_kg' => ['required', 'numeric', 'min:0'],
            'height_cm' => ['nullable', 'numeric', 'min:0'],
            'chest_cm' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        $log = WeightLog::query()->create([...$data, 'pet_id' => $pet->id]);
        $this->syncPetWeightFromLatestWeightLog($pet);

        return response()->json(['data' => $log], 201);
    }

    public function update(Request $request, Pet $pet, WeightLog $weightLog): JsonResponse
    {
        abort_if($pet->user_id !== $request->user()->id || $weightLog->pet_id !== $pet->id, 403);

        $data = $request->validate([
            'measured_at' => ['required', 'date'],
            'weight_kg' => ['required', 'numeric', 'min:0'],
            'height_cm' => ['nullable', 'numeric', 'min:0'],
            'chest_cm' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        $weightLog->update($data);
        $this->syncPetWeightFromLatestWeightLog($pet);

        return response()->json(['data' => $weightLog->fresh()]);
    }

    public function destroy(Request $request, Pet $pet, WeightLog $weightLog): JsonResponse
    {
        abort_if($pet->user_id !== $request->user()->id || $weightLog->pet_id !== $pet->id, 403);
        $weightLog->delete();
        $this->syncPetWeightFromLatestWeightLog($pet);

        return response()->json(null, 204);
    }
}
