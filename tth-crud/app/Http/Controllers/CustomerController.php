<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerStoreRequest;
use App\Http\Requests\CustomerUpdateRequest;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $query = Customer::query();

        // Search by Name, Address, City, or Phone
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $customers = $query->orderBy('name')
            ->paginate(10); // Pagination

        return view('customers.index', [
            'customers' => $customers,
        ]);
    }

    public function create(): View
    {
        return view('customers.create');
    }

    public function store(CustomerStoreRequest $request): RedirectResponse|JsonResponse
    {
        $data = $request->validated();

        $customer = Customer::create($data);

        if ($request->expectsJson()) {
            return response()->json([
                'customer' => [
                    'cust_id' => $customer->cust_id,
                    'name' => $customer->name,
                    'address' => $customer->address,
                    'branch_code' => $customer->branch_code,
                    'phone_no' => $customer->phone_no,
                ],
            ], 201);
        }

        return redirect()
            ->route('customers.show', $customer)
            ->with('status', 'Customer berhasil dibuat.');
    }

    public function show(Customer $customer): View
    {
        return view('customers.show', [
            'customer' => $customer,
        ]);
    }

    public function edit(Customer $customer): View
    {
        return view('customers.edit', [
            'customer' => $customer,
        ]);
    }

    public function update(CustomerUpdateRequest $request, Customer $customer): RedirectResponse
    {
        $customer->update($request->validated());

        return redirect()
            ->route('customers.index')
            ->with('status', 'Customer berhasil diperbarui.');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $customer->delete();

        return redirect()
            ->route('customers.index')
            ->with('status', 'Customer berhasil dihapus.');
    }
}
