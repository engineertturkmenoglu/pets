<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Conversation\StoreConversationRequest;
use App\Http\Requests\Api\V1\Conversation\StoreMessageRequest;
use App\Http\Resources\V1\ConversationResource;
use App\Http\Resources\V1\MessageResource;
use App\Jobs\ProcessAiMessageJob;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Pet;
use App\Services\Billing\AiQuotaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ConversationController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $items = Conversation::query()
            ->where('user_id', $request->user()->id)
            ->orderByDesc('last_message_at')
            ->orderByDesc('updated_at')
            ->get();

        return ConversationResource::collection($items);
    }

    public function store(StoreConversationRequest $request): JsonResponse
    {
        $data = $request->validated();
        if (! empty($data['pet_id'])) {
            $pet = Pet::query()->findOrFail($data['pet_id']);
            abort_if($pet->user_id !== $request->user()->id, 403);
        }

        $conversation = Conversation::query()->create([
            'user_id' => $request->user()->id,
            'pet_id' => $data['pet_id'] ?? null,
            'title' => $data['title'] ?? null,
        ]);

        return (new ConversationResource($conversation))->response()->setStatusCode(201);
    }

    public function messages(Request $request, Conversation $conversation): AnonymousResourceCollection
    {
        abort_if($conversation->user_id !== $request->user()->id, 403);

        $messages = Message::query()
            ->where('conversation_id', $conversation->id)
            ->orderBy('created_at')
            ->get();

        return MessageResource::collection($messages);
    }

    public function storeMessage(
        StoreMessageRequest $request,
        Conversation $conversation,
        AiQuotaService $quota,
    ): JsonResponse {
        abort_if($conversation->user_id !== $request->user()->id, 403);

        if (! $quota->canSendAiMessage($request->user())) {
            return response()->json([
                'message' => 'Ücretsiz planda bu ay için AI soru limitine ulaştınız. Premium ile devam edebilirsiniz.',
                'remaining' => $quota->remainingFor($request->user()),
            ], 429);
        }

        $userMessage = Message::query()->create([
            'conversation_id' => $conversation->id,
            'role' => 'user',
            'content' => $request->validated('content'),
            'image_url' => $request->validated('image_url'),
            'tokens_used' => 0,
            'model_used' => null,
            'created_at' => now(),
        ]);

        $conversation->update(['last_message_at' => now()]);

        ProcessAiMessageJob::dispatch($conversation->id, $userMessage->id);

        $remaining = $quota->remainingFor($request->user());
        $estimated = is_int($remaining) ? max(0, $remaining - 1) : $remaining;

        return response()->json([
            'user_message' => new MessageResource($userMessage),
            'status' => 'queued',
            'ai_quota_remaining' => $estimated,
        ], 202);
    }
}
