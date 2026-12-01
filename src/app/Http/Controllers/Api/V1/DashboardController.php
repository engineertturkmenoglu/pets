<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\FeedingLog;
use App\Models\HealthRecord;
use App\Models\Pet;
use App\Models\Reminder;
use App\Models\StandardCareSchedule;
use App\Models\Vaccination;
use App\Models\WeightLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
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

    public function __invoke(Request $request, Pet $pet): JsonResponse
    {
        abort_if($pet->user_id !== $request->user()->id, 403);

        $today = Carbon::today();

        $todayFeedings = FeedingLog::query()
            ->where('pet_id', $pet->id)
            ->whereDate('fed_at', $today)
            ->count();

        $todayActivities = ActivityLog::query()
            ->where('pet_id', $pet->id)
            ->whereDate('started_at', $today)
            ->get();

        $todayActivityMinutes = $todayActivities->sum('duration_minutes');

        $lastWeight = WeightLog::query()
            ->where('pet_id', $pet->id)
            ->orderByDesc('measured_at')
            ->first();

        $lastVaccination = Vaccination::query()
            ->where('pet_id', $pet->id)
            ->orderByDesc('administered_date')
            ->first();

        $lastDeworming = HealthRecord::query()
            ->where('pet_id', $pet->id)
            ->where('type', 'deworming')
            ->orderByDesc('record_date')
            ->first();

        $lastFleaTick = HealthRecord::query()
            ->where('pet_id', $pet->id)
            ->where('type', 'flea_tick')
            ->orderByDesc('record_date')
            ->first();

        $dewormInterval = $this->intervalDaysForSpecies($pet, 'deworming');
        $fleaInterval = $this->intervalDaysForSpecies($pet, 'flea_tick');

        $nextDewormingDue = $lastDeworming
            ? Carbon::parse($lastDeworming->record_date)->addDays($dewormInterval)->toDateString()
            : null;
        $nextFleaTickDue = $lastFleaTick
            ? Carbon::parse($lastFleaTick->record_date)->addDays($fleaInterval)->toDateString()
            : null;

        $upcomingReminders = Reminder::query()
            ->where('user_id', $request->user()->id)
            ->where('pet_id', $pet->id)
            ->where('is_completed', false)
            ->where('due_date', '>=', $today)
            ->orderBy('due_date')
            ->limit(5)
            ->get();

        $overdueReminders = Reminder::query()
            ->where('user_id', $request->user()->id)
            ->where('pet_id', $pet->id)
            ->where('is_completed', false)
            ->where('due_date', '<', $today)
            ->count();

        $weightHistory = WeightLog::query()
            ->where('pet_id', $pet->id)
            ->orderBy('measured_at')
            ->get(['measured_at', 'weight_kg']);

        $careAlerts = $this->buildCareAlerts($pet, $today);

        return response()->json([
            'today_feedings' => $todayFeedings,
            'today_activity_minutes' => $todayActivityMinutes,
            'last_weight' => $lastWeight,
            'last_vaccination' => $lastVaccination,
            'last_deworming' => $lastDeworming,
            'last_flea_tick' => $lastFleaTick,
            'deworming_interval_days' => $dewormInterval,
            'flea_tick_interval_days' => $fleaInterval,
            'next_deworming_due' => $nextDewormingDue,
            'next_flea_tick_due' => $nextFleaTickDue,
            'upcoming_reminders' => $upcomingReminders,
            'overdue_reminders_count' => $overdueReminders,
            'weight_history' => $weightHistory,
            'care_alerts' => $careAlerts,
        ]);
    }

    private function buildCareAlerts(Pet $pet, Carbon $today): array
    {
        $schedules = StandardCareSchedule::query()
            ->where('species', $pet->species)
            ->whereIn('importance', ['critical', 'high'])
            ->orderBy('sort_order')
            ->get();

        $records = HealthRecord::query()
            ->where('pet_id', $pet->id)
            ->orderByDesc('record_date')
            ->get();

        $alerts = [];

        foreach ($schedules as $schedule) {
            $healthType = $this->careTypeMap[$schedule->care_type] ?? $schedule->care_type;
            $lastRecord = $records->first(fn ($r) => $r->type === $healthType);

            $daysAgo = $lastRecord
                ? (int) $today->diffInDays(Carbon::parse($lastRecord->record_date))
                : null;

            $status = 'current';
            if ($daysAgo === null) {
                $status = 'never_done';
            } elseif ($daysAgo > $schedule->interval_days) {
                $status = 'overdue';
            } elseif ($daysAgo > $schedule->interval_days * 0.75) {
                $status = 'due_soon';
            }

            if ($status === 'current') {
                continue;
            }

            $alerts[] = [
                'care_type' => $schedule->care_type,
                'label' => $schedule->label_tr,
                'importance' => $schedule->importance,
                'status' => $status,
                'days_ago' => $daysAgo,
                'interval_days' => $schedule->interval_days,
                'days_overdue' => $daysAgo !== null ? max(0, $daysAgo - $schedule->interval_days) : null,
            ];
        }

        return $alerts;
    }

    private function intervalDaysForSpecies(Pet $pet, string $careType): int
    {
        $row = StandardCareSchedule::query()
            ->where('species', $pet->species)
            ->where('care_type', $careType)
            ->first();

        if ($row) {
            return (int) $row->interval_days;
        }

        return $careType === 'flea_tick' ? 30 : 90;
    }
}
