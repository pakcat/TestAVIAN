<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerStoreRequest;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;

class CustomerApiController extends Controller
{
    public function index(): JsonResponse
    {
        $customers = Customer::query()
            ->orderBy('name')
            ->orderBy('cust_id')
            ->get();

        return response()->json([
            'customers' => $customers->map(fn (Customer $c) => $this->toArray($c))->all(),
        ]);
    }

    public function store(CustomerStoreRequest $request): JsonResponse
    {
        $customer = Customer::create($request->validated());

        return response()->json([
            'customer' => $this->toArray($customer),
        ], 201);
    }

    public function show(Customer $customer): JsonResponse
    {
        return response()->json([
            'customer' => $this->toArray($customer),
        ]);
    }

    public function destroy(Customer $customer): JsonResponse
    {
        $customer->delete();

        return response()->json([], 204);
    }

    private function toArray(Customer $customer): array
    {
        return [
            'cust_id' => $customer->cust_id,
            'name' => $customer->name,
            'address' => $customer->address,
            'branch_code' => $customer->branch_code,
            'phone_no' => $customer->phone_no,
        ];
    }
}
