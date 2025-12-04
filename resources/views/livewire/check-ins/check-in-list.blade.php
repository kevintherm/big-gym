<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\CheckIn;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Exports\CheckInsExport;
use Maatwebsite\Excel\Facades\Excel;

new class extends Component {
    use WithPagination;

    public $search = '';
    public $date = '';
    public $sortBy = 'created_at';
    public $sortDirection = 'desc';
    
    public function rendering(View $view): void
    {
        $view->title('Check-ins');
    }
    
    public function with()
    {
        if (!Auth::user()->isAdmin()) return abort(403);

        $query = CheckIn::with('user');

        if ($this->sortBy === 'user.name') {
            $query->join('users', 'check_ins.user_id', '=', 'users.id')
                  ->select('check_ins.*')
                  ->orderBy('users.name', $this->sortDirection);
        } else {
            $query->orderBy($this->sortBy, $this->sortDirection);
        }

        if ($this->search) {
            $query->whereHas('user', function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->date) {
            $query->whereDate('date', $this->date);
        }

        return [
            'checkIns' => $query->paginate(20)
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
    
    public function updatingDate()
    {
        $this->resetPage();
    }

    public function export()
    {
        if (!Auth::user()->isAdmin()) return abort(403);

        return Excel::download(
            new CheckInsExport($this->search, $this->date, $this->sortBy, $this->sortDirection),
            'check-ins-' . now()->format('Y-m-d-His') . '.xlsx'
        );
    }
}; ?>

<div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-3xl font-bold tracking-tight">Check In</h1>
            <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">Manage gym members check ins.</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
        <div class="flex-1">
            <flux:input 
                wire:model.live.debounce.300ms="search" 
                type="search" 
                placeholder="Search member..."
                class="w-full"
                icon="magnifying-glass"
            />
        </div>
        <div>
            <flux:input wire:model.live="date" type="date" />
        </div>
        <flux:button wire:click="export" variant="ghost" icon="arrow-down-tray">
            Export
        </flux:button>
    </div>

    <!-- Check-ins Table -->
    <div class="overflow-hidden rounded-lg border border-neutral-200 bg-white dark:border-neutral-700 dark:bg-neutral-900">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-neutral-200 dark:divide-neutral-700">
                <thead class="bg-neutral-50 dark:bg-neutral-800">
                    <tr>
                        <th class="cursor-pointer px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-neutral-500 hover:text-neutral-700 dark:text-neutral-400 dark:hover:text-neutral-300">
                            <button type="button" wire:click="setSort('user.name')" class="flex items-center gap-1">
                                Member
                                @if($sortBy === 'user.name')
                                    <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                @endif
                            </button>
                        </th>
                        <th class="cursor-pointer px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-neutral-500 hover:text-neutral-700 dark:text-neutral-400 dark:hover:text-neutral-300">
                            <button type="button" wire:click="setSort('date')" class="flex items-center gap-1">
                                Date
                                @if($sortBy === 'date')
                                    <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                @endif
                            </button>
                        </th>
                        <th class="cursor-pointer px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-neutral-500 hover:text-neutral-700 dark:text-neutral-400 dark:hover:text-neutral-300">
                            <button type="button" wire:click="setSort('created_at')" class="flex items-center gap-1">
                                Time
                                @if($sortBy === 'created_at')
                                    <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                @endif
                            </button>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-neutral-500 dark:text-neutral-400">
                            Streak
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200 bg-white dark:divide-neutral-700 dark:bg-neutral-900">
                    @forelse($checkIns as $checkIn)
                        <tr class="hover:bg-neutral-50 dark:hover:bg-neutral-800">
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center">
                                    <div class="flex size-8 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-semibold text-blue-600 dark:bg-blue-900 dark:text-blue-300">
                                        {{ $checkIn->user->initials() }}
                                    </div>
                                    <div class="ml-3">
                                        <div class="font-medium text-neutral-900 dark:text-neutral-100">{{ $checkIn->user->name }}</div>
                                        <div class="text-xs text-neutral-500 dark:text-neutral-400">{{ $checkIn->user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-neutral-900 dark:text-neutral-100">
                                {{ $checkIn->date->format('d M Y') }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-neutral-500 dark:text-neutral-400">
                                {{ $checkIn->created_at->format('H:i:s') }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-neutral-500 dark:text-neutral-400">
                                <span class="inline-flex items-center rounded-full bg-orange-100 px-2 py-0.5 text-xs font-medium text-orange-800 dark:bg-orange-900 dark:text-orange-300">
                                    🔥 {{ \App\Models\CheckIn::getStreak($checkIn->user_id) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="flex size-12 items-center justify-center rounded-full bg-neutral-100 dark:bg-neutral-800">
                                        <span class="text-xl">📍</span>
                                    </div>
                                    <h3 class="mt-4 text-lg font-semibold">No check-ins found</h3>
                                    <p class="text-sm text-neutral-500 dark:text-neutral-400">
                                        {{ $search || $date ? 'Try different filters.' : 'No check-ins recorded yet.' }}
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
        {{ $checkIns->links() }}
    </div>
</div>
