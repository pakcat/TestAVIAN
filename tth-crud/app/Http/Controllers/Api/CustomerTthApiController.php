<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerTthStoreRequest;
use App\Models\Customer;
use App\Models\CustomerTth;
use App\Models\CustomerTthDetail;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class CustomerTthApiController extends Controller
{
    public function index(): JsonResponse
    {
        $tths = CustomerTth::query()
            ->with(['customer', 'details'])
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'tths' => $tths->map(fn (CustomerTth $tth) => $this->toArray($tth))->all(),
        ]);
    }

    public function store(CustomerTthStoreRequest $request): JsonResponse
    {
        $data = $request->validated();

        $tth = DB::transaction(function () use ($data): CustomerTth {
            $tth = CustomerTth::create([
                'tth_no' => $data['tth_no'],
                'sales_id' => $data['sales_id'],
                'ttottp_no' => $data['ttottp_no'],
                'cust_id' => $data['cust_id'],
                'doc_date' => $data['doc_date'] ?? null,
                'received' => (bool) ($data['received'] ?? false),
                'received_date' => $data['received_date'] ?? null,
                'failed_reason' => $data['failed_reason'] ?? null,
            ]);

            foreach ($data['details'] as $detail) {
                $jenis = $detail['jenis'];
                $unit = CustomerTthDetail::unitForJenis($jenis);

                $tth->details()->create([
                    'tth_no' => $tth->tth_no,
                    'ttottp_no' => $tth->ttottp_no,
                    'jenis' => $jenis,
                    'qty' => (int) $detail['qty'],
                    'unit' => $unit,
                ]);
            }

            return $tth;
        });

        $tth->load(['customer', 'details']);

        return response()->json([
            'tth' => $this->toArray($tth),
        ], 201);
    }

    public function show(CustomerTth $tth): JsonResponse
    {
        $tth->load(['customer', 'details']);

        return response()->json([
            'tth' => $this->toArray($tth),
        ]);
    }

    public function destroy(CustomerTth $tth): JsonResponse
    {
        $tth->delete();

        return response()->json([], 204);
    }

    private function toArray(CustomerTth $tth): array
    {
        return [
            'id' => $tth->id,
            'tth_no' => $tth->tth_no,
            'sales_id' => $tth->sales_id,
            'ttottp_no' => $tth->ttottp_no,
            'doc_date' => $tth->doc_date?->toISOString(),
            'received' => (bool) $tth->received,
            'received_date' => $tth->received_date?->toISOString(),
            'failed_reason' => $tth->failed_reason,
            'customer' => $tth->customer ? $this->customerToArray($tth->customer) : null,
            'details' => $tth->details->map(fn (CustomerTthDetail $d) => $this->detailToArray($d))->all(),
        ];
    }

    private function customerToArray(Customer $customer): array
    {
        return [
            'cust_id' => $customer->cust_id,
            'name' => $customer->name,
            'address' => $customer->address,
            'branch_code' => $customer->branch_code,
            'phone_no' => $customer->phone_no,
        ];
    }

    private function detailToArray(CustomerTthDetail $detail): array
    {
        return [
            'id' => $detail->id,
            'tth_no' => $detail->tth_no,
            'ttottp_no' => $detail->ttottp_no,
            'jenis' => $detail->jenis,
            'qty' => $detail->qty,
            'unit' => $detail->unit,
        ];
    }
}
