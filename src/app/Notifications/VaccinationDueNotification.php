<?php

namespace App\Notifications;

use App\Models\Pet;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VaccinationDueNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * @param  array<string, mixed>  $scheduleItem
     */
    public function __construct(
        public Pet $pet,
        public array $scheduleItem,
    ) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        $channels = ['database'];

        if (filter_var(env('PETAI_VACCINATION_EMAIL', false), FILTER_VALIDATE_BOOL)) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        $due = $this->scheduleItem['ideal_due_date'] ?? '—';
        $label = $this->scheduleItem['label'] ?? 'Aşı';
        $days = $this->scheduleItem['days_until'];

        $line = match (true) {
            is_int($days) && $days < 0 => 'Gecikmiş bir aşı hatırlatması.',
            is_int($days) && $days <= 7 => 'Yaklaşan aşı hatırlatması.',
            default => 'Aşı takibi',
        };

        return (new MailMessage)
            ->subject('PetAI — '.$this->pet->name.' için '.$label)
            ->line($line)
            ->line('Hayvan: '.$this->pet->name)
            ->line('Aşı / işlem: '.$label)
            ->line('Hedef / son tarih: '.$due)
            ->line('Bu bilgi yalnızca hatırlatmadır; uygulama için veterinere danışın.');
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Aşı hatırlatması: '.$this->pet->name,
            'body' => ($this->scheduleItem['label'] ?? 'Aşı').' — '.($this->scheduleItem['ideal_due_date'] ?? ''),
            'pet_id' => $this->pet->id,
            'schedule_key' => $this->scheduleItem['key'] ?? null,
            'status' => $this->scheduleItem['status'] ?? null,
            'days_until' => $this->scheduleItem['days_until'] ?? null,
        ];
    }
}
