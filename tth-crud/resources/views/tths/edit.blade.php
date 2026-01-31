@extends('layouts.app')

@section('title', 'Edit TTH')

@section('content')
<div class="mb-8">
    <a href="{{ route('tths.index') }}" class="inline-flex items-center text-sm text-slate-500 hover:text-indigo-600 transition-colors mb-4 group">
        <svg class="w-4 h-4 mr-1 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        Kembali ke Daftar
    </a>
    <h1 class="text-2xl font-bold text-slate-900">Edit Tanda Terima</h1>
    <p class="text-slate-500">Perbarui informasi data TTH.</p>
</div>

<form method="post" action="{{ route('tths.update', $tth->id) }}" class="space-y-6">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Form Info -->
        <div class="lg:col-span-2 space-y-6">
             <x-card>
                <h2 class="text-lg font-semibold text-slate-800 mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Informasi Dasar
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">TTH No <span class="text-rose-500">*</span></label>
                        <x-input name="tth_no" value="{{ old('tth_no', $tth->tth_no) }}" required />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">TTOTTP No <span class="text-rose-500">*</span></label>
                        <x-input name="ttottp_no" value="{{ old('ttottp_no', $tth->ttottp_no) }}" required />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Sales ID <span class="text-rose-500">*</span></label>
                        <x-input name="sales_id" value="{{ old('sales_id', $tth->sales_id) }}" required />
                    </div>
                     <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Tanggal Dokumen</label>
                        <x-input type="datetime-local" name="doc_date" value="{{ old('doc_date', $tth->doc_date) }}" />
                    </div>
                </div>
            </x-card>

            <x-card>
                 <h2 class="text-lg font-semibold text-slate-800 mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Informasi Customer
                </h2>
                
                <div class="space-y-4">
                     <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Pilih Customer <span class="text-rose-500">*</span></label>
                        <select name="cust_id" id="cust_id" required class="w-full px-4 py-3 bg-white/50 border border-slate-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all duration-200 font-medium text-slate-700">
                            <option value="" disabled>-- Pilih customer --</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->cust_id }}" @selected(old('cust_id', $tth->cust_id) === $customer->cust_id)>
                                    {{ $customer->name }} ({{ $customer->cust_id }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </x-card>

             <x-card>
                <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-100">
                    <h2 class="text-lg font-semibold text-slate-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        Detail Barang
                    </h2>
                    <button type="button" id="add-detail" class="text-sm font-medium text-indigo-600 hover:text-indigo-700 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah Item
                    </button>
                </div>

                <div class="space-y-3" id="details-container">
                     @php
                        // Combine existing details specific logic if needed, or just use old input
                        // Use existing relation if old input is empty
                        $currentDetails = old('details', $tth->details->map(fn($d) => ['jenis' => $d->jenis, 'qty' => $d->qty])->toArray());
                        if(empty($currentDetails)) $currentDetails = [['jenis' => '', 'qty' => 1]];
                    @endphp
                    
                    @foreach ($currentDetails as $i => $d)
                        <div class="detail-row flex items-start gap-3 p-3 rounded-xl border border-slate-100 bg-slate-50/50 hover:bg-slate-50 transition-colors">
                            <div class="flex-1">
                                <label class="text-xs font-semibold text-slate-500 uppercase mb-1 block">Jenis Barang</label>
                                <x-input name="details[{{ $i }}][jenis]" value="{{ $d['jenis'] ?? '' }}" placeholder="Contoh: Emas 0.5 Gr" required />
                            </div>
                            <div class="w-24">
                                <label class="text-xs font-semibold text-slate-500 uppercase mb-1 block">Qty</label>
                                <x-input type="number" min="1" name="details[{{ $i }}][qty]" value="{{ $d['qty'] ?? 1 }}" required />
                            </div>
                            <div class="pt-6">
                                <button type="button" class="remove-detail p-2 text-rose-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors">
                                    <svg class="w-5 h-5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </x-card>
        </div>

        <!-- Sidebar Info -->
        <div class="lg:col-span-1 space-y-6">
            <x-card>
                <h2 class="text-lg font-semibold text-slate-800 mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Status Penerimaan
                </h2>
                
                <div class="space-y-4">
                     <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Status</label>
                         <select name="received" class="w-full px-4 py-3 bg-white/50 border border-slate-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all">
                            <option value="0" @selected(old('received', (string)$tth->received) === '0')>Belum Diterima</option>
                            <option value="1" @selected(old('received', (string)$tth->received) === '1')>Sudah Diterima</option>
                        </select>
                    </div>
                     <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Tanggal Terima</label>
                        <x-input type="datetime-local" name="received_date" value="{{ old('received_date', $tth->received_date) }}" />
                    </div>
                     <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Alasan Gagal (Jika ada)</label>
                        <textarea name="failed_reason" rows="3" class="w-full px-4 py-3 bg-white/50 border border-slate-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all placeholder:text-slate-400">{{ old('failed_reason', $tth->failed_reason) }}</textarea>
                    </div>
                </div>
            </x-card>

            <div class="sticky top-6">
                 <x-button class="w-full justify-center shadow-xl shadow-indigo-500/20 py-4 text-lg">
                    Perbarui Data
                </x-button>
                <a href="{{ route('tths.index') }}" class="block text-center mt-4 text-sm text-slate-500 hover:text-slate-800">
                    Batalkan
                </a>
            </div>
        </div>
    </div>
</form>

@endsection

@push('scripts')
<script>
    const container = document.getElementById('details-container');
    const addBtn = document.getElementById('add-detail');

    function renumber() {
        container.querySelectorAll('.detail-row').forEach((row, idx) => {
            row.querySelectorAll('input').forEach(input => {
                input.name = input.name.replace(/details\[\d+\]/, `details[${idx}]`);
            });
        });
    }

    addBtn.addEventListener('click', () => {
        const idx = container.querySelectorAll('.detail-row').length;
        const div = document.createElement('div');
        div.className = 'detail-row flex items-start gap-3 p-3 rounded-xl border border-slate-100 bg-slate-50/50 hover:bg-slate-50 transition-colors animate-fade-in-down';
        div.innerHTML = `
             <div class="flex-1">
                <label class="text-xs font-semibold text-slate-500 uppercase mb-1 block">Jenis Barang</label>
                <input class="w-full px-4 py-3 bg-white/50 border border-slate-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all duration-200 font-medium placeholder:text-slate-400 disabled:opacity-50 disabled:cursor-not-allowed" name="details[${idx}][jenis]" placeholder="Contoh: Emas 0.5 Gr" required>
            </div>
            <div class="w-24">
                <label class="text-xs font-semibold text-slate-500 uppercase mb-1 block">Qty</label>
                <input type="number" min="1" class="w-full px-4 py-3 bg-white/50 border border-slate-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all duration-200 font-medium placeholder:text-slate-400 disabled:opacity-50 disabled:cursor-not-allowed" name="details[${idx}][qty]" value="1" required>
            </div>
            <div class="pt-6">
                <button type="button" class="remove-detail p-2 text-rose-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors">
                    <svg class="w-5 h-5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </button>
            </div>
        `;
        container.appendChild(div);
    });

    container.addEventListener('click', (e) => {
        if (e.target.classList.contains('remove-detail')) {
            e.target.closest('.detail-row').remove();
            if (container.querySelectorAll('.detail-row').length === 0) addBtn.click();
            renumber();
        }
    });
</script>
@endpush
