<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\FeedingLog;
use App\Models\Pet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FeedingLogController extends Controller
{
    public function index(Request $request, Pet $pet): JsonResponse
    {
        abort_if($pet->user_id !== $request->user()->id, 403);

        $items = FeedingLog::query()
            ->where('pet_id', $pet->id)
            ->orderByDesc('fed_at')
            ->limit(100)
            ->get();

        return response()->json(['data' => $items]);
    }

    public function store(Request $request, Pet $pet): JsonResponse
    {
        abort_if($pet->user_id !== $request->user()->id, 403);

        $data = $request->validate([
            'feed_type' => ['required', 'in:dry_food,wet_food,raw,homemade,treat,water,supplement'],
            'fed_at' => ['required', 'date'],
            'amount_grams' => ['nullable', 'numeric', 'min:0'],
            'amount_ml' => ['nullable', 'numeric', 'min:0'],
            'brand' => ['nullable', 'string', 'max:255'],
            'food_name' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        $log = FeedingLog::query()->create([...$data, 'pet_id' => $pet->id]);

        return response()->json(['data' => $log], 201);
    }

    public function update(Request $request, Pet $pet, FeedingLog $feedingLog): JsonResponse
    {
        abort_if($pet->user_id !== $request->user()->id || $feedingLog->pet_id !== $pet->id, 403);

        $data = $request->validate([
            'feed_type' => ['required', 'in:dry_food,wet_food,raw,homemade,treat,water,supplement'],
            'fed_at' => ['required', 'date'],
            'amount_grams' => ['nullable', 'numeric', 'min:0'],
            'amount_ml' => ['nullable', 'numeric', 'min:0'],
            'brand' => ['nullable', 'string', 'max:255'],
            'food_name' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        $feedingLog->update($data);

        return response()->json(['data' => $feedingLog->fresh()]);
    }

    public function destroy(Request $request, Pet $pet, FeedingLog $feedingLog): JsonResponse
    {
        abort_if($pet->user_id !== $request->user()->id || $feedingLog->pet_id !== $pet->id, 403);
        $feedingLog->delete();

        return response()->json(null, 204);
    }
}
