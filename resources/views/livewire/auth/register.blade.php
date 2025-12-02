<x-layouts.auth>
    <div class="flex flex-col gap-6">
        <div class="text-center">
            <h2 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">
                {{ __('Become a Member') }}
            </h2>
            <p class="mt-2 text-md text-zinc-600 dark:text-zinc-400">
                {{ __('Start your fitness journey today.') }}
            </p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('register.store') }}" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @csrf
            <!-- Name -->
            <div>
                <label for="name" class="block text-md font-medium text-zinc-700 dark:text-zinc-300">{{ __('Full Name') }} <span class="text-red-600">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="John Doe" class="mt-1 block w-full rounded-md border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-md py-2 px-3">
                @error('name') <p class="mt-2 text-md text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-md font-medium text-zinc-700 dark:text-zinc-300">{{ __('Email Address') }} <span class="text-red-600">*</span></label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autocomplete="email" placeholder="you@example.com" class="mt-1 block w-full rounded-md border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-md py-2 px-3">
                @error('email') <p class="mt-2 text-md text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- Phone -->
            <div>
                <label for="phone" class="block text-md font-medium text-zinc-700 dark:text-zinc-300">{{ __('Phone Number') }} <span class="text-red-600">*</span></label>
                <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required placeholder="08123456789" class="mt-1 block w-full rounded-md border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-md py-2 px-3">
                @error('phone') <p class="mt-2 text-md text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- Birthday -->
            <div>
                <label for="birthday" class="block text-md font-medium text-zinc-700 dark:text-zinc-300">{{ __('Birthday') }}</label>
                <input type="date" name="birthday" id="birthday" value="{{ old('birthday') }}" class="mt-1 block w-full rounded-md border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-md py-2 px-3">
                @error('birthday') <p class="mt-2 text-md text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- Gender -->
            <div>
                <label for="gender" class="block text-md font-medium text-zinc-700 dark:text-zinc-300">{{ __('Gender') }} <span class="text-red-600">*</span></label>
                <select name="gender" id="gender" required class="mt-1 block w-full rounded-md border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-md py-2 px-3">
                    <option value="Pria" {{ old('gender') == 'Pria' ? 'selected' : '' }}>{{ __('Male') }}</option>
                    <option value="Wanita" {{ old('gender') == 'Wanita' ? 'selected' : '' }}>{{ __('Female') }}</option>
                </select>
                @error('gender') <p class="mt-2 text-md text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- Address -->
            <div class="md:col-span-2">
                <label for="address" class="block text-md font-medium text-zinc-700 dark:text-zinc-300">{{ __('Address') }}</label>
                <textarea name="address" id="address" rows="3" placeholder="Your full address" class="mt-1 block w-full rounded-md border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-md py-2 px-3">{{ old('address') }}</textarea>
                @error('address') <p class="mt-2 text-md text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-md font-medium text-zinc-700 dark:text-zinc-300">{{ __('Password') }} <span class="text-red-600">*</span></label>
                <input type="password" name="password" id="password" required autocomplete="new-password" placeholder="••••••••" class="mt-1 block w-full rounded-md border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-md py-2 px-3">
                @error('password') <p class="mt-2 text-md text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="block text-md font-medium text-zinc-700 dark:text-zinc-300">{{ __('Confirm Password') }} <span class="text-red-600">*</span></label>
                <input type="password" name="password_confirmation" id="password_confirmation" required autocomplete="new-password" placeholder="••••••••" class="mt-1 block w-full rounded-md border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-md py-2 px-3">
            </div>

            <div class="md:col-span-2">
                <button type="submit" class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-md font-semibold text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition duration-150 ease-in-out">
                    {{ __('Create Account') }}
                </button>
            </div>
        </form>

        <div class="text-center text-md text-zinc-600 dark:text-zinc-400">
            <span>{{ __('Already a member?') }}</span>
            <a href="{{ route('login') }}" class="font-medium text-red-600 hover:text-red-500 transition" wire:navigate>{{ __('Log in') }}</a>
        </div>
    </div>
</x-layouts.auth>
