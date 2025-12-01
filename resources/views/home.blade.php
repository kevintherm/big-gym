<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Big Gym') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-zinc-50 text-zinc-900 dark:bg-zinc-950 dark:text-zinc-100 font-sans">
    
    <!-- Navigation -->
    <nav class="fixed w-full z-50 bg-white/80 dark:bg-zinc-900/80 backdrop-blur-md border-b border-zinc-200 dark:border-zinc-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex-shrink-0 flex items-center">
                    <a href="#" class="text-2xl font-bold tracking-tighter text-zinc-900 dark:text-white">
                        BIG<span class="text-red-600">GYM</span>
                    </a>
                </div>
                <div class="hidden md:flex space-x-8 items-center">
                    <a href="#features" class="text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white transition">{{ __('landing.nav.features') }}</a>
                    <a href="#classes" class="text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white transition">{{ __('landing.nav.classes') }}</a>
                    <a href="#gallery" class="text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white transition">{{ __('landing.nav.gallery') }}</a>
                    <a href="#pricing" class="text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white transition">{{ __('landing.nav.membership') }}</a>
                    <a href="#contact" class="text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white transition">{{ __('landing.nav.contact') }}</a>
                    
                    <!-- Language Dropdown -->
                    <div class="relative ml-4">
                        <button id="lang-menu-button" class="flex items-center text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white focus:outline-none">
                            <span class="mr-1 uppercase font-medium">{{ app()->getLocale() }}</span>
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div id="lang-menu" class="hidden absolute right-0 mt-2 w-24 bg-white dark:bg-zinc-800 rounded-md shadow-lg py-1 ring-1 ring-black ring-opacity-5 focus:outline-none z-50">
                            <a href="{{ route('lang.switch', 'en') }}" class="block px-4 py-2 text-sm text-zinc-700 dark:text-zinc-200 hover:bg-zinc-100 dark:hover:bg-zinc-700">English</a>
                            <a href="{{ route('lang.switch', 'id') }}" class="block px-4 py-2 text-sm text-zinc-700 dark:text-zinc-200 hover:bg-zinc-100 dark:hover:bg-zinc-700">Indonesia</a>
                        </div>
                    </div>

                    @if (Route::has('login'))
                        <div class="flex items-center space-x-4 ml-4">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="text-sm font-semibold text-zinc-900 dark:text-white hover:underline">{{ __('landing.nav.dashboard') }}</a>
                            @else
                                <a href="{{ route('login') }}" class="text-sm font-medium text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white">{{ __('landing.nav.login') }}</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-zinc-900 text-white hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200 text-sm font-semibold transition">{{ __('landing.nav.join_now') }}</a>
                                @endif
                            @endauth
                        </div>
                    @endif
                </div>
                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-button" class="text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-white focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white dark:bg-zinc-900 border-b border-zinc-200 dark:border-zinc-800">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a href="#features" class="block px-3 py-2 rounded-md text-base font-medium text-zinc-700 dark:text-zinc-200 hover:text-zinc-900 hover:bg-zinc-50 dark:hover:text-white dark:hover:bg-zinc-800">{{ __('landing.nav.features') }}</a>
                <a href="#classes" class="block px-3 py-2 rounded-md text-base font-medium text-zinc-700 dark:text-zinc-200 hover:text-zinc-900 hover:bg-zinc-50 dark:hover:text-white dark:hover:bg-zinc-800">{{ __('landing.nav.classes') }}</a>
                <a href="#gallery" class="block px-3 py-2 rounded-md text-base font-medium text-zinc-700 dark:text-zinc-200 hover:text-zinc-900 hover:bg-zinc-50 dark:hover:text-white dark:hover:bg-zinc-800">{{ __('landing.nav.gallery') }}</a>
                <a href="#pricing" class="block px-3 py-2 rounded-md text-base font-medium text-zinc-700 dark:text-zinc-200 hover:text-zinc-900 hover:bg-zinc-50 dark:hover:text-white dark:hover:bg-zinc-800">{{ __('landing.nav.membership') }}</a>
                <a href="#contact" class="block px-3 py-2 rounded-md text-base font-medium text-zinc-700 dark:text-zinc-200 hover:text-zinc-900 hover:bg-zinc-50 dark:hover:text-white dark:hover:bg-zinc-800">{{ __('landing.nav.contact') }}</a>
                
                <div class="border-t border-zinc-200 dark:border-zinc-800 my-2"></div>
                <div class="px-3 py-2">
                    <p class="text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-2">Language</p>
                    <div class="flex space-x-4">
                        <a href="{{ route('lang.switch', 'en') }}" class="text-base font-medium {{ app()->getLocale() == 'en' ? 'text-red-600' : 'text-zinc-700 dark:text-zinc-200' }}">English</a>
                        <a href="{{ route('lang.switch', 'id') }}" class="text-base font-medium {{ app()->getLocale() == 'id' ? 'text-red-600' : 'text-zinc-700 dark:text-zinc-200' }}">Indonesia</a>
                    </div>
                </div>
                <div class="border-t border-zinc-200 dark:border-zinc-800 my-2"></div>

                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="block px-3 py-2 rounded-md text-base font-medium text-zinc-700 dark:text-zinc-200 hover:text-zinc-900 hover:bg-zinc-50 dark:hover:text-white dark:hover:bg-zinc-800">{{ __('landing.nav.dashboard') }}</a>
                    @else
                        <a href="{{ route('login') }}" class="block px-3 py-2 rounded-md text-base font-medium text-zinc-700 dark:text-zinc-200 hover:text-zinc-900 hover:bg-zinc-50 dark:hover:text-white dark:hover:bg-zinc-800">{{ __('landing.nav.login') }}</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="block px-3 py-2 rounded-md text-base font-medium text-zinc-700 dark:text-zinc-200 hover:text-zinc-900 hover:bg-zinc-50 dark:hover:text-white dark:hover:bg-zinc-800">{{ __('landing.nav.join_now') }}</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative pt-24 pb-16 sm:pt-32 sm:pb-24 overflow-hidden">
        <div class="absolute inset-0 -z-10">
             <!-- Abstract background pattern -->
            <div class="absolute inset-0 bg-[radial-gradient(#e5e7eb_1px,transparent_1px)] [background-size:16px_16px] opacity-[0.1] dark:opacity-[0.05]"></div>
            <div class="absolute top-0 right-0 -translate-y-12 translate-x-12 blur-3xl opacity-20">
                <div class="aspect-[1155/678] w-[72.1875rem] bg-gradient-to-tr from-[#ff80b5] to-[#9089fc] opacity-30" style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)"></div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="lg:grid lg:grid-cols-12 lg:gap-8 items-center">
                <div class="sm:text-center md:max-w-2xl md:mx-auto lg:col-span-6 lg:text-left">
                    <div class="inline-flex items-center px-3 py-1 rounded-full border border-zinc-200 dark:border-zinc-800 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-sm mb-6">
                        <span class="flex h-2 w-2 rounded-full bg-red-600 mr-2"></span>
                        <span class="text-sm font-medium text-zinc-600 dark:text-zinc-400">{{ __('landing.hero.new_classes') }}</span>
                    </div>
                    <h1 class="text-4xl tracking-tight font-extrabold text-zinc-900 dark:text-white sm:text-5xl md:text-6xl lg:text-5xl xl:text-6xl">
                        <span class="block xl:inline">{{ __('landing.hero.title_1') }}</span>
                        <span class="block text-red-600 xl:inline">{{ __('landing.hero.title_2') }}</span>
                    </h1>
                    <p class="mt-3 text-base text-zinc-500 dark:text-zinc-400 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                        {{ __('landing.hero.description') }}
                    </p>
                    <div class="mt-8 sm:max-w-lg sm:mx-auto sm:text-center lg:text-left lg:mx-0">
                        <div class="flex flex-col sm:flex-row gap-4">
                            <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-lg text-white bg-red-600 hover:bg-red-700 md:py-4 md:text-lg md:px-10 transition shadow-lg shadow-red-600/20">
                                {{ __('landing.hero.start_trial') }}
                            </a>
                            <a href="#features" class="inline-flex items-center justify-center px-8 py-3 border border-zinc-300 dark:border-zinc-700 text-base font-medium rounded-lg text-zinc-700 dark:text-zinc-200 bg-white dark:bg-zinc-800 hover:bg-zinc-50 dark:hover:bg-zinc-700 md:py-4 md:text-lg md:px-10 transition">
                                {{ __('landing.hero.learn_more') }}
                            </a>
                        </div>
                    </div>
                </div>
                <div class="mt-12 relative sm:max-w-lg sm:mx-auto lg:mt-0 lg:max-w-none lg:mx-0 lg:col-span-6 lg:flex lg:items-center">
                    <div class="relative mx-auto w-full rounded-lg shadow-lg lg:max-w-md overflow-hidden">
                        <img class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=1050&q=80" alt="Gym workout">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div id="features" class="py-16 bg-white dark:bg-zinc-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-base text-red-600 font-semibold tracking-wide uppercase">{{ __('landing.features.subtitle') }}</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-zinc-900 dark:text-white sm:text-4xl">
                    {{ __('landing.features.title') }}
                </p>
                <p class="mt-4 max-w-2xl text-xl text-zinc-500 dark:text-zinc-400 mx-auto">
                    {{ __('landing.features.description') }}
                </p>
            </div>

            <div class="mt-16">
                <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    <!-- Feature 1 -->
                    <div class="pt-6">
                        <div class="flow-root bg-zinc-50 dark:bg-zinc-800 rounded-lg px-6 pb-8">
                            <div class="-mt-6">
                                <div>
                                    <span class="inline-flex items-center justify-center p-3 bg-red-600 rounded-md shadow-lg">
                                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                        </svg>
                                    </span>
                                </div>
                                <h3 class="mt-8 text-lg font-medium text-zinc-900 dark:text-white tracking-tight">{{ __('landing.features.equipment_title') }}</h3>
                                <p class="mt-5 text-base text-zinc-500 dark:text-zinc-400">
                                    {{ __('landing.features.equipment_desc') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Feature 2 -->
                    <div class="pt-6">
                        <div class="flow-root bg-zinc-50 dark:bg-zinc-800 rounded-lg px-6 pb-8">
                            <div class="-mt-6">
                                <div>
                                    <span class="inline-flex items-center justify-center p-3 bg-red-600 rounded-md shadow-lg">
                                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                        </svg>
                                    </span>
                                </div>
                                <h3 class="mt-8 text-lg font-medium text-zinc-900 dark:text-white tracking-tight">{{ __('landing.features.trainers_title') }}</h3>
                                <p class="mt-5 text-base text-zinc-500 dark:text-zinc-400">
                                    {{ __('landing.features.trainers_desc') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Feature 3 -->
                    <div class="pt-6">
                        <div class="flow-root bg-zinc-50 dark:bg-zinc-800 rounded-lg px-6 pb-8">
                            <div class="-mt-6">
                                <div>
                                    <span class="inline-flex items-center justify-center p-3 bg-red-600 rounded-md shadow-lg">
                                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </span>
                                </div>
                                <h3 class="mt-8 text-lg font-medium text-zinc-900 dark:text-white tracking-tight">{{ __('landing.features.access_title') }}</h3>
                                <p class="mt-5 text-base text-zinc-500 dark:text-zinc-400">
                                    {{ __('landing.features.access_desc') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Classes Section -->
    <div id="classes" class="py-16 bg-zinc-50 dark:bg-zinc-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-base text-red-600 font-semibold tracking-wide uppercase">{{ __('landing.classes.subtitle') }}</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-zinc-900 dark:text-white sm:text-4xl">
                    {{ __('landing.classes.title') }}
                </p>
                <p class="mt-4 max-w-2xl text-xl text-zinc-500 dark:text-zinc-400 mx-auto">
                    {{ __('landing.classes.description') }}
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Class 1 -->
                <div class="group relative rounded-lg overflow-hidden shadow-lg">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent z-10"></div>
                    <img src="https://images.unsplash.com/photo-1518611012118-696072aa579a?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" alt="HIIT" class="w-full h-64 object-cover group-hover:scale-105 transition duration-300">
                    <div class="absolute bottom-0 left-0 p-6 z-20">
                        <h3 class="text-xl font-bold text-white">{{ __('landing.classes.hiit_title') }}</h3>
                        <p class="text-zinc-300 text-sm mt-2">{{ __('landing.classes.hiit_desc') }}</p>
                    </div>
                </div>
                <!-- Class 2 -->
                <div class="group relative rounded-lg overflow-hidden shadow-lg">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent z-10"></div>
                    <img src="https://images.unsplash.com/photo-1599058945522-28d584b6f0ff?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" alt="Yoga" class="w-full h-64 object-cover group-hover:scale-105 transition duration-300">
                    <div class="absolute bottom-0 left-0 p-6 z-20">
                        <h3 class="text-xl font-bold text-white">{{ __('landing.classes.yoga_title') }}</h3>
                        <p class="text-zinc-300 text-sm mt-2">{{ __('landing.classes.yoga_desc') }}</p>
                    </div>
                </div>
                <!-- Class 3 -->
                <div class="group relative rounded-lg overflow-hidden shadow-lg">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent z-10"></div>
                    <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" alt="Strength" class="w-full h-64 object-cover group-hover:scale-105 transition duration-300">
                    <div class="absolute bottom-0 left-0 p-6 z-20">
                        <h3 class="text-xl font-bold text-white">{{ __('landing.classes.strength_title') }}</h3>
                        <p class="text-zinc-300 text-sm mt-2">{{ __('landing.classes.strength_desc') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Section -->
    <div class="bg-red-700">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:py-16 sm:px-6 lg:px-8 lg:py-20">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
                    {{ __('landing.stats.title') }}
                </h2>
                <p class="mt-3 text-xl text-red-200 sm:mt-4">
                    {{ __('landing.stats.subtitle') }}
                </p>
            </div>
            <dl class="mt-10 text-center sm:max-w-3xl sm:mx-auto sm:grid sm:grid-cols-3 sm:gap-8">
                <div class="flex flex-col">
                    <dt class="order-2 mt-2 text-lg leading-6 font-medium text-red-200">{{ __('landing.stats.members') }}</dt>
                    <dd class="order-1 text-5xl font-extrabold text-white">500+</dd>
                </div>
                <div class="flex flex-col mt-10 sm:mt-0">
                    <dt class="order-2 mt-2 text-lg leading-6 font-medium text-red-200">{{ __('landing.stats.classes_week') }}</dt>
                    <dd class="order-1 text-5xl font-extrabold text-white">40+</dd>
                </div>
                <div class="flex flex-col mt-10 sm:mt-0">
                    <dt class="order-2 mt-2 text-lg leading-6 font-medium text-red-200">{{ __('landing.stats.trainers') }}</dt>
                    <dd class="order-1 text-5xl font-extrabold text-white">12</dd>
                </div>
            </dl>
        </div>
    </div>

    <!-- Gallery Section -->
    <div id="gallery" class="py-16 bg-white dark:bg-zinc-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-base text-red-600 font-semibold tracking-wide uppercase">{{ __('landing.gallery.subtitle') }}</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-zinc-900 dark:text-white sm:text-4xl">
                    {{ __('landing.gallery.title') }}
                </p>
                <p class="mt-4 max-w-2xl text-xl text-zinc-500 dark:text-zinc-400 mx-auto">
                    {{ __('landing.gallery.description') }}
                </p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                <div class="relative h-64 rounded-lg overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" alt="Gym Interior" class="w-full h-full object-cover hover:scale-110 transition duration-500">
                </div>
                <div class="relative h-64 rounded-lg overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1571902943202-507ec2618e8f?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" alt="Weights" class="w-full h-full object-cover hover:scale-110 transition duration-500">
                </div>
                <div class="relative h-64 rounded-lg overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1576678927484-cc907957088c?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" alt="Treadmills" class="w-full h-full object-cover hover:scale-110 transition duration-500">
                </div>
                <div class="relative h-64 rounded-lg overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1599058945522-28d584b6f0ff?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" alt="Yoga Studio" class="w-full h-full object-cover hover:scale-110 transition duration-500">
                </div>
                <div class="relative h-64 rounded-lg overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" alt="Crossfit Area" class="w-full h-full object-cover hover:scale-110 transition duration-500">
                </div>
                <div class="relative h-64 rounded-lg overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1599058945522-28d584b6f0ff?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" alt="Dumbbells" class="w-full h-full object-cover hover:scale-110 transition duration-500">
                </div>
            </div>
        </div>
    </div>

    <!-- Pricing Section -->
    <div id="pricing" class="py-16 bg-zinc-50 dark:bg-zinc-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-3xl font-extrabold text-zinc-900 dark:text-white sm:text-4xl">
                    {{ __('landing.pricing.title') }}
                </h2>
                <p class="mt-4 text-xl text-zinc-500 dark:text-zinc-400">
                    {{ __('landing.pricing.subtitle') }}
                </p>
            </div>
            <div class="mt-12 space-y-4 sm:mt-16 sm:space-y-0 sm:grid sm:grid-cols-2 sm:gap-6 lg:max-w-4xl lg:mx-auto xl:max-w-none xl:mx-0 xl:grid-cols-3">
                <!-- Basic Plan -->
                <div class="border border-zinc-200 dark:border-zinc-800 rounded-lg shadow-sm divide-y divide-zinc-200 dark:divide-zinc-800 bg-white dark:bg-zinc-900">
                    <div class="p-6">
                        <h2 class="text-lg leading-6 font-medium text-zinc-900 dark:text-white">{{ __('landing.pricing.basic.name') }}</h2>
                        <p class="mt-4">
                            <span class="text-4xl font-extrabold text-zinc-900 dark:text-white">$29</span>
                            <span class="text-base font-medium text-zinc-500 dark:text-zinc-400">{{ __('landing.pricing.month') }}</span>
                        </p>
                        <p class="mt-4 text-sm text-zinc-500 dark:text-zinc-400">{{ __('landing.pricing.basic.desc') }}</p>
                        <a href="{{ route('register') }}" class="mt-8 block w-full bg-zinc-800 border border-zinc-800 rounded-md py-2 text-sm font-semibold text-white text-center hover:bg-zinc-900 dark:bg-zinc-700 dark:hover:bg-zinc-600 transition">{{ __('landing.pricing.basic.cta') }}</a>
                    </div>
                    <div class="pt-6 pb-8 px-6">
                        <h3 class="text-xs font-medium text-zinc-900 dark:text-white tracking-wide uppercase">{{ __('landing.pricing.whats_included') }}</h3>
                        <ul class="mt-6 space-y-4">
                            <li class="flex space-x-3">
                                <svg class="flex-shrink-0 h-5 w-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('landing.pricing.features.gym_access') }}</span>
                            </li>
                            <li class="flex space-x-3">
                                <svg class="flex-shrink-0 h-5 w-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('landing.pricing.features.locker_access') }}</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Pro Plan -->
                <div class="border border-red-500 rounded-lg shadow-md divide-y divide-zinc-200 dark:divide-zinc-800 bg-white dark:bg-zinc-900 relative">
                    <div class="absolute top-0 right-0 -mt-3 -mr-3 px-3 py-1 bg-red-600 text-white text-xs font-bold rounded-full uppercase tracking-wide">{{ __('landing.pricing.pro.popular') }}</div>
                    <div class="p-6">
                        <h2 class="text-lg leading-6 font-medium text-zinc-900 dark:text-white">{{ __('landing.pricing.pro.name') }}</h2>
                        <p class="mt-4">
                            <span class="text-4xl font-extrabold text-zinc-900 dark:text-white">$49</span>
                            <span class="text-base font-medium text-zinc-500 dark:text-zinc-400">{{ __('landing.pricing.month') }}</span>
                        </p>
                        <p class="mt-4 text-sm text-zinc-500 dark:text-zinc-400">{{ __('landing.pricing.pro.desc') }}</p>
                        <a href="{{ route('register') }}" class="mt-8 block w-full bg-red-600 border border-red-600 rounded-md py-2 text-sm font-semibold text-white text-center hover:bg-red-700 transition">{{ __('landing.pricing.pro.cta') }}</a>
                    </div>
                    <div class="pt-6 pb-8 px-6">
                        <h3 class="text-xs font-medium text-zinc-900 dark:text-white tracking-wide uppercase">{{ __('landing.pricing.whats_included') }}</h3>
                        <ul class="mt-6 space-y-4">
                            <li class="flex space-x-3">
                                <svg class="flex-shrink-0 h-5 w-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('landing.pricing.features.24_7_access') }}</span>
                            </li>
                            <li class="flex space-x-3">
                                <svg class="flex-shrink-0 h-5 w-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('landing.pricing.features.all_classes') }}</span>
                            </li>
                            <li class="flex space-x-3">
                                <svg class="flex-shrink-0 h-5 w-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('landing.pricing.features.guest_pass') }}</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Elite Plan -->
                <div class="border border-zinc-200 dark:border-zinc-800 rounded-lg shadow-sm divide-y divide-zinc-200 dark:divide-zinc-800 bg-white dark:bg-zinc-900">
                    <div class="p-6">
                        <h2 class="text-lg leading-6 font-medium text-zinc-900 dark:text-white">{{ __('landing.pricing.elite.name') }}</h2>
                        <p class="mt-4">
                            <span class="text-4xl font-extrabold text-zinc-900 dark:text-white">$89</span>
                            <span class="text-base font-medium text-zinc-500 dark:text-zinc-400">{{ __('landing.pricing.month') }}</span>
                        </p>
                        <p class="mt-4 text-sm text-zinc-500 dark:text-zinc-400">{{ __('landing.pricing.elite.desc') }}</p>
                        <a href="{{ route('register') }}" class="mt-8 block w-full bg-zinc-800 border border-zinc-800 rounded-md py-2 text-sm font-semibold text-white text-center hover:bg-zinc-900 dark:bg-zinc-700 dark:hover:bg-zinc-600 transition">{{ __('landing.pricing.elite.cta') }}</a>
                    </div>
                    <div class="pt-6 pb-8 px-6">
                        <h3 class="text-xs font-medium text-zinc-900 dark:text-white tracking-wide uppercase">{{ __('landing.pricing.whats_included') }}</h3>
                        <ul class="mt-6 space-y-4">
                            <li class="flex space-x-3">
                                <svg class="flex-shrink-0 h-5 w-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('landing.pricing.features.everything_pro') }}</span>
                            </li>
                            <li class="flex space-x-3">
                                <svg class="flex-shrink-0 h-5 w-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('landing.pricing.features.personal_training') }}</span>
                            </li>
                            <li class="flex space-x-3">
                                <svg class="flex-shrink-0 h-5 w-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('landing.pricing.features.nutrition_plan') }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Section -->
    <div id="contact" class="py-16 bg-white dark:bg-zinc-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-base text-red-600 font-semibold tracking-wide uppercase">{{ __('landing.contact.title') }}</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-zinc-900 dark:text-white sm:text-4xl">
                    {{ __('landing.contact.subtitle') }}
                </p>
                <p class="mt-4 max-w-2xl text-xl text-zinc-500 dark:text-zinc-400 mx-auto">
                    {{ __('landing.contact.description') }}
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                <!-- Contact Info -->
                <div class="bg-zinc-50 dark:bg-zinc-800 rounded-lg p-8">
                    <h3 class="text-2xl font-bold text-zinc-900 dark:text-white mb-6">{{ __('landing.contact.visit_us') }}</h3>
                    <div class="space-y-6">
                        <div class="flex items-start space-x-4">
                            <svg class="w-6 h-6 text-red-600 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <div>
                                <p class="font-medium text-zinc-900 dark:text-white">123 Fitness Blvd</p>
                                <p class="text-zinc-500 dark:text-zinc-400">Muscle City, GY 90210</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-4">
                            <svg class="w-6 h-6 text-red-600 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            <div>
                                <p class="font-medium text-zinc-900 dark:text-white">+1 (555) 123-4567</p>
                                <p class="text-zinc-500 dark:text-zinc-400">Mon-Fri: 5am - 11pm</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-4">
                            <svg class="w-6 h-6 text-red-600 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <div>
                                <p class="font-medium text-zinc-900 dark:text-white">info@biggym.com</p>
                                <p class="text-zinc-500 dark:text-zinc-400">{{ __('landing.contact.email_us_desc') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Google Maps Embed -->
                <div class="h-full min-h-[300px] rounded-lg overflow-hidden shadow-lg">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126920.2409783445!2d106.75947804176112!3d-6.229746499999995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e945e34b9d%3A0x5371bf0fdad786a2!2sJakarta%2C%20Special%20Capital%20Region%20of%20Jakarta!5e0!3m2!1sen!2sid!4v1652862458215!5m2!1sen!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-white dark:bg-zinc-900 border-t border-zinc-200 dark:border-zinc-800">
        <div class="max-w-7xl mx-auto py-12 px-4 overflow-hidden sm:px-6 lg:px-8">
            <div class="flex justify-center space-x-6">
                <a href="#" class="text-zinc-400 hover:text-zinc-500">
                    <span class="sr-only">Facebook</span>
                    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" />
                    </svg>
                </a>
                <a href="#" class="text-zinc-400 hover:text-zinc-500">
                    <span class="sr-only">Instagram</span>
                    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772 4.902 4.902 0 011.772-1.153c.636-.247 1.363-.416 2.427-.465 1.067-.047 1.409-.06 3.809-.06h.63zm1.673 5.378c-.845 0-1.54.695-1.54 1.543 0 .845.695 1.54 1.54 1.54.845 0 1.54-.695 1.54-1.54 0-.848-.695-1.543-1.54-1.543zm-4.69 0c-1.25 0-2.267 1.017-2.267 2.267 0 1.25 1.017 2.267 2.267 2.267 1.25 0 2.267-1.017 2.267-2.267 0-1.25-1.017-2.267-2.267-2.267z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
            <p class="mt-8 text-center text-base text-zinc-400">
                &copy; {{ date('Y') }} Big Gym. {{ __('landing.footer.rights_reserved') }}
            </p>
        </div>
    </footer>

    <script>
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            var menu = document.getElementById('mobile-menu');
            if (menu.classList.contains('hidden')) {
                menu.classList.remove('hidden');
            } else {
                menu.classList.add('hidden');
            }
        });

        // Language Dropdown
        const langButton = document.getElementById('lang-menu-button');
        const langMenu = document.getElementById('lang-menu');

        if (langButton && langMenu) {
            langButton.addEventListener('click', function(e) {
                e.stopPropagation();
                langMenu.classList.toggle('hidden');
            });

            document.addEventListener('click', function(e) {
                if (!langButton.contains(e.target) && !langMenu.contains(e.target)) {
                    langMenu.classList.add('hidden');
                }
            });
        }
    </script>
</body>
</html>
