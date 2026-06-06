<?php

namespace App\Livewire\Admin;

use App\Actions\Admin\GetPackageGroupAnalytics;
use App\Models\Plan;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Analitik per Paket')]
class PackageGroupAnalytics extends Component
{
    #[Url(history: true)]
    public string $selectedPlanId = 'all';

    public array $analyticsData = [];

    public function mount(): void
    {
        $this->loadAnalytics();
    }

    public function updatedSelectedPlanId(): void
    {
        $this->loadAnalytics();
    }

    private function loadAnalytics(): void
    {
        $planId = $this->selectedPlanId !== 'all' ? (int) $this->selectedPlanId : null;
        $this->analyticsData = app(GetPackageGroupAnalytics::class)->execute($planId);
    }

    public function render(): View
    {
        $plans = Plan::active()->ordered()->get(['id', 'name', 'type']);

        return view('livewire.admin.package-group-analytics', [
            'plans' => $plans,
        ]);
    }
}
