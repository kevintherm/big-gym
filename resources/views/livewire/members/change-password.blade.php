<?php

use Livewire\Volt\Component;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Masmerise\Toaster\Toaster;

new class extends Component {
    public User $user;
    
    public $password;
    public $password_confirmation;

    public function mount(User $user)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $this->user = $user;
    }

    public function save()
    {
        $this->validate([
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $this->user->update([
            'password' => Hash::make($this->password),
        ]);

        Toaster::success('Password changed successfully.');
        
        return redirect()->route('members.edit', $this->user);
    }
}; ?>

<div class="mx-auto max-w-2xl space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold tracking-tight">Change Password</h1>
            <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">Change password for {{ $user->name }}.</p>
        </div>
        <flux:button href="{{ route('members.edit', $user) }}" variant="ghost">Back to Edit Member</flux:button>
    </div>

    <form wire:submit="save" class="space-y-6">
        <div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
            <div class="grid gap-6">
                <div>
                    <flux:input label="New Password" wire:model="password" type="password" required />
                </div>

                <div>
                    <flux:input label="Confirm Password" wire:model="password_confirmation" type="password" required />
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <flux:button href="{{ route('members.edit', $user) }}" variant="ghost">Cancel</flux:button>
            <flux:button type="submit" variant="primary">Update Password</flux:button>
        </div>
    </form>
</div>
