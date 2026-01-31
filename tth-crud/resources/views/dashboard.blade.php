@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="mb-8 animate-fade-in-down">
    <h1 class="text-3xl font-bold text-slate-900 mb-2">Selamat Datang, Admin! 👋</h1>
    <p class="text-slate-500">Berikut adalah ringkasan data TTH Anda hari ini.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 animate-fade-in-down delay-100">
    <!-- Card TTH -->
    <a href="{{ route('tths.index') }}" class="group relative overflow-hidden bg-white/90 backdrop-blur-2xl border border-white/60 rounded-3xl p-6 shadow-xl shadow-indigo-100/50 hover:-translate-y-1 transition-all duration-300">
        <!-- Decorative Background Icon -->
        <div class="absolute -bottom-6 -right-6 opacity-[0.03] group-hover:opacity-10 transition-opacity transform -rotate-12 pointer-events-none">
            <svg class="w-40 h-40 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
        </div>
        
        <div class="relative z-10">
            <div class="flex items-start gap-4 mb-4">
                <div class="p-3.5 bg-gradient-to-br from-indigo-500 to-violet-600 rounded-2xl shadow-lg shadow-indigo-500/30 text-white shrink-0">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500 mb-1">Total Tanda Terima</p>
                    <h3 class="text-4xl font-bold text-slate-900 tracking-tight">{{ number_format($totalTths) }}</h3>
                </div>
            </div>
            
            <div class="flex items-center text-sm font-semibold text-indigo-600 group-hover:translate-x-1 transition-transform">
                Lihat semua data
                <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </div>
        </div>
    </a>

    <!-- Card Customers -->
    <a href="{{ route('customers.index') }}" class="group relative overflow-hidden bg-white/90 backdrop-blur-2xl border border-white/60 rounded-3xl p-6 shadow-xl shadow-amber-100/50 hover:-translate-y-1 transition-all duration-300">
        <!-- Decorative Background Icon -->
        <div class="absolute -bottom-6 -right-6 opacity-[0.03] group-hover:opacity-10 transition-opacity transform -rotate-12 pointer-events-none">
            <svg class="w-40 h-40 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
        </div>

        <div class="relative z-10">
            <div class="flex items-start gap-4 mb-4">
                <div class="p-3.5 bg-gradient-to-br from-amber-400 to-orange-500 rounded-2xl shadow-lg shadow-amber-500/30 text-white shrink-0">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500 mb-1">Total Customers</p>
                    <h3 class="text-4xl font-bold text-slate-900 tracking-tight">{{ number_format($totalCustomers) }}</h3>
                </div>
            </div>
            
            <div class="flex items-center text-sm font-semibold text-amber-600 group-hover:translate-x-1 transition-transform">
                Lihat semua customers
                <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </div>
        </div>
    </a>
</div>

<div class="mt-8 animate-fade-in-down delay-200">
    <h2 class="text-xl font-bold text-slate-800 mb-4">Aksi Cepat</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- New TTH Action -->
        <a href="{{ route('tths.create') }}" class="group relative overflow-hidden bg-white/80 backdrop-blur-xl border border-white/60 rounded-3xl p-6 shadow-lg shadow-indigo-100/50 hover:shadow-indigo-200/50 hover:-translate-y-1 transition-all duration-300 flex items-center gap-6">
            <div class="absolute inset-0 bg-gradient-to-r from-indigo-50/50 to-violet-50/50 opacity-0 group-hover:opacity-100 transition-opacity"></div>
            <div class="p-4 bg-indigo-100 text-indigo-600 rounded-2xl group-hover:bg-indigo-600 group-hover:text-white transition-colors duration-300 relative z-10">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            </div>
            <div class="relative z-10">
                <h3 class="text-lg font-bold text-slate-900 group-hover:text-indigo-700 transition-colors">Buat Tanda Terima</h3>
                <p class="text-sm text-slate-500 group-hover:text-indigo-600/80 transition-colors">Input data TTH baru</p>
            </div>
            <div class="ml-auto relative z-10">
                <div class="w-8 h-8 rounded-full bg-white text-indigo-600 flex items-center justify-center opacity-0 group-hover:opacity-100 transform translate-x-2 group-hover:translate-x-0 transition-all duration-300 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </div>
            </div>
        </a>

        <!-- New Customer Action -->
        <a href="{{ route('customers.create') }}" class="group relative overflow-hidden bg-white/80 backdrop-blur-xl border border-white/60 rounded-3xl p-6 shadow-lg shadow-amber-100/50 hover:shadow-amber-200/50 hover:-translate-y-1 transition-all duration-300 flex items-center gap-6">
            <div class="absolute inset-0 bg-gradient-to-r from-amber-50/50 to-orange-50/50 opacity-0 group-hover:opacity-100 transition-opacity"></div>
            <div class="p-4 bg-amber-100 text-amber-600 rounded-2xl group-hover:bg-amber-600 group-hover:text-white transition-colors duration-300 relative z-10">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
            </div>
            <div class="relative z-10">
                <h3 class="text-lg font-bold text-slate-900 group-hover:text-amber-700 transition-colors">Tambah Customer</h3>
                <p class="text-sm text-slate-500 group-hover:text-amber-600/80 transition-colors">Daftarkan pelanggan baru</p>
            </div>
             <div class="ml-auto relative z-10">
                <div class="w-8 h-8 rounded-full bg-white text-amber-600 flex items-center justify-center opacity-0 group-hover:opacity-100 transform translate-x-2 group-hover:translate-x-0 transition-all duration-300 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </div>
            </div>
        </a>
    </div>
</div>
@endsection
