<?php

namespace App\Actions\Subscription;

use App\Enums\SubscriptionStatus;
use App\Models\Subscription;
use Illuminate\Support\Facades\DB;

class RejectTransactionAction
{
    public function execute(Subscription $subscription, string $notes): void
    {
        DB::transaction(function () use ($subscription, $notes): void {
            $fresh = Subscription::lockForUpdate()->findOrFail($subscription->id);

            if ($fresh->status !== SubscriptionStatus::Pending) {
                return;
            }

            $fresh->update([
                'status' => SubscriptionStatus::Cancelled,
                'notes' => $notes,
            ]);
        });
    }
}
