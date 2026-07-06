<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;
use App\Models\User;

class FuelLogValidationTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function fecha_emision_with_seconds_is_accepted_when_creating_fuel_invoice()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $station = \App\Models\GasStation::factory()->create();

        $response = $this->post(route('fuel-logs.store'), [
            'numero_factura' => 'ABC123',
            // include seconds
            'fecha_emision' => '2026-02-10 10:09:45',
            'gas_station_id' => $station->id,
            'nombre_cliente' => 'Cliente X',
            'details' => [
                ['cantidad' => 10, 'precio_unitario' => 2],
            ],
        ]);

        $response->assertRedirect(route('fuel-logs.index'));
        $this->assertDatabaseHas('fuel_invoices', [
            'numero_factura' => 'ABC123',
            // stored normalized without seconds
            'fecha_emision' => '2026-02-10 10:09',
        ]);
    }
}
