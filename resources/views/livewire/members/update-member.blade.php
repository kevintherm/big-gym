<?php

use Livewire\Volt\Component;
use App\Models\User;
use App\Models\Subscription;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Masmerise\Toaster\Toaster;

new class extends Component {
    public User $user;
    
    // User fields
    public $name;
    public $email;
    public $phone;
    public $gender;
    public $address;
    public $birthday;

    // Subscription fields
    public $membership_type;
    public $subscription_start;
    public $subscription_end;

    public function mount(User $user)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $this->user = $user;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone = $user->phone;
        $this->gender = $user->gender;
        $this->address = $user->address;
        $this->birthday = $user->birthday ? $user->birthday->format('Y-m-d') : null;

        $activeSub = $user->activeSubscriptions()->first();
        if ($activeSub) {
            $this->membership_type = $activeSub->membership;
            $this->subscription_start = $activeSub->start_at->format('Y-m-d');
            $this->subscription_end = $activeSub->expired_at->format('Y-m-d');
        }
    }

    public function save()
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($this->user->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'gender' => ['nullable', 'string', 'in:Pria,Wanita'],
            'address' => ['nullable', 'string'],
            'birthday' => ['nullable', 'date'],
            'membership_type' => ['nullable', 'string', Rule::in([Subscription::MEMBER_VISIT, Subscription::MEMBER_STUDENT, Subscription::MEMBER_REGULAR])],
            'subscription_start' => ['nullable', 'required_with:membership_type', 'date'],
            'subscription_end' => ['nullable', 'required_with:membership_type', 'date', 'after:subscription_start'],
        ]);

        $this->user->update([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'gender' => $this->gender,
            'address' => $this->address,
            'birthday' => $this->birthday,
        ]);

        // Handle Subscription
        if ($this->membership_type) {
            // Check if there's an existing active subscription to update, or create new
            $activeSub = $this->user->activeSubscriptions()->first();
            
            if ($activeSub) {
                $activeSub->update([
                    'membership' => $this->membership_type,
                    'start_at' => $this->subscription_start,
                    'expired_at' => $this->subscription_end,
                ]);
            } else {
                // Create new subscription
                $this->user->subscriptions()->create([
                    'membership' => $this->membership_type,
                    'start_at' => $this->subscription_start,
                    'expired_at' => $this->subscription_end,
                ]);
            }
        } else {
            $this->user->subscriptions()->delete();
        }

        Toaster::success('Member updated successfully.');
        
        return redirect()->route('members.index');
    }
}; ?>

<div class="mx-auto max-w-2xl space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold tracking-tight">Edit Member</h1>
            <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">Update member details and subscription.</p>
        </div>
        <div class="flex gap-2">
            <flux:button href="{{ route('members.password', $user) }}" variant="subtle">Change Password</flux:button>
            <flux:button href="{{ route('members.index') }}" variant="ghost">Back to Members</flux:button>
        </div>
    </div>

    <form wire:submit="save" class="space-y-6">
        <!-- Personal Information -->
        <div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
            <h2 class="mb-4 text-lg font-semibold">Personal Information</h2>
            <div class="grid gap-6 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <flux:input label="Full Name" wire:model="name" type="text" required />
                </div>
                
                <div class="sm:col-span-2">
                    <flux:input label="Email Address" wire:model="email" type="email" required />
                </div>

                <div>
                    <flux:input label="Phone Number" wire:model="phone" type="tel" />
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-neutral-900 dark:text-neutral-200">Gender</label>
                    <select wire:model="gender" class="block w-full rounded-lg border-neutral-200 bg-white px-3 py-2 text-sm placeholder-neutral-400 focus:border-neutral-400 focus:ring-0 dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-200 dark:focus:border-neutral-500">
                        <option value="">Select gender</option>
                        <option value="Pria">Male</option>
                        <option value="Wanita">Female</option>
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <flux:textarea label="Address" wire:model="address" rows="3" />
                </div>

                <div>
                    <flux:input label="Birthday" wire:model="birthday" type="date" />
                </div>
            </div>
        </div>

        <!-- Subscription Information -->
        <div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
            <h2 class="mb-4 text-lg font-semibold">Subscription Details</h2>
            <div class="grid gap-6 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="mb-2 block text-sm font-medium text-neutral-900 dark:text-neutral-200">Membership Type</label>
                    <select wire:model.change="membership_type" class="block w-full rounded-lg border-neutral-200 bg-white px-3 py-2 text-sm placeholder-neutral-400 focus:border-neutral-400 focus:ring-0 dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-200 dark:focus:border-neutral-500">
                        <option value="">No Active Membership</option>
                        <option value="{{ Subscription::MEMBER_VISIT }}">Visit</option>
                        <option value="{{ Subscription::MEMBER_STUDENT }}">Student</option>
                        <option value="{{ Subscription::MEMBER_REGULAR }}">Regular</option>
                    </select>
                </div>

                @if($membership_type)
                    <div>
                        <flux:input label="Start Date" wire:model="subscription_start" type="date" />
                    </div>

                    <div>
                        <flux:input label="Expiration Date" wire:model="subscription_end" type="date" />
                    </div>
                @endif
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <flux:button href="{{ route('members.index') }}" variant="ghost">Cancel</flux:button>
            <flux:button type="submit" variant="primary">Save Changes</flux:button>
        </div>
    </form>
</div>
