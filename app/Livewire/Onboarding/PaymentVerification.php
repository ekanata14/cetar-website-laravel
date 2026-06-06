<?php

namespace App\Livewire\Onboarding;

use App\Actions\Subscription\ActivateSubscriptionAction;
use App\Enums\SubscriptionStatus;
use App\Models\Subscription;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Verifikasi Pembayaran')]
class PaymentVerification extends Component
{
    public Subscription $subscription;

    public function mount(Subscription $subscription): void
    {
        abort_if($subscription->user_id !== auth()->id(), 403);

        if ($subscription->status === SubscriptionStatus::Active) {
            $this->redirect(route('user.dashboard'), navigate: true);

            return;
        }

        $this->subscription = $subscription->load('plan');
    }

    public function confirm(): void
    {
        app(ActivateSubscriptionAction::class)->execute($this->subscription);

        $this->redirect(route('user.dashboard'), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.onboarding.payment-verification');
    }
}
