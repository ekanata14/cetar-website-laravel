<?php

namespace App\Livewire\Auth;

use App\Actions\Auth\RegisterUserAction;
use App\DTOs\Auth\RegisterData;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Mary\Traits\Toast;

#[Layout('layouts.guest')]
#[Title('Register Page')]
class Register extends Component
{
    use Toast;

    #[Validate('required|min:3|max:255')]
    public string $name = '';

    #[Validate('required|email|unique:users,email')]
    public string $email = '';

    #[Validate('required|min:8|confirmed')]
    public string $password = '';

    #[Validate('required')]
    public string $password_confirmation = '';

    public function register(RegisterUserAction $action)
    {
        $this->validate();

        // Bungkus data ke DTO
        $data = new RegisterData(
            name: $this->name,
            email: $this->email,
            password: $this->password
        );

        // Eksekusi Action
        $action->execute($data);

        return $this->redirect(route('verification.notice'), navigate: true);
    }

    public function render()
    {
        return view('livewire.auth.register');
    }
}
