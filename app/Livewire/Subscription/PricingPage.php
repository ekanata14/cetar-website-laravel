<?php

namespace App\Livewire\Subscription;

use App\Actions\Subscription\InitiatePaymentAction;
use App\DTOs\Subscription\InitiatePaymentData;
use App\Models\Plan;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Mary\Traits\Toast;

#[Layout('layouts.app')]
#[Title('Pilih Paket')]
class PricingPage extends Component
{
    use Toast;

    public bool $isProcessing = false;

    public function initiate(int $planId): void
    {
        $this->isProcessing = true;

        $plan = Plan::findOrFail($planId);

        if (! $plan->is_active) {
            $this->error('Plan tidak tersedia.');
            $this->isProcessing = false;

            return;
        }

        $dto = new InitiatePaymentData(
            user_id: auth()->id(),
            plan_id: $planId,
        );

        $subscription = app(InitiatePaymentAction::class)->execute($dto);

        $this->redirect(route('onboarding.payment', $subscription), navigate: true);
    }

    public function render(): View
    {
        $plans = Plan::where('is_active', true)->orderBy('type')->get();
        $currentSubscription = auth()->user()->activeSubscription();

        return view('livewire.subscription.pricing-page', [
            'plans' => $plans,
            'currentSubscription' => $currentSubscription,
        ]);
    }
}
