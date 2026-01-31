<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\CustomerTth;
use App\Models\CustomerTthDetail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TthRulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_tth_store_sets_unit_from_jenis(): void
    {
        $customer = Customer::create([
            'cust_id' => 'C1',
            'name' => 'Toko A',
        ]);

        $response = $this->post('/tths', [
            'tth_no' => 'TTH-1',
            'sales_id' => 'S-1',
            'ttottp_no' => 'TT-1',
            'cust_id' => $customer->cust_id,
            'details' => [
                ['jenis' => 'Emas 0.5 Gr', 'qty' => 2],
                ['jenis' => 'Voucher 50rb', 'qty' => 1],
            ],
        ]);

        $tth = CustomerTth::query()->firstOrFail();
        $response->assertRedirect("/tths/{$tth->id}");

        $this->assertDatabaseHas('customer_tth_details', [
            'customer_tth_id' => $tth->id,
            'jenis' => 'Emas 0.5 Gr',
            'qty' => 2,
            'unit' => 'Buah',
        ]);

        $this->assertDatabaseHas('customer_tth_details', [
            'customer_tth_id' => $tth->id,
            'jenis' => 'Voucher 50rb',
            'qty' => 1,
            'unit' => 'Lembar',
        ]);
    }

    public function test_tth_detail_update_recomputes_unit(): void
    {
        $customer = Customer::create([
            'cust_id' => 'C1',
            'name' => 'Toko A',
        ]);

        $tth = CustomerTth::create([
            'tth_no' => 'TTH-1',
            'sales_id' => 'S-1',
            'ttottp_no' => 'TT-1',
            'cust_id' => $customer->cust_id,
        ]);

        $detail = $tth->details()->create([
            'tth_no' => $tth->tth_no,
            'ttottp_no' => $tth->ttottp_no,
            'jenis' => 'Emas 1 Gr',
            'qty' => 1,
            'unit' => CustomerTthDetail::unitForJenis('Emas 1 Gr'),
        ]);

        $response = $this->put("/tth-details/{$detail->id}", [
            'jenis' => 'Voucher 100rb',
            'qty' => 5,
        ]);

        $response->assertRedirect("/tths/{$tth->id}");

        $this->assertDatabaseHas('customer_tth_details', [
            'id' => $detail->id,
            'jenis' => 'Voucher 100rb',
            'qty' => 5,
            'unit' => 'Lembar',
        ]);
    }
}
