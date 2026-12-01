<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\FeedingLog;
use App\Models\HealthRecord;
use App\Models\Pet;
use App\Models\StandardCareSchedule;
use App\Models\Vaccination;
use App\Models\WeightLog;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;

class GroqAiService
{
    private string $apiKey;
    private string $model;
    private int $maxTokens;
    private float $temperature;

    public function __construct()
    {
        $this->apiKey = config('services.deepseek.api_key');
        $this->model = config('services.deepseek.model');
        $this->maxTokens = config('services.deepseek.max_tokens');
        $this->temperature = config('services.deepseek.temperature');
    }

    public function chat(Pet $pet, string $userMessage, array $conversationHistory = []): string
    {
        $petContext = $this->buildPetContext($pet);

        $systemPrompt = <<<PROMPT
Sen bir veteriner danışman yapay zekasın. Adın "PetAI Asistan".
Türkçe yanıt ver. Kullanıcının evcil hayvanı hakkında detaylı bilgilere sahipsin.

ÖNEMLİ KURALLAR:
- Her zaman Türkçe yanıt ver.
- Veriye dayalı, somut ve kişiselleştirilmiş öneriler sun.
- Acil durumlar için mutlaka veterinere gitmeyi öner.
- Sağlık tavsiyelerinde dikkatli ol, "kesin teşhis" koyma — önerilerde bulun.
- Kullanıcının hayvanının verilerini referans göstererek konuş.
- Kısa, okunaklı ve maddeli yanıtlar ver. Markdown formatı kullan.
- Beslenme, kilo, aşı takvimi, bakım ve aktivite konularında detaylı bilgi verebilirsin.

HAYVAN BİLGİLERİ:
{$petContext}
PROMPT;

        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
        ];

        foreach ($conversationHistory as $msg) {
            $messages[] = [
                'role' => $msg['role'],
                'content' => $msg['content'],
            ];
        }

        $messages[] = ['role' => 'user', 'content' => $userMessage];

        $response = Http::withHeaders([
            'Authorization' => "Bearer {$this->apiKey}",
            'Content-Type' => 'application/json',
        ])->connectTimeout(10)->timeout(60)->post('https://api.deepseek.com/chat/completions', [
            'model' => $this->model,
            'messages' => $messages,
            'max_tokens' => $this->maxTokens,
            'temperature' => $this->temperature,
        ]);

        if ($response->failed()) {
            throw new \RuntimeException('AI servisi şu anda yanıt veremiyor: ' . $response->body());
        }

