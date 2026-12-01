<?php

namespace App\Services\AI;

use App\Models\Message;
use Illuminate\Support\Collection;

class ConversationTranscriptBuilder
{
    public function __construct(
        private ImageContentResolver $images,
    ) {}

    /**
     * Anthropic Messages API formatına uygun mesaj dizisi (user/assistant).
     *
     * @return array<int, array{role: string, content: mixed}>
     */
    public function buildUpToMessage(Message $triggerMessage): array
    {
        $max = max(2, (int) config('petai.ai.history_max_messages', 24));

        /** @var Collection<int, Message> $slice */
        $slice = Message::query()
            ->where('conversation_id', $triggerMessage->conversation_id)
            ->where('id', '<=', $triggerMessage->id)
            ->whereIn('role', ['user', 'assistant'])
            ->orderBy('id')
            ->get();

        if ($slice->count() > $max) {
            $slice = $slice->slice(-$max)->values();
        }

        while ($slice->isNotEmpty() && $slice->first()->role !== 'user') {
            $slice->shift();
        }

        $out = [];
        foreach ($slice as $msg) {
            if ($msg->role === 'assistant') {
                $out[] = [
                    'role' => 'assistant',
                    'content' => $msg->content,
                ];

                continue;
            }

            $note = '';
            $content = $msg->content !== '' ? $msg->content : 'Bu görseli evcil hayvan bağlamında yorumla.';
            if ($msg->image_url) {
                $resolved = $this->images->resolveToAnthropicBlock($msg->image_url);
                $note = $resolved['fallback_note'];
                if ($resolved['block'] !== null) {
                    $blocks = [
                        $resolved['block'],
                        ['type' => 'text', 'text' => $content.$note],
                    ];
                    $out[] = ['role' => 'user', 'content' => $blocks];

                    continue;
                }
                $content .= $note;
            }

            $out[] = ['role' => 'user', 'content' => $content];
        }

        return $out;
    }
}
