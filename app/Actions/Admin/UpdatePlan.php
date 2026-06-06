<?php

namespace App\Actions\Admin;

use App\DTOs\Plan\PlanData;
use App\Models\Plan;
use App\Models\PlanFeaturesLog;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class UpdatePlan
{
    public function execute(Plan $plan, PlanData $data, int $adminId, bool $force = false): Plan
    {
        $this->validate($data);

        if ($plan->price !== $data->price && ! $force) {
            $activeCount = $plan->activeSubscriptionsCount();
            if ($activeCount > 0) {
                throw ValidationException::withMessages([
                    'price' => "Masih ada {$activeCount} subscriber aktif. Tambahkan \$force=true untuk memaksa perubahan harga.",
                ]);
            }
        }

        $attributes = [
            'name' => $data->name,
            'type' => $data->type,
            'price' => $data->price,
            'description' => $data->description,
            'features' => $data->features,
            'max_users' => $data->max_users,
            'trial_days' => $data->trial_days,
            'highlight_label' => $data->highlight_label,
            'is_highlighted' => $data->is_highlighted,
            'order' => $data->order,
        ];

        if ($plan->name !== $data->name) {
            $attributes['slug'] = Str::slug($data->name);
        }

        $plan->update($attributes);

        PlanFeaturesLog::create([
            'plan_id' => $plan->id,
            'changed_by' => $adminId,
            'change_type' => 'updated',
            'snapshot' => $plan->fresh()->toArray(),
            'created_at' => now(),
        ]);

        return $plan->fresh();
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
