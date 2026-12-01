<?php

namespace App\Services\Pet;

use App\Models\Pet;
use App\Services\Vaccination\VaccinationSchedulePlanner;

class PetContextBuilder
{
    public function __construct(
        private VaccinationSchedulePlanner $vaccinationSchedulePlanner,
    ) {}

    public function build(Pet $pet): string
    {
        $pet->loadMissing('breedStandard');
        $lines = [
            'Profil özeti:',
            '- Ad: '.$pet->name,
            '- Tür: '.$pet->speciesLabelTr(),
            '- Irk: '.$pet->breedLabelForPrompt(),
            '- Doğum tarihi: '.($pet->birth_date?->format('Y-m-d') ?? '—'),
            '- Cinsiyet: '.($pet->gender ?? '—'),
            '- Kilo (kg): '.($pet->weight_kg !== null ? (string) $pet->weight_kg : '—'),
            '- Kısırlaştırılmış: '.($pet->is_neutered ? 'evet' : 'hayır'),
            '- Alerjiler: '.$this->formatList($pet->allergies),
            '- Güncel ilaçlar: '.$this->formatList($pet->current_medications),
            '- Notlar: '.($pet->notes ? mb_substr($pet->notes, 0, 2000) : '—'),
        ];

        $pet->loadMissing('vaccinations');
        $upcoming = $pet->vaccinations
            ->filter(fn ($v) => $v->next_due_date && $v->next_due_date->isFuture())
            ->sortBy('next_due_date')
            ->take(5);

        if ($upcoming->isNotEmpty()) {
            $lines[] = 'Yaklaşan aşı / tekrar tarihleri (profilde kayıtlı):';
            foreach ($upcoming as $v) {
                $lines[] = sprintf(
                    '  • %s — sonraki: %s',
                    $v->vaccine_name,
                    $v->next_due_date->format('Y-m-d')
                );
            }
        }

        $planned = collect($this->vaccinationSchedulePlanner->buildForPet($pet))
            ->filter(fn (array $row): bool => ($row['key'] ?? '') !== '_meta'
                && in_array($row['status'] ?? '', ['overdue', 'due_soon', 'upcoming'], true))
            ->take(6);

        if ($planned->isNotEmpty()) {
            $lines[] = 'Standart takvime göre (doğum tarihi + tür; yaklaşık rehber):';
            foreach ($planned as $row) {
                $due = $row['ideal_due_date'] ?? '—';
                $st = $row['status'] ?? '';
                $d = $row['days_until'];
                $extra = is_int($d) ? ' ('.($d < 0 ? 'gecikme: '.abs($d).' gün' : $d.' gün kaldı').')' : '';
                $lines[] = '  • '.$row['label'].' — hedef: '.$due.' — durum: '.$st.$extra;
            }
        }

        return implode("\n", $lines);
    }

    /**
     * @param  array<int, mixed>|null  $items
     */
    private function formatList(?array $items): string
    {
        if ($items === null || $items === []) {
            return '—';
        }

        $flat = array_map(fn ($v) => is_scalar($v) ? (string) $v : json_encode($v, JSON_UNESCAPED_UNICODE), $items);

        return implode(', ', $flat);
    }
}
