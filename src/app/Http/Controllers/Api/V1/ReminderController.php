<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Reminder\StoreReminderRequest;
use App\Http\Resources\V1\ReminderResource;
use App\Models\Pet;
use App\Models\Reminder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ReminderController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $q = Reminder::query()->where('user_id', $request->user()->id);

        if ($request->filled('pet_id')) {
            $petId = (int) $request->query('pet_id');
            $pet = Pet::query()->findOrFail($petId);
            abort_if($pet->user_id !== $request->user()->id, 403);
            $q->where('pet_id', $petId);
        }

        $items = $q->orderBy('due_date')->get();

        return ReminderResource::collection($items);
    }

    public function store(StoreReminderRequest $request): JsonResponse
    {
        $pet = Pet::query()->findOrFail($request->validated('pet_id'));
        abort_if($pet->user_id !== $request->user()->id, 403);

        $r = Reminder::query()->create([
            'user_id' => $request->user()->id,
            'pet_id' => $pet->id,
            'type' => $request->validated('type'),
            'title' => $request->validated('title'),
            'due_date' => $request->validated('due_date'),
        ]);

        return (new ReminderResource($r))->response()->setStatusCode(201);
    }

    public function complete(Request $request, Reminder $reminder): JsonResponse
    {
        abort_if($reminder->user_id !== $request->user()->id, 403);

        $reminder->update(['is_completed' => true]);

        return (new ReminderResource($reminder->fresh()))->response();
    }
}
