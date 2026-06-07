<?php

namespace App\Livewire\Member;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.member')]
#[Title('Profil Saya — Pustanova')]
class ProfileEdit extends Component
{
    // ── Profile fields ──
    #[Rule('required|string|max:100')]
    public string $name = '';

    #[Rule('required|email|max:150')]
    public string $email = '';

    #[Rule('nullable|string|max:20')]
    public string $phone = '';

    #[Rule('nullable|string|max:255')]
    public string $address = '';

    // ── Password fields (separate form) ──
    #[Rule('nullable|string|min:8')]
    public string $currentPassword = '';

    #[Rule('nullable|string|min:8|same:passwordConfirmation')]
    public string $newPassword = '';

    #[Rule('nullable|string|min:8')]
    public string $passwordConfirmation = '';

    // ── Flash ──
    public ?string $profileFlash   = null;
    public ?string $passwordFlash  = null;
    public ?string $passwordError  = null;
    public string  $flashType      = 'success';

    public function mount(): void
    {
        $user = auth()->user();
        $this->name    = $user->name;
        $this->email   = $user->email;
        $this->phone   = $user->phone ?? '';
        $this->address = $user->address ?? '';
    }

    // ── Save profile ──
    public function saveProfile(): void
    {
        $this->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:150|unique:users,email,' . auth()->id(),
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
        ]);

        auth()->user()->update([
            'name'    => trim($this->name),
            'email'   => trim($this->email),
            'phone'   => $this->phone !== '' ? trim($this->phone) : null,
            'address' => $this->address !== '' ? trim($this->address) : null,
        ]);

        $this->profileFlash = 'Profil berhasil diperbarui.';
    }

    // ── Change password ──
    public function changePassword(): void
    {
        $this->passwordFlash = null;
        $this->passwordError = null;

        if (!Hash::check($this->currentPassword, auth()->user()->password)) {
            $this->passwordError = 'Kata sandi saat ini tidak sesuai.';
            return;
        }

        $this->validate([
            'newPassword'         => 'required|string|min:8|same:passwordConfirmation',
            'passwordConfirmation' => 'required|string|min:8',
        ]);

        auth()->user()->update([
            'password' => Hash::make($this->newPassword),
        ]);

        $this->currentPassword      = '';
        $this->newPassword          = '';
        $this->passwordConfirmation = '';
        $this->passwordFlash        = 'Kata sandi berhasil diubah.';
    }

    public function render()
    {
        return view('livewire.member.profile-edit');
    }
}
