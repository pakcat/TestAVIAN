@extends('layouts.app')

@section('title', 'Detail Customer')

@section('content')
<div class="mb-8">
    <a href="{{ route('customers.index') }}" class="inline-flex items-center text-sm text-slate-500 hover:text-indigo-600 transition-colors mb-4 group">
        <svg class="w-4 h-4 mr-1 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        Kembali ke Daftar
    </a>
    <div class="flex items-center justify-between">
         <div>
            <h1 class="text-2xl font-bold text-slate-900">Detail Customer</h1>
            <p class="text-slate-500">Informasi lengkap pelanggan.</p>
        </div>
        <div class="flex gap-2">

            <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-rose-600 text-white rounded-xl hover:bg-rose-700 transition-all font-medium shadow-md shadow-rose-500/20">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    Hapus
                </button>
            </form>
        </div>
    </div>
</div>

<div class="max-w-3xl">
    <x-card>
        <div class="flex items-center gap-4 mb-8">
            <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-indigo-50 to-violet-50 flex items-center justify-center text-indigo-600 font-bold text-3xl border border-indigo-100">
                {{ substr($customer->name, 0, 1) }}
            </div>
            <div>
                <h2 class="text-2xl font-bold text-slate-900">{{ $customer->name }}</h2>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700 mt-2">
                    ID: {{ $customer->cust_id }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                 <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1 block">Alamat</label>
                 <p class="text-slate-900 font-medium text-lg leading-relaxed">{{ $customer->address ?: '-' }}</p>
                 <p class="text-slate-500 mt-1">{{ $customer->city }}</p>
            </div>
             <div>
                 <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1 block">Kode Cabang</label>
                 <p class="text-slate-900 font-medium text-lg">{{ $customer->branch_code ?: '-' }}</p>
            </div>
             <div>
                 <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1 block">Nomor Telepon</label>
                 <p class="text-slate-900 font-mono text-lg flex items-center gap-2">
                    @if($customer->phone_no)
                        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        {{ $customer->phone_no }}
                    @else
                        -
                    @endif
                 </p>
            </div>
        </div>
    </x-card>
</div>
@endsection
