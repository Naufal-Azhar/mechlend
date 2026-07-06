<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MechaLend')</title>
    <meta name="theme-color" content="#22d3ee">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="MechaLend">
    <link rel="manifest" href="/manifest.json">
    <link rel="apple-touch-icon" href="/icons/icon-192x192.svg">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* ponytail: safe area for iPhone notch + home indicator */
        .safe-top { padding-top: env(safe-area-inset-top); }
        .safe-bottom { padding-bottom: env(safe-area-inset-bottom); }
    </style>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100"
    x-data="{ mobileMenu: false }"
    @keydown.escape.window="mobileMenu = false">

    <!-- Topbar -->
    <nav class="sticky top-0 z-50 border-b border-slate-800 bg-slate-900/90 backdrop-blur safe-top">
        <div class="px-4 lg:px-10">
            <div class="flex h-16 items-center justify-between">
                <!-- Left: hamburger + logo -->
                <div class="flex items-center gap-4">
                    <button @click="mobileMenu = !mobileMenu" class="rounded-lg p-2 text-slate-400 hover:bg-slate-800 md:hidden">
                        <svg x-show="!mobileMenu" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                        <svg x-show="mobileMenu" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                    </button>
                    <a href="{{ route('home') }}" class="text-xl font-bold tracking-tight text-cyan-400">MechaLend</a>
                </div>

                <!-- Desktop nav links -->
                <div class="hidden items-center gap-6 md:flex">
                    <a href="{{ route('home') }}" class="text-sm text-slate-300 hover:text-cyan-400">Katalog</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="text-sm text-slate-300 hover:text-cyan-400">Dashboard</a>
                        @if(auth()->user()->isStudent())
                            <a href="{{ route('carts.index') }}" class="text-sm text-slate-300 hover:text-cyan-400">Keranjang</a>
                            <a href="{{ route('borrowings.index') }}" class="text-sm text-slate-300 hover:text-cyan-400">Riwayat</a>
                        @endif
                    @endauth
                </div>

                <!-- Right: theme + user -->
                <div class="flex items-center gap-3">
                    <button onclick="toggleTheme()" class="rounded-lg p-2 text-slate-400 hover:bg-slate-800" title="Toggle tema">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"/></svg>
                    </button>
                    @auth
                        <span class="hidden text-sm text-slate-400 sm:inline">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="text-sm text-slate-300 hover:text-rose-400">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm text-slate-300 hover:text-cyan-400">Login</a>
                        <a href="{{ route('register') }}" class="hidden rounded-lg bg-cyan-400 px-3 py-1.5 text-sm font-semibold text-slate-950 hover:bg-cyan-300 sm:inline">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile menu drawer -->
    <div
        x-show="mobileMenu"
        x-transition:enter="transition-opacity duration-200"
        x-transition:leave="transition-opacity duration-150"
        class="fixed inset-0 z-40 md:hidden"
        @click="mobileMenu = false"
    >
        <div class="absolute inset-0 bg-black/50" @click="mobileMenu = false"></div>
        <div
            class="absolute left-0 top-16 bottom-0 w-60 border-r border-slate-800 bg-slate-900 p-4 shadow-xl"
            @click.stop
            x-transition:enter="transition-transform duration-200"
            x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition-transform duration-150"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
        >
            <nav class="space-y-1">
                <a href="{{ route('home') }}" @click="mobileMenu = false" class="block rounded-lg px-3 py-2.5 text-sm text-slate-300 hover:bg-slate-800 hover:text-cyan-400">🏠 Katalog</a>
                @auth
                    <a href="{{ route('dashboard') }}" @click="mobileMenu = false" class="block rounded-lg px-3 py-2.5 text-sm text-slate-300 hover:bg-slate-800 hover:text-cyan-400">📊 Dashboard</a>
                    @if(auth()->user()->isStudent())
                        <a href="{{ route('carts.index') }}" @click="mobileMenu = false" class="block rounded-lg px-3 py-2.5 text-sm text-slate-300 hover:bg-slate-800 hover:text-cyan-400">🛒 Keranjang</a>
                        <a href="{{ route('borrowings.index') }}" @click="mobileMenu = false" class="block rounded-lg px-3 py-2.5 text-sm text-slate-300 hover:bg-slate-800 hover:text-cyan-400">📋 Riwayat</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" @click="mobileMenu = false" class="block rounded-lg px-3 py-2.5 text-sm text-slate-300 hover:bg-slate-800 hover:text-cyan-400">🔑 Login</a>
                    <a href="{{ route('register') }}" @click="mobileMenu = false" class="block rounded-lg px-3 py-2.5 text-sm text-slate-300 hover:bg-slate-800 hover:text-cyan-400">✨ Daftar</a>
                @endauth
            </nav>
        </div>
    </div>

    <!-- Main Content -->
    <main class="px-4 py-6 pb-24 md:pb-6 lg:px-10 lg:py-8">
        @if(session('success'))
            <div class="mb-6 rounded-lg border border-emerald-400/30 bg-emerald-400/10 p-4 text-emerald-400">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 rounded-lg border border-rose-400/30 bg-rose-400/10 p-4 text-rose-400">
                {{ session('error') }}
            </div>
        @endif
        @yield('content')
    </main>

    <!-- Bottom nav (mobile only, student only) -->
    @auth
        @if(auth()->user()->isStudent())
            <x-bottom-nav />
        @endif
    @endauth

    @stack('scripts')
</body>
</html>
