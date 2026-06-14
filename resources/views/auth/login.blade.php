<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Griya Properti</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="manifest" href="/manifest.json">
    {{-- PWA --}}
    <meta name="theme-color" content="#4F46E5">
    <link rel="apple-touch-icon" href="/icon-192.png">
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js');
            });
        }
    </script>
</head>
<body class="h-full font-sans antialiased">
<div class="min-h-screen flex">

    {{-- Kiri — Branding --}}
    <div class="hidden lg:flex lg:w-1/2 bg-indigo-600 flex-col justify-between p-12">
        <div>
            <h1 class="text-white font-bold text-2xl tracking-tight">Griya Properti</h1>
            <p class="text-indigo-200 text-sm mt-1">Sistem Pengelolaan Kontrakan</p>
        </div>
        <div>
            <blockquote class="text-white text-xl font-medium leading-relaxed">
                "Kelola properti sewa Anda dengan mudah, transparan, dan efisien."
            </blockquote>
            <p class="text-indigo-300 text-sm mt-4">Griya Properti — v1.0</p>
        </div>
        <div class="flex gap-6 text-indigo-300 text-xs">
            <span>✦ Manajemen Unit</span>
            <span>✦ Tagihan Otomatis</span>
            <span>✦ Laporan Real-time</span>
        </div>
    </div>

    {{-- Kanan — Form Login --}}
    <div class="w-full lg:w-1/2 flex items-center justify-center p-8">
        <div class="w-full max-w-sm">

            {{-- Logo mobile --}}
            <div class="lg:hidden mb-8 text-center">
                <h1 class="text-indigo-600 font-bold text-2xl">Griya Properti</h1>
                <p class="text-slate-500 text-sm mt-1">Sistem Pengelolaan Kontrakan</p>
            </div>

            <h2 class="text-2xl font-bold text-slate-900 mb-1">Selamat datang</h2>
            <p class="text-slate-500 text-sm mb-8">Masuk ke akun Anda untuk melanjutkan</p>

            {{-- Session Status --}}
            @if (session('status'))
                <div class="mb-4 px-4 py-3 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm rounded-lg">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1">
                        Email
                    </label>
                    <input id="email" type="email" name="email"
                           value="{{ old('email') }}"
                           required autofocus autocomplete="username"
                           class="w-full px-3 py-2.5 text-sm border rounded-lg transition
                                  focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent
                                  {{ $errors->has('email') ? 'border-red-400 bg-red-50' : 'border-slate-200 bg-white' }}"
                           placeholder="nama@email.com">
                    @error('email')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="mb-6">
                    <div class="flex items-center justify-between mb-1">
                        <label for="password" class="block text-sm font-medium text-slate-700">
                            Password
                        </label>
                        @if (Route::has('password.request'))
                            {{-- <a href="{{ route('password.request') }}"
                               class="text-xs text-indigo-600 hover:text-indigo-800 transition">
                                Lupa password?
                            </a> --}}
                        @endif
                    </div>
                    <input id="password" type="password" name="password"
                           required autocomplete="current-password"
                           class="w-full px-3 py-2.5 text-sm border rounded-lg transition
                                  focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent
                                  {{ $errors->has('password') ? 'border-red-400 bg-red-50' : 'border-slate-200 bg-white' }}"
                           placeholder="••••••••">
                    @error('password')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center gap-2 mb-6">
                    <input id="remember_me" type="checkbox" name="remember"
                           class="w-4 h-4 rounded border-slate-300 text-indigo-600
                                  focus:ring-indigo-500 cursor-pointer">
                    <label for="remember_me" class="text-sm text-slate-600 cursor-pointer">
                        Ingat saya
                    </label>
                </div>

                {{-- Submit --}}
                <button type="submit"
                        class="w-full py-2.5 bg-indigo-600 text-white text-sm font-semibold
                               rounded-lg hover:bg-indigo-700 active:bg-indigo-800
                               transition focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    Masuk
                </button>
            </form>

            <p class="text-center text-xs text-slate-400 mt-8">
                © {{ date('Y') }} Griya Properti. All rights reserved.
            </p>
        </div>
    </div>

</div>
</body>
</html>
