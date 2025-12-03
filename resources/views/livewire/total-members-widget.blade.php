<?php

use Livewire\Volt\Component;
use App\Models\User;
use Carbon\Carbon;

new class extends Component {
    
    public $count = 0;
    public $diffLastMonth = 0;

    public function mount() {
        $this->count = User::where('role', User::ROLE_PUBLIC)->count();
        
        $currMonth = now()->startOfDay()->subMonth();
        $lastMonth = now()->startOfDay()->subMonths(2);

        $currMonthCount = User::where('role', User::ROLE_PUBLIC)->where('created_at', '>=', $currMonth)->count();
        $lastMonthCount = User::where('role', User::ROLE_PUBLIC)
            ->whereBetween('created_at', [$lastMonth, $currMonth])
            ->count();

        $this->diffLastMonth = $lastMonthCount === 0 ? 100 :($currMonthCount - $lastMonthCount) / $lastMonthCount * 100;
    }

}; ?>

<div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Total Members</p>
            <p class="mt-2 text-3xl font-bold">{{ $count }}</p>
            <p
                class="mt-1 text-xs text-{{ $diffLastMonth < 0 ? 'red' : 'green' }}-600 dark:text-{{ $diffLastMonth < 0 ? 'red' : 'green'  }}-400">
                {{ $diffLastMonth < 0 ? '-' : '+' }}{{ $diffLastMonth }}% from last month</p>
        </div>
        <div class="flex size-12 items-center justify-center rounded-lg bg-blue-100 dark:bg-blue-900">
            <flux:icon icon="users" class="size-6 text-blue-600 dark:text-blue-400" />
        </div>
    </div>
</div>