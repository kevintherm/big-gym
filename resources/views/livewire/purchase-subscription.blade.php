<?php

use App\Models\Subscription;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new class extends Component {
    public string $selectedPlan = '';

    public function mount()
    {
        // Default to regular if not set
        $this->selectedPlan = Subscription::MEMBER_REGULAR;
    }

    public function selectPlan($plan)
    {
        $this->selectedPlan = $plan;
    }

    public function purchase()
    {
        $this->redirect(route('checkout-subscription', ['plan' => $this->selectedPlan]), navigate: true);
    }
}; ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center mb-12">
        <h2 class="text-3xl font-extrabold text-zinc-900 dark:text-white sm:text-4xl">
            {{ __('Pilih Membership') }}
        </h2>
        <p class="mt-4 text-xl text-zinc-500 dark:text-zinc-400">
            {{ __('Pilih membership yang sesuai dengan budget dan kondisimu.') }}
        </p>
    </div>

    <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
        <!-- Basic Plan -->
        <div 
            class="relative rounded-lg border p-6 shadow-sm cursor-pointer transition-all duration-200 {{ $selectedPlan === Subscription::MEMBER_VISIT ? 'border-red-600 ring-2 ring-red-600 bg-red-50 dark:bg-red-900/20' : 'border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 hover:border-red-300' }}"
            wire:click="selectPlan('{{ Subscription::MEMBER_VISIT }}')"
        >
            <h3 class="text-lg font-medium text-zinc-900 dark:text-white">{{ __('Visit') }}</h3>
            <p class="mt-4">
                <span class="text-4xl font-extrabold text-zinc-900 dark:text-white">Rp 35.000</span>
                <span class="text-base font-medium text-zinc-500 dark:text-zinc-400">/hari</span>
            </p>
            <p class="mt-4 text-sm text-zinc-500 dark:text-zinc-400">{{ __('Cocok untuk kamu yang mau lihat-lihat dulu.') }}</p>
            <ul class="mt-6 space-y-4">
                <li class="flex space-x-3">
                    <svg class="flex-shrink-0 h-5 w-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Akses Full Day') }}</span>
                </li>
                <li class="flex space-x-3">
                    <svg class="flex-shrink-0 h-5 w-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Akses Loker') }}</span>
                </li>
            </ul>
        </div>

        <!-- Pro Plan -->
        <div 
            class="relative rounded-lg border p-6 shadow-sm cursor-pointer transition-all duration-200 {{ $selectedPlan === Subscription::MEMBER_STUDENT ? 'border-red-600 ring-2 ring-red-600 bg-red-50 dark:bg-red-900/20' : 'border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 hover:border-red-300' }}"
            wire:click="selectPlan('{{ Subscription::MEMBER_STUDENT }}')"
        >
            <div class="absolute top-0 right-0 -mt-3 -mr-3 px-3 py-1 bg-red-600 text-white text-xs font-bold rounded-full uppercase tracking-wide">{{ __('Popular') }}</div>
            <h3 class="text-lg font-medium text-zinc-900 dark:text-white">{{ __('Pelajar') }}</h3>
            <p class="mt-4">
                <span class="text-4xl font-extrabold text-zinc-900 dark:text-white">Rp 150.000</span>
                <span class="text-base font-medium text-zinc-500 dark:text-zinc-400">/bulan</span>
            </p>
            <p class="mt-4 text-sm text-zinc-500 dark:text-zinc-400">{{ __('Best value for most members.') }}</p>
            <ul class="mt-6 space-y-4">
                <li class="flex space-x-3">
                    <svg class="flex-shrink-0 h-5 w-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Akses 9AM - 5PM') }}</span>
                </li>
                <li class="flex space-x-3">
                    <svg class="flex-shrink-0 h-5 w-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Akses Loker') }}</span>
                </li>
            </ul>
        </div>

        <!-- Elite Plan -->
        <div 
            class="relative rounded-lg border p-6 shadow-sm cursor-pointer transition-all duration-200 {{ $selectedPlan === Subscription::MEMBER_REGULAR ? 'border-red-600 ring-2 ring-red-600 bg-red-50 dark:bg-red-900/20' : 'border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 hover:border-red-300' }}"
            wire:click="selectPlan('{{ Subscription::MEMBER_REGULAR }}')"
        >
            <h3 class="text-lg font-medium text-zinc-900 dark:text-white">{{ __('Reguler') }}</h3>
            <p class="mt-4">
                <span class="text-4xl font-extrabold text-zinc-900 dark:text-white">Rp 180.000</span>
                <span class="text-base font-medium text-zinc-500 dark:text-zinc-400">/bulan</span>
            </p>
            <p class="mt-4 text-sm text-zinc-500 dark:text-zinc-400">{{ __('Best Value untuk semua orang.') }}</p>
            <ul class="mt-6 space-y-4">
                <li class="flex space-x-3">
                    <svg class="flex-shrink-0 h-5 w-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Akses Full Time') }}</span>
                </li>
                <li class="flex space-x-3">
                    <svg class="flex-shrink-0 h-5 w-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Akses Loker') }}</span>
                </li>
            </ul>
        </div>
    </div>

    <div class="mt-12 flex justify-center">
        <flux:button wire:click="purchase" variant="primary" class="w-full sm:w-auto px-8 py-3 text-lg">
            {{ __('Lanjut') }}
        </flux:button>
    </div>
</div>