        return $response->json('choices.0.message.content', 'Yanıt alınamadı.');
    }

    private function buildPetContext(Pet $pet): string
    {
        $pet->load('breedStandard');
        $now = Carbon::now();
        $age = $pet->birth_date ? $pet->birth_date->diffForHumans($now, true) : 'Bilinmiyor';

        $lines = [];
        $lines[] = "## Temel Bilgiler";
        $lines[] = "- Ad: {$pet->name}";
        $lines[] = '- Tür: '.$pet->speciesLabelTr();
        $lines[] = '- Irk: '.$pet->breedLabelForPrompt();
        if ($pet->breedStandard) {
            $bs = $pet->breedStandard;
            $rangeParts = [];
            if ($bs->adult_weight_male_kg_min !== null && $bs->adult_weight_male_kg_max !== null) {
                $rangeParts[] = "erkek yetişkin {$bs->adult_weight_male_kg_min}–{$bs->adult_weight_male_kg_max} kg";
            }
            if ($bs->adult_weight_female_kg_min !== null && $bs->adult_weight_female_kg_max !== null) {
                $rangeParts[] = "dişi yetişkin {$bs->adult_weight_female_kg_min}–{$bs->adult_weight_female_kg_max} kg";
            }
            if ($rangeParts !== []) {
                $lines[] = '- Referans kilo aralığı (ırk): '.implode('; ', $rangeParts);
            }
        }
        $lines[] = "- Doğum tarihi: " . ($pet->birth_date?->format('d.m.Y') ?: 'Bilinmiyor');
        $lines[] = "- Yaş: {$age}";
        $lines[] = "- Cinsiyet: " . ($pet->gender === 'male' ? 'Erkek' : ($pet->gender === 'female' ? 'Dişi' : 'Bilinmiyor'));
        $lines[] = "- Kısırlaştırılmış: " . ($pet->is_neutered ? 'Evet' : 'Hayır');
        $lines[] = "- Güncel kilo: " . ($pet->weight_kg ? "{$pet->weight_kg} kg" : 'Kaydedilmemiş');
        if ($pet->allergies && count($pet->allergies) > 0) {
            $lines[] = "- Alerjiler: " . implode(', ', $pet->allergies);
        }
        if ($pet->current_medications && count($pet->current_medications) > 0) {
            $lines[] = "- Kullandığı ilaçlar: " . implode(', ', $pet->current_medications);
        }
        if ($pet->notes) {
            $lines[] = "- Notlar: {$pet->notes}";
        }

        // Kilo geçmişi
        $weights = WeightLog::where('pet_id', $pet->id)
            ->orderByDesc('measured_at')
            ->limit(10)
            ->get();
        if ($weights->isNotEmpty()) {
            $lines[] = "\n## Son 10 Kilo Kaydı";
            foreach ($weights as $w) {
                $lines[] = "- {$w->measured_at->format('d.m.Y')}: {$w->weight_kg} kg" . ($w->notes ? " ({$w->notes})" : '');
            }
            if ($weights->count() >= 2) {
                $latest = $weights->first()->weight_kg;
                $oldest = $weights->last()->weight_kg;
                $diff = round($latest - $oldest, 2);
                $dir = $diff > 0 ? 'artış' : ($diff < 0 ? 'azalma' : 'sabit');
                $lines[] = "- Trend: {$diff} kg {$dir}";
            }
        }

        // Beslenme
        $feedings = FeedingLog::where('pet_id', $pet->id)
            ->orderByDesc('fed_at')
            ->limit(10)
            ->get();
        if ($feedings->isNotEmpty()) {
            $lines[] = "\n## Son 10 Beslenme Kaydı";
            foreach ($feedings as $f) {
                $line = "- {$f->fed_at->format('d.m.Y H:i')}: {$f->feed_type}";
                if ($f->amount_grams) $line .= ", {$f->amount_grams}g";
                if ($f->notes) $line .= " ({$f->notes})";
                $lines[] = $line;
            }
        }

        // Aktivite
        $activities = ActivityLog::where('pet_id', $pet->id)
            ->orderByDesc('started_at')
            ->limit(10)
            ->get();
        if ($activities->isNotEmpty()) {
            $lines[] = "\n## Son 10 Aktivite Kaydı";
            foreach ($activities as $a) {
                $line = "- {$a->started_at->format('d.m.Y')}: {$a->activity_type}, {$a->duration_minutes} dk";
                if ($a->intensity) $line .= " ({$a->intensity})";
                if ($a->notes) $line .= " — {$a->notes}";
                $lines[] = $line;
            }
        }

        // Aşılar
        $vaccinations = Vaccination::where('pet_id', $pet->id)
            ->orderByDesc('administered_date')
            ->limit(10)
            ->get();
        if ($vaccinations->isNotEmpty()) {
            $lines[] = "\n## Aşı Geçmişi";
            foreach ($vaccinations as $v) {
                $line = "- {$v->administered_date->format('d.m.Y')}: {$v->vaccine_name}";
                if ($v->next_due_date) $line .= " (Sonraki: {$v->next_due_date->format('d.m.Y')})";
                $lines[] = $line;
            }
        }

        // Sağlık kayıtları
        $healthRecords = HealthRecord::where('pet_id', $pet->id)
            ->orderByDesc('record_date')
            ->limit(15)
            ->get();
        if ($healthRecords->isNotEmpty()) {
            $lines[] = "\n## Sağlık Kayıtları";
            foreach ($healthRecords as $hr) {
                $line = "- {$hr->record_date->format('d.m.Y')}: [{$hr->type}] {$hr->title}";
                if ($hr->notes) $line .= " — {$hr->notes}";
                $lines[] = $line;
            }
        }

        // Bakım takvimi durumu
        $careSchedules = StandardCareSchedule::where('species', $pet->species)
            ->orderBy('sort_order')
            ->get();
        if ($careSchedules->isNotEmpty()) {
            $lines[] = "\n## Bakım Takvimi Durumu";
            $typeMap = [
                'deworming' => 'deworming', 'flea_tick' => 'flea_tick',
                'vet_checkup' => 'vet_visit', 'dental' => 'dental',
                'grooming' => 'grooming', 'nail_trim' => 'grooming',
                'ear_cleaning' => 'grooming', 'eye_cleaning' => 'eye_care',
                'weight_check' => 'weight', 'nutrition_review' => 'nutrition',
                'litter_hygiene' => 'litter_hygiene', 'cage_cleaning' => 'cage_hygiene',
            ];
            foreach ($careSchedules as $cs) {
                $ht = $typeMap[$cs->care_type] ?? $cs->care_type;
                $lastRec = $healthRecords->first(fn ($r) => $r->type === $ht);
                if ($lastRec) {
                    $daysAgo = (int) $now->diffInDays(Carbon::parse($lastRec->record_date));
                    $status = $daysAgo > $cs->interval_days ? '⚠️ GECİKMİŞ' : '✅ Güncel';
                    $lines[] = "- {$cs->label_tr}: Son yapılma {$daysAgo} gün önce, periyot {$cs->interval_days} gün — {$status}";
                } else {
                    $lines[] = "- {$cs->label_tr}: ❌ Hiç yapılmamış (periyot: {$cs->interval_days} gün)";
                }
            }
        }

        return implode("\n", $lines);
    }
}
