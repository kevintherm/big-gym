<x-layouts.app :title="__('Dashboard')">
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-3xl font-bold tracking-tight">Welcome back, {{ auth()->user()->name }}! 🏢</h1>
                <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">Here's your gym overview</p>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid gap-4 md:grid-cols-4">
            <!-- Total Members Card -->
            <div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Total Members</p>
                        <p class="mt-2 text-3xl font-bold">1,240</p>
                        <p class="mt-1 text-xs text-green-600 dark:text-green-400">+12% from last month</p>
                    </div>
                    <div class="flex size-12 items-center justify-center rounded-lg bg-blue-100 dark:bg-blue-900">
                        <svg class="size-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 10a3 3 0 11-6 0 3 3 0 016 0zM15 20h4c1.1 0 2-.9 2-2v-2a6 6 0 00-9-5.497" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Active Members Card -->
            <div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Active Members</p>
                        <p class="mt-2 text-3xl font-bold">892</p>
                        <p class="mt-1 text-xs text-green-600 dark:text-green-400">+5% this week</p>
                    </div>
                    <div class="flex size-12 items-center justify-center rounded-lg bg-green-100 dark:bg-green-900">
                        <svg class="size-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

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

            <!-- Occupancy Rate Card -->
            <div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Occupancy Rate</p>
                        <p class="mt-2 text-3xl font-bold">78%</p>
                        <p class="mt-1 text-xs text-orange-600 dark:text-orange-400">↑ Peak hours</p>
                    </div>
                    <div class="flex size-12 items-center justify-center rounded-lg bg-orange-100 dark:bg-orange-900">
                        <svg class="size-6 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid gap-6 lg:grid-cols-2">
            <!-- Member Growth Chart -->
            <div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
                <div class="mb-6 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold">Member Growth</h3>
                        <p class="text-sm text-neutral-600 dark:text-neutral-400">Last 6 months</p>
                    </div>
                </div>

                <!-- Chart Placeholder -->
                <div class="flex h-64 items-end justify-between gap-2">
                    <div class="flex flex-col items-center gap-2 flex-1">
                        <div class="w-full rounded-t-lg bg-gradient-to-t from-blue-500 to-blue-400" style="height: 45%">
                        </div>
                        <span class="text-xs text-neutral-600 dark:text-neutral-400">Jan</span>
                    </div>
                    <div class="flex flex-col items-center gap-2 flex-1">
                        <div class="w-full rounded-t-lg bg-gradient-to-t from-blue-500 to-blue-400" style="height: 55%">
                        </div>
                        <span class="text-xs text-neutral-600 dark:text-neutral-400">Feb</span>
                    </div>
                    <div class="flex flex-col items-center gap-2 flex-1">
                        <div class="w-full rounded-t-lg bg-gradient-to-t from-blue-500 to-blue-400" style="height: 60%">
                        </div>
                        <span class="text-xs text-neutral-600 dark:text-neutral-400">Mar</span>
                    </div>
                    <div class="flex flex-col items-center gap-2 flex-1">
                        <div class="w-full rounded-t-lg bg-gradient-to-t from-blue-500 to-blue-400" style="height: 70%">
                        </div>
                        <span class="text-xs text-neutral-600 dark:text-neutral-400">Apr</span>
                    </div>
                    <div class="flex flex-col items-center gap-2 flex-1">
                        <div class="w-full rounded-t-lg bg-gradient-to-t from-blue-500 to-blue-400" style="height: 85%">
                        </div>
                        <span class="text-xs text-neutral-600 dark:text-neutral-400">May</span>
                    </div>
                    <div class="flex flex-col items-center gap-2 flex-1">
                        <div class="w-full rounded-t-lg bg-gradient-to-t from-blue-600 to-blue-500" style="height: 95%">
                        </div>
                        <span class="text-xs text-neutral-600 dark:text-neutral-400">Jun</span>
                    </div>
                </div>
            </div>

            <!-- Class Distribution -->
            <div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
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
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="rounded-lg border border-neutral-200 bg-white dark:border-neutral-700 dark:bg-neutral-900">
            <div class="border-b border-neutral-200 p-6 dark:border-neutral-700">
                <h3 class="text-lg font-semibold">Recent Activity</h3>
                <p class="text-sm text-neutral-600 dark:text-neutral-400">Latest member check-ins</p>
            </div>

            <div class="divide-y divide-neutral-200 dark:divide-neutral-700">
                <!-- Activity Item 1 -->
                <div class="flex items-center justify-between p-6 hover:bg-neutral-50 dark:hover:bg-neutral-800">
                    <div class="flex items-center gap-4">
                        <div class="flex size-10 items-center justify-center rounded-full bg-blue-100 dark:bg-blue-900">
                            <span class="text-sm font-semibold text-blue-600 dark:text-blue-400">JD</span>
                        </div>
                        <div>
                            <p class="font-medium">John Doe</p>
                            <p class="text-sm text-neutral-600 dark:text-neutral-400">Checked in to Weight Training</p>
                        </div>
                    </div>
                    <span class="text-sm text-neutral-600 dark:text-neutral-400">2 min ago</span>
                </div>

                <!-- Activity Item 2 -->
                <div class="flex items-center justify-between p-6 hover:bg-neutral-50 dark:hover:bg-neutral-800">
                    <div class="flex items-center gap-4">
                        <div
                            class="flex size-10 items-center justify-center rounded-full bg-purple-100 dark:bg-purple-900">
                            <span class="text-sm font-semibold text-purple-600 dark:text-purple-400">SM</span>
                        </div>
                        <div>
                            <p class="font-medium">Sarah Miller</p>
                            <p class="text-sm text-neutral-600 dark:text-neutral-400">Joined Yoga class</p>
                        </div>
                    </div>
                    <span class="text-sm text-neutral-600 dark:text-neutral-400">15 min ago</span>
                </div>

                <!-- Activity Item 3 -->
                <div class="flex items-center justify-between p-6 hover:bg-neutral-50 dark:hover:bg-neutral-800">
                    <div class="flex items-center gap-4">
                        <div
                            class="flex size-10 items-center justify-center rounded-full bg-green-100 dark:bg-green-900">
                            <span class="text-sm font-semibold text-green-600 dark:text-green-400">MC</span>
                        </div>
                        <div>
                            <p class="font-medium">Mike Chen</p>
                            <p class="text-sm text-neutral-600 dark:text-neutral-400">Renewed membership</p>
                        </div>
                    </div>
                    <span class="text-sm text-neutral-600 dark:text-neutral-400">1 hour ago</span>
                </div>

                <!-- Activity Item 4 -->
                <div class="flex items-center justify-between p-6 hover:bg-neutral-50 dark:hover:bg-neutral-800">
                    <div class="flex items-center gap-4">
                        <div
                            class="flex size-10 items-center justify-center rounded-full bg-orange-100 dark:bg-orange-900">
                            <span class="text-sm font-semibold text-orange-600 dark:text-orange-400">LP</span>
                        </div>
                        <div>
                            <p class="font-medium">Lisa Park</p>
                            <p class="text-sm text-neutral-600 dark:text-neutral-400">Completed HIIT workout</p>
                        </div>
                    </div>
                    <span class="text-sm text-neutral-600 dark:text-neutral-400">3 hours ago</span>
                </div>
            </div>
        </div>

    </div>
</x-layouts.app>