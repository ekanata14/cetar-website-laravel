<?php

namespace App\Actions\Subscription;

use App\DTOs\Subscription\ManualVerifyTransactionData;
use App\Enums\PlanType;
use App\Enums\SubscriptionStatus;
use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ManualVerifyTransactionAction
{
    public function execute(ManualVerifyTransactionData $data): Subscription
    {
        return DB::transaction(function () use ($data): Subscription {
            $plan = Plan::findOrFail($data->planId);

            $expiresAt = match ($plan->type) {
                PlanType::Monthly => now()->addMonth(),
                PlanType::Yearly => now()->addYear(),
            };

            return Subscription::create([
                'user_id' => $data->userId,
                'plan_id' => $data->planId,
                'status' => SubscriptionStatus::Active,
                'order_id' => 'CETAR-SUB-'.strtoupper(Str::random(8)),
                'payment_method' => $data->paymentMethod,
                'gross_amount' => $plan->price,
                'verified_at' => now(),
                'verified_by' => $data->adminId,
                'expires_at' => $expiresAt,
                'notes' => $data->notes ?: null,
            ]);
        });
    }
}
