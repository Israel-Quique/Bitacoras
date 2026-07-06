<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Web\FuelLogController as WebFuelLogController;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class FuelScrapeApiController extends Controller
{
    public function scrapeFromQr(Request $request)
    {
        $response = app(WebFuelLogController::class)->scrapeFromQr($request);

        if (!$response instanceof JsonResponse) {
            return response()->json([
                'success' => false,
                'message' => 'Respuesta no valida del scraper.',
            ], 422);
        }

        $payload = $response->getData(true);
        if (!is_array($payload)) {
            return response()->json([
                'success' => false,
                'message' => 'Respuesta no valida del scraper.',
            ], 422);
        }

        $normalized = $this->normalizeScrapePayload($payload);
        if ($normalized !== null) {
            return response()->json([
                'success' => true,
                'message' => 'Datos de factura normalizados para movil.',
                'data' => $normalized,
            ]);
        }

        return response()->json($payload, $response->getStatusCode());
    }

    private function normalizeScrapePayload(array $payload): ?array
    {
        $rawData = $payload['data'] ?? $payload;
        if (is_array($rawData) && !empty($rawData['numero_factura'])) {
            return $rawData;
        }

        $snapshot = $payload['snapshot'] ?? null;
        if (!is_string($snapshot) || trim($snapshot) === '') {
            $components = $payload['components'] ?? [];
            if (is_array($components) && isset($components[0]['snapshot']) && is_string($components[0]['snapshot'])) {
                $snapshot = $components[0]['snapshot'];
            }
        }

        if (!is_string($snapshot) || trim($snapshot) === '') {
            return null;
        }

        $decodedSnapshot = json_decode($snapshot, true);
        if (!is_array($decodedSnapshot)) {
            return null;
        }

        $data = $decodedSnapshot['data'] ?? [];
        if (!is_array($data)) {
            return null;
        }

        $numeroFactura = trim((string) ($data['numero_factura'] ?? ''));
        if ($numeroFactura === '') {
            return null;
        }

        return [
            'numero_factura' => $numeroFactura,
            'nombre_cliente' => (string) ($data['nombre_cliente'] ?? ''),
            'fecha_emision' => (string) ($data['fecha_emision'] ?? ''),
            'monto_total' => $data['monto_total'] ?? $data['total_calculado'] ?? null,
            'cantidad' => $data['cantidad_combustible'] ?? $data['galones'] ?? $data['cantidad'] ?? null,
            'precio_unitario' => $data['precio_galon'] ?? $data['precio_unitario'] ?? null,
            'gas_station' => [
                'nit_emisor' => (string) ($data['nit_emisor'] ?? ''),
                'razon_social' => (string) ($data['razon_social_emisor'] ?? ''),
                'direccion' => (string) ($data['direccion_emisor'] ?? ''),
            ],
            'qr_url' => (string) ($data['qr_url'] ?? ''),
        ];
    }
}
