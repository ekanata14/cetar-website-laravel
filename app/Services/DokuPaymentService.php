<?php

namespace App\Services;

use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class DokuPaymentService
{
    public function generateRequestId(): string
    {
        return (string) Str::uuid();
    }

    public function generateTimestamp(): string
    {
        return now()->utc()->format('Y-m-d\TH:i:s\Z');
    }

    public function generateSignature(
        string $clientId,
        string $requestId,
        string $requestTimestamp,
        string $requestTarget,
        string $secretKey,
        ?string $requestBody = null
    ): string {
        $components = "Client-Id:{$clientId}\n"
            ."Request-Id:{$requestId}\n"
            ."Request-Timestamp:{$requestTimestamp}\n"
            ."Request-Target:{$requestTarget}";

        if (! empty($requestBody)) {
            $digest = 'Digest:'.base64_encode(hash('sha256', $requestBody, true));
            $components .= "\n".$digest;
        }

        return base64_encode(hash_hmac('sha256', $components, $secretKey, true));
    }

    public function createCheckoutOrder(Subscription $subscription): array
    {
        $clientId = config('services.doku.client_id');
        $secretKey = config('services.doku.secret_key');
        $requestId = $this->generateRequestId();
        $requestTimestamp = $this->generateTimestamp();
        $requestTarget = '/checkout/v1/payment';

        $body = [
            'order' => [
                'amount' => (int) $subscription->plan->price,
                'invoice_number' => $subscription->invoice_number,
                'currency' => 'IDR',
                'callback_url' => config('services.doku.notify_url'),
                'auto_redirect' => false,
            ],
            'payment' => [
                'payment_due_date' => 60,
            ],
            'customer' => [
                'name' => $subscription->user->name,
                'email' => $subscription->user->email,
            ],
            'line_items' => [
                [
                    'name' => $subscription->plan->name,
                    'price' => (int) $subscription->plan->price,
                    'quantity' => 1,
                ],
            ],
        ];

        $bodyJson = json_encode($body);

        $signature = $this->generateSignature(
            $clientId,
            $requestId,
            $requestTimestamp,
            $requestTarget,
            $secretKey,
            $bodyJson,
        );

        $response = Http::withHeaders([
            'Client-Id' => $clientId,
            'Request-Id' => $requestId,
            'Request-Timestamp' => $requestTimestamp,
            'Signature' => 'HMACSHA256='.$signature,
        ])->withBody($bodyJson, 'application/json')
            ->post(config('services.doku.base_url').$requestTarget);

        if ($response->failed()) {
            throw new \RuntimeException('DOKU createOrder failed: '.$response->body());
        }

        return $response->json();
    }

    public function verifyWebhookSignature(Request $request): bool
    {
        $clientId = $request->header('Client-Id', '');
        $requestId = $request->header('Request-Id', '');
        $requestTimestamp = $request->header('Request-Timestamp', '');
        $incomingSignature = $request->header('Signature', '');

        if (! $clientId || ! $requestId || ! $requestTimestamp || ! $incomingSignature) {
            return false;
        }

        $incomingSignature = preg_replace('/^HMACSHA256=/i', '', $incomingSignature);

        $requestTarget = parse_url($request->getRequestUri(), PHP_URL_PATH);
        $rawBody = $request->getContent();

        $expected = $this->generateSignature(
            $clientId,
            $requestId,
            $requestTimestamp,
            $requestTarget,
            config('services.doku.secret_key'),
            $rawBody,
        );

        return hash_equals($expected, $incomingSignature);
    }
}
