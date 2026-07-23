<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Sistem Manajemen Aset Laptop & Peminjaman - OSCE</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=outfit:300,400,600,700,900&display=swap" rel="stylesheet" />

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body {
                font-family: 'Outfit', sans-serif;
            }
        </style>
    </head>
    <body class="antialiased bg-slate-950 text-white min-h-screen relative overflow-x-hidden flex flex-col justify-between">
        <!-- Glow Orbs -->
        <div class="absolute top-[-10%] left-[-10%] w-[50vw] h-[50vw] bg-blue-600/10 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[50vw] h-[50vw] bg-indigo-600/10 rounded-full blur-[120px] pointer-events-none"></div>

        <!-- Header -->
        <header class="w-full max-w-7xl mx-auto px-6 py-6 flex justify-between items-center z-10">
            <div class="flex items-center gap-3">
                <div class="p-2.5 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl shadow-lg shadow-blue-500/20">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <span class="font-extrabold text-xl tracking-tight bg-gradient-to-r from-white via-slate-200 to-slate-400 bg-clip-text text-transparent">OSCE Asset IT</span>
            </div>
            
            <div class="flex gap-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-5 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold rounded-xl shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 text-sm">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-5 py-2 text-slate-300 hover:text-white font-semibold transition-colors duration-200 text-sm">
                        Log in
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-5 py-2 bg-slate-800 hover:bg-slate-700 text-white font-semibold rounded-xl transition-all duration-200 text-sm border border-slate-700">
                            Register
                        </a>
                    @endif
                @endauth
            </div>
        </header>

        <!-- Main Hero -->
        <main class="w-full max-w-7xl mx-auto px-6 py-12 flex flex-col lg:flex-row gap-12 items-center z-10 my-auto">
            <!-- Left Panel: Text & CTA -->
            <div class="flex-1 space-y-8 text-center lg:text-left">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-blue-500/10 border border-blue-500/20 text-xs font-bold text-blue-400">
                    <span class="w-2 h-2 rounded-full bg-blue-500 animate-ping"></span>
                    Sistem Manajemen Aset Laptop & Peminjaman
                </div>
                
                <h1 class="text-4xl md:text-6xl font-black tracking-tight leading-none text-white">
                    Kelola Aset IT & Handover <br class="hidden md:inline">
                    <span class="bg-gradient-to-r from-blue-400 via-indigo-400 to-purple-400 bg-clip-text text-transparent">Secara Real-Time</span>
                </h1>
                
                <p class="text-slate-400 text-base md:text-lg max-w-xl mx-auto lg:mx-0">
                    Sistem pelacakan unit laptop, checklist kelengkapan charger & tas, verifikasi handovers (OSCE / Tendik), serta riwayat audit terstruktur untuk menjamin transparansi kelengkapan aset fakultas.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-8 py-4 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold rounded-2xl shadow-xl shadow-blue-500/20 transition-all duration-300 transform hover:-translate-y-0.5 text-center">
                            Masuk ke Dashboard Utama
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-8 py-4 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold rounded-2xl shadow-xl shadow-blue-500/20 transition-all duration-300 transform hover:-translate-y-0.5 text-center">
                            Log In ke Sistem
                        </a>
                        <a href="#quick-accounts" class="px-8 py-4 bg-slate-900 hover:bg-slate-800 text-slate-300 hover:text-white border border-slate-800 rounded-2xl font-bold transition-all duration-200 text-center">
                            Coba Akun Demo
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Right Panel: Demo / Test Accounts Cards -->
            <div id="quick-accounts" class="flex-1 w-full max-w-md lg:max-w-none bg-slate-900/50 backdrop-blur-md p-8 rounded-3xl border border-slate-800/80 shadow-2xl space-y-6">
                <div>
                    <h3 class="text-lg font-bold text-white">Akun Uji Coba (Demo Accounts)</h3>
                    <p class="text-xs text-slate-500">Gunakan akun di bawah ini untuk mencoba berbagai peran sistem</p>
                </div>

                <div class="space-y-4">
                    <!-- Super Admin Card -->
                    <div class="p-4 bg-slate-950/60 rounded-2xl border border-slate-800 flex justify-between items-center hover:border-slate-700 transition-colors duration-200">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-red-500/10 text-red-400 rounded-md border border-red-500/20 uppercase">Super Admin / IT Leader</span>
                            </div>
                            <p class="text-sm font-semibold text-white mt-1">admin@osce.test</p>
                            <p class="text-xs text-slate-500">Pass: <span class="font-mono text-slate-400">password</span></p>
                        </div>
                        <a href="{{ route('login') }}?email=admin@osce.test" class="px-3 py-1.5 bg-slate-800 hover:bg-blue-600 text-slate-300 hover:text-white text-xs font-bold rounded-lg transition-colors">
                            Gunakan
                        </a>
                    </div>

                    <!-- Staff IT Card -->
                    <div class="p-4 bg-slate-950/60 rounded-2xl border border-slate-800 flex justify-between items-center hover:border-slate-700 transition-colors duration-200">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-blue-500/10 text-blue-400 rounded-md border border-blue-500/20 uppercase">Staff IT / Admin</span>
                            </div>
                            <p class="text-sm font-semibold text-white mt-1">staff@osce.test</p>
                            <p class="text-xs text-slate-500">Pass: <span class="font-mono text-slate-400">password</span></p>
                        </div>
                        <a href="{{ route('login') }}?email=staff@osce.test" class="px-3 py-1.5 bg-slate-800 hover:bg-blue-600 text-slate-300 hover:text-white text-xs font-bold rounded-lg transition-colors">
                            Gunakan
                        </a>
                    </div>

                    <!-- Tendik Card -->
                    <div class="p-4 bg-slate-950/60 rounded-2xl border border-slate-800 flex justify-between items-center hover:border-slate-700 transition-colors duration-200">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-green-500/10 text-green-400 rounded-md border border-green-500/20 uppercase">Tendik / Peminjam</span>
                            </div>
                            <p class="text-sm font-semibold text-white mt-1">tendik@osce.test</p>
                            <p class="text-xs text-slate-500">Pass: <span class="font-mono text-slate-400">password</span></p>
                        </div>
                        <a href="{{ route('login') }}?email=tendik@osce.test" class="px-3 py-1.5 bg-slate-800 hover:bg-blue-600 text-slate-300 hover:text-white text-xs font-bold rounded-lg transition-colors">
                            Gunakan
                        </a>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="w-full max-w-7xl mx-auto px-6 py-6 border-t border-slate-900 text-center text-xs text-slate-600 z-10">
            &copy; 2026 Unit IT Fakultas. Seluruh Hak Cipta Dilindungi.
        </footer>
    </body>
</html>
