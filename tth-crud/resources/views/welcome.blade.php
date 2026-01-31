<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>TTH Management System</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased bg-slate-900 overflow-x-hidden selection:bg-indigo-500 selection:text-white">
        
        <!-- Background Gradients -->
        <div class="fixed inset-0 z-0 pointer-events-none">
            <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] rounded-full bg-indigo-600/20 blur-[100px] animate-pulse"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] rounded-full bg-violet-600/20 blur-[100px] animate-pulse" style="animation-delay: 2s"></div>
        </div>

        <div class="relative z-10 min-h-screen flex flex-col">
            <!-- Navbar -->
            <nav class="w-full px-6 py-4 flex justify-between items-center backdrop-blur-md bg-white/5 border-b border-white/10 sticky top-0 z-50">
                <div class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 to-violet-400">
                    TTH System
                </div>
                <div>
                   <a href="{{ route('tths.index') }}" class="inline-flex items-center justify-center px-5 py-2 text-sm font-medium text-white transition-all bg-indigo-600 border border-transparent rounded-full hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 focus:ring-offset-slate-900">
                        Masuk Dashboard
                   </a>
                </div>
            </nav>

            <!-- Hero Section -->
            <main class="flex-1 flex items-center justify-center px-6">
                <div class="text-center max-w-4xl mx-auto space-y-8">
                    <div class="inline-flex items-center px-3 py-1 rounded-full border border-indigo-500/30 bg-indigo-500/10 text-indigo-300 text-xs font-medium mb-4">
                        <span class="w-2 h-2 rounded-full bg-indigo-400 mr-2 animate-pulse"></span>
                        Sistem Manajemen Terbaru v2.0
                    </div>
                    
                    <h1 class="text-5xl md:text-7xl font-bold tracking-tight text-white leading-tight">
                        Kelola Tanda Terima <br class="hidden md:block" />
                        <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 via-purple-400 to-violet-400">Lebih Efisien & Cepat</span>
                    </h1>
                    
                    <p class="text-lg md:text-xl text-slate-400 max-w-2xl mx-auto font-light leading-relaxed">
                        Platform modern untuk memantau, mengelola, dan mengarsipkan tanda terima harian dengan mudah. Tingkatkan produktivitas tim Anda hari ini.
                    </p>

                    <div class="flex flex-col md:flex-row items-center justify-center gap-4 pt-4">
                        <a href="{{ route('tths.index') }}" class="w-full md:w-auto inline-flex items-center justify-center px-8 py-4 text-base font-bold text-white transition-all bg-gradient-to-r from-indigo-600 to-violet-600 rounded-full hover:shadow-lg hover:shadow-indigo-500/30 hover:scale-105 active:scale-95 duration-200">
                            Mulai Sekarang
                            <svg class="w-5 h-5 ml-2 -mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                        </a>
                        <a href="#features" class="w-full md:w-auto inline-flex items-center justify-center px-8 py-4 text-base font-semibold text-white transition-all bg-white/5 border border-white/10 rounded-full hover:bg-white/10 hover:border-white/20 backdrop-blur-sm">
                            Pelajari Fitur
                        </a>
                    </div>
                </div>
            </main>

            <!-- Features Preview (Visual Only) -->
            <section id="features" class="py-20 px-6 border-t border-white/5 bg-slate-900/50 backdrop-blur-sm">
                <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8 text-white">
                    <div class="p-8 rounded-3xl bg-white/5 border border-white/10 hover:border-indigo-500/50 transition-colors group">
                        <div class="w-12 h-12 rounded-2xl bg-indigo-500/20 flex items-center justify-center mb-6 group-hover:bg-indigo-500/30 transition-colors">
                            <svg class="w-6 h-6 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Pencatatan Digital</h3>
                        <p class="text-slate-400 font-light">Simpan data tanda terima dengan format terstruktur dan mudah dicari kapan saja.</p>
                    </div>
                     <div class="p-8 rounded-3xl bg-white/5 border border-white/10 hover:border-indigo-500/50 transition-colors group">
                        <div class="w-12 h-12 rounded-2xl bg-violet-500/20 flex items-center justify-center mb-6 group-hover:bg-violet-500/30 transition-colors">
                            <svg class="w-6 h-6 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Layanan Pelanggan</h3>
                        <p class="text-slate-400 font-light">Kelola data pelanggan dan riwayat transaksi mereka dalam satu tampilan terpadu.</p>
                    </div>
                     <div class="p-8 rounded-3xl bg-white/5 border border-white/10 hover:border-indigo-500/50 transition-colors group">
                        <div class="w-12 h-12 rounded-2xl bg-fuchsia-500/20 flex items-center justify-center mb-6 group-hover:bg-fuchsia-500/30 transition-colors">
                            <svg class="w-6 h-6 text-fuchsia-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Kecepatan Tinggi</h3>
                        <p class="text-slate-400 font-light">Dibangun dengan teknologi terbaru untuk performa maksimal dan waktu load minimal.</p>
                    </div>
                </div>
            </section>

            <footer class="py-8 text-center text-slate-500 text-sm border-t border-white/5 bg-slate-900">
                &copy; {{ date('Y') }} TTH System. All rights reserved.
            </footer>
        </div>
    </body>
</html>
