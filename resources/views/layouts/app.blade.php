<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Griya Properti') }} — @yield('title', 'Dashboard')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- PWA --}}
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#4F46E5">
    <link rel="apple-touch-icon" href="/icon-192.png">
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js');
            });
        }
    </script>
    @stack('styles')
</head>
<body class="bg-slate-50 font-sans text-slate-900 antialiased">

<div style="display:flex; min-height:100vh;" x-data="{ sidebarOpen: true }">

    {{-- Sidebar --}}
    <aside style="width:256px; flex-shrink:0;"
        class="bg-white border-r border-slate-200 flex flex-col h-screen sticky top-0">

        {{-- Logo --}}
        <div class="flex items-center h-16 px-5 border-b border-slate-200 flex-shrink-0">
            <span class="text-indigo-600 font-bold text-lg">Griya Properti</span>
        </div>

        {{-- Menu --}}
        <nav class="flex-1 overflow-y-auto py-4 px-2 space-y-1">
            @foreach($sidebarMenu as $menu)
                <a href="{{ route($menu['route']) }}"
                class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors
                        {{ request()->routeIs($menu['route'] . '*')
                            ? 'bg-indigo-50 text-indigo-600 font-medium'
                            : 'text-slate-500 hover:bg-slate-50 hover:text-slate-700' }}">
                    <span class="w-5">@include('components.icons.' . $menu['icon'])</span>
                    <span>{{ $menu['label'] }}</span>
                </a>
            @endforeach
        </nav>

        {{-- User Footer --}}
        <div class="border-t border-slate-200 p-3 flex-shrink-0">
            @php $profileRoute = auth()->user()->role . '.profile.edit'; @endphp
            <div class="flex items-center gap-3">
                <a href="{{ route($profileRoute) }}"
                class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center
                        text-indigo-600 font-semibold text-sm flex-shrink-0
                        hover:bg-indigo-200 transition"
                title="Edit Profile">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </a>
                <div class="flex-1 min-w-0">
                    <a href="{{ route($profileRoute) }}" class="hover:text-indigo-600 transition">
                        <p class="text-sm font-medium text-slate-900 truncate">{{ auth()->user()->name }}</p>
                    </a>
                    <p class="text-xs text-slate-500 capitalize">{{ auth()->user()->role }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-slate-400 hover:text-red-500" title="Keluar">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Main --}}
    <div style="flex:1; display:flex; flex-direction:column; min-width:0;">

        {{-- Navbar --}}
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6 flex-shrink-0">
            <h1 class="text-lg font-semibold text-slate-800">@yield('title', 'Dashboard')</h1>
            <div class="flex items-center gap-3">
                @if(in_array(auth()->user()->role, ['penyewa', 'manajer']))
                @php
                    $notifRoute = auth()->user()->role === 'manajer'
                        ? 'manajer.notifikasi.index'
                        : 'penyewa.notifikasi.index';
                @endphp
                <a href="{{ route($notifRoute) }}"
                class="relative p-1.5 text-slate-500 hover:text-indigo-600 rounded-lg hover:bg-slate-100 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12
                                0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </a>
                @endif
                <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-semibold text-sm">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>
        </header>

        {{-- Content --}}
        <main style="flex:1; overflow-y:auto;" class="p-6">
            @if(session('success'))
                <x-alert type="success" :message="session('success')" />
            @endif
            @if(session('error'))
                <x-alert type="error" :message="session('error')" />
            @endif
            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>
