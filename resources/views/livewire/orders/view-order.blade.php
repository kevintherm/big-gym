<?php

use Livewire\Volt\Component;
use App\Models\Order;
use Illuminate\Support\Facades\Storage;
use App\Models\Subscription;
use App\Enums\OrderStatus;

new class extends Component {
    public Order $order;

    public function mount($order)
    {
        $this->order = $order->load(['user', 'proof']);

        if (!auth()->user()->isAdmin() && $this->order->user_id !== auth()->id()) {
            return abort(403);
        }
    }

    public function approveOrder()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $this->order->markAsPaid();

        Subscription::createSubscription($this->order);

        session()->flash('message', 'Order berhasil disetujui dan membership telah diaktifkan.');
        $this->order->refresh();
    }

    public function rejectOrder()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $this->order->update(['status' => OrderStatus::Rejected]);
        session()->flash('message', 'Order ditolak. User dapat melakukan checkout ulang.');
        return $this->redirect(route('orders.index'));
    }
}; ?>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    @if (session('message'))
        <div class="mb-6 rounded-lg bg-green-50 p-4 dark:bg-green-950/20">
            <div class="flex">
                <div class="shrink-0">
                    <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-green-800 dark:text-green-200">{{ session('message') }}</p>
                </div>
            </div>
        </div>
    @endif

    <div class="mb-6">
        <flux:button href="{{ auth()->user()->isAdmin() ? route('orders.index') : route('dashboard') }}"
            variant="ghost">← Back {{ auth()->user()->isAdmin() ? 'to Orders' : 'to Dashboard' }}</flux:button>
    </div>

    <div
        class="bg-white dark:bg-zinc-900 shadow rounded-lg overflow-hidden border border-zinc-200 dark:border-zinc-800">
        <!-- Header -->
        <div class="border-b border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-800/50 px-6 py-4">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">Order Details</h1>
                    <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">Invoice #{{ $order->invoice_number }}</p>
                </div>
                <div>
                    @if($order->status === \App\Enums\OrderStatus::Paid)
                        <span
                            class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-sm font-medium text-green-800 dark:bg-green-900 dark:text-green-300">
                            <svg class="mr-1.5 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg>
                            Paid
                        </span>
                    @elseif($order->status === \App\Enums\OrderStatus::Unpaid)
                        <span
                            class="inline-flex items-center rounded-full bg-yellow-100 px-3 py-1 text-sm font-medium text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300">
                            <svg class="mr-1.5 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                                    clip-rule="evenodd" />
                            </svg>
                            Unpaid
                        </span>
                    @elseif($order->status === \App\Enums\OrderStatus::Rejected)
                        <span
                            class="inline-flex items-center rounded-full bg-red-100 px-3 py-1 text-sm font-medium text-red-800 dark:bg-red-900 dark:text-red-300">
                            <svg class="mr-1.5 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                    clip-rule="evenodd" />
                            </svg>
                            Rejected
                        </span>
                    @elseif($order->status === \App\Enums\OrderStatus::Cancelled)
                        <span
                            class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-sm font-medium text-gray-800 dark:bg-gray-900 dark:text-gray-300">
                            <svg class="mr-1.5 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zM7 9a1 1 0 000 2h6a1 1 0 100-2H7z"
                                    clip-rule="evenodd" />
                            </svg>
                            Cancelled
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
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">
                                    Item</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">
                                    Duration</th>
                                <th
                                    class="px-4 py-3 text-right text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">
                                    Amount</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-zinc-900 divide-y divide-zinc-200 dark:divide-zinc-700">
                            <tr>
                                <td class="px-4 py-4">
                                    <div class="text-sm font-medium text-zinc-900 dark:text-white">
                                        {{ $order->payload['plan_name'] ?? 'N/A' }} Membership</div>
                                    <div class="text-sm text-zinc-500 dark:text-zinc-400">
                                        {{ $order->payload['description'] ?? '' }}</div>
                                </td>
                                <td class="px-4 py-4 text-sm text-zinc-900 dark:text-white">
                                    {{ $order->payload['duration'] ?? 'N/A' }}</td>
                                <td class="px-4 py-4 text-sm font-semibold text-right text-zinc-900 dark:text-white">Rp
                                    {{ number_format($order->amount, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="border-t border-zinc-200 dark:border-zinc-700 pt-4">
                <div class="flex justify-between items-center">
                    <span class="text-base font-medium text-zinc-900 dark:text-white">Total Amount</span>
                    <span class="text-2xl font-bold text-zinc-900 dark:text-white">Rp
                        {{ number_format($order->amount, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Order Meta -->
            <div class="bg-zinc-50 dark:bg-zinc-800/50 rounded-lg p-4 space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-zinc-600 dark:text-zinc-400">Order Date</span>
                    <span class="text-zinc-900 dark:text-white">{{ $order->created_at->format('d M Y, H:i') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-zinc-600 dark:text-zinc-400">Payment Method</span>
                    <span
                        class="text-zinc-900 dark:text-white">{{ $order->payment_method === 1 ? 'Automatic (Gateway)' : 'Manual (Transfer)' }}</span>
                </div>
                @if($order->status === \App\Enums\OrderStatus::Paid)
                    <div class="flex justify-between">
                        <span class="text-zinc-600 dark:text-zinc-400">Payment Date</span>
                        <span class="text-zinc-900 dark:text-white">{{ $order->updated_at->format('d M Y, H:i') }}</span>
                    </div>
                @endif
            </div>

            <!-- Payment Proof (Manual Payment) -->
            @if($order->payment_method === 2 && $order->proof)
                <div>
                    <h3 class="text-sm font-medium text-zinc-900 dark:text-white mb-3">Payment Proof</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($order->proof->images as $image)
                            <a href="{{ Storage::url($image) }}" target="_blank"
                                class="group relative aspect-square overflow-hidden rounded-lg border border-zinc-200 dark:border-zinc-700">
                                <img src="{{ Storage::url($image) }}"
                                    class="h-full w-full object-cover transition group-hover:scale-105">
                                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition"></div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Admin Actions -->
            @if(auth()->user()->isAdmin() && $order->status === \App\Enums\OrderStatus::Unpaid && $order->payment_method === 2)
                <div class="border-t border-zinc-200 dark:border-zinc-700 pt-6">
                    <div class="rounded-lg bg-amber-50 p-4 dark:bg-amber-950/20">
                        <div class="flex items-start justify-between">
                            <div>
                                <h3 class="font-medium text-amber-900 dark:text-amber-200">Pending Admin Approval</h3>
                                <p class="mt-1 text-sm text-amber-700 dark:text-amber-400">Review the payment proof and
                                    approve or reject this order.</p>
                            </div>
                            <div class="flex gap-2">
                                <flux:button wire:click="rejectOrder"
                                    wire:confirm="Are you sure you want to reject this order? The user will need to checkout again."
                                    variant="ghost"
                                    class="text-red-600 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300">
                                    Reject
                                </flux:button>
                                <flux:button wire:click="approveOrder"
                                    wire:confirm="Are you sure you want to approve this order and activate the membership?"
                                    variant="primary">
                                    Approve
                                </flux:button>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>