<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.auth')]
#[Title('Masuk — Pustanova')]
class Login extends Component
{
    #[Rule('required|email')]
    public string $email = '';

    #[Rule('required|min:6')]
    public string $password = '';

    public bool $remember = false;

    public function authenticate(): void
    {
        $this->validate();

        if (!Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            $this->addError('email', 'Email atau password salah.');
            return;
        }

        $user = Auth::user();

        // Cek apakah member diblokir
        if ($user->role === 'member' && $user->status === 'blocked') {
            Auth::logout();
            session()->invalidate();
            session()->regenerateToken();
            $this->addError('email', 'Akun Anda telah diblokir. Hubungi pustakawan.');
            return;
        }

        session()->regenerate();

        // Redirect berdasarkan role
        $this->redirect(
            $user->role === 'admin'
                ? route('admin.dashboard')
                : route('member.dashboard')
        );
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
