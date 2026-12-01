<?php

namespace App\Services\Vaccination;

use App\Models\StandardVaccinationRule;

class VaccinationRulesCatalog
{
    /**
     * @return list<array{key: string, label: string, weeks_from_birth: int, keywords: list<string>}>
     */
    public function rulesForSpecies(string $species): array
    {
        $rows = StandardVaccinationRule::query()
            ->where('species', $species)
            ->whereNull('breed_standard_id')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if ($rows->isEmpty()) {
            return $this->fromConfig($species);
        }

        return $rows->map(static function (StandardVaccinationRule $r): array {
            return [
                'key' => $r->rule_key,
                'label' => $r->label_tr,
                'weeks_from_birth' => $r->weeks_from_birth,
                'keywords' => $r->match_keywords ?? [],
            ];
        })->all();
    }

    /**
     * @return list<array{key: string, label: string, weeks_from_birth: int, keywords: list<string>}>
     */
    private function fromConfig(string $species): array
    {
        $raw = config('vaccination_schedules.'.$species, []);

        return collect($raw)->map(static function (array $row): array {
            return [
                'key' => $row['key'],
                'label' => $row['label'],
                'weeks_from_birth' => (int) $row['weeks_from_birth'],
                'keywords' => $row['keywords'] ?? [],
            ];
        })->values()->all();
    }
}
