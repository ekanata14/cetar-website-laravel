<?php

namespace App\Livewire\Onboarding;

use App\Actions\Subscription\InitiatePaymentAction;
use App\DTOs\Subscription\InitiatePaymentData;
use App\Models\Plan;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Mary\Traits\Toast;

#[Layout('layouts.onboarding')]
#[Title('Pilih Paket')]
class SelectPlan extends Component
{
    use Toast;

    public ?int $selectedPlanId = null;

    public string $billingCycle = 'monthly';

    public bool $isProcessing = false;

    public function mount(): void
    {
        if (auth()->user()->activeSubscription()) {
            $this->redirect(route('user.dashboard'), navigate: true);
        }
    }

    public function selectAndProceed(int $planId): void
    {
        $this->isProcessing = true;
        $this->selectedPlanId = $planId;

        $plan = Plan::find($planId);

        if (! $plan || ! $plan->is_active) {
            $this->error('Paket tidak tersedia.');
            $this->isProcessing = false;

            return;
        }

        try {
            $dto = new InitiatePaymentData(user_id: auth()->id(), plan_id: $planId);
            $result = app(InitiatePaymentAction::class)->execute($dto);

            session(['onboarding_subscription_id' => $result['subscription']->id]);

            $this->redirect(route('onboarding.summary'), navigate: false);
        } catch (\Throwable $e) {
            report($e);
            $this->error('Terjadi kesalahan. Silakan coba lagi.');
            $this->isProcessing = false;
        }
    }

    public function skipForNow(): void
    {
        $this->redirect(route('user.dashboard'), navigate: true);
    }

    public function render(): View
    {
        $plans = Plan::where('is_active', true)->orderBy('order')->get();
        $hasTrialPlans = $plans->where('trial_days', '>', 0)->isNotEmpty();

        return view('livewire.onboarding.select-plan', [
            'plans' => $plans,
            'hasTrialPlans' => $hasTrialPlans,
        ]);
    }
}
