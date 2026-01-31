@extends('layouts.app')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Daftar Tanda Terima</h1>
        <p class="text-slate-500">Kelola semua data TTH Anda di sini.</p>
    </div>
    <a href="{{ route('tths.create') }}" class="group inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-indigo-600 to-violet-600 text-white rounded-xl hover:from-indigo-500 hover:to-violet-500 transition-all duration-300 font-semibold shadow-xl shadow-indigo-500/30 hover:-translate-y-0.5 relative overflow-hidden">
        <div class="absolute inset-0 bg-white/20 translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-700 pointer-events-none transform skew-x-12"></div>
        <svg class="w-5 h-5 mr-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Tambah Baru
    </a>
</div>

<x-card class="mb-6">
    <form action="{{ route('tths.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="md:col-span-2">
            <label class="text-xs font-semibold text-slate-500 uppercase mb-1 block">Pencarian</label>
            <div class="relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari No TTH, Sales ID, atau Customer..." class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all font-medium text-slate-700">
                <svg class="w-5 h-5 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
        </div>
        <div>
            <label class="text-xs font-semibold text-slate-500 uppercase mb-1 block">Status</label>
            <select name="status" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all font-medium text-slate-700">
                <option value="">Semua Status</option>
                <option value="pending" @selected(request('status') === 'pending')>Belum Diterima</option>
                <option value="received" @selected(request('status') === 'received')>Diterima</option>
                <option value="failed" @selected(request('status') === 'failed')>Gagal</option>
            </select>
        </div>
        <div class="flex items-end">
             <button type="submit" class="w-full px-4 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition-colors font-semibold shadow-lg shadow-indigo-500/20">
                Filter Data
            </button>
        </div>
    </form>
</x-card>

<x-card>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-100">
                    <th class="p-4 text-xs font-semibold tracking-wide text-slate-500 uppercase">TTH No</th>
                    <th class="p-4 text-xs font-semibold tracking-wide text-slate-500 uppercase">Customer</th>
                    <th class="p-4 text-xs font-semibold tracking-wide text-slate-500 uppercase">Status</th>
                    <th class="p-4 text-xs font-semibold tracking-wide text-slate-500 uppercase text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($tths as $tth)
                    <tr class="hover:bg-slate-50/80 transition-colors group">
                        <td class="p-4">
                            <div class="font-bold text-indigo-900">{{ $tth->tth_no }}</div>
                            <div class="text-xs text-slate-400">{{ \Carbon\Carbon::parse($tth->created_at)->format('d/m/Y') }}</div>
                        </td>
                        <td class="p-4">
                            <div class="font-medium text-slate-900">{{ $tth->customer->name }}</div>
                            <div class="text-xs text-slate-400">{{ $tth->customer->city ?? '-' }}</div>
                        </td>
                         <td class="p-4">
                            @if($tth->received)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-1.5"></span>
                                    Diterima
                                </span>
                            @elseif($tth->failed_reason)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-rose-100 text-rose-800 border border-rose-200">
                                    <span class="w-1.5 h-1.5 bg-rose-500 rounded-full mr-1.5"></span>
                                    Gagal
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                    <span class="w-1.5 h-1.5 bg-slate-400 rounded-full mr-1.5"></span>
                                    Pending
                                </span>
                            @endif
                        </td>
                        <td class="p-4 text-right">
                            <div class="flex items-center justify-end gap-2 opacity-60 group-hover:opacity-100 transition-opacity">
                                @if(!$tth->received)
                                     <button onclick="openStatusModal('{{ $tth->id }}', '{{ $tth->tth_no }}')" class="p-2 text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors" title="Update Status">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </button>
                                @endif
                                <a href="{{ route('tths.show', $tth->id) }}" class="p-2 text-slate-600 hover:bg-slate-100 rounded-lg transition-colors" title="Lihat Detail">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                </a>
                                <form action="{{ route('tths.destroy', $tth->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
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
                        <td colspan="4" class="p-12 text-center text-slate-400">
                             <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                                     <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <h3 class="text-lg font-medium text-slate-900">Data tidak ditemukan</h3>
                                <p class="text-sm text-slate-500 mt-1">Coba ubah filter atau kata kunci pencarian Anda.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-6">
            {{ $tths->links() }}
        </div>
    </div>
</x-card>

<!-- Modal Update Status (Reused logic) -->
<div id="statusModal" class="hidden fixed inset-0 z-50 overflow-y-auto w-full h-full" style="backdrop-filter: blur(5px);">
    <div class="fixed inset-0 bg-slate-900/60 transition-opacity" onclick="closeStatusModal()"></div>
    
    <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-2xl rounded-2xl bg-white transform transition-all scale-100">
        <div class="flex justify-between items-center mb-5">
            <h3 class="text-xl font-bold text-slate-900">Update Status: <span id="modal-tth-no" class="text-indigo-600"></span></h3>
            <button type="button" onclick="closeStatusModal()" class="text-slate-400 hover:text-slate-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <form id="status-form" method="POST" class="space-y-5">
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
    function openStatusModal(id, no) {
        document.getElementById('modal-tth-no').textContent = no;
        // Construct action URL: /tths/{id}/confirm-receipt
        const form = document.getElementById('status-form');
         form.action = `/tths/${id}/confirm-receipt`;
        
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
@endsection
