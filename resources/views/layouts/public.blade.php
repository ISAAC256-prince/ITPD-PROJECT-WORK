<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('description', 'Learn about the Smart Waste System for cleaner Kampala communities.')">
    <title>@yield('title', 'Smart Waste') | Smart Waste System</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col font-sans antialiased text-gray-900">
    <header class="border-b border-[#e4e9e2] bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-5 px-5 py-4 sm:px-8">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3" aria-label="Smart Waste home">
                <span class="flex h-10 w-10 items-center justify-center rounded-md bg-[#d6ef91] text-[#173d2d]">
                    <i class="fas fa-recycle text-lg" aria-hidden="true"></i>
                </span>
                <span>
                    <span class="block text-base font-bold text-[#15382d]">Smart Waste</span>
                    <span class="block text-[10px] font-semibold uppercase tracking-[0.14em] text-gray-500">Kampala City</span>
                </span>
            </a>
            <nav class="flex items-center gap-4 text-sm font-semibold sm:gap-7" aria-label="Public navigation">
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'text-primary-700' : 'text-gray-600 hover:text-primary-700' }}">About</a>
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'text-primary-700' : 'text-gray-600 hover:text-primary-700' }}">Contact</a>
                <a href="{{ route('home') }}" class="rounded-md bg-primary-700 px-4 py-2.5 text-white transition hover:bg-primary-800">Sign in</a>
            </nav>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-[#123a2d] text-white">
        <div class="mx-auto grid max-w-7xl gap-8 px-5 py-10 sm:px-8 md:grid-cols-[1.4fr_1fr_1fr]">
            <div>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-md bg-[#d6ef91] text-[#173d2d]"><i class="fas fa-recycle" aria-hidden="true"></i></span>
                    <span class="font-bold">Smart Waste</span>
                </a>
                <p class="mt-4 max-w-sm text-sm leading-6 text-white/65">Working together for cleaner streets and more responsive waste collection in Kampala.</p>
            </div>
            <div>
                <h2 class="text-sm font-bold uppercase tracking-wider text-[#d6ef91]">Explore</h2>
                <div class="mt-4 flex flex-col items-start gap-3 text-sm text-white/75">
                    <a class="hover:text-white" href="{{ route('about') }}">About us</a>
                    <a class="hover:text-white" href="{{ route('contact') }}">Contact us</a>
                    <a class="hover:text-white" href="{{ route('home') }}">Home Page</a>
                    <a class="hover:text-white" href="{{ route('home') }}">Sign in</a>
                </div>
            </div>
            <div>
                <h2 class="text-sm font-bold uppercase tracking-wider text-[#d6ef91]">Our community</h2>
                <p class="mt-4 text-sm leading-6 text-white/75">Kampala, Uganda</p>
                <p class="mt-1 text-sm leading-6 text-white/55">A cleaner city starts with all of us.</p>
            </div>
        </div>
        <div class="border-t border-white/15">
            <p class="mx-auto max-w-7xl px-5 py-4 text-xs text-white/55 sm:px-8">&copy; {{ now()->year }} Smart Waste System. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
