<?php

namespace App\Livewire\Onboarding;

use App\Enums\SubscriptionStatus;
use App\Models\Subscription;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.onboarding')]
#[Title('Status Pembayaran')]
class PaymentStatus extends Component
{
    public string $status = 'success';

    public ?Subscription $subscription = null;

    public int $pollCount = 0;

    public bool $pollTimeout = false;

    public function mount(string $status = 'success'): void
    {
        $this->status = $status;

        // DOKU appends invoice_number or order_id as a query param on return
        $invoiceNumber = request()->query('invoice_number')
            ?? request()->query('order_id')
            ?? session('last_invoice_number');

        if ($invoiceNumber) {
            $this->subscription = Subscription::with(['plan', 'user'])
                ->where(function ($q) use ($invoiceNumber): void {
                    $q->where('invoice_number', $invoiceNumber)
                        ->orWhere('doku_order_id', $invoiceNumber);
                })
                ->where('user_id', auth()->id())
                ->first();
        }

        // Fall back to session subscription_id if no query param
        if (! $this->subscription) {
            $subscriptionId = session('onboarding_subscription_id');
            if ($subscriptionId) {
                $this->subscription = Subscription::with(['plan', 'user'])
                    ->where('id', $subscriptionId)
                    ->where('user_id', auth()->id())
                    ->first();
            }
        }

        if (! $this->subscription) {
            $this->redirect(route('onboarding.select-plan'), navigate: true);

            return;
        }

        // Persist for subsequent polling requests
        session(['last_invoice_number' => $this->subscription->invoice_number]);
    }

    #[On('check-payment-status')]
    public function checkPaymentStatus(): void
    {
        if (! $this->subscription || $this->pollTimeout) {
            return;
        }

        $this->pollCount++;

        if ($this->pollCount >= 10) {
            $this->pollTimeout = true;

            return;
        }

        $this->subscription->refresh();
    }

    public function goToDashboard(): void
    {
        session()->forget(['onboarding_subscription_id', 'onboarding_in_progress']);
        $this->redirect(route('user.dashboard'), navigate: true);
    }

    public function retryPayment(): void
    {
        if ($this->subscription?->doku_payment_url) {
            $this->redirect($this->subscription->doku_payment_url, navigate: false);
        }
    }

    public function chooseOtherPlan(): void
    {
        session()->forget(['onboarding_subscription_id', 'onboarding_in_progress']);
        $this->redirect(route('onboarding.select-plan'), navigate: true);
    }

    public function render(): View
    {
        $isActivated = $this->subscription?->status === SubscriptionStatus::Active;
        $isFailed = $this->status === 'failed'
            || $this->subscription?->status === SubscriptionStatus::Cancelled;

        return view('livewire.onboarding.payment-status', [
            'isActivated' => $isActivated,
            'isFailed' => $isFailed,
        ]);
    }
}
