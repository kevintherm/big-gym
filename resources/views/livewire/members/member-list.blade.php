<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Masmerise\Toaster\Toaster;
use App\Exports\MembersExport;
use Maatwebsite\Excel\Facades\Excel;

new class extends Component {
    use WithPagination;

    public $search = '';
    public $sortBy = 'created_at';
    public $sortDirection = 'desc';
    
    public function rendering(View $view): void
    {
        $view->title('Members');
    }
    
    public function with()
    {
        if (!Auth::user()->isAdmin()) return abort(403);

        $query = User::where('role', User::ROLE_PUBLIC)
            ->when($this->search, function ($q) {
                $q->where(function ($query) {
                    $query->where('name', 'like', '%' . $this->search . '%')
                          ->orWhere('email', 'like', '%' . $this->search . '%')
                          ->orWhere('phone', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(15);

        return [
            'members' => $query
        ];
    }

    public function updatingSearch()
    {
        $this->resetPage();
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

    public function delete($id)
    {
        if (!Auth::user()->isAdmin()) return abort(403);

        $member = User::findOrFail($id);
        $member->delete();

        Toaster::success('Member deleted successfully.');
    }

    public function export()
    {
        if (!Auth::user()->isAdmin()) return abort(403);

        return Excel::download(
            new MembersExport($this->search, $this->sortBy, $this->sortDirection),
            'members-' . now()->format('Y-m-d-His') . '.xlsx'
        );
    }
}; ?>

<div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-3xl font-bold tracking-tight">Members</h1>
            <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">Manage gym members and their subscriptions.</p>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="flex items-center gap-4">
        <div class="flex-1">
            <flux:input 
                wire:model.live.debounce.300ms="search" 
                type="search" 
                placeholder="Search by name, email, or phone..."
                class="w-full"
                icon="magnifying-glass"
            />
        </div>
        <flux:button wire:click="export" variant="ghost" icon="arrow-down-tray">
            Export
        </flux:button>
    </div>

    <!-- Members Table -->
    <div class="overflow-hidden rounded-lg border border-neutral-200 bg-white dark:border-neutral-700 dark:bg-neutral-900">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-neutral-200 dark:divide-neutral-700">
                <thead class="bg-neutral-50 dark:bg-neutral-800">
                    <tr>
                        <th class="cursor-pointer px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-neutral-500 hover:text-neutral-700 dark:text-neutral-400 dark:hover:text-neutral-300">
                            <button type="button" wire:click="setSort('name')">
                                <div class="flex items-center gap-1">
                                    Member
                                    @if($sortBy === 'name')
                                        <span class="text-xs">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                    @endif
                                </div>
                            </button>
                        </th>
                        <th class="cursor-pointer px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-neutral-500 hover:text-neutral-700 dark:text-neutral-400 dark:hover:text-neutral-300">
                            <button type="button" wire:click="setSort('email')">
                                <div class="flex items-center gap-1">
                                    Contact
                                    @if($sortBy === 'email')
                                        <span class="text-xs">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                    @endif
                                </div>
                            </button>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-neutral-500 dark:text-neutral-400">
                            Membership
                        </th>
                        <th class="cursor-pointer px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-neutral-500 hover:text-neutral-700 dark:text-neutral-400 dark:hover:text-neutral-300">
                            <button type="button" wire:click="setSort('created_at')">
                                <div class="flex items-center gap-1">
                                    Joined
                                    @if($sortBy === 'created_at')
                                        <span class="text-xs">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                    @endif
                                </div>
                            </button>
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-neutral-500 dark:text-neutral-400">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200 bg-white dark:divide-neutral-700 dark:bg-neutral-900">
                    @forelse($members as $member)
                        <tr class="hover:bg-neutral-50 dark:hover:bg-neutral-800">
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center">
                                    <div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-semibold text-blue-600 dark:bg-blue-900 dark:text-blue-300">
                                        {{ $member->initials() }}
                                    </div>
                                    <div class="ml-4">
                                        <div class="font-medium text-neutral-900 dark:text-neutral-100">{{ $member->name }}</div>
                                        <div class="text-sm text-neutral-500 dark:text-neutral-400">{{ $member->gender ?? 'N/A' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="text-sm text-neutral-900 dark:text-neutral-100">{{ $member->email }}</div>
                                <div class="text-sm text-neutral-500 dark:text-neutral-400">{{ $member->phone ?? 'N/A' }}</div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                @php($activeSub = $member->activeSubscriptions()->first())
                                @if($activeSub)
                                    <div>
                                        <span class="inline-flex rounded-full bg-green-100 px-2 text-xs font-semibold leading-5 text-green-800 dark:bg-green-900 dark:text-green-300">
                                            {{ ucfirst($activeSub->membership) }}
                                        </span>
                                        <br>
                                        <span class="mt-1 text-xs text-neutral-500 dark:text-neutral-400">
                                            Expires {{ $activeSub->expired_at->format('d M Y') }}
                                        </span>
                                    </div>
                                @else
                                    <span class="inline-flex rounded-full bg-red-100 px-2 text-xs font-semibold leading-5 text-red-800 dark:bg-red-900 dark:text-red-300">
                                        Inactive
                                    </span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-neutral-500 dark:text-neutral-400">
                                {{ $member->created_at->format('d M Y') }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-2">
                                    <flux:button href="{{ route('members.edit', $member) }}" variant="ghost" size="sm">Edit</flux:button>
                                    <flux:button 
                                        wire:click="delete({{ $member->id }})"
                                        wire:confirm="Are you sure you want to delete this member?"
                                        variant="ghost" 
                                        size="sm"
                                        class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300"
                                    >
                                        Delete
                                    </flux:button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="flex size-12 items-center justify-center rounded-full bg-neutral-100 dark:bg-neutral-800">
                                        <span class="text-xl">👥</span>
                                    </div>
                                    <h3 class="mt-4 text-lg font-semibold">No members found</h3>
                                    <p class="text-sm text-neutral-500 dark:text-neutral-400">
                                        {{ $search ? 'Try a different search term.' : 'Check back later for new members to join.' }}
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
        {{ $members->links() }}
    </div>
</div>