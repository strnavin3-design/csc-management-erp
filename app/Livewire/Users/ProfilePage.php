<?php

namespace App\Livewire\Users;

use App\Services\AuditService;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('My Profile')]
class ProfilePage extends Component
{
    public string $name = '';
    public string $phone = '';
    public string $current_password = '';
    public string $new_password = '';
    public string $new_password_confirmation = '';

    public function mount(): void
    {
        $u = auth()->user();
        $this->name = $u->name;
        $this->phone = (string) $u->phone;
    }

    public function updateProfile(): void
    {
        $data = $this->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:25'],
        ]);

        auth()->user()->update($data);
        AuditService::log('updated', 'profile', 'Updated personal profile information', auth()->user());
        session()->flash('toast_success', 'Profile updated successfully.');
    }

    public function updatePassword(): void
    {
        $this->validate([
            'current_password' => ['required', 'current_password'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        auth()->user()->update(['password' => Hash::make($this->new_password)]);
        $this->reset(['current_password', 'new_password', 'new_password_confirmation']);
        AuditService::log('updated', 'profile', 'Changed account password', auth()->user());
        session()->flash('toast_success', 'Password changed successfully.');
    }

    public function render()
    {
        return view('livewire.users.profile-page', ['user' => auth()->user()]);
    }
}
