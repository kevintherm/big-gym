<?php

use Livewire\Volt\Component;
use Livewire\WithFileUploads;
use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

new class extends Component {
    use WithFileUploads;

    public ?Event $event = null;
    public $name = '';
    public $description = '';
    public $start_at = '';
    public $end_at = null;
    public bool $is_public = false;
    public $image;
    public $existingImage;

    public function rendering(View $view): void
    {
        $view->title($this->event ? 'Edit Event' : 'Create Event');
    }

    public function mount(Event $event = null)
    {
        if (Auth::user()->role !== User::ROLE_ADMIN) {
            abort(403);
        }

        if ($event != null) {
            $this->event = $event;
            $this->name = $event->name;
            $this->description = $event->description;
            $this->start_at = $event->start_at->format('Y-m-d H:i:s');
            $this->end_at = $event->end_at?->format('Y-m-d H:i:s') ?? null;
            $this->is_public = $event->is_public;
            $this->existingImage = $event->image;
        }
    }

    public function save()
    {
        $validated = $this->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'start_at' => 'required|date',
            'end_at' => 'nullable|date|after:start_at',
            'is_public' => 'boolean',
            'image' => 'nullable|image|max:10240', // 10MB max
        ]);

        if ($this->image) {
            $existingPath = str_replace('/storage', '', $this->existingImage);
            if ($existingPath && Storage::disk('public')->exists($existingPath)) {
                Storage::disk('public')->delete($existingPath);
            }

            $path = $this->image->store('events', 'public');
            $validated['image'] = '/storage/' . $path;
        }

        if ($this->event) {
            $validated = array_filter($validated);
            $this->event->update($validated);
        } else {
            Event::create($validated);
        }

        return redirect()->route('events.index')->success('Event saved.');
    }
}; ?>

<div class="mx-auto max-w-2xl space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold tracking-tight">{{ $event ? 'Edit Event' : 'Create Event' }}</h1>
            <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">
                {{ $event ? 'Update event details.' : 'Add a new event to the calendar.' }}
            </p>
        </div>
        <flux:button href="{{ route('events.index') }}" variant="ghost">Back to Events</flux:button>
    </div>

    <form wire:submit="save"
        class="space-y-6 rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
        <!-- Image -->
        <div>
            <label for="image" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">Event
                Image</label>
            <flux:input type="file" wire:model="image" id="image" accept="image/*"
                class="mt-1 block w-full text-sm text-neutral-500 file:mr-4 file:rounded-full file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-blue-900/20 dark:file:text-blue-400" />
            @error('image') <span class="text-sm text-red-600 dark:text-red-400">{{ $message }}</span> @enderror

            @if ($image)
                <div class="mt-4">
                    <p class="mb-2 text-sm text-neutral-600 dark:text-neutral-400">New Image Preview:</p>
                    <img src="{{ $image->temporaryUrl() }}" class="h-48 w-full rounded-lg object-cover">
                </div>
            @elseif ($existingImage)
                <div class="mt-4">
                    <p class="mb-2 text-sm text-neutral-600 dark:text-neutral-400">Current Image:</p>
                    <img src="{{ url($existingImage) }}" class="h-48 w-full rounded-lg object-cover">
                </div>
            @endif
        </div>

        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">Event
                Name</label>
            <flux:input type="text" wire:model="name" id="name"
                class="mt-1 block w-full rounded-lg border-neutral-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-neutral-700 dark:bg-neutral-800 dark:text-white sm:text-sm" />
            @error('name') <span class="text-sm text-red-600 dark:text-red-400">{{ $message }}</span> @enderror
        </div>

        <!-- Description -->
        <div>
            <label for="description"
                class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">Description</label>
            <flux:textarea wire:model="description" id="description" rows="4"
                class="mt-1 block w-full rounded-lg border-neutral-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-neutral-700 dark:bg-neutral-800 dark:text-white sm:text-sm">
            </flux:textarea>
            @error('description') <span class="text-sm text-red-600 dark:text-red-400">{{ $message }}</span> @enderror
        </div>

        <div class="grid gap-6 sm:grid-cols-2">
            <!-- Start Date -->
            <div>
                <label for="start_at" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">Start
                    Date & Time</label>
                <flux:input type="datetime-local" wire:model="start_at" id="start_at"
                    class="mt-1 block w-full rounded-lg border-neutral-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-neutral-700 dark:bg-neutral-800 dark:text-white sm:text-sm" />
                @error('start_at') <span class="text-sm text-red-600 dark:text-red-400">{{ $message }}</span> @enderror
            </div>

            <!-- End Date -->
            <div>
                <label for="end_at" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">End Date &
                    Time</label>
                <flux:input type="datetime-local" wire:model="end_at" id="end_at"
                    class="mt-1 block w-full rounded-lg border-neutral-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-neutral-700 dark:bg-neutral-800 dark:text-white sm:text-sm" />
                @error('end_at') <span class="text-sm text-red-600 dark:text-red-400">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Is Public -->
        <div class="flex items-center">
            <flux:checkbox type="checkbox" wire:model="is_public" id="is_public"
                class="h-4 w-4 rounded border-neutral-300 text-blue-600 focus:ring-blue-500 dark:border-neutral-700 dark:bg-neutral-800" />
            <label for="is_public" class="ml-2 block text-sm text-neutral-700 dark:text-neutral-300">Make this event
                public</label>
        </div>

        <div class="flex justify-end pt-4">
            <flux:button type="submit" variant="primary">{{ $event ? 'Update Event' : 'Create Event' }}</flux:button>
        </div>
    </form>
</div>