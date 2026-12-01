<?php

namespace App\Jobs;

use App\Models\AiUsageLog;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Pet;
use App\Services\AI\ClaudeService;
use App\Services\AI\ConversationTranscriptBuilder;
use App\Services\AI\PetSafetyAdvisor;
use App\Services\AI\SystemPromptComposer;
use App\Services\Pet\PetContextBuilder;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;

class ProcessAiMessageJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $conversationId,
        public int $userMessageId,
    ) {}

    public function handle(
        ClaudeService $claude,
        PetContextBuilder $petContext,
        ConversationTranscriptBuilder $transcript,
        SystemPromptComposer $systemPrompt,
        PetSafetyAdvisor $safety,
    ): void {
        $conversation = Conversation::query()->with('pet')->find($this->conversationId);
        if (! $conversation) {
            return;
        }

        $userMessage = Message::query()->find($this->userMessageId);
        if (! $userMessage || $userMessage->role !== 'user') {
            return;
        }

        $petSection = '';
        if ($conversation->pet_id) {
            $pet = Pet::query()->with('vaccinations')->find($conversation->pet_id);
            if ($pet) {
                $petSection = $petContext->build($pet);
            }
        }

        $emergency = $safety->emergencyPromptFragment($userMessage->content);
        $system = $systemPrompt->compose($petSection, $emergency);

        $messages = $transcript->buildUpToMessage($userMessage);

        $result = $claude->chat($system, $messages);

        DB::transaction(function () use ($conversation, $result): void {
            Message::query()->create([
                'conversation_id' => $conversation->id,
                'role' => 'assistant',
                'content' => $result['text'],
                'tokens_used' => $result['tokens_input'] + $result['tokens_output'],
                'model_used' => $result['model'],
                'created_at' => now(),
            ]);

            AiUsageLog::query()->create([
                'user_id' => $conversation->user_id,
                'conversation_id' => $conversation->id,
                'tokens_input' => $result['tokens_input'],
                'tokens_output' => $result['tokens_output'],
                'cost_cents' => 0,
                'created_at' => now(),
            ]);

            $conversation->update(['last_message_at' => now()]);
        });
    }
}
