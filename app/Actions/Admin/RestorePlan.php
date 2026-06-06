<?php

namespace App\Actions\Admin;

use App\Models\Plan;
use App\Models\PlanFeaturesLog;

class RestorePlan
{
    public function execute(Plan $plan, int $adminId): void
    {
        $plan->update(['is_active' => true]);

        PlanFeaturesLog::create([
            'plan_id' => $plan->id,
            'changed_by' => $adminId,
            'change_type' => 'restored',
            'snapshot' => $plan->toArray(),
            'created_at' => now(),
        ]);
    }
}
