<?php

use Livewire\Volt\Component;
use App\Models\User;
use App\Models\CheckIn;
use App\Models\Subscription;
use App\Models\EventUser;

new class extends Component {

    public $colors = ['green', 'orange', 'yellow', 'blue'];

    public $activities = null;

    private const pastMins = 15;

    public function mount()
    {
        $this->activities = collect();

        EventUser::whereToday('created_at')->with(['event', 'user'])
            ->take(5)->get()->each(function ($e) {
                $this->activities->push((object) [
                    'color' => $this->colors[strlen($e->user->name) % count($this->colors)],
                    'initials' => $e->user->initials(),
                    'name' => $e->user->name,
                    'text' => 'Registered into ' . $e->event->name,
                    'when' => $e->created_at
                ]);
            });

        CheckIn::whereToday('created_at')
            ->take(5)->get()->each(function ($checkIn) {
                $this->activities->push((object) [
                    'color' => $this->colors[strlen($checkIn->user->name) % count($this->colors)],
                    'initials' => $checkIn->user->initials(),
                    'name' => $checkIn->user->name,
                    'text' => 'Checked in to the gym',
                    'when' => $checkIn->created_at
                ]);
            });

        Subscription::whereToday('created_at')
            ->take(5)->get()->each(function ($sub) {
                $this->activities->push((object) [
                    'color' => $this->colors[strlen($sub->user->name) % count($this->colors)],
                    'initials' => $sub->user->initials(),
                    'name' => $sub->user->name,
                    'text' => 'Joined ' . $sub->membership . ' membership',
                    'when' => $sub->user->created_at
                ]);
            });

        User::whereToday('created_at')
            ->members()
            ->take(5)->get()->each(function ($user) {
                $this->activities->push((object) [
                    'color' => $this->colors[strlen($user->name) % count($this->colors)],
                    'initials' => $user->initials(),
                    'name' => $user->name,
                    'text' => 'Created an account',
                    'when' => $user->created_at
                ]);
            });

        $this->activities = $this->activities->sortByDesc('when');

    }

}; ?>

<div class="rounded-lg border border-neutral-200 bg-white dark:border-neutral-700 dark:bg-neutral-900">
    <div class="border-b border-neutral-200 p-6 dark:border-neutral-700">
        <h3 class="text-lg font-semibold">Recent Activity</h3>
        <p class="text-sm text-neutral-600 dark:text-neutral-400">Latest activities from membership to checking in</p>
    </div>

    <div class="divide-y divide-neutral-200 dark:divide-neutral-700">
        @forelse ($activities as $activity)
            <div class="flex items-center justify-between p-6 hover:bg-neutral-50 dark:hover:bg-neutral-800">
                <div class="flex items-center gap-4">
                    <div
                        class="flex size-10 items-center justify-center rounded-full bg-{{ $activity->color }}-100 dark:bg-{{ $activity->color }}-900">
                        <span
                            class="text-sm font-semibold text-{{ $activity->color }}-600 dark:text-{{ $activity->color }}-400">{{ $activity->initials }}</span>
                    </div>
                    <div>
                        <p class="font-medium">{{ $activity->name }}</p>
                        <p class="text-sm text-neutral-600 dark:text-neutral-400">{{ $activity->text }}</p>
                    </div>
                </div>
                <span class="text-sm text-neutral-600 dark:text-neutral-400">{{ $activity->when->diffForHumans() }}</span>
            </div>
        @empty
            <p class="text-sm p-6">No recent activity.</p>
        @endforelse
    </div>
</div>