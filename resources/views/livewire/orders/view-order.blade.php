<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\Order;

new class extends Component {
    public Order $order;

    public function mount($order)
    {
        $this->order = $order;
        
        if ($this->order->user_id !== auth()->id()) {
            abort(403);
        }
    }
}; ?>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-6">
        <flux:button href="{{ route('dashboard') }}" variant="ghost">← Back to Dashboard</flux:button>
    </div>

    <div class="bg-white dark:bg-zinc-900 shadow rounded-lg overflow-hidden border border-zinc-200 dark:border-zinc-800">
        <!-- Header -->
        <div class="border-b border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-800/50 px-6 py-4">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">Order Details</h1>
                    <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">Invoice #{{ $order->invoice_number }}</p>
                </div>
                <div>
                    @if($order->status === \App\Enums\OrderStatus::Paid)
                        <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-sm font-medium text-green-800 dark:bg-green-900 dark:text-green-300">
                            <svg class="mr-1.5 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Paid
                        </span>
                    @else
                        <span class="inline-flex items-center rounded-full bg-yellow-100 px-3 py-1 text-sm font-medium text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300">
                            <svg class="mr-1.5 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                            Unpaid
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Order Information -->
        <div class="px-6 py-6 space-y-6">
            <!-- Customer Details -->
            <div>
                <h3 class="text-sm font-medium text-zinc-900 dark:text-white mb-3">Customer Information</h3>
                <div class="bg-zinc-50 dark:bg-zinc-800/50 rounded-lg p-4 space-y-2">
                    <div class="flex justify-between">
                        <span class="text-sm text-zinc-600 dark:text-zinc-400">Name</span>
                        <span class="text-sm font-medium text-zinc-900 dark:text-white">{{ $order->user->name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-zinc-600 dark:text-zinc-400">Email</span>
                        <span class="text-sm font-medium text-zinc-900 dark:text-white">{{ $order->user->email }}</span>
                    </div>
                    @if($order->user->phone)
                        <div class="flex justify-between">
                            <span class="text-sm text-zinc-600 dark:text-zinc-400">Phone</span>
                            <span class="text-sm font-medium text-zinc-900 dark:text-white">{{ $order->user->phone }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Order Items -->
            <div>
                <h3 class="text-sm font-medium text-zinc-900 dark:text-white mb-3">Order Items</h3>
                <div class="border border-zinc-200 dark:border-zinc-700 rounded-lg overflow-hidden">
                    <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-700">
                        <thead class="bg-zinc-50 dark:bg-zinc-800/50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">Item</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">Duration</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-zinc-900 divide-y divide-zinc-200 dark:divide-zinc-700">
                            <tr>
                                <td class="px-4 py-4">
                                    <div class="text-sm font-medium text-zinc-900 dark:text-white">{{ $order->payload['plan_name'] ?? 'N/A' }} Membership</div>
                                    <div class="text-sm text-zinc-500 dark:text-zinc-400">{{ $order->payload['description'] ?? '' }}</div>
                                </td>
                                <td class="px-4 py-4 text-sm text-zinc-900 dark:text-white">{{ $order->payload['duration'] ?? 'N/A' }}</td>
                                <td class="px-4 py-4 text-sm font-semibold text-right text-zinc-900 dark:text-white">Rp {{ number_format($order->amount, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="border-t border-zinc-200 dark:border-zinc-700 pt-4">
                <div class="flex justify-between items-center">
                    <span class="text-base font-medium text-zinc-900 dark:text-white">Total Amount</span>
                    <span class="text-2xl font-bold text-zinc-900 dark:text-white">Rp {{ number_format($order->amount, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Order Meta -->
            <div class="bg-zinc-50 dark:bg-zinc-800/50 rounded-lg p-4 space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-zinc-600 dark:text-zinc-400">Order Date</span>
                    <span class="text-zinc-900 dark:text-white">{{ $order->created_at->format('d M Y, H:i') }}</span>
                </div>
                @if($order->status === \App\Enums\OrderStatus::Paid)
                    <div class="flex justify-between">
                        <span class="text-zinc-600 dark:text-zinc-400">Payment Date</span>
                        <span class="text-zinc-900 dark:text-white">{{ $order->updated_at->format('d M Y, H:i') }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
