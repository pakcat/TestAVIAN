<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InlineCustomerCreateTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_store_returns_json_when_requested(): void
    {
        $response = $this->postJson('/customers', [
            'cust_id' => 'C1',
            'name' => 'Toko A',
            'address' => 'Alamat',
            'branch_code' => '00A',
            'phone_no' => '0812',
        ]);

        $response
            ->assertStatus(201)
            ->assertJsonPath('customer.cust_id', 'C1')
            ->assertJsonPath('customer.name', 'Toko A');

        $this->assertDatabaseHas('customers', [
            'cust_id' => 'C1',
            'name' => 'Toko A',
        ]);
    }

    public function test_customer_store_redirects_for_html_requests(): void
    {
        $response = $this->post('/customers', [
            'cust_id' => 'C1',
            'name' => 'Toko A',
        ]);

        $response->assertRedirect();
    }
}
