<?php

namespace App\Services\Billing;

use App\Models\AiUsageLog;
use App\Models\User;
use Carbon\Carbon;

class AiQuotaService
{
    public function canSendAiMessage(User $user): bool
    {
        if (in_array($user->subscription_tier, ['premium', 'petshop'], true)) {
            return true;
        }

        $limit = (int) config('petai.limits.free_tier_monthly_ai_messages', 5);
        if ($limit <= 0) {
            return true;
        }

        $start = Carbon::now()->startOfMonth();
        $end = Carbon::now()->endOfMonth();

        $used = AiUsageLog::query()
            ->where('user_id', $user->id)
            ->whereBetween('created_at', [$start, $end])
            ->count();

        return $used < $limit;
    }

    public function remainingFor(User $user): ?int
    {
        if (in_array($user->subscription_tier, ['premium', 'petshop'], true)) {
            return null;
        }

        $limit = (int) config('petai.limits.free_tier_monthly_ai_messages', 5);
        $start = Carbon::now()->startOfMonth();
        $end = Carbon::now()->endOfMonth();
        $used = AiUsageLog::query()
            ->where('user_id', $user->id)
            ->whereBetween('created_at', [$start, $end])
            ->count();

        return max(0, $limit - $used);
    }
}
