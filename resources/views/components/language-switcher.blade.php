@props(['class' => '', 'showLabel' => true])

<div class="relative {{ $class }}" x-data="{ open: false }">
    <button @click="open = !open" @click.away="open = false" class="flex items-center text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white focus:outline-none">
        @if($showLabel)
            <span class="mr-2 text-sm font-medium">{{ __('Language') }}</span>
        @endif
        <span class="mr-1 uppercase font-medium">{{ app()->getLocale() }}</span>
        <svg class="h-4 w-4 transition-transform duration-200" :class="{'rotate-180': open}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>
    
    <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="absolute right-0 mt-2 w-32 bg-white dark:bg-zinc-800 rounded-md shadow-lg py-1 ring-1 ring-black ring-opacity-5 focus:outline-none z-50">
        <a href="{{ route('lang.switch', 'en') }}" class="flex items-center px-4 py-2 text-sm text-zinc-700 dark:text-zinc-200 hover:bg-zinc-100 dark:hover:bg-zinc-700 {{ app()->getLocale() == 'en' ? 'bg-zinc-100 dark:bg-zinc-700 font-medium' : '' }}">
            <span class="mr-2">🇺🇸</span>
            English
        </a>
        <a href="{{ route('lang.switch', 'id') }}" class="flex items-center px-4 py-2 text-sm text-zinc-700 dark:text-zinc-200 hover:bg-zinc-100 dark:hover:bg-zinc-700 {{ app()->getLocale() == 'id' ? 'bg-zinc-100 dark:bg-zinc-700 font-medium' : '' }}">
            <span class="mr-2">🇮🇩</span>
            Indonesia
        </a>
    </div>
</div>

@push('scripts')
<script src="//unpkg.com/alpinejs" defer></script>
@endpush