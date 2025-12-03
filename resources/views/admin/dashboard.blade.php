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
            <div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Monthly Revenue</p>
                        <p class="mt-2 text-3xl font-bold">$48,500</p>
                        <p class="mt-1 text-xs text-green-600 dark:text-green-400">+8% from last month</p>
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

            <!-- Check In Rate Card -->
            <livewire:check-in-rate-widget />
        </div>

        <!-- Charts Section -->
        <div class="grid gap-6 lg:grid-cols-1">
            <!-- Member Growth Chart -->
            <livewire:member-growth-chart-widget />

            <!-- Class Distribution -->
            {{-- <div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
                <div class="mb-6 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold">Class Distribution</h3>
                        <p class="text-sm text-neutral-600 dark:text-neutral-400">Popular classes</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <!-- Yoga -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-medium">Yoga</span>
                            <span class="text-sm font-semibold">320 members</span>
                        </div>
                        <div class="h-2 w-full rounded-full bg-neutral-200 dark:bg-neutral-700">
                            <div class="h-2 rounded-full bg-gradient-to-r from-purple-500 to-purple-400"
                                style="width: 85%">
                            </div>
                        </div>
                    </div>

                    <!-- Weight Training -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-medium">Weight Training</span>
                            <span class="text-sm font-semibold">280 members</span>
                        </div>
                        <div class="h-2 w-full rounded-full bg-neutral-200 dark:bg-neutral-700">
                            <div class="h-2 rounded-full bg-gradient-to-r from-blue-500 to-blue-400" style="width: 74%">
                            </div>
                        </div>
                    </div>

                    <!-- Cardio -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-medium">Cardio</span>
                            <span class="text-sm font-semibold">215 members</span>
                        </div>
                        <div class="h-2 w-full rounded-full bg-neutral-200 dark:bg-neutral-700">
                            <div class="h-2 rounded-full bg-gradient-to-r from-red-500 to-red-400" style="width: 57%">
                            </div>
                        </div>
                    </div>

                    <!-- HIIT -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-medium">HIIT</span>
                            <span class="text-sm font-semibold">189 members</span>
                        </div>
                        <div class="h-2 w-full rounded-full bg-neutral-200 dark:bg-neutral-700">
                            <div class="h-2 rounded-full bg-gradient-to-r from-orange-500 to-orange-400"
                                style="width: 50%">
                            </div>
                        </div>
                    </div>
                </div>
            </div> --}}
        </div>

        <!-- Recent Activity -->
        <livewire:recent-activity-widget />

    </div>
</x-layouts.app>