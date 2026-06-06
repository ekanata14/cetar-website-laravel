<?php

namespace App\Livewire\Admin;

use App\Actions\Admin\ArchivePlan;
use App\Actions\Admin\CreatePlan;
use App\Actions\Admin\RestorePlan;
use App\Actions\Admin\UpdatePlan;
use App\DTOs\Plan\PlanData;
use App\Models\Plan;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

#[Layout('layouts.app')]
#[Title('Manajemen Paket & Harga')]
class PlanManager extends Component
{
    use Toast, WithPagination;

    #[Url(history: true)]
    public string $statusFilter = 'active';

    public bool $showCreateModal = false;

    public bool $showEditModal = false;

    public ?int $editingPlanId = null;

    public string $featureInput = '';

    public array $form = [
        'name' => '',
        'type' => 'monthly',
        'price' => 0,
        'description' => '',
        'features' => [],
        'trial_days' => 0,
        'highlight_label' => '',
        'is_highlighted' => false,
        'order' => 0,
    ];

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function addFeature(): void
    {
        $trimmed = trim($this->featureInput);
        if ($trimmed !== '') {
            $this->form['features'][] = $trimmed;
            $this->featureInput = '';
        }
    }

    public function removeFeature(int $index): void
    {
        array_splice($this->form['features'], $index, 1);
    }

    public function openCreateModal(): void
    {
        $this->form = [
            'name' => '',
            'type' => 'monthly',
            'price' => 0,
            'description' => '',
            'features' => [],
            'trial_days' => 0,
            'highlight_label' => '',
            'is_highlighted' => false,
            'order' => 0,
        ];
        $this->featureInput = '';
        $this->editingPlanId = null;
        $this->showCreateModal = true;
    }

    public function savePlan(): void
    {
        $this->validateForm();

        try {
            app(CreatePlan::class)->execute(
                new PlanData(
                    name: $this->form['name'],
                    type: $this->form['type'],
                    price: (int) $this->form['price'],
                    description: $this->form['description'] ?: null,
                    features: $this->form['features'],
                    trial_days: (int) $this->form['trial_days'],
                    highlight_label: $this->form['highlight_label'] ?: null,
                    is_highlighted: (bool) $this->form['is_highlighted'],
                    order: (int) $this->form['order'],
                ),
                auth()->id()
            );

            $this->showCreateModal = false;
            $this->success('Paket berhasil dibuat.');
        } catch (ValidationException $e) {
            $this->addError('form', collect($e->errors())->flatten()->first());
        }
    }

    public function openEditModal(int $planId): void
    {
        $plan = Plan::findOrFail($planId);

        $this->editingPlanId = $planId;
        $this->form = [
            'name' => $plan->name,
            'type' => $plan->type->value,
            'price' => $plan->price,
            'description' => $plan->description ?? '',
            'features' => $plan->features ?? [],
            'trial_days' => $plan->trial_days,
            'highlight_label' => $plan->highlight_label ?? '',
            'is_highlighted' => $plan->is_highlighted,
            'order' => $plan->order,
        ];
        $this->featureInput = '';
        $this->showEditModal = true;
    }

    public function updatePlan(): void
    {
        $this->validateForm();

        try {
            $plan = Plan::findOrFail($this->editingPlanId);

            app(UpdatePlan::class)->execute(
                $plan,
                new PlanData(
                    name: $this->form['name'],
                    type: $this->form['type'],
                    price: (int) $this->form['price'],
                    description: $this->form['description'] ?: null,
                    features: $this->form['features'],
                    trial_days: (int) $this->form['trial_days'],
                    highlight_label: $this->form['highlight_label'] ?: null,
                    is_highlighted: (bool) $this->form['is_highlighted'],
                    order: (int) $this->form['order'],
                ),
                auth()->id(),
                force: true,
            );

            $this->showEditModal = false;
            $this->success('Paket berhasil diperbarui.');
        } catch (ValidationException $e) {
            $this->addError('form', collect($e->errors())->flatten()->first());
        }
    }

    public function archivePlan(int $planId): void
    {
        try {
            $plan = Plan::findOrFail($planId);
            app(ArchivePlan::class)->execute($plan, auth()->id());
            $this->success('Paket berhasil diarsipkan.');
        } catch (ValidationException $e) {
            $this->error(collect($e->errors())->flatten()->first());
        }
    }

    public function restorePlan(int $planId): void
    {
        $plan = Plan::findOrFail($planId);
        app(RestorePlan::class)->execute($plan, auth()->id());
        $this->success('Paket berhasil dipulihkan.');
    }

    private function validateForm(): void
    {
        $this->validate([
            'form.name' => 'required|string|min:2|max:255',
            'form.type' => 'required|in:monthly,yearly',
            'form.price' => 'required|integer|min:0',
        ], [
            'form.name.required' => 'Nama paket wajib diisi.',
            'form.price.min' => 'Harga tidak boleh negatif.',
        ]);
    }

    public function render(): View
    {
        $query = Plan::withCount(['categories', 'subscriptions'])
            ->ordered();

        if ($this->statusFilter === 'active') {
            $query->where('is_active', true);
        } elseif ($this->statusFilter === 'archived') {
            $query->where('is_active', false);
        }

        $plans = $query->paginate(10);

        return view('livewire.admin.plan-manager', [
            'plans' => $plans,
        ]);
    }
}
