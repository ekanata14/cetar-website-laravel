<?php

namespace App\Livewire\Learning;

use App\Actions\Learning\GetHasilPembelajaran;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Hasil Pembelajaran')]
class HasilPembelajaran extends Component
{
    public int $categoryId;

    public array $hasil = [];

    public function mount(int $categoryId): void
    {
        $this->categoryId = $categoryId;
        $this->hasil = app(GetHasilPembelajaran::class)->execute($categoryId, auth()->user());
    }

    public function render(): View
    {
        return view('livewire.learning.hasil-pembelajaran', [
            'hasil' => $this->hasil,
        ]);
    }
}
