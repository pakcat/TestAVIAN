<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomersApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_crud_json(): void
    {
        $this->getJson('/api/customers')
            ->assertOk()
            ->assertJsonPath('customers', []);

        $this->postJson('/api/customers', [
            'cust_id' => 'C1',
            'name' => 'Toko A',
        ])
            ->assertStatus(201)
            ->assertJsonPath('customer.cust_id', 'C1')
            ->assertJsonPath('customer.name', 'Toko A');

        $this->getJson('/api/customers/C1')
            ->assertOk()
            ->assertJsonPath('customer.cust_id', 'C1');

        $this->deleteJson('/api/customers/C1')
            ->assertStatus(204);
    }
}
