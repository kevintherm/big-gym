<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Order;
use App\Enums\OrderStatus;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\Subscription;
use App\Exports\OrdersExport;
use Maatwebsite\Excel\Facades\Excel;

new class extends Component {
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $sortBy = 'created_at';
    public $sortDirection = 'desc';
    
    public function rendering(View $view): void
    {
        $view->title('Orders');
    }
    
    public function with()
    {
        if (!Auth::user()->isAdmin()) return abort(403);

        $query = Order::with('user')
            ->when($this->search, function ($q) {
                $q->where('invoice_number', 'like', '%' . $this->search . '%')
                  ->orWhereHas('user', function($query) {
                      $query->where('name', 'like', '%' . $this->search . '%')
                            ->orWhere('email', 'like', '%' . $this->search . '%');
                  });
            })
            ->when($this->statusFilter, function ($q) {
                $q->where('status', $this->statusFilter);
            });

        if ($this->sortBy === 'user.name') {
            $query->join('users', 'orders.user_id', '=', 'users.id')
                  ->select('orders.*')
                  ->orderBy('users.name', $this->sortDirection);
        } else {
            $query->orderBy($this->sortBy, $this->sortDirection);
        }

        return [
            'orders' => $query->paginate(20)
        ];
    }

    public function setSort($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }
    
    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function approveOrder($orderId)
    {
        $order = Order::findOrFail($orderId);
        $order->markAsPaid();
        
        Subscription::createSubscription($order);
        
        session()->flash('message', 'Order approved and membership activated.');
    }

    public function rejectOrder($orderId)
    {
        $order = Order::findOrFail($orderId);
        
        // Only reject unpaid manual payments
        if ($order->status === OrderStatus::Unpaid && $order->payment_method === 2) {
            $order->delete(); // Soft delete
            session()->flash('message', 'Order rejected. User can checkout again with new order.');
        }
    }

    public function export()
    {
        if (!Auth::user()->isAdmin()) return abort(403);

        return Excel::download(
            new OrdersExport($this->search, $this->statusFilter, $this->sortBy, $this->sortDirection),
            'orders-' . now()->format('Y-m-d-His') . '.xlsx'
        );
    }
}; ?>

