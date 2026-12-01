<?php

namespace App\Notifications;

use App\Models\Pet;
use Illuminate\Notifications\Notification;

class CareReminderNotification extends Notification
{
    public function __construct(
        public Pet $pet,
        public string $careType,
        public string $label,
        public string $status,
        public int $daysOverdue,
        public int $intervalDays,
    ) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /** @return array<string, mixed> */
    public function toArray(object $notifiable): array
    {
        $statusText = match ($this->status) {
            'overdue' => "{$this->daysOverdue} gün gecikmiş",
            'due_soon' => 'Yakında yapılmalı',
            'never_done' => 'Hiç yapılmamış',
            default => $this->status,
        };

        return [
            'title' => "{$this->pet->name} — {$this->label}",
            'body' => $statusText,
            'pet_id' => $this->pet->id,
            'pet_name' => $this->pet->name,
            'care_type' => $this->careType,
            'status' => $this->status,
            'days_overdue' => $this->daysOverdue,
            'interval_days' => $this->intervalDays,
            'category' => 'care_reminder',
        ];
    }
}
