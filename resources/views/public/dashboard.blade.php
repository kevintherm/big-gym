<x-layouts.app :title="__('Dashboard')">
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-3xl font-bold tracking-tight">Welcome, {{ auth()->user()->name }}! 💪</h1>
                <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">Track your fitness journey</p>
            </div>
        </div>

        <!-- Member Stats Grid -->
        <div class="grid gap-4 md:grid-cols-4">
            <!-- Membership Status -->
            <div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Membership Status</p>
                        <p class="mt-2 text-2xl font-bold text-green-600 dark:text-green-400">Active</p>
                        <p class="mt-1 text-xs text-neutral-600 dark:text-neutral-400">Expires in 45 days</p>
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

            <!-- Classes This Month -->
            <div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Classes Attended</p>
                        <p class="mt-2 text-3xl font-bold">12</p>
                        <p class="mt-1 text-xs text-blue-600 dark:text-blue-400">+3 this week</p>
                    </div>
                    <div class="flex size-12 items-center justify-center rounded-lg bg-blue-100 dark:bg-blue-900">
                        <svg class="size-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C6.248 6.253 2 10.501 2 15.5S6.248 24.747 12 24.747s10-4.248 10-9.247S17.752 6.253 12 6.253z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Workout Streak -->
            <div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Workout Streak</p>
                        <p class="mt-2 text-3xl font-bold">7</p>
                        <p class="mt-1 text-xs text-orange-600 dark:text-orange-400">Days in a row</p>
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

            <!-- Personal Goal Progress -->
            <div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Monthly Goal</p>
                        <p class="mt-2 text-3xl font-bold">68%</p>
                        <p class="mt-1 text-xs text-purple-600 dark:text-purple-400">17 / 25 classes</p>
                    </div>
                    <div class="flex size-12 items-center justify-center rounded-lg bg-purple-100 dark:bg-purple-900">
                        <svg class="size-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activity and Schedule -->
        <div class="grid gap-6 lg:grid-cols-2">
            <!-- Weekly Activity -->
            <div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
                <div class="mb-6 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold">Your Weekly Activity</h3>
                        <p class="text-sm text-neutral-600 dark:text-neutral-400">Workouts completed</p>
                    </div>
                </div>

                <div class="flex h-64 items-end justify-between gap-2">
                    <div class="flex flex-col items-center gap-2 flex-1">
                        <div class="w-full rounded-t-lg bg-gradient-to-t from-blue-500 to-blue-400" style="height: 40%">
                        </div>
                        <span class="text-xs text-neutral-600 dark:text-neutral-400">Mon</span>
                    </div>
                    <div class="flex flex-col items-center gap-2 flex-1">
                        <div class="w-full rounded-t-lg bg-gradient-to-t from-blue-500 to-blue-400" style="height: 60%">
                        </div>
                        <span class="text-xs text-neutral-600 dark:text-neutral-400">Tue</span>
                    </div>
                    <div class="flex flex-col items-center gap-2 flex-1">
                        <div class="w-full rounded-t-lg bg-gradient-to-t from-blue-500 to-blue-400" style="height: 50%">
                        </div>
                        <span class="text-xs text-neutral-600 dark:text-neutral-400">Wed</span>
                    </div>
                    <div class="flex flex-col items-center gap-2 flex-1">
                        <div class="w-full rounded-t-lg bg-gradient-to-t from-blue-500 to-blue-400" style="height: 80%">
                        </div>
                        <span class="text-xs text-neutral-600 dark:text-neutral-400">Thu</span>
                    </div>
                    <div class="flex flex-col items-center gap-2 flex-1">
                        <div class="w-full rounded-t-lg bg-gradient-to-t from-blue-600 to-blue-500" style="height: 95%">
                        </div>
                        <span class="text-xs text-neutral-600 dark:text-neutral-400">Fri</span>
                    </div>
                    <div class="flex flex-col items-center gap-2 flex-1">
                        <div class="w-full rounded-t-lg bg-gradient-to-t from-blue-500 to-blue-400" style="height: 35%">
                        </div>
                        <span class="text-xs text-neutral-600 dark:text-neutral-400">Sat</span>
                    </div>
                    <div class="flex flex-col items-center gap-2 flex-1">
                        <div class="w-full rounded-t-lg bg-gradient-to-t from-gray-400 to-gray-300" style="height: 0%">
                        </div>
                        <span class="text-xs text-neutral-600 dark:text-neutral-400">Sun</span>
                    </div>
                </div>
            </div>

            <!-- Favorite Classes -->
            <div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
                <div class="mb-6 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold">Your Favorite Classes</h3>
                        <p class="text-sm text-neutral-600 dark:text-neutral-400">Most attended</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <!-- Yoga -->
                    <div class="flex items-center justify-between rounded-lg bg-neutral-50 p-4 dark:bg-neutral-800">
                        <div class="flex items-center gap-3">
                            <div
                                class="flex size-10 items-center justify-center rounded-lg bg-purple-100 dark:bg-purple-900">
                                <span class="text-lg">🧘</span>
                            </div>
                            <div>
                                <p class="font-medium">Yoga</p>
                                <p class="text-xs text-neutral-600 dark:text-neutral-400">5 sessions</p>
                            </div>
                        </div>
                        <span class="text-sm font-semibold text-purple-600 dark:text-purple-400">Mon & Wed</span>
                    </div>

                    <!-- Weight Training -->
                    <div class="flex items-center justify-between rounded-lg bg-neutral-50 p-4 dark:bg-neutral-800">
                        <div class="flex items-center gap-3">
                            <div
                                class="flex size-10 items-center justify-center rounded-lg bg-blue-100 dark:bg-blue-900">
                                <span class="text-lg">🏋️</span>
                            </div>
                            <div>
                                <p class="font-medium">Weight Training</p>
                                <p class="text-xs text-neutral-600 dark:text-neutral-400">4 sessions</p>
                            </div>
                        </div>
                        <span class="text-sm font-semibold text-blue-600 dark:text-blue-400">Tue & Thu</span>
                    </div>

                    <!-- Cardio -->
                    <div class="flex items-center justify-between rounded-lg bg-neutral-50 p-4 dark:bg-neutral-800">
                        <div class="flex items-center gap-3">
                            <div class="flex size-10 items-center justify-center rounded-lg bg-red-100 dark:bg-red-900">
                                <span class="text-lg">🏃</span>
                            </div>
                            <div>
                                <p class="font-medium">Cardio</p>
                                <p class="text-xs text-neutral-600 dark:text-neutral-400">3 sessions</p>
                            </div>
                        </div>
                        <span class="text-sm font-semibold text-red-600 dark:text-red-400">Fri & Sat</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Upcoming Classes -->
        <div class="rounded-lg border border-neutral-200 bg-white dark:border-neutral-700 dark:bg-neutral-900">
            <div class="border-b border-neutral-200 p-6 dark:border-neutral-700">
                <h3 class="text-lg font-semibold">Upcoming Classes</h3>
                <p class="text-sm text-neutral-600 dark:text-neutral-400">Your scheduled classes this week</p>
            </div>

            <div class="divide-y divide-neutral-200 dark:divide-neutral-700">
                <!-- Class 1 -->
                <div class="flex items-center justify-between p-6 hover:bg-neutral-50 dark:hover:bg-neutral-800">
                    <div class="flex items-center gap-4">
                        <div
                            class="flex size-12 items-center justify-center rounded-lg bg-purple-100 dark:bg-purple-900">
                            <span class="text-xl">🧘</span>
                        </div>
                        <div>
                            <p class="font-medium">Morning Yoga</p>
                            <p class="text-sm text-neutral-600 dark:text-neutral-400">With Sarah • 6:00 AM - 7:00 AM</p>
                        </div>
                    </div>
                    <button
                        class="rounded-lg bg-blue-500 px-4 py-2 text-sm font-medium text-white hover:bg-blue-600 dark:bg-blue-600 dark:hover:bg-blue-700">
                        Check In
                    </button>
                </div>

                <!-- Class 2 -->
                <div class="flex items-center justify-between p-6 hover:bg-neutral-50 dark:hover:bg-neutral-800">
                    <div class="flex items-center gap-4">
                        <div class="flex size-12 items-center justify-center rounded-lg bg-blue-100 dark:bg-blue-900">
                            <span class="text-xl">🏋️</span>
                        </div>
                        <div>
                            <p class="font-medium">Weight Training</p>
                            <p class="text-sm text-neutral-600 dark:text-neutral-400">With Mike • 5:30 PM - 6:30 PM</p>
                        </div>
                    </div>
                    <button
                        class="rounded-lg bg-blue-500 px-4 py-2 text-sm font-medium text-white hover:bg-blue-600 dark:bg-blue-600 dark:hover:bg-blue-700">
                        Check In
                    </button>
                </div>

                <!-- Class 3 -->
                <div class="flex items-center justify-between p-6 hover:bg-neutral-50 dark:hover:bg-neutral-800">
                    <div class="flex items-center gap-4">
                        <div
                            class="flex size-12 items-center justify-center rounded-lg bg-orange-100 dark:bg-orange-900">
                            <span class="text-xl">⚡</span>
                        </div>
                        <div>
                            <p class="font-medium">HIIT Bootcamp</p>
                            <p class="text-sm text-neutral-600 dark:text-neutral-400">With Alex • 7:00 PM - 8:00 PM</p>
                        </div>
                    </div>
                    <button
                        class="rounded-lg bg-blue-500 px-4 py-2 text-sm font-medium text-white hover:bg-blue-600 dark:bg-blue-600 dark:hover:bg-blue-700">
                        Check In
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>