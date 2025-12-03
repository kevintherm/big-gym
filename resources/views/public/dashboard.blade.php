<x-layouts.app :title="__('Dashboard')">
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-3xl font-bold tracking-tight">{{ __('dashboard.welcome') }}, {{ auth()->user()->name }}!</h1>
                <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">{{ __('dashboard.welcome_to') }} {{ config('app.name') }}!</p>
            </div>
        </div>

        <!-- Stats and Check-in Grid -->
        <div class="grid gap-6 lg:grid-cols-3">
            <!-- Daily Check-in Widget -->
            <div class="lg:col-span-1">
                <livewire:daily-checkin />
            </div>
            
            <!-- Member Stats -->
            <div class="lg:col-span-2">
                <div class="grid gap-4 md:grid-cols-2">
                    <!-- Membership Status -->
                    <div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">{{ __('dashboard.membership_status') }}</p>
                                <p class="mt-2 text-2xl font-bold text-green-600 dark:text-green-400">
                                    {{ ucfirst(Auth::user()->activeSubscriptions()->first()->membership) }}
                                </p>
                                <p class="mt-1 text-xs text-neutral-600 dark:text-neutral-400">{{ __('dashboard.expires_on') }} 23 Feb</p>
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
                    
                    <!-- Monthly Goal -->
                    <div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">{{ __('dashboard.monthly_goal') }}</p>
                                <p class="mt-2 text-3xl font-bold">{{ Auth::user()->getMonthlyCheckIns() }}/20</p>
                                <p class="mt-1 text-xs text-purple-600 dark:text-purple-400">{{ __('dashboard.checkins_this_month') }}</p>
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

                    {{-- Whatsapp Group --}}
                    <div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">{{ __('dashboard.join_wa_group') }}</p>
                                <flux:link href="{{ env('WHATSAPP_GROUP') }}" target="_blank" class="mt-2 text-2xl font-bold text-green-600 dark:text-green-400">
                                    Join
                                </flux:link>
                                <p class="mt-1 text-xs text-neutral-600 dark:text-neutral-400">500 {{ __('dashboard.active_members') }}</p>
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

                </div>
            </div>
        </div>

        <div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold">{{ __('dashboard.weekly_checkin') }}</h3>
                    <p class="text-sm text-neutral-600 dark:text-neutral-400">{{ __('dashboard.checkin_frequency_chart') }}</p>
                </div>
            </div>

            <div class="flex h-64 items-end justify-between gap-2">
                <div class="flex flex-col items-center gap-2 flex-1">
                    <div class="w-full rounded-t-lg bg-gradient-to-t from-blue-500 to-blue-400" style="height: 40%">
                    </div>
                    <span class="text-xs text-neutral-600 dark:text-neutral-400">{{ __('dashboard.days.monday') }}</span>
                </div>
                <div class="flex flex-col items-center gap-2 flex-1">
                    <div class="w-full rounded-t-lg bg-gradient-to-t from-blue-500 to-blue-400" style="height: 60%">
                    </div>
                    <span class="text-xs text-neutral-600 dark:text-neutral-400">{{ __('dashboard.days.tuesday') }}</span>
                </div>
                <div class="flex flex-col items-center gap-2 flex-1">
                    <div class="w-full rounded-t-lg bg-gradient-to-t from-blue-500 to-blue-400" style="height: 50%">
                    </div>
                    <span class="text-xs text-neutral-600 dark:text-neutral-400">{{ __('dashboard.days.wednesday') }}</span>
                </div>
                <div class="flex flex-col items-center gap-2 flex-1">
                    <div class="w-full rounded-t-lg bg-gradient-to-t from-blue-500 to-blue-400" style="height: 80%">
                    </div>
                    <span class="text-xs text-neutral-600 dark:text-neutral-400">{{ __('dashboard.days.thursday') }}</span>
                </div>
                <div class="flex flex-col items-center gap-2 flex-1">
                    <div class="w-full rounded-t-lg bg-gradient-to-t from-blue-600 to-blue-500" style="height: 95%">
                    </div>
                    <span class="text-xs text-neutral-600 dark:text-neutral-400">{{ __('dashboard.days.friday') }}</span>
                </div>
                <div class="flex flex-col items-center gap-2 flex-1">
                    <div class="w-full rounded-t-lg bg-gradient-to-t from-blue-500 to-blue-400" style="height: 35%">
                    </div>
                    <span class="text-xs text-neutral-600 dark:text-neutral-400">{{ __('dashboard.days.saturday') }}</span>
                </div>
                <div class="flex flex-col items-center gap-2 flex-1">
                    <div class="w-full rounded-t-lg bg-gradient-to-t from-gray-400 to-gray-300" style="height: 0%">
                    </div>
                    <span class="text-xs text-neutral-600 dark:text-neutral-400">{{ __('dashboard.days.sunday') }}</span>
                </div>
            </div>
        </div>

        <!-- Upcoming Event -->
        <div class="rounded-lg border border-neutral-200 bg-white dark:border-neutral-700 dark:bg-neutral-900">
            <div class="border-b border-neutral-200 p-6 dark:border-neutral-700">
                <h3 class="text-lg font-semibold">{{ __('dashboard.upcoming_events') }}</h3>
                <p class="text-sm text-neutral-600 dark:text-neutral-400">{{ __('dashboard.events_description') }}</p>
            </div>

            <div class="divide-y divide-neutral-200 dark:divide-neutral-700">
                <div class="flex items-center justify-between p-6 hover:bg-neutral-50 dark:hover:bg-neutral-800">
                    <div class="flex items-center gap-6">
                        <div
                            class="flex size-12 items-center justify-center rounded-lg bg-orange-100 dark:bg-orange-900">
                            <span class="text-xl">🏋️</span>
                        </div>        
                        <div>
                            <p class="font-medium">{{ __('dashboard.bench_press_competition') }}</p>
                            <p class="text-sm text-neutral-600 dark:text-neutral-400">28 Feb, 7:00 PM - 8:00 PM</p>
                        </div>
                    </div>
                    <flux:button
                        class="rounded-lg bg-blue-500 px-4 py-2 text-sm font-medium text-white hover:bg-blue-600 dark:bg-blue-600 dark:hover:bg-blue-700">
                        {{ __('dashboard.register') }}
                    </flux:button>
                </div>
                <div class="flex items-center justify-between p-6 hover:bg-neutral-50 dark:hover:bg-neutral-800">
                    <div class="flex items-center gap-6">
                        <div
                            class="flex size-12 items-center justify-center rounded-lg bg-orange-100 dark:bg-orange-900">
                            <span class="text-xl">🧍🏻</span>
                        </div>
                        <div>
                            <p class="font-medium">{{ __('dashboard.body_presentation_show') }}</p>
                            <p class="text-sm text-neutral-600 dark:text-neutral-400">28 Feb, 7:00 PM - 8:00 PM</p>
                        </div>
                    </div>
                    <flux:button
                        class="rounded-lg bg-blue-500 px-4 py-2 text-sm font-medium text-white hover:bg-blue-600 dark:bg-blue-600 dark:hover:bg-blue-700">
                        {{ __('dashboard.register') }}
                    </flux:button>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>