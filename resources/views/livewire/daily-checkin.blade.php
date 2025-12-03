<?php

use App\Models\CheckIn;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;

new class extends Component {
    public bool $hasCheckedIn = false;
    public int $streak = 0;
    public int $monthlyCheckIns = 0;

    public function mount()
    {
        $user = Auth::user();
        $this->hasCheckedIn = $user->hasCheckedInToday();
        $this->streak = $user->getCheckInStreak();
        $this->monthlyCheckIns = $user->getMonthlyCheckIns();
    }

    public function checkIn()
    {
        $user = Auth::user();
        
        if ($this->hasCheckedIn) {
            return;
        }

        CheckIn::create([
            'user_id' => $user->id,
            'date' => today(),
        ]);

        $this->hasCheckedIn = true;
        $this->streak = $user->getCheckInStreak();
        $this->monthlyCheckIns = $user->getMonthlyCheckIns();

        $this->dispatch('check-in-success');
    }
}; ?>

<div class="bg-white dark:bg-neutral-900 rounded-lg border border-neutral-200 dark:border-neutral-800 p-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h3 class="text-lg font-semibold text-neutral-900 dark:text-white">{{ __('dashboard.daily_checkin') }}</h3>
            <p class="text-sm text-neutral-500 dark:text-neutral-400">{{ __('dashboard.mark_presence') }}</p>
        </div>
        <div class="text-2xl">🔥</div>
    </div>

    <div class="space-y-4">
        <!-- Check-in Stats -->
        <div class="grid grid-cols-2 gap-4">
            <div class="bg-neutral-50 dark:bg-neutral-800 rounded-lg p-4 text-center">
                <p class="text-2xl font-bold text-orange-600 dark:text-orange-400">{{ $streak }}</p>
                <p class="text-xs text-neutral-500 dark:text-neutral-400">{{ __('dashboard.days_streak') }}</p>
            </div>
            <div class="bg-neutral-50 dark:bg-neutral-800 rounded-lg p-4 text-center">
                <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $monthlyCheckIns }}</p>
                <p class="text-xs text-neutral-500 dark:text-neutral-400">{{ __('dashboard.this_month') }}</p>
            </div>
        </div>

        <!-- Check-in Button -->
        @if($hasCheckedIn)
            <div class="flex items-center justify-center p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg">
                <svg class="w-5 h-5 text-green-600 dark:text-green-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                <span class="text-green-700 dark:text-green-300 font-medium">{{ __('dashboard.checked_in_today') }}</span>
            </div>
        @else
            <flux:button wire:click="checkIn" variant="primary" class="w-full">
                {{ __('dashboard.checkin_now') }}
            </flux:button>
        @endif
    </div>
</div>

<script>
document.addEventListener('livewire:init', () => {
    Livewire.on('check-in-success', () => {
        // Show success notification
        if (typeof window !== 'undefined' && window.Notification && Notification.permission === 'granted') {
            new Notification('Check-in Successful! 💪', {
                body: 'Great job! Keep up the streak!',
                icon: '/favicon.ico'
            });
        }
    });
});
</script>