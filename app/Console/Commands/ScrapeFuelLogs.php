<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Browsershot\Browsershot;
use Illuminate\Support\Str;
use Symfony\Component\DomCrawler\Crawler;

class ScrapeFuelLogs extends Command
{
    protected $signature = 'fuel:scrape {url_qr}';
    protected $description = 'Extrae datos de factura SIAT usando un navegador real (Browsershot)';

    public function handle(): int
    {
        $url = trim((string) $this->argument('url_qr'));

        if (!Str::startsWith($url, ['http://', 'https://'])) {
            $this->error('La URL debe iniciar con http:// o https://');
            return self::FAILURE;
        }

        try {
            // 1. Ejecutar Browsershot
            // Nota: waitUntilNetworkIdle() espera a que el JS cargue los datos de los servidores del SIAT
            $html = Browsershot::url($url)
                ->setChromePath('C:\Program Files\Google\Chrome\Application\chrome.exe') 
                ->noSandbox()
                ->windowSize(1280, 720)
                ->waitUntilNetworkIdle() 
                ->bodyHtml();

            $crawler = new Crawler($html);

            // 2. Extraer datos (Mapeados para tu JS)
            $data = [
                'numero_factura'  => $this->extractByText($crawler, 'Número de Factura'),
                'nombre_cliente'  => $this->extractByText($crawler, 'Nombre o Razón Social'), // Cliente
                'nit_emisor'      => $this->extractByText($crawler, 'NIT Emisor'),
                'fecha_emision'   => $this->formatDateForInput($this->extractByText($crawler, 'Fecha de Emisión')),
                'monto_total'     => $this->cleanNumber($this->extractByText($crawler, 'Importe Total')),
                'cantidad'        => $this->cleanNumber($this->extractFromTable($crawler, 0)),
                'precio_unitario' => $this->cleanNumber($this->extractFromTable($crawler, 2)),
                'cuf'             => $this->extractByText($crawler, 'CUF'),
            ];

            if (!$data['numero_factura']) {
                $this->error('No se pudo encontrar el número de factura en el HTML renderizado.');
                return self::FAILURE;
            }

            // Devolver como JSON para que tu controlador lo capture fácilmente
            $this->line(json_encode($data));
            return self::SUCCESS;

        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
            return self::FAILURE;
        }
    }

    private function extractByText(Crawler $crawler, string $label): ?string
    {
        try {
            // Busca el texto que está inmediatamente después del label o dentro del mismo contenedor
            $node = $crawler->filter("*:contains('$label')")->first();
            return trim($node->closest('div, td, tr')->filter('span, b, p, td')->last()->text());
        } catch (\Exception $e) {
            return null;
        }
    }

    private function extractFromTable(Crawler $crawler, int $colIndex): ?string
    {
        try {
            return $crawler->filter('table tbody tr')->first()->filter('td')->at($colIndex)->text();
        } catch (\Exception $e) {
            return null;
        }
    }

    private function cleanNumber($text): ?string
    {
        if (!$text) return null;
        // Convierte "150,50" a "150.50"
        return str_replace(',', '.', preg_replace('/[^0-9,.]/', '', $text));
    }

    private function formatDateForInput($dateText): ?string
    {
        if (!$dateText) return null;
        try {
            // El SIAT suele dar: 25/05/2024 14:30:00 -> Convertir a Y-m-d\TH:i
            return \Carbon\Carbon::createFromFormat('d/m/Y H:i:s', $dateText)->format('Y-m-d\TH:i');
        } catch (\Exception $e) {
            return $dateText;
        }
    }
}