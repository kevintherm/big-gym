<x-layouts.app :title="__('Dashboard')">
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-3xl font-bold tracking-tight">Welcome back, {{ auth()->user()->name }}!</h1>
                <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">Here's your gym overview</p>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid gap-4 md:grid-cols-4">
            <!-- Total Members Card -->
            <livewire:total-members-widget />

            <!-- Active Members Card -->
            <livewire:active-members-widget />

            <!-- Revenue Card -->
            <livewire:monthly-revenue-card-widget />

            <!-- Check In Rate Card -->
            <livewire:check-in-rate-widget />
        </div>

        <!-- Charts Section -->
        <div class="grid gap-6 lg:grid-cols-2">
            <livewire:member-growth-chart-widget />
            <livewire:revenue-chart-widget />
        </div>

        <!-- Recent Activity -->
        <livewire:recent-activity-widget />

    </div>
</x-layouts.app>