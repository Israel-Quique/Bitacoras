<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\FuelInvoice;
use App\Models\FuelInvoiceDetail;
use App\Models\FuelLog;
use App\Models\GasStation;
use App\Models\Vehicle;
use App\Models\VehicleAssignment;
use App\Models\VehicleLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;

class FuelLogApiController extends Controller
{
    public function index(Request $request)
    {
        $query = FuelLog::query()
            ->with(['vehicleLog.vehicle', 'vehicleLog.driver', 'gasStation', 'invoice']);

        if (Schema::hasColumn('fuel_invoice_details', 'fecha_emision')) {
            $query->orderByDesc('fecha_emision');
        } elseif (Schema::hasColumn('fuel_invoice_details', 'created_at')) {
            $query->orderByDesc('created_at');
        }

        $query->orderByDesc('id');

        if ($request->filled('vehicle_id')) {
            $vehicleId = (int) $request->integer('vehicle_id');
            if (Schema::hasColumn('fuel_invoice_details', 'vehicle_id')) {
                $query->where('vehicle_id', $vehicleId);
            } else {
                $query->whereHas('vehicleLog', fn ($q) => $q->where('vehicles_id', $vehicleId));
            }
        }

        if ($request->filled('date_from')) {
            $query->whereDate('fecha_emision', '>=', (string) $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('fecha_emision', '<=', (string) $request->input('date_to'));
        }

        $logs = $query->paginate(20);
        $logs->setCollection(
            $logs->getCollection()->map(fn (FuelLog $log) => $this->toMobileFuelLog($log))
        );

        return response()->json($logs);
    }

    public function show(FuelLog $fuelLog)
    {
        $fuelLog->load(['vehicleLog.vehicle', 'vehicleLog.driver', 'gasStation', 'invoice']);

        return response()->json($this->toMobileFuelLog($fuelLog));
    }

    public function store(Request $request)
    {
        $payload = $request->validate([
            'station' => 'required|string|max:255',
            'liters' => 'required|numeric|min:0.00001',
            'total_amount' => 'required|numeric|min:0.01',
            'date_time' => 'required|date',
            'invoice_number' => 'nullable|string|max:80',
            'customer_name' => 'nullable|string|max:255',
            'qr_payload' => 'nullable|string|max:5000',
            'vehicle_id' => 'nullable|integer|exists:vehicles,id',
            'driver_id' => 'nullable|integer|min:1',
            'drivers_id' => 'nullable|integer|min:1',
        ]);

        $vehicleId = !empty($payload['vehicle_id']) ? (int) $payload['vehicle_id'] : null;
        $candidateDriverId = $payload['driver_id'] ?? $payload['drivers_id'] ?? null;
        $resolvedDriverId = $this->resolveDriverId($request, $candidateDriverId, $vehicleId);

        $result = DB::transaction(function () use ($payload) {
            $station = GasStation::query()
                ->where(function ($q) use ($payload) {
                    if (Schema::hasColumn('gas_stations', 'razon_social')) {
                        $q->orWhere('razon_social', $payload['station']);
                    }
                    if (Schema::hasColumn('gas_stations', 'nombre')) {
                        $q->orWhere('nombre', $payload['station']);
                    }
                })
                ->first();

            if (!$station) {
                $stationCreate = [];
                if (Schema::hasColumn('gas_stations', 'razon_social')) {
                    $stationCreate['razon_social'] = $payload['station'];
                }
                if (Schema::hasColumn('gas_stations', 'nombre')) {
                    $stationCreate['nombre'] = $payload['station'];
                }
                if (Schema::hasColumn('gas_stations', 'activa')) {
                    $stationCreate['activa'] = true;
                }
                if (Schema::hasColumn('gas_stations', 'direccion')) {
                    $stationCreate['direccion'] = 'SIN DIRECCION';
                }
                if (Schema::hasColumn('gas_stations', 'ubicacion')) {
                    $stationCreate['ubicacion'] = 'SIN UBICACION';
                }
                $station = GasStation::create($stationCreate);
            }

            $dateTime = \Carbon\Carbon::parse((string) $payload['date_time']);
            $liters = (float) $payload['liters'];
            $total = (float) $payload['total_amount'];
            $unitPrice = $liters > 0 ? round($total / $liters, 2) : $total;

            $invoice = FuelInvoice::create([
                'numero_factura' => (string) ($payload['invoice_number'] ?? ('MOBILE-' . now()->format('Ymd-His'))),
                'fecha_emision' => $dateTime->format('Y-m-d H:i'),
                'gas_station_id' => $station->id ?? null,
                'nombre_cliente' => (string) ($payload['customer_name'] ?? 'CONSUMO MOVIL'),
                'monto_total' => $total,
            ]);

            $detailPayload = [
                'fuel_invoice_id' => $invoice->id,
                'cantidad' => $liters,
                'precio_unitario' => $unitPrice,
                'subtotal' => $total,
            ];

            if (Schema::hasColumn('fuel_invoice_details', 'gas_station_id')) {
                $detailPayload['gas_station_id'] = $station->id ?? null;
            }
            if (Schema::hasColumn('fuel_invoice_details', 'fecha_emision')) {
                $detailPayload['fecha_emision'] = $dateTime->format('Y-m-d H:i:s');
            }
            if (Schema::hasColumn('fuel_invoice_details', 'vehicle_id') && !empty($payload['vehicle_id'])) {
                $detailPayload['vehicle_id'] = (int) $payload['vehicle_id'];
            }
            if (Schema::hasColumn('fuel_invoice_details', 'driver_id') && !empty($resolvedDriverId)) {
                $detailPayload['driver_id'] = (int) $resolvedDriverId;
            }
            if (Schema::hasColumn('fuel_invoice_details', 'observaciones') && !empty($payload['qr_payload'])) {
                $detailPayload['observaciones'] = 'QR: ' . mb_substr((string) $payload['qr_payload'], 0, 4500);
            }

            $detail = FuelLog::create($detailPayload);

            if (!empty($payload['vehicle_id']) && !empty($resolvedDriverId)) {
                VehicleLog::create([
                    'drivers_id' => (int) $resolvedDriverId,
                    'vehicles_id' => (int) $payload['vehicle_id'],
                    'fuel_log_id' => $detail->id,
                    'fecha' => $dateTime->toDateString(),
                    'kilometraje_salida' => 0,
                    'kilometraje_llegada' => 0,
                    'recorrido_inicio' => 'NO DEFINIDO',
                    'recorrido_destino' => 'NO DEFINIDO',
                    'abastecimiento_combustible' => true,
                    'firma_digital' => null,
                ]);
            }

            return $this->toMobileFuelLog($detail->load(['vehicleLog.vehicle', 'vehicleLog.driver', 'gasStation', 'invoice']));
        });

        return response()->json($result, 201);
    }

    public function byVehicle(Vehicle $vehicle)
    {
        $query = FuelLog::query();
        if (Schema::hasColumn('fuel_invoice_details', 'vehicle_id')) {
            $query->where('vehicle_id', (int) $vehicle->id);
        } else {
            $query->whereHas('vehicleLog', fn ($q) => $q->where('vehicles_id', (int) $vehicle->id));
        }

        $logs = $query
            ->with(['gasStation', 'invoice'])
            ->when(
                Schema::hasColumn('fuel_invoice_details', 'fecha_emision'),
                fn ($q) => $q->orderByDesc('fecha_emision'),
                fn ($q) => Schema::hasColumn('fuel_invoice_details', 'created_at')
                    ? $q->orderByDesc('created_at')
                    : $q
            )
            ->orderByDesc('id')
            ->paginate(20);

        $logs->setCollection(
            $logs->getCollection()->map(fn (FuelLog $log) => $this->toMobileFuelLog($log))
        );

        return response()->json($logs);
    }

    private function toMobileFuelLog(FuelLog $log): array
    {
        $stationName = (string) (
            $log->gasStation?->razon_social
            ?? $log->gasStation?->nombre
            ?? 'SIN ESTACION'
        );
        $dateTime = optional($log->fecha_emision)->toIso8601String()
            ?? optional($log->invoice?->fecha_emision)->toIso8601String()
            ?? optional($log->created_at)->toIso8601String();

        return [
            'id' => (int) $log->id,
            'station_name' => $stationName,
            'estacion' => $stationName,
            'total_amount' => (float) ($log->subtotal ?? 0),
            'monto_total' => (float) ($log->subtotal ?? 0),
            'date_time' => $dateTime,
            'fecha_emision' => $dateTime,
            'invoice_number' => (string) ($log->invoice?->numero_factura ?? ''),
            'numero_factura' => (string) ($log->invoice?->numero_factura ?? ''),
            'customer_name' => (string) ($log->invoice?->nombre_cliente ?? ''),
            'vehicle_plate' => (string) ($log->vehicleLog?->vehicle?->placa ?? ''),
            'liters' => (float) ($log->cantidad ?? 0),
            'precio_unitario' => (float) ($log->precio_unitario ?? 0),
            'created_at' => optional($log->created_at)->toIso8601String(),
            'raw' => [
                'fuel_log_id' => $log->id,
                'fuel_invoice_id' => $log->fuel_invoice_id,
                'vehicle_id' => $log->vehicle_id ?? $log->vehicleLog?->vehicles_id,
                'driver_id' => $log->driver_id ?? $log->vehicleLog?->drivers_id,
                'gas_station_id' => $log->gas_station_id,
            ],
        ];
    }

    private function resolveDriverId(Request $request, mixed $candidateDriverId, ?int $vehicleId): ?int
    {
        $candidate = (int) ($candidateDriverId ?? 0);

        if ($candidate > 0) {
            $driverById = Driver::query()->find($candidate);
            if ($driverById) {
                return (int) $driverById->id;
            }

            $driverByUser = Driver::query()->where('user_id', $candidate)->first();
            if ($driverByUser) {
                return (int) $driverByUser->id;
            }
        }

        $authDriver = $request->user()?->resolvedDriver();
        if ($authDriver) {
            return (int) $authDriver->id;
        }

        if (($vehicleId ?? 0) > 0) {
            $assignment = VehicleAssignment::query()
                ->where('vehicle_id', (int) $vehicleId)
                ->where(function ($q) {
                    $q->where('activo', true)->orWhereNull('activo');
                })
                ->orderByDesc('fecha_inicio')
                ->orderByDesc('id')
                ->first();

            if ($assignment && (int) $assignment->driver_id > 0) {
                return (int) $assignment->driver_id;
            }
        }

        return null;
    }
}
