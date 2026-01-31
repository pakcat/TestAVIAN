@extends('layouts.app')

@section('title', 'Edit Customer')

@section('content')
<div class="mb-8">
    <a href="{{ route('customers.index') }}" class="inline-flex items-center text-sm text-slate-500 hover:text-indigo-600 transition-colors mb-4 group">
        <svg class="w-4 h-4 mr-1 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        Kembali ke Daftar
    </a>
    <h1 class="text-2xl font-bold text-slate-900">Edit Customer</h1>
    <p class="text-slate-500">Perbarui informasi customer.</p>
</div>

<div class="max-w-3xl">
    <x-card>
        <form method="post" action="{{ route('customers.update', $customer) }}" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- CustID -->
                <div class="md:col-span-1">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Customer ID <span class="text-rose-500">*</span></label>
                    <x-input name="cust_id" value="{{ old('cust_id', $customer->cust_id) }}" required />
                </div>

                <!-- Name -->
                <div class="md:col-span-1">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Nama Lengkap <span class="text-rose-500">*</span></label>
                    <x-input name="name" value="{{ old('name', $customer->name) }}" required />
                </div>

                <!-- Address -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Alamat Lengkap</label>
                    <x-input name="address" value="{{ old('address', $customer->address) }}" />
                </div>

                <!-- Branch -->
                <div class="md:col-span-1">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Branch Code</label>
                    <x-input name="branch_code" value="{{ old('branch_code', $customer->branch_code) }}" />
                </div>

                <!-- Phone -->
                <div class="md:col-span-1">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Nomor Telepon</label>
                    <x-input name="phone_no" value="{{ old('phone_no', $customer->phone_no) }}" />
                </div>
            </div>

            <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-100 mt-6">
                 <a href="{{ route('customers.index') }}" class="px-5 py-2.5 text-sm font-medium text-slate-600 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl transition-all">
                    Batal
                </a>
                <x-button type="submit">
                    Simpan Perubahan
                </x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
