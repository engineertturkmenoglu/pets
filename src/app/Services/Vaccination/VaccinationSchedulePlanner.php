<?php

namespace App\Services\Vaccination;

use App\Models\Pet;
use App\Models\Vaccination;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class VaccinationSchedulePlanner
{
    public function __construct(
        private VaccinationRulesCatalog $rulesCatalog,
    ) {}

    /**
     * @return list<array{
     *   key: string,
     *   label: string,
     *   ideal_due_date: string|null,
     *   weeks_from_birth: int,
     *   status: string,
     *   days_until: int|null,
     *   matched_vaccination_id: int|null,
     *   source: string
     * }>
     */
    public function buildForPet(Pet $pet): array
    {
        $pet->loadMissing('vaccinations');

        $schedule = $this->rulesCatalog->rulesForSpecies($pet->species);

        if (! $pet->birth_date) {
            return array_merge(
                $this->vetRecordedUpcoming($pet),
                $this->metaRow('Doğum tarihi girilmediği için standart yavru takvimi hesaplanamıyor. Profilde doğum tarihini ekleyin veya aşıları elle kaydedin.')
            );
        }

        if ($schedule === []) {
            return array_merge(
                $this->vetRecordedUpcoming($pet),
                $this->metaRow('Bu tür için otomatik standart takvim tanımlı değil; aşıları elle kaydedebilir veya veterinerin girdiği sonraki tarihleri takip edebilirsiniz.')
            );
        }

        $birth = $pet->birth_date->copy()->startOfDay();
        $today = Carbon::now()->startOfDay();

        $entries = collect($schedule)->map(function (array $row) use ($birth): array {
            $ideal = $birth->copy()->addWeeks((int) $row['weeks_from_birth']);

            return [
                'key' => $row['key'],
                'label' => $row['label'],
                'ideal_due_date' => $ideal,
                'weeks_from_birth' => (int) $row['weeks_from_birth'],
                'keywords' => $row['keywords'] ?? [],
                'source' => 'standard',
            ];
        });

        $vaccinations = $pet->vaccinations()->orderBy('administered_date')->orderBy('id')->get();
        $used = [];

        $rows = [];
        foreach ($entries as $entry) {
            /** @var Carbon $ideal */
            $ideal = $entry['ideal_due_date'];
            $match = $this->matchVaccination($vaccinations, $used, $ideal, $entry['keywords']);

            $signedDaysUntil = (int) round(($ideal->timestamp - $today->timestamp) / 86400);

            $status = 'upcoming';
            if ($match !== null) {
                $status = 'completed';
            } elseif ($ideal->lt($today)) {
                $status = 'overdue';
            } elseif ($signedDaysUntil >= 0 && $signedDaysUntil <= 14) {
                $status = 'due_soon';
            }

            $rows[] = [
                'key' => $entry['key'],
                'label' => $entry['label'],
                'ideal_due_date' => $ideal->format('Y-m-d'),
                'weeks_from_birth' => $entry['weeks_from_birth'],
                'status' => $status,
                'days_until' => $match !== null ? null : $signedDaysUntil,
                'matched_vaccination_id' => $match?->id,
                'source' => 'standard',
            ];
        }

        return array_merge($rows, $this->vetRecordedUpcoming($pet));
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function metaRow(string $message): array
    {
        return [[
            'key' => '_meta',
            'label' => $message,
            'ideal_due_date' => null,
            'weeks_from_birth' => 0,
            'status' => 'info',
            'days_until' => null,
            'matched_vaccination_id' => null,
            'source' => 'system',
        ]];
    }

    /**
     * Veterinerin next_due_date girdiği kayıtlar (şemada olmayan rapeller dahil).
     *
     * @return list<array<string, mixed>>
     */
    private function vetRecordedUpcoming(Pet $pet): array
    {
        $out = [];
        $today = Carbon::now()->startOfDay();

        $q = $pet->vaccinations()
            ->whereNotNull('next_due_date')
            ->orderBy('next_due_date');

        foreach ($q->get() as $v) {
            /** @var Vaccination $v */
            $due = $v->next_due_date->copy()->startOfDay();
            $signedDaysUntil = (int) round(($due->timestamp - $today->timestamp) / 86400);

            if ($due->lt($today)) {
                $status = 'overdue';
            } elseif ($signedDaysUntil <= 14) {
                $status = 'due_soon';
            } else {
                $status = 'upcoming';
            }

            $out[] = [
                'key' => 'vet_next_'.$v->id,
                'label' => $v->vaccine_name.' — veteriner kaydı (sonraki tarih)',
                'ideal_due_date' => $due->format('Y-m-d'),
                'weeks_from_birth' => 0,
                'status' => $status,
                'days_until' => $signedDaysUntil,
                'matched_vaccination_id' => $v->id,
                'source' => 'veterinarian_record',
            ];
        }

        return $out;
    }

    /**
     * @param  Collection<int, Vaccination>  $vaccinations
     * @param  list<int>  $used
     * @param  list<string>  $keywords
     */
    private function matchVaccination(
        Collection $vaccinations,
        array &$used,
        Carbon $ideal,
        array $keywords,
    ): ?Vaccination {
        $windowStart = $ideal->copy()->subDays(21);
        $windowEnd = $ideal->copy()->addDays(90);

        $candidates = $vaccinations->filter(function (Vaccination $v) use ($used, $windowStart, $windowEnd): bool {
            if (! $v->administered_date || in_array($v->id, $used, true)) {
                return false;
            }

            $d = $v->administered_date->startOfDay();

            return $d->gte($windowStart) && $d->lte($windowEnd);
        });

        $nameMatch = $candidates->filter(function (Vaccination $v) use ($keywords): bool {
            $name = mb_strtolower($v->vaccine_name);

            foreach ($keywords as $kw) {
                if ($kw !== '' && mb_strpos($name, mb_strtolower($kw)) !== false) {
                    return true;
                }
            }

            return false;
        });

        $pick = $nameMatch->sortBy(function (Vaccination $v) use ($ideal): int {
            return abs($ideal->diffInDays($v->administered_date?->startOfDay() ?? $ideal));
        })->first();

        if ($pick === null) {
            $pick = $candidates->sortBy(function (Vaccination $v) use ($ideal): int {
                return abs($ideal->diffInDays($v->administered_date?->startOfDay() ?? $ideal));
            })->first();
        }

        if ($pick !== null) {
            $used[] = $pick->id;
        }

        return $pick;
    }
}
