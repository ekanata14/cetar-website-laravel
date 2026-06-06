<?php

namespace App\Actions\Subscription;

use App\Enums\PlanType;
use App\Enums\SubscriptionStatus;
use App\Models\Subscription;
use Illuminate\Support\Facades\DB;

class VerifyTransactionAction
{
    public function execute(Subscription $subscription, int $adminId): void
    {
        DB::transaction(function () use ($subscription, $adminId): void {
            $fresh = Subscription::with('plan')
                ->lockForUpdate()
                ->findOrFail($subscription->id);

            if ($fresh->status === SubscriptionStatus::Active) {
                return;
            }

            $expiresAt = match ($fresh->plan->type) {
                PlanType::Monthly => now()->addMonth(),
                PlanType::Yearly => now()->addYear(),
            };

            $fresh->update([
                'status' => SubscriptionStatus::Active,
                'verified_at' => now(),
                'verified_by' => $adminId,
                'expires_at' => $expiresAt,
            ]);
        });
    }
}
