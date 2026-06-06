<?php

namespace App\Actions\Subscription;

use App\Enums\PlanType;
use App\Enums\SubscriptionStatus;
use App\Jobs\SendInvoiceEmailJob;
use App\Models\Subscription;
use App\Notifications\SubscriptionActivatedNotification;
use Illuminate\Support\Facades\DB;

class ActivateSubscriptionAction
{
    public function execute(Subscription $subscription, array $webhookPayload = []): void
    {
        DB::transaction(function () use ($subscription, $webhookPayload): void {
            $fresh = Subscription::with('plan', 'user')
                ->lockForUpdate()
                ->findOrFail($subscription->id);

            if ($fresh->status === SubscriptionStatus::Active) {
                return;
            }

            $expiresAt = match ($fresh->plan->type) {
                PlanType::Monthly => now()->addMonth(),
                PlanType::Yearly => now()->addYear(),
            };

            $updateData = [
                'status' => SubscriptionStatus::Active,
                'expires_at' => $expiresAt,
                'paid_at' => now(),
            ];

            if (! empty($webhookPayload)) {
                $updateData['doku_notification_payload'] = $webhookPayload;
                $updateData['payment_channel'] = $webhookPayload['payment']['channel'] ?? null;
                $updateData['amount_paid'] = $webhookPayload['order']['amount'] ?? null;
            }

            $fresh->update($updateData);

            SendInvoiceEmailJob::dispatch($fresh->id, 'paid')->onQueue('emails');

            $fresh->user->notify(new SubscriptionActivatedNotification($fresh));
        });
    }
}
