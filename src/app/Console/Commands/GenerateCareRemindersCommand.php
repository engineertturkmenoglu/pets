<?php

namespace App\Console\Commands;

use App\Models\HealthRecord;
use App\Models\Pet;
use App\Models\StandardCareSchedule;
use App\Notifications\CareReminderNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

class GenerateCareRemindersCommand extends Command
{
    protected $signature = 'petai:generate-care-reminders';

    protected $description = 'Bakım takvimindeki gecikmiş veya yaklaşan işlemler için bildirim oluşturur.';

    private array $careTypeMap = [
        'deworming' => 'deworming',
        'flea_tick' => 'flea_tick',
        'vet_checkup' => 'vet_visit',
        'dental' => 'dental',
        'grooming' => 'grooming',
        'nail_trim' => 'grooming',
        'ear_cleaning' => 'grooming',
        'eye_cleaning' => 'eye_care',
        'weight_check' => 'weight',
        'nutrition_review' => 'nutrition',
        'litter_hygiene' => 'litter_hygiene',
        'cage_cleaning' => 'cage_hygiene',
    ];

    public function handle(): int
    {
        $sent = 0;
        $today = Carbon::today();

        Pet::query()->with('user')->orderBy('id')->chunkById(100, function ($pets) use ($today, &$sent): void {
            foreach ($pets as $pet) {
                $user = $pet->user;
                if (! $user) {
                    continue;
                }

                $schedules = StandardCareSchedule::query()
                    ->where('species', $pet->species)
                    ->orderBy('sort_order')
                    ->get();

                $records = HealthRecord::query()
                    ->where('pet_id', $pet->id)
                    ->orderByDesc('record_date')
                    ->get();

                foreach ($schedules as $schedule) {
                    $healthType = $this->careTypeMap[$schedule->care_type] ?? $schedule->care_type;

                    $lastRecord = $records->first(fn ($r) => $r->type === $healthType);

                    $daysAgo = $lastRecord
                        ? (int) $today->diffInDays(Carbon::parse($lastRecord->record_date))
                        : null;

                    $status = null;
                    $daysOverdue = 0;

                    if ($daysAgo === null) {
                        $status = 'never_done';
                        $daysOverdue = 0;
                    } elseif ($daysAgo > $schedule->interval_days) {
                        $status = 'overdue';
                        $daysOverdue = $daysAgo - $schedule->interval_days;
                    } elseif ($daysAgo > $schedule->interval_days * 0.75) {
                        $status = 'due_soon';
                        $daysOverdue = 0;
                    }

                    if (! $status) {
                        continue;
                    }

                    if ($schedule->importance === 'low' && $status === 'due_soon') {
                        continue;
                    }

                    $cacheKey = sprintf(
                        'care_reminder:%d:%d:%s:%s',
                        $user->id,
                        $pet->id,
                        $schedule->care_type,
                        $today->toDateString()
                    );

                    if (Cache::has($cacheKey)) {
                        continue;
                    }

                    $user->notify(new CareReminderNotification(
                        pet: $pet,
                        careType: $schedule->care_type,
                        label: $schedule->label_tr,
                        status: $status,
                        daysOverdue: $daysOverdue,
                        intervalDays: $schedule->interval_days,
                    ));

                    Cache::put($cacheKey, true, $today->copy()->endOfDay());
                    $sent++;
                }
            }
        });

        $this->info("Gönderilen bakım hatırlatması: {$sent}");

        return self::SUCCESS;
    }
}
