@extends('layouts.app')

@section('title', 'Detail TTH')

@section('content')
<div class="mb-8">
    <a href="{{ route('tths.index') }}" class="inline-flex items-center text-sm text-slate-500 hover:text-indigo-600 transition-colors mb-4 group">
        <svg class="w-4 h-4 mr-1 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        Kembali ke Daftar
    </a>
    <div class="flex items-center justify-between">
         <div>
            <h1 class="text-2xl font-bold text-slate-900">Detail TTH <span class="text-indigo-600">{{ $tth->tth_no }}</span></h1>
            <p class="text-slate-500">Lihat informasi detail tanda terima.</p>
        </div>
        <div class="flex gap-2">

            <form action="{{ route('tths.destroy', $tth->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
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

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <x-card>
            <h2 class="text-lg font-semibold text-slate-800 mb-4 pb-2 border-b border-slate-100">Informasi Utama</h2>
            <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-4 gap-y-6">
                <div>
                    <dt class="text-sm font-medium text-slate-500">TTH No</dt>
                    <dd class="mt-1 text-lg font-semibold text-slate-900">{{ $tth->tth_no }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-slate-500">TTOTTP No</dt>
                    <dd class="mt-1 text-lg font-semibold text-slate-900">{{ $tth->ttottp_no }}</dd>
                </div>
                 <div>
                    <dt class="text-sm font-medium text-slate-500">Sales ID</dt>
                    <dd class="mt-1 text-lg font-semibold text-slate-900">{{ $tth->sales_id }}</dd>
                </div>
                 <div>
                    <dt class="text-sm font-medium text-slate-500">Doc Date</dt>
                    <dd class="mt-1 text-base text-slate-900">{{ $tth->doc_date ?? '-' }}</dd>
                </div>
            </dl>
        </x-card>
        
        <x-card>
             <h2 class="text-lg font-semibold text-slate-800 mb-4 pb-2 border-b border-slate-100">Detail Item</h2>
             <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100">
                            <th class="p-3 text-xs font-semibold tracking-wide text-slate-500 uppercase rounded-tl-lg">Jenis</th>
                            <th class="p-3 text-xs font-semibold tracking-wide text-slate-500 uppercase">Qty</th>
                            <th class="p-3 text-xs font-semibold tracking-wide text-slate-500 uppercase">Unit</th>
                            <th class="p-3 text-xs font-semibold tracking-wide text-slate-500 uppercase rounded-tr-lg text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($tth->details as $detail)
                            <tr>
                                <td class="p-3 font-medium text-slate-900">{{ $detail->jenis }}</td>
                                <td class="p-3 text-slate-600">{{ $detail->qty }}</td>
                                <td class="p-3 text-slate-600">{{ $detail->unit ?? '-' }}</td>
                                <td class="p-3 text-end">
                                     <a href="{{ route('tth-details.edit', $detail) }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-6 text-center text-slate-400 italic">
                                    Tidak ada detail item.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
             </div>
        </x-card>
    </div>
    
    <div class="lg:col-span-1 space-y-6">
        <x-card>
            <h2 class="text-lg font-semibold text-slate-800 mb-4 pb-2 border-b border-slate-100">Customer</h2>
            @if($tth->customer)
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-lg">
                        {{ substr($tth->customer->name, 0, 1) }}
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900">{{ $tth->customer->name }}</h3>
                        <p class="text-xs text-slate-500">{{ $tth->cust_id }}</p>
                    </div>
                </div>
                <div class="space-y-3 text-sm">
                    <div class="flex gap-2">
                        <svg class="w-4 h-4 text-slate-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span class="text-slate-600">{{ $tth->customer->address ?? '-' }}</span>
                    </div>
                     <div class="flex gap-2">
                        <svg class="w-4 h-4 text-slate-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        <span class="text-slate-600">{{ $tth->customer->phone ?? '-' }}</span>
                    </div>
                </div>
            @else
                <p class="text-slate-500 italic">Data customer tidak ditemukan.</p>
            @endif
        </x-card>
        
        <x-card>
             <h2 class="text-lg font-semibold text-slate-800 mb-4 pb-2 border-b border-slate-100">Status Penerimaan</h2>
             
             <div class="space-y-6">
                 @if($tth->received)
                    <div class="text-center p-6 bg-emerald-50 rounded-2xl border border-emerald-100">
                        <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <h3 class="text-emerald-800 font-bold text-lg">Sudah Diterima</h3>
                        <p class="text-emerald-600 text-sm mt-1">{{ \Carbon\Carbon::parse($tth->received_date)->isoFormat('D MMMM Y, HH:mm') }}</p>
                    </div>
                 @elseif($tth->failed_reason)
                    <div class="text-center p-6 bg-rose-50 rounded-2xl border border-rose-100">
                        <div class="w-16 h-16 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </div>
                        <h3 class="text-rose-800 font-bold text-lg">Gagal Diterima</h3>
                        <p class="text-rose-600 text-sm mt-1 mb-3">{{ $tth->failed_reason }}</p>
                        <button onclick="openStatusModal()" class="text-xs font-semibold text-rose-700 underline hover:text-rose-900">Ubah Status</button>
                    </div>
                 @else
                    <div class="text-center p-6 bg-slate-50 rounded-2xl border border-slate-100">
                        <div class="w-16 h-16 bg-white text-slate-400 rounded-full flex items-center justify-center mx-auto mb-3 shadow-sm">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h3 class="text-slate-700 font-semibold mb-4">Belum ada status penerimaan</h3>
                        <button type="button" onclick="openStatusModal()" class="w-full inline-flex items-center justify-center px-4 py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition-all font-medium shadow-lg shadow-indigo-500/30 hover:-translate-y-0.5">
                            Update Status
                        </button>
                    </div>
                 @endif
             </div>
        </x-card>
    </div>
</div>

<!-- Modal Update Status -->
<div id="statusModal" class="hidden fixed inset-0 z-50 overflow-y-auto w-full h-full" style="backdrop-filter: blur(5px);">
    <div class="fixed inset-0 bg-slate-900/60 transition-opacity" onclick="closeStatusModal()"></div>
    
    <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-2xl rounded-2xl bg-white transform transition-all scale-100">
        <div class="flex justify-between items-center mb-5">
            <h3 class="text-xl font-bold text-slate-900">Update Status Penerimaan</h3>
            <button type="button" onclick="closeStatusModal()" class="text-slate-400 hover:text-slate-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <form action="{{ route('tths.confirm-receipt', $tth->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PATCH')
            
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-3">Pilih Status</label>
                <div class="grid grid-cols-2 gap-4">
                    <label class="cursor-pointer">
                        <input type="radio" name="status" value="received" class="peer sr-only" checked onchange="toggleReason(false)">
                        <div class="p-3 rounded-xl border-2 border-slate-100 bg-white hover:bg-slate-50 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 transition-all text-center">
                            <div class="text-emerald-600 font-bold mb-1">Diterima</div>
                            <div class="text-xs text-slate-500">Barang sampai</div>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="status" value="failed" class="peer sr-only" onchange="toggleReason(true)">
                        <div class="p-3 rounded-xl border-2 border-slate-100 bg-white hover:bg-slate-50 peer-checked:border-rose-500 peer-checked:bg-rose-50 transition-all text-center">
                            <div class="text-rose-600 font-bold mb-1">Gagal</div>
                            <div class="text-xs text-slate-500">Batal / Masalah</div>
                        </div>
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Tanggal</label>
                <input type="datetime-local" name="received_date" required value="{{ now()->format('Y-m-d\TH:i') }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all">
            </div>

            <div id="reason-container" class="hidden">
                <label class="block text-sm font-medium text-slate-700 mb-2">Alasan Gagal <span class="text-rose-500">*</span></label>
                <textarea name="failed_reason" rows="3" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all placeholder:text-slate-400" placeholder="Jelaskan kenapa gagal diterima..."></textarea>
            </div>

            <button type="submit" class="w-full py-3.5 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 shadow-lg shadow-indigo-500/30 transition-all hover:-translate-y-0.5">
                Simpan Status
            </button>
        </form>
    </div>
</div>

<script>
    function openStatusModal() {
        document.getElementById('statusModal').classList.remove('hidden');
    }

    function closeStatusModal() {
        document.getElementById('statusModal').classList.add('hidden');
    }

    function toggleReason(show) {
        const container = document.getElementById('reason-container');
        const input = container.querySelector('textarea');
        if (show) {
            container.classList.remove('hidden');
            input.required = true;
        } else {
            container.classList.add('hidden');
            input.required = false;
        }
    }
</script>
    </div>
</div>
@endsection
