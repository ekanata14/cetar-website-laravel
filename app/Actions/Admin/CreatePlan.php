<?php

namespace App\Actions\Admin;

use App\DTOs\Plan\PlanData;
use App\Models\Plan;
use App\Models\PlanFeaturesLog;
use Illuminate\Validation\ValidationException;

class CreatePlan
{
    public function execute(PlanData $data, int $adminId): Plan
    {
        $this->validate($data);

        $plan = Plan::create([
            'name' => $data->name,
            'type' => $data->type,
            'price' => $data->price,
            'is_active' => true,
            'description' => $data->description,
            'features' => $data->features,
            'max_users' => $data->max_users,
            'trial_days' => $data->trial_days,
            'highlight_label' => $data->highlight_label,
            'is_highlighted' => $data->is_highlighted,
            'order' => $data->order,
        ]);

        PlanFeaturesLog::create([
            'plan_id' => $plan->id,
            'changed_by' => $adminId,
            'change_type' => 'created',
            'snapshot' => $plan->toArray(),
            'created_at' => now(),
        ]);

        return $plan;
    }

    private function validate(PlanData $data): void
    {
        if (empty(trim($data->name))) {
            throw ValidationException::withMessages(['name' => 'Nama paket wajib diisi.']);
        }

        if ($data->price < 0) {
            throw ValidationException::withMessages(['price' => 'Harga tidak boleh negatif.']);
        }

        if (! in_array($data->type, ['monthly', 'yearly'])) {
            throw ValidationException::withMessages(['type' => 'Tipe harus monthly atau yearly.']);
        }
    }
}
