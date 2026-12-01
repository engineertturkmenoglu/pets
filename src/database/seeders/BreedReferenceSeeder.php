<?php

namespace Database\Seeders;

use App\Models\BreedStandard;
use App\Models\GrowthCurvePoint;
use App\Models\StandardVaccinationRule;
use Illuminate\Database\Seeder;

class BreedReferenceSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedVaccinationRulesFromConfig();
        $this->seedBreedsAndGrowthCurves();
    }

    private function seedVaccinationRulesFromConfig(): void
    {
        foreach (['dog', 'cat'] as $species) {
            $rows = config('vaccination_schedules.'.$species, []);
            foreach ($rows as $i => $row) {
                StandardVaccinationRule::query()->updateOrCreate(
                    [
                        'species' => $species,
                        'rule_key' => $row['key'],
                    ],
                    [
                        'species' => $species,
                        'breed_standard_id' => null,
                        'label_tr' => $row['label'],
                        'weeks_from_birth' => (int) $row['weeks_from_birth'],
                        'match_keywords' => $row['keywords'] ?? [],
                        'sort_order' => $i,
                    ]
                );
            }
        }
    }

    private function seedBreedsAndGrowthCurves(): void
    {
        $disclaimer = 'Bu değerler veteriner kaynaklarından derlenmiş yaklaşık aralıklardır; bireysel fark, genetik ve beslenme sonuçları değiştirir. Teşhis veya beslenme kararı için mutlaka veterinere danışın.';

        $breeds = [
            [
                'species' => 'dog',
                'slug' => 'german_shepherd',
                'name_tr' => 'Alman Kurdu',
                'name_en' => 'German Shepherd',
                'size_category' => 'large',
                'is_generic_template' => false,
                'adult_m' => [30, 40],
                'adult_f' => [22, 32],
                'h_m' => [60, 65],
                'h_f' => [55, 60],
                'life' => [9, 13],
                'growth_notes' => 'Büyük ırk: iskelet gelişimi genelde 12–18 ay, bazı hatlar 24 aya kadar kütle kazanabilir. Aşırı hızlı kilo eklemek eklem yükünü artırır.',
                'points' => [
                    ['sex' => 'male', 'w' => 8, 'kg' => [5.0, 8.0], 'h' => [23.0, 28.0], 'm' => 'Tipik ana yavru aşıları dönemi'],
                    ['sex' => 'female', 'w' => 8, 'kg' => [4.5, 6.5], 'h' => [22.0, 27.0], 'm' => null],
                    ['sex' => 'male', 'w' => 12, 'kg' => [10.0, 14.0], 'h' => [28.0, 33.0], 'm' => '~3 aylık'],
                    ['sex' => 'female', 'w' => 12, 'kg' => [8.0, 12.0], 'h' => [25.0, 30.0], 'm' => null],
                    ['sex' => 'male', 'w' => 16, 'kg' => [14.0, 19.0], 'h' => [33.0, 38.0], 'm' => '~4 aylık'],
                    ['sex' => 'female', 'w' => 16, 'kg' => [12.0, 16.0], 'h' => [30.0, 35.0], 'm' => null],
                    ['sex' => 'male', 'w' => 24, 'kg' => [22.0, 28.0], 'h' => [40.0, 48.0], 'm' => '~6 aylık'],
                    ['sex' => 'female', 'w' => 24, 'kg' => [20.0, 24.0], 'h' => [38.0, 44.0], 'm' => null],
                    ['sex' => 'male', 'w' => 36, 'kg' => [28.0, 36.0], 'h' => [52.0, 58.0], 'm' => '~9 aylık, omuz yüksekliği çoğunlukla yaklaşır'],
                    ['sex' => 'female', 'w' => 36, 'kg' => [24.0, 30.0], 'h' => [50.0, 56.0], 'm' => null],
                    ['sex' => 'male', 'w' => 52, 'kg' => [30.0, 40.0], 'h' => [58.0, 64.0], 'm' => '~12 aylık'],
                    ['sex' => 'female', 'w' => 52, 'kg' => [25.0, 34.0], 'h' => [55.0, 61.0], 'm' => null],
                ],
            ],
            [
                'species' => 'dog',
                'slug' => 'labrador_retriever',
                'name_tr' => 'Labrador Retriever',
                'name_en' => 'Labrador Retriever',
                'size_category' => 'large',
                'is_generic_template' => false,
                'adult_m' => [29, 36],
                'adult_f' => [25, 32],
                'h_m' => [56, 57],
                'h_f' => [54, 56],
                'life' => [10, 12],
                'growth_notes' => 'Obeziteye yatkınlık yüksek; yavru dönemde kontrollü beslenme önemlidir.',
                'points' => [
                    ['sex' => 'male', 'w' => 8, 'kg' => [5.5, 8.5], 'h' => [24.0, 30.0], 'm' => null],
                    ['sex' => 'female', 'w' => 8, 'kg' => [5.0, 7.5], 'h' => [23.0, 28.0], 'm' => null],
                    ['sex' => 'unisex', 'w' => 16, 'kg' => [13.0, 18.0], 'h' => [35.0, 42.0], 'm' => '~4 ay'],
                    ['sex' => 'unisex', 'w' => 26, 'kg' => [20.0, 26.0], 'h' => [45.0, 52.0], 'm' => '~6 ay'],
                    ['sex' => 'unisex', 'w' => 52, 'kg' => [27.0, 36.0], 'h' => [54.0, 58.0], 'm' => '~12 ay'],
                ],
            ],
            [
                'species' => 'dog',
                'slug' => 'golden_retriever',
                'name_tr' => 'Golden Retriever',
                'name_en' => 'Golden Retriever',
                'size_category' => 'large',
                'is_generic_template' => false,
                'adult_m' => [29, 34],
                'adult_f' => [25, 29],
                'h_m' => [56, 61],
                'h_f' => [51, 56],
                'life' => [10, 12],
                'growth_notes' => 'Büyük ırk; tam olgunluk 18–24 ay civarı görülebilir.',
                'points' => [
                    ['sex' => 'unisex', 'w' => 8, 'kg' => [5.0, 8.0], 'h' => [24.0, 29.0], 'm' => null],
                    ['sex' => 'unisex', 'w' => 16, 'kg' => [14.0, 18.0], 'h' => [36.0, 43.0], 'm' => null],
                    ['sex' => 'unisex', 'w' => 26, 'kg' => [20.0, 26.0], 'h' => [46.0, 53.0], 'm' => null],
                    ['sex' => 'unisex', 'w' => 52, 'kg' => [25.0, 34.0], 'h' => [54.0, 58.0], 'm' => null],
                ],
            ],
            [
                'species' => 'dog',
                'slug' => 'beagle',
                'name_tr' => 'Beagle',
                'name_en' => 'Beagle',
                'size_category' => 'medium',
                'is_generic_template' => false,
                'adult_m' => [10, 11],
                'adult_f' => [9, 10],
                'h_m' => [36, 41],
                'h_f' => [33, 38],
                'life' => [12, 15],
                'growth_notes' => 'Orta ırk; çoğunlukla 12–15 ayda olgun ağırlığa yaklaşır.',
                'points' => [
                    ['sex' => 'unisex', 'w' => 8, 'kg' => [3.5, 5.5], 'h' => [20.0, 25.0], 'm' => null],
                    ['sex' => 'unisex', 'w' => 16, 'kg' => [6.0, 8.5], 'h' => [28.0, 33.0], 'm' => null],
                    ['sex' => 'unisex', 'w' => 26, 'kg' => [8.0, 10.5], 'h' => [33.0, 38.0], 'm' => null],
                    ['sex' => 'unisex', 'w' => 52, 'kg' => [9.5, 11.5], 'h' => [36.0, 41.0], 'm' => null],
                ],
            ],
            [
                'species' => 'dog',
                'slug' => 'french_bulldog',
                'name_tr' => 'Fransız Bulldog',
                'name_en' => 'French Bulldog',
                'size_category' => 'small',
                'is_generic_template' => false,
                'adult_m' => [9, 14],
                'adult_f' => [8, 13],
                'h_m' => [30, 33],
                'h_f' => [28, 31],
                'life' => [10, 12],
                'growth_notes' => 'Brakisefalik ırk; aşırı egzersiz ve sıcağa dikkat.',
                'points' => [
                    ['sex' => 'unisex', 'w' => 8, 'kg' => [3.0, 4.5], 'h' => [18.0, 22.0], 'm' => null],
                    ['sex' => 'unisex', 'w' => 16, 'kg' => [5.0, 7.0], 'h' => [24.0, 28.0], 'm' => null],
                    ['sex' => 'unisex', 'w' => 26, 'kg' => [7.0, 9.5], 'h' => [28.0, 31.0], 'm' => null],
                ],
            ],
            [
                'species' => 'dog',
                'slug' => 'chihuahua',
                'name_tr' => 'Chihuahua',
                'name_en' => 'Chihuahua',
                'size_category' => 'toy',
                'is_generic_template' => false,
                'adult_m' => [1.5, 3.0],
                'adult_f' => [1.5, 3.0],
                'h_m' => [15, 23],
                'h_f' => [15, 23],
                'life' => [14, 16],
                'growth_notes' => 'Oyuncak ırk; 8–12 ayda çoğunlukla olgun boya yaklaşır.',
                'points' => [
                    ['sex' => 'unisex', 'w' => 8, 'kg' => [0.8, 1.4], 'h' => [12.0, 16.0], 'm' => null],
                    ['sex' => 'unisex', 'w' => 16, 'kg' => [1.2, 2.0], 'h' => [14.0, 18.0], 'm' => null],
                    ['sex' => 'unisex', 'w' => 26, 'kg' => [1.8, 2.8], 'h' => [16.0, 20.0], 'm' => null],
                    ['sex' => 'unisex', 'w' => 52, 'kg' => [2.0, 3.2], 'h' => [18.0, 23.0], 'm' => null],
                ],
            ],
            ...(require __DIR__.'/data/popular_breeds_extra.php'),
            [
                'species' => 'dog',
                'slug' => 'generic_dog_toy',
                'name_tr' => 'Oyuncak ırk köpek (genel şablon)',
                'name_en' => 'Toy dog (generic)',
                'size_category' => 'toy',
                'is_generic_template' => true,
                'adult_m' => [2, 6],
                'adult_f' => [2, 6],
                'h_m' => [15, 28],
                'h_f' => [15, 28],
                'life' => [12, 16],
                'growth_notes' => 'Irk seçilmediğinde veya karma yavruda referans için kullanılır.',
                'points' => [
                    ['sex' => 'unisex', 'w' => 8, 'kg' => [0.9, 1.8], 'h' => null, 'm' => null],
                    ['sex' => 'unisex', 'w' => 16, 'kg' => [1.5, 3.0], 'h' => null, 'm' => null],
                    ['sex' => 'unisex', 'w' => 26, 'kg' => [2.0, 4.0], 'h' => null, 'm' => null],
                    ['sex' => 'unisex', 'w' => 52, 'kg' => [2.5, 6.0], 'h' => null, 'm' => null],
                ],
            ],
            [
                'species' => 'dog',
                'slug' => 'generic_dog_small',
                'name_tr' => 'Küçük ırk köpek (genel şablon)',
                'name_en' => 'Small dog (generic)',
                'size_category' => 'small',
                'is_generic_template' => true,
                'adult_m' => [6, 12],
                'adult_f' => [6, 12],
                'h_m' => [25, 40],
                'h_f' => [25, 40],
                'life' => [12, 15],
                'growth_notes' => null,
                'points' => [
                    ['sex' => 'unisex', 'w' => 8, 'kg' => [2.5, 4.5], 'h' => null, 'm' => null],
                    ['sex' => 'unisex', 'w' => 16, 'kg' => [4.0, 7.0], 'h' => null, 'm' => null],
                    ['sex' => 'unisex', 'w' => 26, 'kg' => [6.0, 9.5], 'h' => null, 'm' => null],
                    ['sex' => 'unisex', 'w' => 52, 'kg' => [7.0, 12.0], 'h' => null, 'm' => null],
                ],
            ],
            [
                'species' => 'dog',
                'slug' => 'generic_dog_medium',
                'name_tr' => 'Orta ırk köpek (genel şablon)',
                'name_en' => 'Medium dog (generic)',
                'size_category' => 'medium',
                'is_generic_template' => true,
                'adult_m' => [15, 25],
                'adult_f' => [15, 25],
                'h_m' => [40, 55],
                'h_f' => [40, 55],
                'life' => [11, 14],
                'growth_notes' => null,
                'points' => [
                    ['sex' => 'unisex', 'w' => 8, 'kg' => [3.5, 6.0], 'h' => null, 'm' => null],
                    ['sex' => 'unisex', 'w' => 16, 'kg' => [7.0, 11.0], 'h' => null, 'm' => null],
                    ['sex' => 'unisex', 'w' => 26, 'kg' => [11.0, 16.0], 'h' => null, 'm' => null],
                    ['sex' => 'unisex', 'w' => 52, 'kg' => [14.0, 25.0], 'h' => null, 'm' => null],
                ],
            ],
            [
                'species' => 'dog',
                'slug' => 'generic_dog_large',
                'name_tr' => 'Büyük ırk köpek (genel şablon)',
                'name_en' => 'Large dog (generic)',
                'size_category' => 'large',
                'is_generic_template' => true,
                'adult_m' => [25, 40],
                'adult_f' => [25, 36],
                'h_m' => [55, 65],
                'h_f' => [55, 62],
                'life' => [9, 12],
                'growth_notes' => 'Büyük ırklar genelde 12–18 ay olgunlaşır.',
                'points' => [
                    ['sex' => 'unisex', 'w' => 8, 'kg' => [4.5, 8.0], 'h' => null, 'm' => null],
                    ['sex' => 'unisex', 'w' => 16, 'kg' => [12.0, 18.0], 'h' => null, 'm' => null],
                    ['sex' => 'unisex', 'w' => 26, 'kg' => [18.0, 26.0], 'h' => null, 'm' => null],
                    ['sex' => 'unisex', 'w' => 52, 'kg' => [25.0, 38.0], 'h' => null, 'm' => null],
                ],
            ],
            [
                'species' => 'dog',
                'slug' => 'generic_dog_giant',
                'name_tr' => 'Dev ırk köpek (genel şablon)',
                'name_en' => 'Giant dog (generic)',
                'size_category' => 'giant',
                'is_generic_template' => true,
                'adult_m' => [45, 70],
                'adult_f' => [45, 60],
                'h_m' => [65, 80],
                'h_f' => [65, 75],
                'life' => [8, 10],
                'growth_notes' => 'Dev ırklar 18–24+ ay gelişebilir; eklem sağlığı kritik.',
                'points' => [
                    ['sex' => 'unisex', 'w' => 8, 'kg' => [6.0, 10.0], 'h' => null, 'm' => null],
                    ['sex' => 'unisex', 'w' => 16, 'kg' => [16.0, 24.0], 'h' => null, 'm' => null],
                    ['sex' => 'unisex', 'w' => 26, 'kg' => [24.0, 36.0], 'h' => null, 'm' => null],
                    ['sex' => 'unisex', 'w' => 52, 'kg' => [40.0, 60.0], 'h' => null, 'm' => null],
                ],
            ],
            [
                'species' => 'cat',
                'slug' => 'domestic_shorthair',
                'name_tr' => 'Tekir (kısa tüylü ev kedisi)',
                'name_en' => 'Domestic shorthair',
                'size_category' => 'medium',
                'is_generic_template' => false,
                'adult_m' => [4, 6],
                'adult_f' => [3.5, 5.0],
                'h_m' => null,
                'h_f' => null,
                'life' => [12, 18],
                'growth_notes' => 'Yaygın ev kedisi; ~12 ayda çoğunlukla olgun kiloya yaklaşır.',
                'points' => [
                    ['sex' => 'unisex', 'w' => 4, 'kg' => [0.35, 0.55], 'h' => null, 'm' => '4 haftalık (kg, yavru çok küçük)'],
                    ['sex' => 'unisex', 'w' => 8, 'kg' => [0.75, 1.15], 'h' => null, 'm' => '8 haftalık'],
                    ['sex' => 'unisex', 'w' => 12, 'kg' => [1.0, 1.7], 'h' => null, 'm' => '12 haftalık'],
                    ['sex' => 'unisex', 'w' => 16, 'kg' => [1.4, 2.2], 'h' => null, 'm' => '16 haftalık'],
                    ['sex' => 'unisex', 'w' => 24, 'kg' => [2.2, 3.2], 'h' => null, 'm' => '6 aylık'],
                    ['sex' => 'unisex', 'w' => 52, 'kg' => [3.5, 5.5], 'h' => null, 'm' => '12 aylık'],
                ],
            ],
            [
                'species' => 'cat',
                'slug' => 'maine_coon',
                'name_tr' => 'Maine Coon',
                'name_en' => 'Maine Coon',
                'size_category' => 'large',
                'is_generic_template' => false,
                'adult_m' => [6, 11],
                'adult_f' => [5, 8],
                'h_m' => null,
                'h_f' => null,
                'life' => [12, 15],
                'growth_notes' => 'Büyük kedi ırkı; tam boy 18–24 aya kadar sürebilir.',
                'points' => [
                    ['sex' => 'unisex', 'w' => 12, 'kg' => [1.2, 2.0], 'h' => null, 'm' => null],
                    ['sex' => 'unisex', 'w' => 26, 'kg' => [3.0, 4.5], 'h' => null, 'm' => null],
                    ['sex' => 'unisex', 'w' => 52, 'kg' => [5.0, 8.0], 'h' => null, 'm' => null],
                    ['sex' => 'unisex', 'w' => 78, 'kg' => [6.5, 10.0], 'h' => null, 'm' => '~18 ay'],
                ],
            ],
            [
                'species' => 'cat',
                'slug' => 'generic_cat',
                'name_tr' => 'Kedi (genel şablon)',
                'name_en' => 'Cat (generic)',
                'size_category' => 'medium',
                'is_generic_template' => true,
                'adult_m' => [4, 6],
                'adult_f' => [3.5, 5.5],
                'h_m' => null,
                'h_f' => null,
                'life' => [12, 16],
                'growth_notes' => 'Irk seçilmediğinde kullanılabilir.',
                'points' => [
                    ['sex' => 'unisex', 'w' => 8, 'kg' => [0.75, 1.15], 'h' => null, 'm' => null],
                    ['sex' => 'unisex', 'w' => 16, 'kg' => [1.4, 2.2], 'h' => null, 'm' => null],
                    ['sex' => 'unisex', 'w' => 26, 'kg' => [2.2, 3.5], 'h' => null, 'm' => null],
                    ['sex' => 'unisex', 'w' => 52, 'kg' => [3.5, 6.0], 'h' => null, 'm' => null],
                ],
            ],
            ...(require __DIR__.'/data/exotic_breeds.php'),
        ];

        foreach ($breeds as $def) {
            $b = BreedStandard::query()->updateOrCreate(
                ['slug' => $def['slug']],
                [
                    'species' => $def['species'],
                    'name_tr' => $def['name_tr'],
                    'name_en' => $def['name_en'],
                    'size_category' => $def['size_category'],
                    'is_generic_template' => $def['is_generic_template'],
                    'adult_weight_male_kg_min' => $def['adult_m'][0],
                    'adult_weight_male_kg_max' => $def['adult_m'][1],
                    'adult_weight_female_kg_min' => $def['adult_f'][0],
                    'adult_weight_female_kg_max' => $def['adult_f'][1],
                    'height_cm_male_min' => isset($def['h_m']) ? $def['h_m'][0] : null,
                    'height_cm_male_max' => isset($def['h_m']) ? $def['h_m'][1] : null,
                    'height_cm_female_min' => isset($def['h_f']) ? $def['h_f'][0] : null,
                    'height_cm_female_max' => isset($def['h_f']) ? $def['h_f'][1] : null,
                    'life_expectancy_years_min' => $def['life'][0],
                    'life_expectancy_years_max' => $def['life'][1],
                    'growth_notes_tr' => $def['growth_notes'],
                    'source_disclaimer_tr' => $disclaimer,
                ]
            );

            GrowthCurvePoint::query()->where('breed_standard_id', $b->id)->delete();

            $sort = 0;
            foreach ($def['points'] as $p) {
                $h = $p['h'];
                GrowthCurvePoint::query()->create([
                    'breed_standard_id' => $b->id,
                    'sex' => $p['sex'],
                    'age_weeks' => $p['w'],
                    'weight_kg_min' => $p['kg'][0],
                    'weight_kg_max' => $p['kg'][1],
                    'height_cm_min' => is_array($h) ? $h[0] : null,
                    'height_cm_max' => is_array($h) ? $h[1] : null,
                    'milestone_tr' => $p['m'],
                    'sort_order' => $sort++,
                ]);
            }
        }
    }
}
