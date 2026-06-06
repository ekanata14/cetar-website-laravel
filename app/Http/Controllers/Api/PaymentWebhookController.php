<?php

namespace App\Http\Controllers\Api;

use App\Actions\Subscription\ActivateSubscriptionAction;
use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentWebhookController extends Controller
{
    public function handle(Request $request): JsonResponse
    {
        // 1. Verify HMAC-SHA256 signature to authenticate the gateway callback
        $signature = $request->header('X-Callback-Signature', '');
        $secret = config('services.payment.webhook_secret', '');
        $expected = hash_hmac('sha256', $request->getContent(), $secret);

        if (! hash_equals($expected, $signature)) {
            return response()->json(['error' => 'Invalid signature'], 401);
        }

        // 2. Resolve the subscription from the payload
        $subscriptionId = $request->input('subscription_id');
        $subscription = Subscription::with('plan')->find($subscriptionId);

        if (! $subscription) {
            return response()->json(['error' => 'Subscription not found'], 404);
        }

        // 3. Activate — idempotency and race-condition safety is inside the action
        try {
            app(ActivateSubscriptionAction::class)->execute($subscription);

            return response()->json(['status' => 'ok']);
        } catch (\Throwable $e) {
            // Return 500 so the payment gateway will retry the webhook delivery
            report($e);

            return response()->json(['error' => 'Internal error'], 500);
        }
    }
}
