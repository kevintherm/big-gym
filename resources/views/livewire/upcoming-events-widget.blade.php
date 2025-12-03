<?php

use Livewire\Volt\Component;
use App\Models\Event;

new class extends Component {
    public function with()
    {
        $query = Event::query()->orderBy('start_at', 'asc')->where('is_public', true);

        return [
            'events' => $query->get(),
        ];
    }
}; ?>

<div class="rounded-lg border border-neutral-200 bg-white dark:border-neutral-700 dark:bg-neutral-900">
    <div class="border-b border-neutral-200 p-6 dark:border-neutral-700">
        <h3 class="text-lg font-semibold">{{ __('dashboard.upcoming_events') }}</h3>
        <p class="text-sm text-neutral-600 dark:text-neutral-400">{{ __('dashboard.events_description') }}</p>
    </div>

    <div class="divide-y divide-neutral-200 dark:divide-neutral-700">
        @forelse($events as $event)
            <div class="flex items-center justify-between p-6 hover:bg-neutral-50 dark:hover:bg-neutral-800 gap-4">
                <div class="flex items-center gap-6">
                    @if ($event->image)
                        <img src="{{ url($event->image) }}" alt="{{ $event->name }}" class="w-12 h-12 object-cover rounded-lg">
                    @else
                        <div class="flex size-12 items-center justify-center rounded-lg bg-orange-100 dark:bg-orange-900">
                            <span class="text-xl">📅</span>
                        </div>
                    @endif
                    <div>
                        <p class="font-medium">{{ $event->name }}</p>
                        <p class="text-sm text-neutral-600 dark:text-neutral-400">{{ $event->start_at->format('d M, g:i A', '28 Feb, 7:00 PM') }} s/d {{ $event->end_at ? $event->start_at->format('d M, g:i A', '28 Feb, 7:00 PM') : 'Selesai' }}</p>
                    </div>
                </div>
                <flux:button href="{{ route('events.show', $event) }}"
                    class="rounded-lg bg-blue-500 px-4 py-2 text-sm font-medium text-white hover:bg-blue-600 dark:bg-blue-600 dark:hover:bg-blue-700">
                    {{ __('dashboard.register') }}
                </flux:button>
            </div>
        @empty
            <div class="flex items-center justify-between p-6">
                <p class="text-md text-gray-700 dark:text-gray-400">No upcoming events.</p>
            </div>
        @endforelse
    </div>
</div>