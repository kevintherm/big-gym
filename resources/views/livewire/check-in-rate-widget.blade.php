<?php

use Livewire\Volt\Component;
use App\Models\CheckIn;

new class extends Component {

    public $count = 0;
    public $diffYesterday = 0;

    public function mount()
    {
        $this->count = CheckIn::whereToday('date')->count();

        $yesterdayCount = CheckIn::whereBeforeToday('date')->count();

        $this->diffYesterday = $yesterdayCount == 0 ? 100 : ($yesterdayCount - $this->count) / $yesterdayCount * 100;
    }

}; ?>

<div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Today's Visit</p>
            <p class="mt-2 text-3xl font-bold">{{ $count }}</p>
            <p
                class="mt-1 text-xs text-{{ $diffYesterday < 0 ? 'red' : 'green' }}-600 dark:text-{{ $diffYesterday < 0 ? 'red' : 'green'  }}-400">
                {{ $diffYesterday < 0 ? '-' : '+' }}{{ $diffYesterday }}% from yesterday
            </p>
        </div>
        <div class="flex size-12 items-center justify-center rounded-lg bg-orange-100 dark:bg-orange-900">
            <flux:icon icon="arrow-right-end-on-rectangle" class="size-6 text-orange-600 dark:text-orange-400" />
        </div>
    </div>
</div>