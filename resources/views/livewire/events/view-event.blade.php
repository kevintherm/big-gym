<?php

use Livewire\Volt\Component;
use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

new class extends Component {
    public Event $event;
    public bool $isRegistered = false;

    public function rendering(View $view): void
    {
        $view->title($this->event->name);
    }

    public function mount(Event $event)
    {
        $this->event = $event;
        $user = Auth::user();
        $isAdmin = $user && $user->role === User::ROLE_ADMIN;

        if (!$this->event->is_public && !$isAdmin) {
            abort(403);
        }

        $this->isRegistered = $event->users()->find($user->id) !== null;
    }

    public function register()
    {
        $user = Auth::user();
        $this->event->users()->syncWithoutDetaching($user->id);
        $this->isRegistered = $this->event->users()->find($user->id) !== null;
    }

}; ?>

<div class="mx-auto max-w-3xl space-y-8">
    <!-- Header with Back Button -->
    <div class="flex items-center justify-between">
        <flux:button href="{{ route('events.index') }}" variant="ghost">← Back to Events</flux:button>

        @auth
            @if(Auth::user()->role === User::ROLE_ADMIN)
                <flux:button href="{{ route('events.edit', $event) }}" variant="primary">Edit Event</flux:button>
            @endif
        @endauth
    </div>

    <!-- Event Image -->
    <div
        class="overflow-hidden rounded-xl border border-neutral-200 bg-white dark:border-neutral-700 dark:bg-neutral-900">
        @if($event->image)
            <img src="{{ $event->image }}" alt="{{ $event->name }}" class="h-64 w-full object-cover sm:h-96">
        @else
            <div class="flex h-64 w-full items-center justify-center bg-neutral-100 dark:bg-neutral-800 sm:h-96">
                <span class="text-6xl">📅</span>
            </div>
        @endif
    </div>

    <!-- Event Details -->
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h1 class="text-3xl font-bold tracking-tight">{{ $event->name }}</h1>
                <div class="mt-2 flex items-center gap-4 text-sm text-neutral-600 dark:text-neutral-400">
                    <div class="flex items-center gap-1">
                        <flux:icon icon="calendar-days" variant="mini" />
                        <span>{{ $event->start_at->format('l, d M Y') }}</span>
                    </div>
                    <div class="flex items-center gap-1">
                        <flux:icon icon="clock" variant="mini" /> <span>{{ $event->start_at->format('H:i') }}
                            @if($event->end_at)
                                - {{ $event->end_at->format('H:i') }}
                            @endif
                        </span>
                    </div>
                    <div class="flex items-center gap-1">
                        <flux:icon icon="users" variant="mini" /><span>{{ $event->users()->count() }}</span>
                    </div>
                </div>
            </div>

            @if(!$event->is_public)
                <span
                    class="inline-flex items-center rounded-full bg-yellow-100 px-3 py-1 text-sm font-medium text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300">
                    Private Event
                </span>
            @endif
        </div>

        {{-- <div class="prose prose-neutral max-w-none dark:prose-invert">
            <p class="whitespace-pre-wrap text-lg leading-relaxed text-neutral-600 dark:text-neutral-300">
                {{ $event->description }}
            </p>
        </div> --}}

        <p>
            {!! nl2br(e($event->description)) !!}
        </p>
    </div>

    @if (!Auth::user()->isAdmin())
        @if ($isRegistered)
            <flux:button variant="primary" color="green" disabled>
                Register Successfull
            </flux:button>
        @else
            <flux:button variant="primary" color="blue" wire:click="register">
                Register
            </flux:button>
        @endif
    @else
        <!-- Admin: Display Registered Participants -->
        <div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-neutral-900 dark:text-neutral-100">Registered Participants</h2>
                <span class="rounded-full bg-blue-100 px-3 py-1 text-sm font-medium text-blue-800 dark:bg-blue-900 dark:text-blue-300">
                    {{ $event->users()->count() }} {{ Str::plural('participant', $event->users()->count()) }}
                </span>
            </div>

            @if($event->users()->count() > 0)
                <div class="divide-y divide-neutral-200 dark:divide-neutral-700">
                    @foreach($event->users as $participant)
                        <div class="flex items-center justify-between py-3">
                            <div class="flex items-center gap-3">
                                <div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-semibold text-blue-600 dark:bg-blue-900 dark:text-blue-300">
                                    {{ $participant->initials() }}
                                </div>
                                <div>
                                    <div class="font-medium text-neutral-900 dark:text-neutral-100">{{ $participant->name }}</div>
                                    <div class="text-sm text-neutral-500 dark:text-neutral-400">{{ $participant->email }}</div>
                                </div>
                            </div>
                            <div class="text-sm text-neutral-500 dark:text-neutral-400">
                                {{ $participant->pivot->created_at->diffForHumans() }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="flex flex-col items-center justify-center py-8">
                    <div class="flex size-12 items-center justify-center rounded-full bg-neutral-100 dark:bg-neutral-800">
                        <span class="text-2xl">👥</span>
                    </div>
                    <p class="mt-3 text-sm text-neutral-500 dark:text-neutral-400">No participants registered yet</p>
                </div>
            @endif
        </div>
    @endif

</div>