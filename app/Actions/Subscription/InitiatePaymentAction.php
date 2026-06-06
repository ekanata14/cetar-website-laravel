<?php

namespace App\Actions\Subscription;

use App\DTOs\Subscription\InitiatePaymentData;
use App\Enums\SubscriptionStatus;
use App\Models\Subscription;

class InitiatePaymentAction
{
    public function execute(InitiatePaymentData $data): Subscription
    {
        Subscription::where('user_id', $data->user_id)
            ->where('plan_id', $data->plan_id)
            ->where('status', SubscriptionStatus::Pending)
            ->update(['status' => SubscriptionStatus::Cancelled]);

        return Subscription::create([
            'user_id' => $data->user_id,
            'plan_id' => $data->plan_id,
            'status' => SubscriptionStatus::Pending,
            'expires_at' => null,
        ]);
    }
}
