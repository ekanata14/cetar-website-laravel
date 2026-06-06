<?php

namespace App\Actions\Admin;

use App\Models\Plan;
use App\Models\PlanFeaturesLog;
use Illuminate\Validation\ValidationException;

class ArchivePlan
{
    public function execute(Plan $plan, int $adminId): void
    {
        $activeCount = $plan->activeSubscriptionsCount();

        if ($activeCount > 0) {
            throw ValidationException::withMessages([
                'plan' => "Masih ada {$activeCount} subscriber aktif. Tidak dapat mengarsipkan paket ini.",
            ]);
        }

        $plan->update(['is_active' => false]);

        PlanFeaturesLog::create([
            'plan_id' => $plan->id,
            'changed_by' => $adminId,
            'change_type' => 'archived',
            'snapshot' => $plan->toArray(),
            'created_at' => now(),
        ]);
    }
}
