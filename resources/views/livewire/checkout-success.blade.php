<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new class extends Component {
    //
}; ?>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white dark:bg-zinc-900 shadow rounded-lg overflow-hidden border border-zinc-200 dark:border-zinc-800 text-center p-12">
        <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 dark:bg-green-900 mb-6">
            <svg class="h-8 w-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>
        
        <h2 class="text-3xl font-extrabold text-zinc-900 dark:text-white mb-4">
            {{ __('Pembayaran Berhasil!') }}
        </h2>
        
        <p class="text-xl text-zinc-500 dark:text-zinc-400 mb-8">
            {{ __('Terima kasih telah berlangganan. Membership anda kini aktif.') }}
        </p>

        <div class="flex justify-center">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-lg text-white bg-red-600 hover:bg-red-700 md:py-4 md:text-lg md:px-10 transition shadow-lg shadow-red-600/20">
                {{ __('Ke Dashboard') }}
            </a>
        </div>
    </div>
</div>
