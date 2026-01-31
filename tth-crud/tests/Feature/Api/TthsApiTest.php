<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TthsApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_tth_flow_json(): void
    {
        $this->postJson('/api/customers', [
            'cust_id' => 'C1',
            'name' => 'Toko A',
        ])->assertStatus(201);

        $create = $this->postJson('/api/tths', [
            'tth_no' => 'TTH-1',
            'sales_id' => 'S-1',
            'ttottp_no' => 'TT-1',
            'cust_id' => 'C1',
            'details' => [
                ['jenis' => 'Emas 1 Gr', 'qty' => 2],
            ],
        ])
            ->assertStatus(201)
            ->assertJsonPath('tth.tth_no', 'TTH-1')
            ->assertJsonPath('tth.customer.cust_id', 'C1')
            ->assertJsonPath('tth.details.0.unit', 'Buah');

        $tthId = $create->json('tth.id');
        $detailId = $create->json('tth.details.0.id');

        $this->getJson("/api/tths/{$tthId}")
            ->assertOk()
            ->assertJsonPath('tth.id', $tthId);

        $this->putJson("/api/tth-details/{$detailId}", [
            'jenis' => 'Voucher 50rb',
            'qty' => 1,
        ])
            ->assertOk()
            ->assertJsonPath('detail.unit', 'Lembar');

        $this->deleteJson("/api/tths/{$tthId}")
            ->assertStatus(204);
    }
}
