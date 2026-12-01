<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\HealthRecord;
use App\Models\Pet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HealthRecordController extends Controller
{
    public function index(Request $request, Pet $pet): JsonResponse
    {
        if ($pet->user_id !== $request->user()->id) {
            abort(403);
        }

        $q = HealthRecord::query()->where('pet_id', $pet->id);

        if ($request->filled('type')) {
            $q->where('type', $request->query('type'));
        }

        $items = $q->orderByDesc('record_date')->orderByDesc('id')->get();

        return response()->json(['data' => $items]);
    }

    public function store(Request $request, Pet $pet): JsonResponse
    {
        if ($pet->user_id !== $request->user()->id) {
            abort(403);
        }

        $data = $request->validate([
            'type' => ['required', 'string', 'in:weight,deworming,flea_tick,grooming,vet_visit,medication,dental,eye_care,nutrition,cage_hygiene,litter_hygiene,other'],
            'record_date' => ['required', 'date'],
            'title' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
            'weight_kg' => ['nullable', 'numeric', 'min:0'],
            'metadata' => ['nullable', 'array'],
        ]);

        $record = HealthRecord::query()->create([
            ...$data,
            'pet_id' => $pet->id,
        ]);

        return response()->json(['data' => $record], 201);
    }

    public function update(Request $request, Pet $pet, HealthRecord $healthRecord): JsonResponse
    {
        if ($pet->user_id !== $request->user()->id || $healthRecord->pet_id !== $pet->id) {
            abort(403);
        }

        $data = $request->validate([
            'type' => ['required', 'string', 'in:weight,deworming,flea_tick,grooming,vet_visit,medication,dental,eye_care,nutrition,cage_hygiene,litter_hygiene,other'],
            'record_date' => ['required', 'date'],
            'title' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
            'weight_kg' => ['nullable', 'numeric', 'min:0'],
            'metadata' => ['nullable', 'array'],
        ]);

        $healthRecord->update($data);

        return response()->json(['data' => $healthRecord->fresh()]);
    }

    public function destroy(Request $request, Pet $pet, HealthRecord $healthRecord): JsonResponse
    {
        if ($pet->user_id !== $request->user()->id || $healthRecord->pet_id !== $pet->id) {
            abort(403);
        }

        $healthRecord->delete();

        return response()->json(null, 204);
    }
}
