<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerTthDetailUpdateRequest;
use App\Models\CustomerTthDetail;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CustomerTthDetailController extends Controller
{
    public function edit(CustomerTthDetail $detail): View
    {
        $detail->load('customerTth.customer');

        return view('tth_details.edit', [
            'detail' => $detail,
        ]);
    }

    public function update(CustomerTthDetailUpdateRequest $request, CustomerTthDetail $detail): RedirectResponse
    {
        $data = $request->validated();

        $unit = CustomerTthDetail::unitForJenis($data['jenis']);

        $detail->update([
            'jenis' => $data['jenis'],
            'qty' => (int) $data['qty'],
            'unit' => $unit,
        ]);

        return redirect()
            ->route('tths.show', $detail->customerTth)
            ->with('status', 'Detail hadiah berhasil diupdate.');
    }
}
