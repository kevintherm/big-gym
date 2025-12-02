<?php

use Livewire\Volt\Component;

new class extends Component {
    //
}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <x-settings.layout :heading="__('Appearance')" :subheading="__('Update the appearance settings for your account')">
        <div class="space-y-6">
            <!-- Theme Settings -->
            <div>
                <h3 class="text-sm font-medium text-zinc-900 dark:text-white mb-3">{{ __('Theme') }}</h3>
                <flux:radio.group x-data variant="segmented" x-model="$flux.appearance">
                    <flux:radio value="light" icon="sun">{{ __('Light') }}</flux:radio>
                    <flux:radio value="dark" icon="moon">{{ __('Dark') }}</flux:radio>
                    <flux:radio value="system" icon="computer-desktop">{{ __('System') }}</flux:radio>
                </flux:radio.group>
            </div>

            <!-- Language Settings -->
            <div>
                <h3 class="text-sm font-medium text-zinc-900 dark:text-white mb-3">{{ __('Language') }}</h3>
                <div class="flex items-center justify-between p-4 border border-zinc-200 dark:border-zinc-800 rounded-lg bg-zinc-50 dark:bg-zinc-800/50">
                    <div>
                        <p class="text-sm font-medium text-zinc-900 dark:text-white">{{ __('Interface Language') }}</p>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400">{{ __('Choose your preferred language for the interface') }}</p>
                    </div>
                    <x-language-switcher :showLabel="false" />
                </div>
            </div>
        </div>
    </x-settings.layout>
</section>