<div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-3xl font-bold tracking-tight">Orders</h1>
            <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">Manage orders.</p>
        </div>
    </div>

    @if (session('message'))
        <div class="rounded-lg bg-green-50 p-4 dark:bg-green-950/20">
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

    <!-- Filters -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
        <div class="flex-1">
            <flux:input 
                wire:model.live.debounce.300ms="search" 
                type="search" 
                placeholder="Search by invoice, name, or email..."
                class="w-full"
                icon="magnifying-glass"
            />
        </div>
        <div>
            <flux:select wire:model.live="statusFilter" class="block w-full rounded-lg border-neutral-200 bg-white px-3 py-2 text-sm placeholder-neutral-400 focus:border-neutral-400 focus:ring-0 dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-200 dark:focus:border-neutral-500">
                <flux:select.option value="">All Status</flux:select.option>
                <flux:select.option value="Unpaid">Unpaid</flux:select.option>
                <flux:select.option value="Paid">Paid</flux:select.option>
                <flux:select.option value="Rejected">Rejected</flux:select.option>
                <flux:select.option value="Cancelled">Cancelled</flux:select.option>
            </flux:select>
        </div>
        <flux:button wire:click="export" variant="ghost" icon="arrow-down-tray">
            Export
        </flux:button>
    </div>
    <div>
        <div>
            <flux:select wire:model.live="statusFilter" class="block w-full rounded-lg border-neutral-200 bg-white px-3 py-2 text-sm placeholder-neutral-400 focus:border-neutral-400 focus:ring-0 dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-200 dark:focus:border-neutral-500">
                <flux:select.option value="">All Status</flux:select.option>
                <flux:select.option value="Unpaid">Unpaid</flux:select.option>
                <flux:select.option value="Paid">Paid</flux:select.option>
                <flux:select.option value="Rejected">Rejected</flux:select.option>
                <flux:select.option value="Cancelled">Cancelled</flux:select.option>
            </flux:select>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="overflow-hidden rounded-lg border border-neutral-200 bg-white dark:border-neutral-700 dark:bg-neutral-900">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-neutral-200 dark:divide-neutral-700">
                <thead class="bg-neutral-50 dark:bg-neutral-800">
                    <tr>
                        <th class="cursor-pointer px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-neutral-500 hover:text-neutral-700 dark:text-neutral-400 dark:hover:text-neutral-300">
                            <button type="button" wire:click="setSort('invoice_number')" class="flex items-center gap-1">
                                Invoice
                                @if($sortBy === 'invoice_number')
                                    <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                @endif
                            </button>
                        </th>
                        <th class="cursor-pointer px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-neutral-500 hover:text-neutral-700 dark:text-neutral-400 dark:hover:text-neutral-300">
                            <button type="button" wire:click="setSort('user.name')" class="flex items-center gap-1">
                                Member
                                @if($sortBy === 'user.name')
                                    <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                @endif
                            </button>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-neutral-500 dark:text-neutral-400">
                            Plan
                        </th>
                        <th class="cursor-pointer px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-neutral-500 hover:text-neutral-700 dark:text-neutral-400 dark:hover:text-neutral-300">
                            <button type="button" wire:click="setSort('amount')" class="flex items-center gap-1">
                                Amount
                                @if($sortBy === 'amount')
                                    <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                @endif
                            </button>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-neutral-500 dark:text-neutral-400">
                            Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-neutral-500 dark:text-neutral-400">
                            Payment
                        </th>
                        <th class="cursor-pointer px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-neutral-500 hover:text-neutral-700 dark:text-neutral-400 dark:hover:text-neutral-300">
                            <button type="button" wire:click="setSort('created_at')" class="flex items-center gap-1">
                                Date
                                @if($sortBy === 'created_at')
                                    <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                @endif
                            </button>
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-neutral-500 dark:text-neutral-400">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200 bg-white dark:divide-neutral-700 dark:bg-neutral-900">
                    @forelse($orders as $order)
                        <tr class="hover:bg-neutral-50 dark:hover:bg-neutral-800">
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="font-mono text-sm font-medium text-neutral-900 dark:text-neutral-100">{{ $order->invoice_number }}</div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center">
                                    <div class="flex size-8 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-semibold text-blue-600 dark:bg-blue-900 dark:text-blue-300">
                                        {{ $order->user->initials() }}
                                    </div>
                                    <div class="ml-3">
                                        <div class="font-medium text-neutral-900 dark:text-neutral-100">{{ $order->user->name }}</div>
                                        <div class="text-xs text-neutral-500 dark:text-neutral-400">{{ $order->user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="text-sm text-neutral-900 dark:text-neutral-100">{{ $order->payload['plan_name'] ?? 'N/A' }}</div>
                                <div class="text-xs text-neutral-500 dark:text-neutral-400">{{ $order->payload['duration'] ?? '' }}</div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm font-semibold text-neutral-900 dark:text-neutral-100">
                                Rp {{ number_format($order->amount, 0, ',', '.') }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                @if($order->status === OrderStatus::Paid)
                                    <span class="inline-flex rounded-full bg-green-100 px-2 py-0.5 text-xs font-semibold leading-5 text-green-800 dark:bg-green-900 dark:text-green-300">
                                        Paid
                                    </span>
                                @elseif($order->status === OrderStatus::Unpaid)
                                    <span class="inline-flex rounded-full bg-yellow-100 px-2 py-0.5 text-xs font-semibold leading-5 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300">
                                        Unpaid
                                    </span>
                                @elseif($order->status === OrderStatus::Rejected)
                                    <span class="inline-flex rounded-full bg-red-100 px-2 py-0.5 text-xs font-semibold leading-5 text-red-800 dark:bg-red-900 dark:text-red-300">
                                        Rejected
                                    </span>
                                @elseif($order->status === OrderStatus::Cancelled)
                                    <span class="inline-flex rounded-full bg-gray-100 px-2 py-0.5 text-xs font-semibold leading-5 text-gray-800 dark:bg-gray-900 dark:text-gray-300">
                                        Cancelled
                                    </span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="text-xs">
                                    @if($order->payment_method === 1)
                                        <span class="text-neutral-600 dark:text-neutral-400">Auto</span>
                                    @else
                                        <span class="font-medium text-amber-600 dark:text-amber-400">Manual</span>
                                    @endif
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-neutral-500 dark:text-neutral-400">
                                {{ $order->created_at->format('d M Y, H:i') }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-2">
                                    <flux:button href="{{ route('orders.show', $order->invoice_number) }}" variant="ghost" size="sm">View</flux:button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="flex size-12 items-center justify-center rounded-full bg-neutral-100 dark:bg-neutral-800">
                                        <span class="text-xl">📄</span>
                                    </div>
                                    <h3 class="mt-4 text-lg font-semibold">No orders found</h3>
                                    <p class="text-sm text-neutral-500 dark:text-neutral-400">
                                        {{ $search || $statusFilter ? 'Try different filters.' : 'No orders yet.' }}
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $orders->links() }}
    </div>
</div>
