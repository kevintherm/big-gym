<?php

use App\Models\Subscription;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;

new class extends Component {
    public string $selectedPlan = '';
    public $hasRejectedOrder = false;
    public $pendingOrder = null;

    public function mount()
    {
        // Default to regular if not set
        $this->selectedPlan = Subscription::MEMBER_REGULAR;
        
        // Check for pending unpaid order
        $this->pendingOrder = \App\Models\Order::where('user_id', Auth::id())
            ->where('status', \App\Enums\OrderStatus::Unpaid)
            ->with('proof')
            ->first();
        
        // Check if user has any deleted (rejected) orders
        $this->hasRejectedOrder = \App\Models\Order::where('user_id', Auth::id())
            ->where('status', \App\Enums\OrderStatus::Rejected)
            ->exists();
    }

    public function cancelOrder()
    {
        if ($this->pendingOrder) {
            $this->pendingOrder->update(['status' => \App\Enums\OrderStatus::Cancelled]);
            session()->flash('message', 'Order dibatalkan. Silakan checkout ulang.');
            $this->pendingOrder = null;
        }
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
    @if (session('message'))
        <div class="mb-8 rounded-lg bg-green-50 p-4 dark:bg-green-950/20">
            <div class="flex">
                <div class="shrink-0">
                    <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-green-800 dark:text-green-200">{{ session('message') }}</p>
                </div>
            </div>
        </div>
    @endif

    @if($pendingOrder)
        <div class="mb-8 rounded-lg bg-amber-50 p-6 border border-amber-200 dark:bg-amber-950/20 dark:border-amber-800">
            <div class="flex items-start justify-between">
                <div class="flex">
                    <div class="shrink-0">
                        <svg class="h-6 w-6 text-amber-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-lg font-medium text-amber-900 dark:text-amber-200">Order Sedang Diproses</h3>
                        <div class="mt-2 text-sm text-amber-800 dark:text-amber-300">
                            <p class="mb-2">Anda memiliki order yang sedang menunggu pembayaran:</p>
                            <div class="bg-white dark:bg-amber-950/40 rounded-lg p-4 space-y-2 border border-amber-200 dark:border-amber-800">
                                <div class="flex justify-between">
                                    <span class="font-medium">Invoice:</span>
                                    <span class="font-mono">{{ $pendingOrder->invoice_number }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="font-medium">Paket:</span>
                                    <span>{{ $pendingOrder->payload['plan_name'] ?? 'N/A' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="font-medium">Total:</span>
                                    <span class="font-semibold">Rp {{ number_format($pendingOrder->amount, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="font-medium">Metode:</span>
                                    <span>{{ $pendingOrder->payment_method === 1 ? 'Otomatis' : 'Manual (Transfer)' }}</span>
                                </div>
                                @if($pendingOrder->payment_method === 2 && $pendingOrder->proof)
                                    <div class="flex justify-between items-center">
                                        <span class="font-medium">Status:</span>
                                        <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-900 dark:text-amber-200">
                                            <svg class="mr-1 h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                                            </svg>
                                            Menunggu Verifikasi Admin
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="mt-4">
                            <div class="flex gap-3">
                                <a href="{{ route('orders.show', $pendingOrder->invoice_number) }}" 
                                    class="inline-flex items-center rounded-lg bg-amber-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-amber-700 dark:bg-amber-700 dark:hover:bg-amber-600">
                                    <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    Lihat Detail Order
                                </a>
                                @if($pendingOrder->payment_method === 1)
                                    <button 
                                        wire:click="cancelOrder"
                                        wire:confirm="Batalkan order ini dan checkout ulang?"
                                        class="inline-flex items-center rounded-lg border border-red-600 px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-50 dark:border-red-500 dark:text-red-400 dark:hover:bg-red-950/20">
                                        <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                        Batalkan Order
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if($hasRejectedOrder)
        <div class="mb-8 rounded-lg bg-red-50 p-4 dark:bg-red-950/20">
            <div class="flex">
                <div class="shrink-0">
                    <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800 dark:text-red-200">Order Sebelumnya Ditolak</h3>
                    <p class="mt-1 text-sm text-red-700 dark:text-red-300">
                        Pesanan pembayaran manual sebelumnya ditolak oleh admin. Silakan checkout ulang dengan bukti pembayaran yang valid.
                    </p>
                </div>
            </div>
        </div>
    @endif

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
        <flux:button wire:click="purchase" variant="primary" class="w-full sm:w-auto px-8 py-3 text-lg" :disabled="$pendingOrder !== null">
            {{ $pendingOrder ? __('Order Sedang Diproses') : __('Lanjut') }}
        </flux:button>
    </div>
</div>
