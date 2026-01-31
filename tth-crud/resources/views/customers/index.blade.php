@extends('layouts.app')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Daftar Customer</h1>
        <p class="text-slate-500">Kelola data pelanggan dan informasinya.</p>
    </div>
    <a href="{{ route('customers.create') }}" class="group inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-amber-500 to-orange-500 text-white rounded-xl hover:from-amber-400 hover:to-orange-400 transition-all duration-300 font-semibold shadow-xl shadow-amber-500/30 hover:-translate-y-0.5 relative overflow-hidden">
        <div class="absolute inset-0 bg-white/20 translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-700 pointer-events-none transform skew-x-12"></div>
        <svg class="w-5 h-5 mr-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Tambah Customer
    </a>
</div>

<x-card class="mb-6">
    <form action="{{ route('customers.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="md:col-span-3">
            <label class="text-xs font-semibold text-slate-500 uppercase mb-1 block">Pencarian Customer</label>
            <div class="relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Nama, Alamat, Kota, atau No Telepon..." class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all font-medium text-slate-700">
                <svg class="w-5 h-5 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
        </div>
        <div class="flex items-end">
             <button type="submit" class="w-full px-4 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition-colors font-semibold shadow-lg shadow-indigo-500/20">
                Cari Data
            </button>
        </div>
    </form>
</x-card>

<x-card>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-100">
                    <th class="p-4 text-xs font-semibold tracking-wide text-slate-500 uppercase">#</th>
                    <th class="p-4 text-xs font-semibold tracking-wide text-slate-500 uppercase">Nama</th>
                    <th class="p-4 text-xs font-semibold tracking-wide text-slate-500 uppercase">Alamat</th>
                    <th class="p-4 text-xs font-semibold tracking-wide text-slate-500 uppercase">Kota</th>
                    <th class="p-4 text-xs font-semibold tracking-wide text-slate-500 uppercase">Telepon</th>
                    <th class="p-4 text-xs font-semibold tracking-wide text-slate-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($customers as $customer)
                    <tr class="hover:bg-slate-50/80 transition-colors group">
                        <td class="p-4 text-slate-500 font-mono text-sm">
                            {{ $loop->iteration + ($customers->currentPage() - 1) * $customers->perPage() }}
                        </td>
                        <td class="p-4 font-medium text-slate-900">
                            {{ $customer->name }}
                        </td>
                        <td class="p-4 text-slate-600 text-sm max-w-[200px] truncate" title="{{ $customer->address }}">
                            {{ $customer->address }}
                        </td>
                         <td class="p-4 text-slate-600 text-sm">
                            {{ $customer->city }}
                        </td>
                        <td class="p-4 text-slate-600 text-sm font-mono">
                            {{ $customer->phone }}
                        </td>
                        <td class="p-4">
                             <div class="flex items-center gap-2 opacity-60 group-hover:opacity-100 transition-opacity">

                                <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                         <td colspan="6" class="p-8 text-center text-slate-400">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-12 h-12 mb-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                <p>Belum ada data Customer tersedia.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-6">
            {{ $customers->links() }}
        </div>
    </div>
</x-card>
@endsection
