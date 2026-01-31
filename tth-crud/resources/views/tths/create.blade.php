@extends('layouts.app')

@section('title', 'Tambah TTH')

@section('content')
<div class="mb-8">
    <a href="{{ route('tths.index') }}" class="inline-flex items-center text-sm text-slate-500 hover:text-indigo-600 transition-colors mb-4 group">
        <svg class="w-4 h-4 mr-1 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        Kembali ke Daftar
    </a>
    <h1 class="text-2xl font-bold text-slate-900">Buat Tanda Terima Baru</h1>
    <p class="text-slate-500">Isi formulir di bawah untuk membuat TTH baru.</p>
</div>

<form method="post" action="{{ route('tths.store') }}" class="space-y-6">
    @csrf

    <div class="max-w-4xl mx-auto space-y-6">
        <!-- Info Dasar -->
        <x-card>
            <h2 class="text-lg font-semibold text-slate-800 mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Informasi Dasar
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">TTH No <span class="text-rose-500">*</span></label>
                    <x-input name="tth_no" value="{{ old('tth_no') }}" required placeholder="Nomor TTH" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">TTOTTP No <span class="text-rose-500">*</span></label>
                    <x-input name="ttottp_no" value="{{ old('ttottp_no') }}" required placeholder="Nomor TTOTTP" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Sales ID <span class="text-rose-500">*</span></label>
                    <x-input name="sales_id" value="{{ old('sales_id') }}" required placeholder="ID Sales" />
                </div>
                 <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Tanggal Dokumen</label>
                    <x-input type="datetime-local" name="doc_date" value="{{ old('doc_date') }}" />
                </div>
            </div>
        </x-card>

        <!-- Use a grid for Customer and Details if needed, or just stack them. Stacking is fine for clean flow. -->
        
        <x-card>
             <h2 class="text-lg font-semibold text-slate-800 mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                Informasi Customer
            </h2>
            
            <div class="space-y-4">
                 <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Pilih Customer <span class="text-rose-500">*</span></label>
                    <div class="flex gap-2">
                        <select name="cust_id" id="cust_id" required class="flex-1 w-full px-4 py-3 bg-white/50 border border-slate-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all duration-200 font-medium text-slate-700">
                            <option value="" disabled @selected(old('cust_id') === null)>-- Pilih customer --</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->cust_id }}" @selected(old('cust_id') === $customer->cust_id)>
                                    {{ $customer->name }} ({{ $customer->cust_id }})
                                </option>
                            @endforeach
                        </select>
                        <button type="button" data-modal-target="createCustomerModal" class="px-4 py-2 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-100 transition-colors font-semibold shadow-sm border border-indigo-100">
                            + Baru
                        </button>
                    </div>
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
                    $oldDetails = old('details', [['jenis' => '', 'qty' => 1]]);
                @endphp
                @foreach ($oldDetails as $i => $d)
                    <div class="detail-row flex items-start gap-3 p-3 rounded-xl border border-slate-100 bg-slate-50/50 hover:bg-slate-50 transition-colors">
                        <div class="flex-1">
                            <label class="text-xs font-semibold text-slate-500 uppercase mb-1 block">Jenis Barang</label>
                            <select class="jenis-select w-full px-4 py-3 bg-white/50 border border-slate-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all duration-200 font-medium text-slate-700" name="details[{{ $i }}][jenis]" required onchange="updateUnit(this)">
                                <option value="" disabled @selected(($d['jenis'] ?? '') == '')>-- Pilih Jenis --</option>
                                @foreach(['Emas 0.5 Gr', 'Emas 1 Gr', 'Emas 5 Gr', 'Emas 100 Gr', 'Voucher 50rb', 'Voucher 100rb'] as $opt)
                                    <option value="{{ $opt }}" @selected(($d['jenis'] ?? '') == $opt)>{{ $opt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="w-32">
                            <label class="text-xs font-semibold text-slate-500 uppercase mb-1 block">Unit</label>
                            <input type="text" class="unit-input w-full px-4 py-3 bg-slate-100 border border-slate-200 rounded-xl focus:outline-none font-medium text-slate-500 cursor-not-allowed" name="details[{{ $i }}][unit]" value="{{ $d['unit'] ?? '' }}" readonly>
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

        <!-- Action Buttons -->
        <div class="flex items-center justify-end gap-3 pt-4">
             <a href="{{ route('tths.index') }}" class="px-6 py-3 text-sm font-medium text-slate-600 hover:text-slate-800 bg-white border border-slate-200 rounded-xl shadow-sm hover:shadow-md transition-all">
                Batalkan
            </a>
            <x-button class="justify-center shadow-xl shadow-indigo-500/20 px-8 py-3 text-base">
                Simpan Data TTH
            </x-button>
        </div>
    </div>
</form>

<!-- Modal for Create Customer -->
<div id="createCustomerModal" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity" aria-hidden="true" id="modal-backdrop"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="flex justify-between items-center mb-5">
                    <h3 class="text-lg leading-6 font-bold text-slate-900" id="modal-title">Tambah Customer Baru</h3>
                    <button type="button" class="text-slate-400 hover:text-slate-500" id="close-modal">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                
                 <div class="alert-error hidden rounded-lg bg-rose-50 border border-rose-100 p-4 mb-4">
                     <p class="text-sm text-rose-700 font-medium mb-1">Gagal menyimpan:</p>
                     <ul class="list-disc list-inside text-xs text-rose-600 error-list"></ul>
                 </div>

                 <form id="create-customer-form" class="space-y-4">
                     <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Customer ID <span class="text-rose-500">*</span></label>
                        <x-input name="cust_id" required />
                     </div>
                     <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nama <span class="text-rose-500">*</span></label>
                        <x-input name="name" required />
                     </div>
                      <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Alamat</label>
                        <x-input name="address" />
                     </div>
                      <div class="grid grid-cols-2 gap-4">
                         <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Branch</label>
                            <x-input name="branch_code" />
                         </div>
                         <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Phone</label>
                            <x-input name="phone_no" />
                         </div>
                      </div>
                 </form>
            </div>
            <div class="bg-slate-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-slate-100">
                <button type="button" id="save-customer" class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">
                    Simpan
                </button>
                <button type="button" id="cancel-modal" class="mt-3 w-full inline-flex justify-center rounded-xl border border-slate-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                    Batal
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>

    const container = document.getElementById('details-container');
    const addBtn = document.getElementById('add-detail');

    window.updateUnit = function(selectElement) {
        const row = selectElement.closest('.detail-row');
        const unitInput = row.querySelector('.unit-input');
        const value = selectElement.value.toLowerCase();

        if (value.includes('emas')) {
            unitInput.value = 'Buah';
        } else if (value.includes('voucher')) {
            unitInput.value = 'Lembar';
        } else {
            unitInput.value = '';
        }
    };


    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.jenis-select').forEach(select => {
            if (select.value) updateUnit(select);
        });
    });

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
                <select class="jenis-select w-full px-4 py-3 bg-white/50 border border-slate-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all duration-200 font-medium text-slate-700 disabled:opacity-50 disabled:cursor-not-allowed" name="details[${idx}][jenis]" required onchange="updateUnit(this)">
                    <option value="" disabled selected>-- Pilih Jenis --</option>
                    <option value="Emas 0.5 Gr">Emas 0.5 Gr</option>
                    <option value="Emas 1 Gr">Emas 1 Gr</option>
                    <option value="Emas 5 Gr">Emas 5 Gr</option>
                    <option value="Emas 100 Gr">Emas 100 Gr</option>
                    <option value="Voucher 50rb">Voucher 50rb</option>
                    <option value="Voucher 100rb">Voucher 100rb</option>
                </select>
            </div>
            <div class="w-32">
                <label class="text-xs font-semibold text-slate-500 uppercase mb-1 block">Unit</label>
                <input type="text" class="unit-input w-full px-4 py-3 bg-slate-100 border border-slate-200 rounded-xl focus:outline-none font-medium text-slate-500 cursor-not-allowed" name="details[${idx}][unit]" readonly>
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


    const modal = document.getElementById('createCustomerModal');
    const openBtns = document.querySelectorAll('[data-modal-target="createCustomerModal"]');
    const closeBtn = document.getElementById('close-modal');
    const cancelBtn = document.getElementById('cancel-modal');
    const backdrop = document.getElementById('modal-backdrop');
    const saveBtn = document.getElementById('save-customer');
    const form = document.getElementById('create-customer-form');
    const errorAlert = modal.querySelector('.alert-error');
    const errorList = modal.querySelector('.error-list');
    const custSelect = document.getElementById('cust_id');

    function toggleModal(show) {
        if (show) {
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.querySelector('.transform').classList.remove('opacity-0', 'translate-y-4', 'sm:translate-y-0', 'sm:scale-95');
                modal.querySelector('.transform').classList.add('opacity-100', 'translate-y-0', 'sm:scale-100');
            }, 10);
        } else {
             modal.querySelector('.transform').classList.add('opacity-0', 'translate-y-4', 'sm:translate-y-0', 'sm:scale-95');
             modal.querySelector('.transform').classList.remove('opacity-100', 'translate-y-0', 'sm:scale-100');
             setTimeout(() => modal.classList.add('hidden'), 300);
        }
    }

    openBtns.forEach(btn => btn.addEventListener('click', () => toggleModal(true)));
    [closeBtn, cancelBtn, backdrop].forEach(el => el.addEventListener('click', () => toggleModal(false)));

    saveBtn.addEventListener('click', async () => {
        saveBtn.disabled = true;
        saveBtn.innerHTML = '<span class="animate-spin mr-2">⟳</span> Menyimpan...';
        errorAlert.classList.add('hidden');

        try {
            const formData = new FormData(form);
            const payload = Object.fromEntries(formData.entries());
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            const resp = await fetch('{{ route('customers.store') }}', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify(payload),
            });

            const data = await resp.json().catch(() => ({}));

            if (!resp.ok) {
                const errors = data?.errors ? Object.values(data.errors).flat() : [data?.message || 'Terjadi kesalahan'];
                errorList.innerHTML = errors.map(e => `<li>${e}</li>`).join('');
                errorAlert.classList.remove('hidden');
                return;
            }


            const option = new Option(`${data.customer.name} (${data.customer.cust_id})`, data.customer.cust_id);
            custSelect.add(option, undefined);
            custSelect.value = data.customer.cust_id;
            
            form.reset();
            toggleModal(false);

        } catch (e) {
            errorList.innerHTML = `<li>${e.message}</li>`;
            errorAlert.classList.remove('hidden');
        } finally {
            saveBtn.disabled = false;
            saveBtn.textContent = 'Simpan';
        }
    });
</script>
@endpush
