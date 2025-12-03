<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\Order;

new class extends Component {
    public ?Order $order = null;

    public function mount($order = null)
    {
        if ($order) {
            $this->order = Order::with('user')->findOrFail($order);
            
            // Ensure the order belongs to the authenticated user
            if ($this->order->user_id !== auth()->id()) {
                abort(403);
            }
        }
    }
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

        @if($order)
            <div class="bg-zinc-50 dark:bg-zinc-800/50 rounded-lg p-6 mb-8 text-left">
                <h3 class="text-lg font-semibold text-zinc-900 dark:text-white mb-4">{{ __('Detail Pesanan') }}</h3>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-zinc-600 dark:text-zinc-400">{{ __('Invoice') }}</span>
                        <span class="font-mono font-semibold text-zinc-900 dark:text-white">{{ $order->invoice_number }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-zinc-600 dark:text-zinc-400">{{ __('Paket') }}</span>
                        <span class="font-semibold text-zinc-900 dark:text-white">{{ $order->payload['plan_name'] ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-zinc-600 dark:text-zinc-400">{{ __('Total') }}</span>
                        <span class="font-semibold text-zinc-900 dark:text-white">Rp {{ number_format($order->amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-zinc-600 dark:text-zinc-400">{{ __('Status') }}</span>
                        <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800 dark:bg-green-900 dark:text-green-300">
                            {{ $order->status->name }}
                        </span>
                    </div>
                </div>
            </div>
        @endif

        <div class="flex justify-center">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-lg text-white bg-red-600 hover:bg-red-700 md:py-4 md:text-lg md:px-10 transition shadow-lg shadow-red-600/20">
                {{ __('Ke Dashboard') }}
            </a>
        </div>
    </div>
</div>
