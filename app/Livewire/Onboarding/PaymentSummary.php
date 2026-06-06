<?php

namespace App\Livewire\Onboarding;

use App\Actions\Subscription\BuildPaymentSummaryAction;
use App\Jobs\SendInvoiceEmailJob;
use App\Models\Subscription;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.onboarding')]
#[Title('Ringkasan Pembayaran')]
class PaymentSummary extends Component
{
    public array $summary = [];

    public ?Subscription $subscription = null;

    public bool $agreedToTerms = false;

    public bool $isProcessing = false;

    public function mount(): void
    {
        $subscriptionId = session('onboarding_subscription_id');

        if (! $subscriptionId) {
            $this->redirect(route('onboarding.select-plan'), navigate: true);

            return;
        }

        $this->subscription = Subscription::with(['user', 'plan'])
            ->where('id', $subscriptionId)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $this->summary = app(BuildPaymentSummaryAction::class)->execute($this->subscription->id);
    }

    public function proceedToPayment(): void
    {
        $this->validate(['agreedToTerms' => 'accepted']);

        if ($this->isProcessing) {
            return;
        }

        $this->isProcessing = true;

        try {
            SendInvoiceEmailJob::dispatch($this->subscription->id, 'pending')->onQueue('emails');

            $this->redirect($this->subscription->doku_payment_url, navigate: false);
        } catch (\Exception $e) {
            $this->isProcessing = false;
            $this->addError('payment', 'Gagal memulai pembayaran. Silakan coba lagi.');
            Log::error('DOKU redirect failed', [
                'subscription_id' => $this->subscription->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function changePackage(): void
    {
        session()->forget('onboarding_subscription_id');
        $this->redirect(route('onboarding.select-plan'), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.onboarding.payment-summary');
    }
}
