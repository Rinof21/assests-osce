<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Sistem Manajemen Aset Laptop & Peminjaman - OSCE Asset IT</title>

        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Tailwind CSS CDN Fallback for instant rendering -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        }
                    }
                }
            }
        </script>

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body {
                font-family: 'Plus Jakarta Sans', sans-serif;
            }
        </style>
    </head>
    <body class="bg-slate-50 text-slate-900 min-h-screen flex flex-col justify-between antialiased selection:bg-blue-600 selection:text-white">
        <!-- Header / Navigation -->
        <header class="w-full max-w-7xl mx-auto px-4 sm:px-6 py-4 z-20">
            <div class="bg-white border border-slate-200 rounded-2xl px-6 py-3.5 shadow-sm flex flex-col sm:flex-row justify-between items-center gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center shadow-md shadow-blue-500/20 text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <span class="font-extrabold text-xl tracking-tight text-slate-900">OSCE <span class="text-blue-600">Asset IT</span></span>
                        <p class="text-[11px] font-medium text-slate-500">Sistem Manajemen Aset & Peminjaman</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-md shadow-blue-500/20 transition-all text-sm flex items-center gap-2">
                            <span>Buka Dashboard</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 text-slate-600 hover:text-blue-600 font-semibold transition-colors text-sm">
                            Log in
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-5 py-2.5 bg-white hover:bg-slate-50 text-slate-800 font-semibold rounded-xl transition-all text-sm border border-slate-300 shadow-sm">
                                Register
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </header>

        <!-- Main Hero & Content -->
        <main class="w-full max-w-7xl mx-auto px-4 sm:px-6 py-8 md:py-12 space-y-12">
            <!-- Hero Row -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                
                <!-- Left Column: Copy & Actions -->
                <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blue-50 border border-blue-200 text-xs font-bold text-blue-700">
                        <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>
                        Sistem Inventaris Aset Laptop & Handover
                    </div>
                    
                    <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight text-slate-900 leading-tight">
                        Kelola Peminjaman Laptop & <br class="hidden sm:inline">
                        <span class="text-blue-600">Audit Aset Fakultas</span>
                    </h1>
                    
                    <p class="text-slate-600 text-base md:text-lg leading-relaxed max-w-2xl mx-auto lg:mx-0">
                        Platform terintegrasi untuk pelacakan unit laptop, verifikasi kelengkapan (charger & tas), pencatatan peminjaman OSCE / Tendik, serta audit riwayat yang akurat dan transparan.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-3 justify-center lg:justify-start pt-2">
                        @auth
                            <a href="{{ route('dashboard') }}" class="px-7 py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-500/20 transition-all text-center flex items-center justify-center gap-2">
                                <span>Masuk ke Dashboard</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-7 py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-500/20 transition-all text-center flex items-center justify-center gap-2">
                                <span>Log In ke Sistem</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                            </a>
                            <a href="#quick-accounts" class="px-7 py-3.5 bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 font-bold rounded-xl shadow-sm transition-all text-center">
                                Coba Akun Demo
                            </a>
                        @endauth
                    </div>
                </div>

                <!-- Right Column: Demo Accounts Box -->
                <div id="quick-accounts" class="lg:col-span-5">
                    <div class="bg-white p-6 sm:p-7 rounded-2xl border border-slate-200 shadow-lg space-y-5">
                        <div class="border-b border-slate-100 pb-3">
                            <h3 class="text-lg font-bold text-slate-900 flex items-center justify-between">
                                <span>Akun Uji Coba (Demo)</span>
                                <span class="px-2.5 py-0.5 text-xs font-bold bg-blue-100 text-blue-700 rounded-md">Quick Access</span>
                            </h3>
                            <p class="text-xs text-slate-500 mt-1">Pilih peran di bawah ini untuk mencoba sistem:</p>
                        </div>

                        <div class="space-y-3">
                            <!-- Super Admin Card -->
                            <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 flex items-center justify-between hover:bg-slate-100/80 transition-colors">
                                <div>
                                    <span class="px-2 py-0.5 text-[10px] font-bold bg-rose-100 text-rose-700 rounded uppercase">Super Admin / IT Leader</span>
                                    <p class="text-sm font-bold text-slate-800 mt-1">admin@osce.test</p>
                                    <p class="text-xs text-slate-500">Password: <span class="font-mono text-slate-700 font-semibold">password</span></p>
                                </div>
                                <a href="{{ route('login') }}?email=admin@osce.test" class="px-3 py-1.5 bg-white hover:bg-blue-600 hover:text-white text-slate-700 text-xs font-bold rounded-lg border border-slate-300 shadow-sm transition-all whitespace-nowrap">
                                    Gunakan &rarr;
                                </a>
                            </div>

                            <!-- Staff IT Card -->
                            <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 flex items-center justify-between hover:bg-slate-100/80 transition-colors">
                                <div>
                                    <span class="px-2 py-0.5 text-[10px] font-bold bg-blue-100 text-blue-700 rounded uppercase">Staff IT / Admin</span>
                                    <p class="text-sm font-bold text-slate-800 mt-1">staff@osce.test</p>
                                    <p class="text-xs text-slate-500">Password: <span class="font-mono text-slate-700 font-semibold">password</span></p>
                                </div>
                                <a href="{{ route('login') }}?email=staff@osce.test" class="px-3 py-1.5 bg-white hover:bg-blue-600 hover:text-white text-slate-700 text-xs font-bold rounded-lg border border-slate-300 shadow-sm transition-all whitespace-nowrap">
                                    Gunakan &rarr;
                                </a>
                            </div>

                            <!-- Tendik Card -->
                            <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 flex items-center justify-between hover:bg-slate-100/80 transition-colors">
                                <div>
                                    <span class="px-2 py-0.5 text-[10px] font-bold bg-emerald-100 text-emerald-700 rounded uppercase">Tendik / Peminjam</span>
                                    <p class="text-sm font-bold text-slate-800 mt-1">tendik@osce.test</p>
                                    <p class="text-xs text-slate-500">Password: <span class="font-mono text-slate-700 font-semibold">password</span></p>
                                </div>
                                <a href="{{ route('login') }}?email=tendik@osce.test" class="px-3 py-1.5 bg-white hover:bg-blue-600 hover:text-white text-slate-700 text-xs font-bold rounded-lg border border-slate-300 shadow-sm transition-all whitespace-nowrap">
                                    Gunakan &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Features Cards Grid -->
            <div class="pt-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                        <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center font-bold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <h4 class="font-bold text-slate-900 text-base">Master Laptop Units</h4>
                        <p class="text-xs text-slate-600 leading-relaxed">Pencatatan unit laptop, nomor seri, jenis tipe, dan pemantauan ketersediaan unit secara real-time.</p>
                    </div>

                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                        <div class="w-10 h-10 bg-indigo-100 text-indigo-600 rounded-xl flex items-center justify-center font-bold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h4 class="font-bold text-slate-900 text-base">Checklist Kelengkapan</h4>
                        <p class="text-xs text-slate-600 leading-relaxed">Verifikasi status kelengkapan charger, tas, dan fisik unit saat proses peminjaman maupun pengembalian.</p>
                    </div>

                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                        <div class="w-10 h-10 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center font-bold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <h4 class="font-bold text-slate-900 text-base">Audit Trail & Reports</h4>
                        <p class="text-xs text-slate-600 leading-relaxed">Laporan pengembalian yang belum lengkap (incomplete) serta riwayat audit lengkap untuk akuntabilitas aset.</p>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="w-full max-w-7xl mx-auto px-4 sm:px-6 py-6 border-t border-slate-200 text-center text-xs text-slate-500">
            &copy; 2026 Unit IT Fakultas. Seluruh Hak Cipta Dilindungi.
        </footer>
    </body>
</html>
