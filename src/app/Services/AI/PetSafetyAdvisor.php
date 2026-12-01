<?php

namespace App\Services\AI;

class PetSafetyAdvisor
{
    /**
     * Kullanıcı metninde acil durum ipuçları arar; sistem promptuna eklenecek ek uyarı döner.
     */
    public function emergencyPromptFragment(string $userText): string
    {
        $lower = mb_strtolower($userText);
        $keywords = config('petai.safety.emergency_keywords', []);

        foreach ($keywords as $kw) {
            if ($kw !== '' && mb_strpos($lower, mb_strtolower($kw)) !== false) {
                return <<<'TXT'

ÖNCELİKLİ GÜVENLİK: Kullanıcı metninde ciddi/acil duruma işaret eden ifadeler olabilir.
- Önce kısa ve net şekilde DERHAL veteriner veya acil hizmete başvurmasını söyle.
- Teşhis koyma; sadece güvenli yönlendirme yap.
TXT;
            }
        }

        return '';
    }
}
