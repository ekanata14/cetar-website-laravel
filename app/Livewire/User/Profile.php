<?php

namespace App\Livewire\User;

use App\Actions\User\UpdateUserAction;
use App\DTOs\User\UserData;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Mary\Traits\Toast;

#[Layout('layouts.app')]
#[Title('Profil Saya')]
class Profile extends Component
{
    use Toast, WithFileUploads;

    public string $name = '';

    public string $email = '';

    public mixed $photo = null;

    public function mount(): void
    {
        $this->name = auth()->user()->name;
        $this->email = auth()->user()->email;
    }

    public function save(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.auth()->id(),
            'photo' => 'nullable|image|max:2048',
        ]);

        app(UpdateUserAction::class)->execute(
            auth()->user(),
            new UserData(
                name: $this->name,
                email: $this->email,
                role: auth()->user()->role->value,
                profile_photo: $this->photo,
            )
        );

        $this->photo = null;
        $this->success('Profil berhasil diperbarui.');
    }

    public function render(): View
    {
        return view('livewire.user.profile');
    }
}
