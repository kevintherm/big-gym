<?php

use Livewire\Volt\Component;
use App\Models\Order;

new class extends Component {

    public $count = 0;

    public $diffLastMonth = 0;

    public function mount()
    {
        if (!Auth::user()->isAdmin())
            return abort(403);

        $this->count = Order::where('status', \App\Enums\OrderStatus::Paid)->where('created_at', '>=', now()->startOfMonth())->sum('amount');

        $currMonth = now()->startOfDay()->subMonth();
        $lastMonth = now()->startOfDay()->subMonths(2);

        $currMonthCount = Order::where('created_at', '>=', $currMonth)->sum('amount');
        $lastMonthCount = Order::whereBetween('created_at', [$lastMonth, $currMonth])->sum('amount');

        $this->diffLastMonth = $lastMonthCount === 0 ? 100 :($currMonthCount - $lastMonthCount) / $lastMonthCount * 100;
    }

}; ?>

<div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Monthly Revenue</p>
            <p class="mt-2 text-3xl font-bold">Rp {{ number_format($count / 1000, 0) }}k</p>
            <p
                class="mt-1 text-xs text-{{ $diffLastMonth < 0 ? 'red' : 'green' }}-600 dark:text-{{ $diffLastMonth < 0 ? 'red' : 'green'  }}-400">
                {{ $diffLastMonth < 0 ? '-' : '+' }}{{ $diffLastMonth }}% from last month
            </p>
        </div>
        <div class="flex size-12 items-center justify-center rounded-lg bg-purple-100 dark:bg-purple-900">
            <svg class="size-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
    </div>
</div>