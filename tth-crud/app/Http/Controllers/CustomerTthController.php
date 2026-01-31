<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerTthStoreRequest;
use App\Http\Requests\CustomerTthUpdateRequest;
use App\Models\Customer;
use App\Models\CustomerTth;
use App\Models\CustomerTthDetail;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CustomerTthController extends Controller
{
    public function index(Request $request): View|\Illuminate\Http\JsonResponse
    {
        $query = CustomerTth::query()
            ->with(['customer', 'details']);

        // Filter by Status
        if ($request->filled('status')) {
            $status = $request->status;
            if ($status === 'received') {
                $query->where('received', 1);
            } elseif ($status === 'failed') {
                $query->where(function($q) {
                    $q->where('received', 0)
                      ->whereNotNull('failed_reason')
                      ->where('failed_reason', '!=', '');
                });
            } elseif ($status === 'pending') {
                $query->where('received', 0)
                      ->where(function($q) {
                          $q->whereNull('failed_reason')
                            ->orWhere('failed_reason', '');
                      });
            }
        }
        
        // Filter by Search (TTH No, Sales ID, Customer Name)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('tth_no', 'like', "%{$search}%")
                  ->orWhere('sales_id', 'like', "%{$search}%")
                  ->orWhereHas('customer', function($subQ) use ($search) {
                      $subQ->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $tths = $query->orderByDesc('id')->paginate(10);

        if ($request->expectsJson()) {
            return response()->json([
                'tths' => $tths->items(),
                'meta' => [
                    'current_page' => $tths->currentPage(),
                    'last_page' => $tths->lastPage(),
                    'per_page' => $tths->perPage(),
                    'total' => $tths->total(),
                ],
            ]);
        }

        return view('tths.index', [
            'tths' => $tths,
        ]);
    }

    public function create(): View
    {
        $customers = Customer::query()
            ->orderBy('name')
            ->get();

        return view('tths.create', [
            'customers' => $customers,
        ]);
    }

    public function store(CustomerTthStoreRequest $request): RedirectResponse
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

        return redirect()
            ->route('tths.show', $tth)
            ->with('status', 'TTH berhasil dibuat.');
    }

    public function show(CustomerTth $tth): View
    {
        $tth->load(['customer', 'details']);

        return view('tths.show', [
            'tth' => $tth,
        ]);
    }

    public function edit(CustomerTth $tth): View
    {
        $customers = Customer::query()
            ->orderBy('name')
            ->get();
        
        $tth->load('details');

        return view('tths.edit', [
            'tth' => $tth,
            'customers' => $customers,
        ]);
    }

    public function update(CustomerTthUpdateRequest $request, CustomerTth $tth): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($tth, $data) {
            $tth->update([
                'tth_no' => $data['tth_no'],
                'sales_id' => $data['sales_id'],
                'ttottp_no' => $data['ttottp_no'],
                'cust_id' => $data['cust_id'],
                'doc_date' => $data['doc_date'] ?? null,
                'received' => (bool) ($data['received'] ?? false),
                'received_date' => $data['received_date'] ?? null,
                'failed_reason' => $data['failed_reason'] ?? null,
            ]);

            // Sync details: Delete all and recreate
            if (isset($data['details'])) {
                $tth->details()->delete();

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
            }
        });

        return redirect()
            ->route('tths.show', $tth)
            ->with('status', 'TTH berhasil diperbarui.');
    }

    public function destroy(CustomerTth $tth): RedirectResponse
    {
        $tth->delete();

        return redirect()
            ->route('tths.index')
            ->with('status', 'TTH berhasil dihapus.');
    }
    public function confirmReceipt(Request $request, CustomerTth $tth)
    {
        $validated = $request->validate([
            'received_date' => 'required|date',
            'failed_reason' => 'nullable|string|max:100',
            'status' => 'required|in:received,failed',
        ]);

        if ($validated['status'] === 'received') {
            $tth->update([
                'received' => 1,
                'received_date' => $validated['received_date'],
                'failed_reason' => null,
            ]);
        } else {
             $tth->update([
                'received' => 0,
                'received_date' => $validated['received_date'],
                'failed_reason' => $validated['failed_reason'],
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Status penerimaan berhasil diperbarui.',
                'tth' => $tth->load(['customer', 'details']),
            ]);
        }

        return redirect()->route('tths.show', $tth)
            ->with('success', 'Status penerimaan berhasil diperbarui.');
    }
}
