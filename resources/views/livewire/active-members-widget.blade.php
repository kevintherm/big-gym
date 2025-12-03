<?php

use Livewire\Volt\Component;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

new class extends Component {
    
    public $count = 0;
    public $diffLastWeek = 0;

    public function mount() {
        $this->count = User::members()->activeSubscriptions()->count();

        $currWeek = now()->startOfDay()->subWeek();
        $lastWeek = now()->startOfDay()->subWeeks(2);

        $currWeekCount = User::members()->activeSubscriptions()->whereHas('subscriptions', fn(Builder $query) => $query->where('start_at', '>=', $currWeek))->count();
        $lastWeekCount = User::members()->activeSubscriptions()->whereHas('subscriptions', fn(Builder $query) => $query->whereBetween('start_at', [$currWeek, $lastWeek]))->count();

        $this->diffLastWeek = $currWeekCount === 0 ? 0 : ($currWeekCount - $lastWeekCount) / $currWeekCount * 100;
    }

}; ?>

<div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Active Members</p>
            <p class="mt-2 text-3xl font-bold">{{ $count }}</p>
            <p
                class="mt-1 text-xs text-{{ $diffLastWeek < 0 ? 'red' : 'green' }}-600 dark:text-{{ $diffLastWeek < 0 ? 'red' : 'green'  }}-400">
                {{ $diffLastWeek < 0 ? '-' : '+' }}{{ $diffLastWeek }}% this week</p>
        </div>
        <div class="flex size-12 items-center justify-center rounded-lg bg-green-100 dark:bg-green-900">
            <svg class="size-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
    </div>
</div>