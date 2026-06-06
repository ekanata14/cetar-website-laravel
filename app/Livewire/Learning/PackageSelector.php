<?php

namespace App\Livewire\Learning;

use App\Actions\Learning\GetAvailablePackages;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Pilih Paket Belajar')]
class PackageSelector extends Component
{
    public string $search = '';

    private Collection $allPackages;

    public function mount(): void
    {
        $this->allPackages = app(GetAvailablePackages::class)->execute(auth()->user());
    }

    public function selectPackage(int $categoryId): void
    {
        $this->redirect(route('learning.roadmap', $categoryId), navigate: true);
    }

    public function render(): View
    {
        $this->allPackages ??= app(GetAvailablePackages::class)->execute(auth()->user());

        $packages = $this->search
            ? $this->allPackages->filter(
                fn ($c) => str_contains(strtolower($c->name), strtolower($this->search))
                    || str_contains(strtolower((string) $c->description), strtolower($this->search))
            )->values()
            : $this->allPackages;

        return view('livewire.learning.package-selector', ['packages' => $packages]);
    }
}
