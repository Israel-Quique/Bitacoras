<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;
use App\Models\User;
use Illuminate\Support\Facades\Http;

class FuelLogQrScrapeTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function scrape_from_qr_fills_liters_and_price_when_siat_returns_lista_detalle()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $sampleJson = [
            'objeto' => [
                'nitEmisor' => 158516028,
                'fechaEmision' => '2026-02-10T10:09:45.855',
                'numeroFactura' => 2636196,
                'listaDetalle' => [
                    [
                        'seqVenta' => '282d323c-068a-11f1-970f-47000ec65f11',
                        'actividadEconomica' => '473011',
                        'codigoProducto' => 'COMBUSTIBLE_04',
                        'descripcion' => 'G. Especial + ',
                        'codigoProductoSin' => 62291,
                        'unidadMedida' => 28,
                        'cantidad' => 50.8606300000,
                        'precioUnitario' => 6.9600000000,
                        'subTotal' => 353.9900000000,
                    ],
                ],
            ],
            'transaccion' => true,
            'mensajes' => [],
        ];

        Http::fake([
            // first call (GET) returns a simple html document, scraping logic will not parse much
            'https://example.com/*' => Http::response('<html></html>', 200),
            // SIAT REST call returns our sample JSON structure
            'https://siatrest.impuestos.gob.bo/*' => Http::response($sampleJson, 200),
        ]);

        $response = $this->postJson(route('fuel-logs.scrape-from-qr'), [
            'url' => 'https://example.com/fake'
        ]);

        $response->assertOk();
        $response->assertJsonPath('data.cantidad', 50.86063);
        $response->assertJsonPath('data.details.0.cantidad', 50.86063);
        $response->assertJsonPath('data.details.0.precio_unitario', 6.96);
    }
}
