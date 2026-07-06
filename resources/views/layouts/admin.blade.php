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
    <style>.safe-top { padding-top: env(safe-area-inset-top); }</style>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100"
    x-data="{ sidebarCollapsed: false, mobileOpen: false }"
    @keydown.escape.window="mobileOpen = false">

    <!-- Topbar -->
    <nav class="fixed top-0 left-0 right-0 z-50 flex h-16 items-center border-b border-slate-800 bg-slate-900/90 backdrop-blur safe-top">
        <div class="flex w-full items-center justify-between px-4 lg:px-8">
            <div class="flex items-center gap-3">
                <!-- Mobile hamburger -->
                <button @click="mobileOpen = !mobileOpen" class="rounded-lg p-2 text-slate-400 hover:bg-slate-800 md:hidden">
                    <svg x-show="!mobileOpen" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                    <svg x-show="mobileOpen" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
                <a href="{{ route('home') }}" class="text-xl font-bold tracking-tight text-cyan-400">MechaLend</a>
                <span class="hidden rounded-full bg-cyan-400/10 px-2 py-0.5 text-xs text-cyan-400 sm:inline">Admin</span>
            </div>
            <div class="flex items-center gap-3">
                <button onclick="toggleTheme()" class="rounded-lg p-2 text-slate-400 hover:bg-slate-800" title="Toggle tema">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"/></svg>
                </button>
                <span class="hidden text-sm text-slate-400 sm:inline">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-sm text-slate-300 hover:text-rose-400">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Mobile backdrop -->
    <div x-show="mobileOpen" class="fixed inset-0 z-40 bg-black/50 md:hidden" @click="mobileOpen = false" x-transition.opacity></div>

    <!-- Sidebar -->
    <aside
        class="fixed top-16 bottom-0 z-50 border-r border-slate-800 bg-slate-900 transition-all duration-200
               -translate-x-full md:translate-x-0"
        :class="{
            'translate-x-0': mobileOpen,
            'w-60': sidebarCollapsed === false || mobileOpen,
            'w-16': sidebarCollapsed && !mobileOpen,
        }"
    >
        <div class="flex flex-col h-full">
            <!-- Desktop collapse toggle -->
            <div class="hidden items-center justify-end p-3 md:flex">
                <button @click="sidebarCollapsed = !sidebarCollapsed" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-800">
                    <svg class="h-5 w-5 transition-transform" :class="sidebarCollapsed ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m18.75 4.5-7.5 7.5 7.5 7.5m-10.5-15L3.75 12l7.5 7.5"/>
                    </svg>
                </button>
            </div>
            <nav class="flex-1 overflow-y-auto space-y-1 px-2 pb-4">
                <a href="{{ route('dashboard') }}" @click="mobileOpen = false" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm {{ request()->routeIs('dashboard') ? 'bg-cyan-400/10 text-cyan-400' : 'text-slate-300 hover:bg-slate-800 hover:text-cyan-400' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    <span class="md:hidden" :class="{'md:inline': !sidebarCollapsed}">Dashboard</span>
                    <span class="hidden md:inline" x-show="!sidebarCollapsed || mobileOpen">Dashboard</span>
                </a>
                <a href="{{ route('categories.index') }}" @click="mobileOpen = false" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm {{ request()->routeIs('categories.*') ? 'bg-cyan-400/10 text-cyan-400' : 'text-slate-300 hover:bg-slate-800 hover:text-cyan-400' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z"/></svg>
                    <span class="md:hidden" :class="{'md:inline': !sidebarCollapsed}">Kategori</span>
                    <span class="hidden md:inline" x-show="!sidebarCollapsed || mobileOpen">Kategori</span>
                </a>
                <a href="{{ route('equipments.index') }}" @click="mobileOpen = false" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm {{ request()->routeIs('equipments.*') ? 'bg-cyan-400/10 text-cyan-400' : 'text-slate-300 hover:bg-slate-800 hover:text-cyan-400' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9"/></svg>
                    <span class="md:hidden" :class="{'md:inline': !sidebarCollapsed}">Alat</span>
                    <span class="hidden md:inline" x-show="!sidebarCollapsed || mobileOpen">Alat</span>
                </a>
                <a href="{{ route('borrowings.index') }}" @click="mobileOpen = false" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm {{ request()->routeIs('borrowings.*') ? 'bg-cyan-400/10 text-cyan-400' : 'text-slate-300 hover:bg-slate-800 hover:text-cyan-400' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15a2.25 2.25 0 0 1 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z"/></svg>
                    <span class="md:hidden" :class="{'md:inline': !sidebarCollapsed}">Peminjaman</span>
                    <span class="hidden md:inline" x-show="!sidebarCollapsed || mobileOpen">Peminjaman</span>
                </a>
            </nav>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="min-h-screen pt-16 transition-all duration-200 md:ml-16" :class="{ 'md:ml-60': !sidebarCollapsed }">
        <div class="p-4 pb-6 md:p-6 lg:p-8">
            @if(session('success'))
                <div class="mb-6 rounded-lg border border-emerald-400/30 bg-emerald-400/10 p-4 text-emerald-400">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mb-6 rounded-lg border border-rose-400/30 bg-rose-400/10 p-4 text-rose-400">{{ session('error') }}</div>
            @endif
            @yield('admin-content')
        </div>
    </main>

    @stack('scripts')
</body>
</html>
