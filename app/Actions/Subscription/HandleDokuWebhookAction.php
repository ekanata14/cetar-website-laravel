<?php

namespace App\Actions\Subscription;

use App\Enums\SubscriptionStatus;
use App\Models\Subscription;
use App\Services\DokuPaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class HandleDokuWebhookAction
{
    public function __construct(
        private readonly DokuPaymentService $doku,
        private readonly ActivateSubscriptionAction $activateSubscription,
    ) {}

    public function execute(Request $request): int
    {
        if (! $this->doku->verifyWebhookSignature($request)) {
            Log::warning('DOKU webhook signature mismatch', ['headers' => $request->headers->all()]);

            return 400;
        }

        $payload = $request->all();
        $orderId = $payload['order']['invoice_number'] ?? $payload['transaction']['original_request_id'] ?? null;

        $subscription = Subscription::where('invoice_number', $orderId)
            ->orWhere('doku_order_id', $orderId)
            ->with(['plan', 'user'])
            ->first();

        if (! $subscription) {
            Log::error('DOKU webhook: subscription not found', ['order_id' => $orderId]);

            return 200;
        }

        $transactionStatus = strtoupper($payload['transaction']['status'] ?? '');

        match (true) {
            $transactionStatus === 'SUCCESS' => $this->activateSubscription->execute($subscription, $payload),
            in_array($transactionStatus, ['FAILED', 'EXPIRED']) => $this->cancelSubscription($subscription, $payload),
            default => Log::info('DOKU webhook: unhandled status', ['status' => $transactionStatus, 'order_id' => $orderId]),
        };

        return 200;
    }

    private function cancelSubscription(Subscription $subscription, array $payload): void
    {
        if ($subscription->status === SubscriptionStatus::Active) {
            return;
        }

        $subscription->update([
            'status' => SubscriptionStatus::Cancelled,
            'doku_notification_payload' => $payload,
            'notes' => 'Payment '.strtolower($payload['transaction']['status'] ?? 'failed').' via DOKU',
        ]);
    }
}
