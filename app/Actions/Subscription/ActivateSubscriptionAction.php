<?php

namespace App\Actions\Subscription;

use App\Enums\PlanType;
use App\Enums\SubscriptionStatus;
use App\Models\Subscription;
use Illuminate\Support\Facades\DB;

class ActivateSubscriptionAction
{
    public function execute(Subscription $subscription): void
    {
        DB::transaction(function () use ($subscription): void {
            $fresh = Subscription::with('plan')
                ->lockForUpdate()
                ->findOrFail($subscription->id);

            // Early-return BEFORE setting expires_at — prevents double-activation on concurrent retries
            if ($fresh->status === SubscriptionStatus::Active) {
                return;
            }

            $expiresAt = match ($fresh->plan->type) {
                PlanType::Monthly => now()->addMonth(),
                PlanType::Yearly => now()->addYear(),
            };

            $fresh->update([
                'status' => SubscriptionStatus::Active,
                'expires_at' => $expiresAt,
            ]);
        });
    }
}
