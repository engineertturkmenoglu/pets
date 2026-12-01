<?php

namespace App\Console\Commands;

use App\Models\Pet;
use App\Notifications\VaccinationDueNotification;
use App\Services\Vaccination\VaccinationSchedulePlanner;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class SendVaccinationRemindersCommand extends Command
{
    protected $signature = 'petai:send-vaccination-reminders';

    protected $description = 'Yaklaşan veya gecikmiş aşılar için bildirim gönderir (günde bir kez / kalem).';

    public function handle(VaccinationSchedulePlanner $planner): int
    {
        $sent = 0;

        Pet::query()->with(['user', 'vaccinations'])->orderBy('id')->chunkById(100, function ($pets) use ($planner, &$sent): void {
            foreach ($pets as $pet) {
                $user = $pet->user;
                if (! $user) {
                    continue;
                }

                foreach ($planner->buildForPet($pet) as $item) {
                    if (($item['key'] ?? '') === '_meta') {
                        continue;
                    }
                    if (($item['status'] ?? '') === 'completed' || ($item['status'] ?? '') === 'info') {
                        continue;
                    }

                    $days = $item['days_until'] ?? null;
                    if (! is_int($days)) {
                        continue;
                    }

                    if ($days > 7) {
                        continue;
                    }

                    $key = $item['key'] ?? 'unknown';
                    $cacheKey = sprintf(
                        'vaccination_reminder:%d:%d:%s:%s',
                        $user->id,
                        $pet->id,
                        $key,
                        now()->toDateString()
                    );

                    if (Cache::has($cacheKey)) {
                        continue;
                    }

                    $user->notify(new VaccinationDueNotification($pet, $item));
                    Cache::put($cacheKey, true, now()->endOfDay());
                    $sent++;
                }
            }
        });

        $this->info("Gönderilen bildirim: {$sent}");

        return self::SUCCESS;
    }
}
