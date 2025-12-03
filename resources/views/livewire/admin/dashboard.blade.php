<?php

use Livewire\Volt\Component;
use App\Models\User;
use App\Models\Order;
use App\Models\CheckIn;
use App\Models\Subscription;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

new class extends Component {
    public $totalMembers = 0;
    public $activeMembers = 0;
    public $totalRevenue = 0;
    public $todayCheckIns = 0;
    
    public function rendering(View $view): void
    {
        $view->title('Admin Dashboard');
    }
    
    public function mount()
    {
        if (!Auth::user()->isAdmin()) return abort(403);

        $this->totalMembers = User::members()->count();
        $this->activeMembers = User::members()->has('subscriptions')->count();
        $this->totalRevenue = Order::where('status', \App\Enums\OrderStatus::Paid)->sum('amount');
        $this->todayCheckIns = CheckIn::whereDate('date', today())->count();
    }
}; ?>

<div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-3xl font-bold tracking-tight">Admin Dashboard</h1>
            <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">Welcome back, {{ auth()->user()->name }}!</p>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
        <!-- Total Members -->
        <div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Total Members</p>
                    <p class="mt-2 text-3xl font-bold text-neutral-900 dark:text-neutral-100">{{ number_format($totalMembers) }}</p>
                </div>
                <div class="flex size-12 items-center justify-center rounded-lg bg-blue-100 dark:bg-blue-900">
                    <svg class="size-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Active Subscriptions -->
        <div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Active Members</p>
                    <p class="mt-2 text-3xl font-bold text-neutral-900 dark:text-neutral-100">{{ number_format($activeMembers) }}</p>
                </div>
                <div class="flex size-12 items-center justify-center rounded-lg bg-green-100 dark:bg-green-900">
                    <svg class="size-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Total Revenue</p>
                    <p class="mt-2 text-3xl font-bold text-neutral-900 dark:text-neutral-100">Rp {{ number_format($totalRevenue / 1000, 0) }}k</p>
                </div>
                <div class="flex size-12 items-center justify-center rounded-lg bg-purple-100 dark:bg-purple-900">
                    <svg class="size-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Today's Check-ins -->
        <div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Today's Check-ins</p>
                    <p class="mt-2 text-3xl font-bold text-neutral-900 dark:text-neutral-100">{{ number_format($todayCheckIns) }}</p>
                </div>
                <div class="flex size-12 items-center justify-center rounded-lg bg-orange-100 dark:bg-orange-900">
                    <svg class="size-6 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
        <h2 class="mb-4 text-lg font-semibold text-neutral-900 dark:text-neutral-100">Quick Actions</h2>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <flux:button href="{{ route('members.index') }}" variant="ghost" class="justify-start" wire:navigate>
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <span class="ml-2">Manage Members</span>
            </flux:button>
            
            <flux:button href="{{ route('check-ins.index') }}" variant="ghost" class="justify-start" wire:navigate>
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
                <span class="ml-2">View Check-ins</span>
            </flux:button>
            
            <flux:button href="{{ route('orders.index') }}" variant="ghost" class="justify-start" wire:navigate>
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span class="ml-2">View Orders</span>
            </flux:button>
            
            <flux:button href="{{ route('events.create') }}" variant="ghost" class="justify-start" wire:navigate>
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span class="ml-2">Create Event</span>
            </flux:button>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid gap-6 lg:grid-cols-2">
        <livewire:member-growth-chart-widget />
        <livewire:revenue-chart-widget />
    </div>
</div>
