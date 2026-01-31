@extends('layouts.app')

@section('title', 'Edit Detail Hadiah')

@section('content')
<div class="mb-8">
    <a href="{{ route('tths.show', $detail->customerTth) }}" class="inline-flex items-center text-sm text-slate-500 hover:text-indigo-600 transition-colors mb-4 group">
        <svg class="w-4 h-4 mr-1 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        Kembali ke Detail TTH
    </a>
    <h1 class="text-2xl font-bold text-slate-900">Edit Detail Item</h1>
    <p class="text-slate-500">Perbarui informasi item TTH.</p>
</div>

<div class="max-w-xl">
    <x-card>
        <div class="p-4 bg-indigo-50 border border-indigo-100 rounded-xl mb-6 text-sm">
            <div class="flex gap-2 mb-1">
                <span class="font-semibold text-indigo-900 w-20">No TTH:</span>
                <span class="text-indigo-700">{{ $detail->customerTth?->tth_no }}</span>
            </div>
             <div class="flex gap-2">
                <span class="font-semibold text-indigo-900 w-20">Customer:</span>
                <span class="text-indigo-700">{{ $detail->customerTth?->customer?->name ?? '-' }}</span>
            </div>
        </div>

        <form method="post" action="{{ route('tth-details.update', $detail) }}" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Jenis Barang <span class="text-rose-500">*</span></label>
                <div class="grid grid-cols-2 gap-4">
                     <select name="jenis" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all duration-200 font-medium text-slate-700" required onchange="updateUnit(this)">
                        <option value="" disabled>-- Pilih Jenis --</option>
                        @foreach(['Emas 0.5 Gr', 'Emas 1 Gr', 'Emas 5 Gr', 'Emas 100 Gr', 'Voucher 50rb', 'Voucher 100rb'] as $opt)
                            <option value="{{ $opt }}" @selected(old('jenis', $detail->jenis) == $opt)>{{ $opt }}</option>
                        @endforeach
                    </select>
                    <div>
                         <label class="text-xs font-semibold text-slate-500 uppercase mb-1 block">Unit</label>
                         <input type="text" id="unit-input" name="unit" value="{{ old('unit', $detail->unit) }}" class="w-full px-4 py-3 bg-slate-100 border border-slate-200 rounded-xl focus:outline-none font-medium text-slate-500 cursor-not-allowed" readonly>
                    </div>
                </div>
            </div>

            <script>
                function updateUnit(selectElement) {
                    const unitInput = document.getElementById('unit-input');
                    const value = selectElement.value.toLowerCase();

                    if (value.includes('emas')) {
                        unitInput.value = 'Buah';
                    } else if (value.includes('voucher')) {
                        unitInput.value = 'Lembar';
                    } else {
                        unitInput.value = '';
                    }
                }

                document.addEventListener('DOMContentLoaded', () => {
                    const select = document.querySelector('select[name="jenis"]');
                    if(select && select.value) updateUnit(select);
                });
            </script>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Quantity <span class="text-rose-500">*</span></label>
                <x-input type="number" min="1" name="qty" value="{{ old('qty', $detail->qty) }}" required />
            </div>

            <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-100 mt-6">
                 <a href="{{ route('tths.show', $detail->customerTth) }}" class="px-5 py-2.5 text-sm font-medium text-slate-600 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl transition-all">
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
