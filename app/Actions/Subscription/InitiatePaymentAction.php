<?php

namespace App\Actions\Subscription;

use App\DTOs\Subscription\InitiatePaymentData;
use App\Enums\SubscriptionStatus;
use App\Models\Plan;
use App\Models\Subscription;
use App\Services\DokuPaymentService;
use Illuminate\Support\Facades\DB;

class InitiatePaymentAction
{
    public function __construct(private readonly DokuPaymentService $doku) {}

    public function execute(InitiatePaymentData $data): array
    {
        $plan = Plan::findOrFail($data->plan_id);

        if (! $plan->is_active) {
            throw new \RuntimeException('Paket tidak tersedia.');
        }

        Subscription::where('user_id', $data->user_id)
            ->where('status', SubscriptionStatus::Pending)
            ->update(['status' => SubscriptionStatus::Cancelled]);

        $subscription = DB::transaction(function () use ($data, $plan): Subscription {
            $subscription = Subscription::create([
                'user_id' => $data->user_id,
                'plan_id' => $data->plan_id,
                'status' => SubscriptionStatus::Pending,
                'expires_at' => null,
                'invoice_number' => Subscription::generateInvoiceNumber(),
                'gross_amount' => $plan->price,
            ]);

            $subscription->load(['user', 'plan']);

            $result = $this->doku->createCheckoutOrder($subscription);

            $paymentUrl = $result['response']['payment']['url'] ?? null;

            $subscription->update([
                'doku_order_id' => $result['response']['order']['invoice_number'] ?? $subscription->invoice_number,
                'doku_payment_url' => $paymentUrl,
                'doku_session_id' => $result['response']['order']['session_id'] ?? null,
            ]);

            return $subscription;
        });

        return [
            'subscription' => $subscription,
            'payment_url' => $subscription->doku_payment_url,
        ];
    }
}
