<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerTthDetailUpdateRequest;
use App\Models\CustomerTthDetail;
use Illuminate\Http\JsonResponse;

class CustomerTthDetailApiController extends Controller
{
    public function update(CustomerTthDetailUpdateRequest $request, CustomerTthDetail $detail): JsonResponse
    {
        $data = $request->validated();

        $detail->update([
            'jenis' => $data['jenis'],
            'qty' => (int) $data['qty'],
            'unit' => CustomerTthDetail::unitForJenis($data['jenis']),
        ]);

        return response()->json([
            'detail' => [
                'id' => $detail->id,
                'tth_no' => $detail->tth_no,
                'ttottp_no' => $detail->ttottp_no,
                'jenis' => $detail->jenis,
                'qty' => $detail->qty,
                'unit' => $detail->unit,
            ],
        ]);
    }
}
