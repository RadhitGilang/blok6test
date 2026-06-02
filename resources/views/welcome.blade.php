<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'LAB TEFA PPLG') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100 min-h-screen flex flex-col antialiased selection:bg-indigo-500 selection:text-white">
    
    @if (Route::has('login'))
        <header class="w-full max-w-7xl mx-auto px-6 py-4 flex justify-between items-center z-10">
            <div class="flex items-center space-x-2">
                <span class="font-bold text-lg tracking-tight bg-gradient-to-r from-indigo-600 to-violet-500 bg-clip-text text-transparent dark:from-indigo-400">
                    LAB TEFA PPLG
                </span>
            </div>

            <nav class="flex items-center gap-3">
                @auth
                    <a href="{{ url('/dashboard') }}" 
                       class="inline-flex items-center justify-center px-4 py-2 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 active:scale-95 rounded-xl shadow-sm transition-all duration-150">
                    </a>
                @else
                    <a href="{{ route('login') }}" 
                       class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-200 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
                        Log in
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" 
                           class="inline-flex items-center justify-center px-4 py-2 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 active:scale-95 rounded-xl shadow-md shadow-indigo-500/10 transition-all duration-150">
                            Register
                        </a>
                    @endif
                @endauth
            </nav>
        </header>
    @endif

    <main class="flex-1 flex items-center justify-center px-6 py-12 relative overflow-hidden">
        <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-indigo-500/10 dark:bg-indigo-500/5 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-3xl text-center z-10">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300 mb-6 border border-indigo-100 dark:border-indigo-800/50">
                🚀 Sistem Informasi Manajemen Inventaris
            </span>
            
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-gray-900 dark:text-white mb-6 leading-tight">
                Peminjaman Alat <br class="hidden sm:inline">
                <span class="bg-gradient-to-r from-indigo-600 via-purple-600 to-violet-500 bg-clip-text text-transparent dark:from-indigo-400 dark:to-violet-400">
                    Lab TEFA PPLG Lebih Teratur
                </span>
            </h1>

            <p class="text-base sm:text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto mb-10 leading-relaxed">
                Kelola stok peralatan, pantau data pengguna, dan lakukan transaksi peminjaman alat laboratorium RPL/PPLG secara real-time dan terintegrasi aman dalam satu sistem.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                @auth
                    <a href="{{ url('/dashboard') }}" 
                       class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 text-base font-semibold text-white bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 rounded-xl shadow-lg shadow-indigo-500/20 active:scale-98 transition-all">
                        Mulai Pinjam Alat
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" 
                       class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 text-base font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-lg shadow-indigo-500/20 active:scale-98 transition-all">
                        Masuk ke Akun
                    </a>
                    <a href="{{ route('register') }}" 
                       class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 text-base font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 border border-gray-200 dark:border-gray-700 rounded-xl transition-all">
                        Daftar Akun Baru
                    </a>
                @endauth
            </div>
        </div>
    </main>

    <footer class="w-full max-w-7xl mx-auto px-6 py-4 text-center text-xs text-gray-500 dark:text-gray-500 border-t border-gray-100 dark:border-gray-800/50">
        &copy; {{ date('Y') }} {{ config('app.name', 'LAB TEFA PPLG') }}. All rights reserved.
    </footer>

</body>
</html>