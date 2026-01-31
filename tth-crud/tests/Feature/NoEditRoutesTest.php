<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\CustomerTth;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NoEditRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_has_no_edit_or_update_routes(): void
    {
        $customer = Customer::create([
            'cust_id' => 'C1',
            'name' => 'Toko A',
        ]);

        $this->get("/customers/{$customer->cust_id}/edit")->assertNotFound();
        $this->put("/customers/{$customer->cust_id}", ['name' => 'X'])->assertStatus(405);
    }

    public function test_tth_has_no_edit_or_update_routes(): void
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

        $this->get("/tths/{$tth->id}/edit")->assertNotFound();
        $this->put("/tths/{$tth->id}", ['sales_id' => 'S-2'])->assertStatus(405);
    }
}
