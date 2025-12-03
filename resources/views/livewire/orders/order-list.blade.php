<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Order;
use App\Enums\OrderStatus;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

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
}; ?>

<div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-3xl font-bold tracking-tight">Orders</h1>
            <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">Manage all membership orders and payments.</p>
        </div>
    </div>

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
                        <th class="cursor-pointer px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-neutral-500 hover:text-neutral-700 dark:text-neutral-400 dark:hover:text-neutral-300">
                            <button type="button" wire:click="setSort('created_at')" class="flex items-center gap-1">
                                Date
                                @if($sortBy === 'created_at')
                                    <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                @endif
                            </button>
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
                                @if($order->status === \App\Enums\OrderStatus::Paid)
                                    <span class="inline-flex rounded-full bg-green-100 px-2 py-0.5 text-xs font-semibold leading-5 text-green-800 dark:bg-green-900 dark:text-green-300">
                                        Paid
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-yellow-100 px-2 py-0.5 text-xs font-semibold leading-5 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300">
                                        Unpaid
                                    </span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-neutral-500 dark:text-neutral-400">
                                {{ $order->created_at->format('d M Y, H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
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
