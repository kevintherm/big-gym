<?php

use App\Models\Subscription;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;

new class extends Component {
    public string $plan = '';
    public array $planDetails = [];

    public function mount(string $plan)
    {
        $this->plan = $plan;
        $this->planDetails = Subscription::getPlan($plan);

        if (empty($this->planDetails)) {
            return redirect()->route('purchase-membership');
        }
    }

    public function processPayment()
    {
        $user = Auth::user();

        $expiredAt = match ($this->plan) {
            Subscription::MEMBER_VISIT => now()->addDay(),
            default => now()->addMonth(),
        };

        Subscription::create([
            'user_id' => $user->id,
            'membership' => $this->plan,
            'start_at' => now(),
            'expired_at' => $expiredAt,
        ]);

        $this->redirect(route('checkout.success'), navigate: true);
    }
}; ?>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">{{ __('Checkout') }}</h1>
        <p class="mt-2 text-zinc-600 dark:text-zinc-400">{{ __('Review pesanan anda sebelum melakukan pembayaran.') }}
        </p>
    </div>

    <div
        class="bg-white dark:bg-zinc-900 shadow rounded-lg overflow-hidden border border-zinc-200 dark:border-zinc-800">
        <div class="p-6 space-y-6">
            <!-- Order Summary -->
            <div>
                <h2 class="text-lg font-medium text-zinc-900 dark:text-white mb-4">{{ __('Ringkasan Pesanan') }}</h2>
                <div class="flex justify-between items-center py-4 border-b border-zinc-200 dark:border-zinc-800">
                    <div>
                        <h3 class="font-medium text-zinc-900 dark:text-white">{{ $planDetails['name'] }} Membership</h3>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">{{ $planDetails['description'] }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-medium text-zinc-900 dark:text-white">Rp
                            {{ number_format($planDetails['price'], 0, ',', '.') }}
                        </p>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">{{ $planDetails['duration'] }}</p>
                    </div>
                </div>
                <div class="flex justify-between items-center py-4">
                    <span class="font-bold text-lg text-zinc-900 dark:text-white">{{ __('Total') }}</span>
                    <span class="font-bold text-lg text-red-600">Rp
                        {{ number_format($planDetails['price'], 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Payment Method (Mock) -->
            <div>
                <h2 class="text-lg font-medium text-zinc-900 dark:text-white mb-4">{{ __('Metode Pembayaran') }}</h2>

                <div
                    class="border border-zinc-200 dark:border-zinc-800 rounded-lg p-4 flex items-center gap-4 bg-zinc-50 dark:bg-zinc-800/50">
                    <img class="w-12 h-8 object-contain" src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/a2/Logo_QRIS.svg/1200px-Logo_QRIS.svg.png" alt="">
                    <div>
                        <p class="font-medium text-zinc-900 dark:text-white">QRIS (Instant)</p>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">Scan QR code untuk membayar</p>
                    </div>
                    <div class="ml-auto text-green-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <div
            class="bg-zinc-50 dark:bg-zinc-800/50 px-6 py-4 flex items-center justify-between border-t border-zinc-200 dark:border-zinc-800">
            <a href="{{ route('purchase-membership') }}"
                class="text-sm font-medium text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white">
                {{ __('Kembali') }}
            </a>
            <flux:button wire:click="processPayment" variant="primary">
                {{ __('Bayar Sekarang') }}
            </flux:button>
        </div>
    </div>
</div>