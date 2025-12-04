<?php

use Livewire\Volt\Component;
use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Masmerise\Toaster\Toaster;
use App\Exports\EventsExport;
use Maatwebsite\Excel\Facades\Excel;

new class extends Component {
    
    public function rendering(View $view): void
    {
        $view->title('Events');
    }
    
    public function with()
    {
        $user = Auth::user();
        $isAdmin = $user && $user->role === User::ROLE_ADMIN;

        $query = Event::query()
            ->withCount('eventUsers')
            ->orderBy('start_at', 'asc');

        if (!$isAdmin) {
            $query->where('is_public', true);
        }

        return [
            'events' => $query->get(),
            'isAdmin' => $isAdmin,
        ];
    }

    public function delete($id)
    {
        if (Auth::user()->role !== User::ROLE_ADMIN) {
            abort(403);
        }

        $event = Event::findOrFail($id);

        $event->delete();

        Toaster::info('Event deleted.');
    }

    public function export()
    {
        if (!Auth::user()->isAdmin()) return abort(403);

        return Excel::download(
            new EventsExport(),
            'events-' . now()->format('Y-m-d-His') . '.xlsx'
        );
    }
}; ?>

<div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-3xl font-bold tracking-tight">Events</h1>
            <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">Upcoming events and competitions.</p>
        </div>
        @if($isAdmin)
            <div class="flex gap-2">
                <flux:button wire:click="export" variant="ghost" icon="arrow-down-tray">
                    Export
                </flux:button>
                <flux:button href="{{ route('events.create') }}" variant="primary">Create Event</flux:button>
            </div>
        @endif
    </div>

    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @foreach($events as $event)
            <div
                class="overflow-hidden rounded-lg border border-neutral-200 bg-white dark:border-neutral-700 dark:bg-neutral-900 flex flex-col">
                @if($event->image)
                    <img src="{{ $event->image }}" alt="{{ $event->name }}" class="h-48 w-full object-cover">
                @else
                    <div class="flex h-48 w-full items-center justify-center bg-neutral-100 dark:bg-neutral-800">
                        <span class="text-4xl">📅</span>
                    </div>
                @endif

                <div class="p-6 flex-1 flex flex-col">
                    <div class="flex flex-col items-start justify-between">
                        <div>
                            <h3 class="text-lg font-semibold">{{ $event->name }}</h3>
                            <p class="text-sm text-neutral-500 dark:text-neutral-400">
                                {{ $event->start_at->format('d M Y, H:i') }}
                                @if($event->end_at)
                                    - {{ $event->end_at->format('H:i') }}
                                @endif
                            </p>
                        </div>
                        @if(!$event->is_public)
                            <span
                                class="inline-flex items-center rounded-full bg-yellow-100 px-2.5 py-0.5 text-xs font-medium text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300">
                                Private
                            </span>
                        @endif
                    <p class="mt-4 text-sm text-neutral-600 dark:text-neutral-400 line-clamp-3 flex-1">
                        {{ $event->description }}
                    </p>

                    <div class="mt-4 flex items-center gap-2 text-sm text-neutral-500 dark:text-neutral-400">
                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span>{{ $event->event_users_count ?? 0 }} participant{{ ($event->event_users_count ?? 0) !== 1 ? 's' : '' }}</span>
                    </div>

                    <div class="mt-6 flex items-center gap-3">

                    <div class="mt-6 flex items-center gap-3">
                        <flux:button href="{{ route('events.show', $event) }}" class="w-full justify-center">View</flux:button>

                        @if($isAdmin)
                            <flux:button href="{{ route('events.edit', $event) }}" class="w-full justify-center" variant="ghost">Edit</flux:button>
                            <flux:button wire:click="delete({{ $event->id }})"
                                wire:confirm="Are you sure you want to delete this event?"
                                class="w-full justify-center text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/20"
                                variant="ghost">
                                Delete
                            </flux:button>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if($events->isEmpty())
        <div
            class="flex flex-col items-center justify-center rounded-lg border border-dashed border-neutral-300 py-12 dark:border-neutral-700">
            <div class="flex size-12 items-center justify-center rounded-full bg-neutral-100 dark:bg-neutral-800">
                <span class="text-xl">📅</span>
            </div>
            <h3 class="mt-4 text-lg font-semibold">No events found</h3>
            <p class="text-sm text-neutral-500 dark:text-neutral-400">Check back later for upcoming events.</p>
        </div>
    @endif
</div>