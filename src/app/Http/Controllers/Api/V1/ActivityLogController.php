<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Pet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request, Pet $pet): JsonResponse
    {
        abort_if($pet->user_id !== $request->user()->id, 403);

        $items = ActivityLog::query()
            ->where('pet_id', $pet->id)
            ->orderByDesc('started_at')
            ->limit(100)
            ->get();

        return response()->json(['data' => $items]);
    }

    public function store(Request $request, Pet $pet): JsonResponse
    {
        abort_if($pet->user_id !== $request->user()->id, 403);

        $data = $request->validate([
            'activity_type' => ['required', 'in:walk,play,training,swim,park,other'],
            'started_at' => ['required', 'date'],
            'duration_minutes' => ['nullable', 'integer', 'min:0'],
            'distance_km' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        $log = ActivityLog::query()->create([...$data, 'pet_id' => $pet->id]);

        return response()->json(['data' => $log], 201);
    }

    public function update(Request $request, Pet $pet, ActivityLog $activityLog): JsonResponse
    {
        abort_if($pet->user_id !== $request->user()->id || $activityLog->pet_id !== $pet->id, 403);

        $data = $request->validate([
            'activity_type' => ['required', 'in:walk,play,training,swim,park,other'],
            'started_at' => ['required', 'date'],
            'duration_minutes' => ['nullable', 'integer', 'min:0'],
            'distance_km' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        $activityLog->update($data);

        return response()->json(['data' => $activityLog->fresh()]);
    }

    public function destroy(Request $request, Pet $pet, ActivityLog $activityLog): JsonResponse
    {
        abort_if($pet->user_id !== $request->user()->id || $activityLog->pet_id !== $pet->id, 403);
        $activityLog->delete();

        return response()->json(null, 204);
    }
}
