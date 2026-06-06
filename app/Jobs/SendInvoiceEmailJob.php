<?php

namespace App\Jobs;

use App\Mail\InvoiceMail;
use App\Models\InvoiceLog;
use App\Models\Subscription;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendInvoiceEmailJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly int $subscriptionId,
        public readonly string $invoiceType,
    ) {
        $this->onQueue('emails');
    }

    public function handle(): void
    {
        $subscription = Subscription::with(['user', 'plan'])->find($this->subscriptionId);

        if (! $subscription) {
            Log::error('SendInvoiceEmailJob: subscription not found', ['id' => $this->subscriptionId]);

            return;
        }

        $user = $subscription->user;

        $log = InvoiceLog::create([
            'subscription_id' => $subscription->id,
            'user_id' => $user->id,
            'invoice_number' => $subscription->invoice_number,
            'email_recipient' => $user->email,
            'email_status' => 'pending',
            'payload' => [
                'type' => $this->invoiceType,
                'plan_name' => $subscription->plan->name,
                'amount' => $subscription->plan->price,
                'invoice_number' => $subscription->invoice_number,
                'payment_url' => $subscription->doku_payment_url,
                'paid_at' => $subscription->paid_at?->toIso8601String(),
                'expires_at' => $subscription->expires_at?->toIso8601String(),
                'payment_channel' => $subscription->payment_channel,
                'amount_paid' => $subscription->amount_paid,
            ],
        ]);

        try {
            Mail::to($user->email)->send(new InvoiceMail($subscription, $this->invoiceType));

            $log->update([
                'email_status' => 'sent',
                'email_sent_at' => now(),
            ]);

            $subscription->update(['invoice_sent_at' => now()]);
        } catch (\Throwable $e) {
            $log->update(['email_status' => 'failed']);
            Log::error('SendInvoiceEmailJob: mail send failed', ['error' => $e->getMessage()]);
            throw $e;
        }
    }
}
