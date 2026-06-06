<?php

namespace App\Actions\Subscription;

use App\Models\Subscription;

class BuildPaymentSummaryAction
{
    public function execute(int $subscriptionId): array
    {
        $subscription = Subscription::with(['user', 'plan'])->findOrFail($subscriptionId);

        $plan = $subscription->plan;
        $user = $subscription->user;

        return [
            'subscription_id' => $subscription->id,
            'invoice_number' => $subscription->invoice_number,
            'doku_payment_url' => $subscription->doku_payment_url,
            'plan_name' => $plan->name,
            'plan_type' => $plan->type->value,
            'plan_features' => $plan->features ?? [],
            'amount' => $plan->price,
            'amount_formatted' => 'Rp '.number_format($plan->price, 0, ',', '.'),
            'user_name' => $user->name,
            'user_email' => $user->email,
            'payment_due_at' => now()->addMinutes(60)->toIso8601String(),
        ];
    }
}
