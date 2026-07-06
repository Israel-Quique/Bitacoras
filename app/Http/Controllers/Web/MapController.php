<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\MobileDbSnapshot;
use App\Models\Vehicle;
use App\Models\VehicleAssignment;
use App\Models\VehicleLog;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class MapController extends Controller
{
    private const LIVE_STALE_SECONDS = 20;

    public function index(Request $request)
    {
        $user = $request->user();
        abort_unless($user, 403);

        if (!in_array($user->role, ['admin', 'recepcion', 'conductor'], true)) {
            abort(403);
        }

        return view('map.index');
    }

    public function data(Request $request)
    {
        $user = $request->user();
        abort_unless($user, 403);

        $mode = mb_strtolower(trim((string) $request->query('mode', 'online')));
        if (!in_array($mode, ['online', 'offline'], true)) {
            $mode = 'online';
        }

        if ($mode === 'offline') {
            $vehicles = $this->annotateStaleness($this->buildOfflineVehicles($user));

            return response()->json([
                'mode' => 'offline',
                'updated_at' => now()->toIso8601String(),
                'vehicles' => $vehicles,
            ]);
        }

        $query = VehicleLog::query()
            ->with(['vehicle.brand', 'driver'])
            ->whereDate('fecha', '>=', now()->subDays(30)->toDateString())
            ->orderByDesc('fecha')
            ->orderByDesc('id');

        if ($user->role === 'conductor') {
            $driverId = (int) ($user->resolvedDriver()?->id ?? 0);
            if ($driverId <= 0) {
                return response()->json([
                    'updated_at' => now()->toIso8601String(),
                    'vehicles' => [],
                ]);
            }
            $query->where('drivers_id', $driverId);
        }

        $logs = $query->limit(1000)->get();
        $vehicles = $logs
            ->groupBy('vehicles_id')
            ->map(fn (Collection $group) => $this->buildVehiclePayload($group))
            ->filter()
            ->values()
            ->all();

        $vehicles = $this->annotateStaleness($this->mergeHeartbeatVehicles($vehicles, $user));

        return response()->json([
            'mode' => 'online',
            'updated_at' => now()->toIso8601String(),
            'vehicles' => $vehicles,
        ]);
    }

    /**
     * Build "offline" route view from latest mobile snapshots (LOCAL_DB payloads).
     * @return array<int, array<string, mixed>>
     */
    private function buildOfflineVehicles($user): array
    {
        $snapshotsQuery = MobileDbSnapshot::query()
            ->orderByDesc('id')
            ->limit(500);

        if ($user->role === 'conductor') {
            $snapshotsQuery->where('user_id', (int) $user->id);
        }

        $snapshots = $snapshotsQuery->get();
        if ($snapshots->isEmpty()) {
            return [];
        }

        $userIds = $snapshots->pluck('user_id')->filter()->unique()->values();
        $driversByUser = Driver::query()
            ->whereIn('user_id', $userIds)
            ->get()
            ->keyBy('user_id');

        $driverIds = $driversByUser->pluck('id')->values();
        $assignmentByDriver = VehicleAssignment::query()
            ->whereIn('driver_id', $driverIds)
            ->where(function ($q) {
                $q->where('activo', true)->orWhereNull('activo');
            })
            ->orderByDesc('fecha_inicio')
            ->orderByDesc('id')
            ->get()
            ->groupBy('driver_id')
            ->map(fn (Collection $rows) => $rows->first());

        $vehicleIds = $assignmentByDriver->pluck('vehicle_id')->filter()->unique()->values();
        $vehiclesById = Vehicle::query()->whereIn('id', $vehicleIds)->get()->keyBy('id');

        $acc = [];

        foreach ($snapshots as $snapshot) {
            $snapshotDate = $snapshot->sent_at instanceof Carbon
                ? $snapshot->sent_at
                : ($snapshot->created_at instanceof Carbon ? $snapshot->created_at : null);
            if ($snapshotDate && !$snapshotDate->isSameDay(now())) {
                continue;
            }

            $payload = $this->decodeSnapshotPayload($snapshot->payload_json);
            if (empty($payload)) {
                continue;
            }

            $points = $this->extractSnapshotRoutePoints($payload);
            $points = array_values(array_filter($points, fn (array $p) => $this->isPointFromToday($p)));
            if (empty($points)) {
                continue;
            }

            $snapshotUserId = (int) ($snapshot->user_id ?? $payload['user_id'] ?? 0);
            if ($snapshotUserId <= 0) {
                continue;
            }

            $driver = $driversByUser->get($snapshotUserId);
            if (!$driver) {
                continue;
            }

            $assignment = $assignmentByDriver->get($driver->id);
            $vehicleId = (int) ($assignment->vehicle_id ?? 0);
            $vehicle = $vehiclesById->get($vehicleId);
            $key = $driver->id . ':' . $vehicleId;

            if (!isset($acc[$key])) {
                $acc[$key] = [
                    'vehicle_id' => $vehicleId,
                    'placa' => (string) ($vehicle->placa ?? 'SIN PLACA'),
                    'marca' => (string) ($vehicle->marca ?? ''),
                    'modelo' => (string) ($vehicle->modelo ?? ''),
                    'driver_id' => (int) $driver->id,
                    'driver_name' => (string) ($driver->nombre ?? 'SIN CONDUCTOR'),
                    'log_id' => null,
                    'fecha' => optional($snapshot->sent_at)->toDateString(),
                    'recorrido_inicio' => 'Offline snapshot',
                    'recorrido_destino' => 'Offline snapshot',
                    'current_address' => 'Sin direccion',
                    'last_point' => null,
                    'points' => [],
                    'points_count' => 0,
                    'marked_points' => [],
                    'heartbeat_received_at' => null,
                    'current_speed_kmh' => null,
                ];
            }

            $existing = collect($acc[$key]['points'])->keyBy(function ($p) {
                return implode('|', [(string) ($p['lat'] ?? ''), (string) ($p['lng'] ?? ''), (string) ($p['t'] ?? '')]);
            });

            foreach ($points as $p) {
                $k = implode('|', [(string) $p['lat'], (string) $p['lng'], (string) ($p['t'] ?? '')]);
                $prev = $existing->get($k);
                if (!$prev || (!empty($p['is_marked']) && empty($prev['is_marked']))) {
                    $existing->put($k, $p);
                }
            }

            $merged = $existing->values()->all();
            usort($merged, function ($a, $b) {
                return strcmp((string) ($a['t'] ?? ''), (string) ($b['t'] ?? ''));
            });

            $acc[$key]['points'] = $merged;
            $acc[$key]['last_point'] = !empty($merged) ? $merged[array_key_last($merged)] : null;
            $acc[$key]['marked_points'] = array_values(array_filter($merged, fn ($p) => !empty($p['is_marked'])));
            $acc[$key]['points_count'] = count($merged);
            $acc[$key]['current_address'] = (string) (($acc[$key]['last_point']['address'] ?? '') ?: 'Sin direccion');
        }

        return array_values(array_filter($acc, fn ($v) => !empty($v['last_point'])));
    }

    private function buildVehiclePayload(Collection $group): ?array
    {
        if ($group->isEmpty()) {
            return null;
        }

        $latest = $group->first();
        $withRoute = $group->first(function (VehicleLog $log) {
            return is_array($log->ruta_json) && count($log->ruta_json) > 0;
        });
        $sourceLog = $withRoute ?: $latest;

        $points = $this->normalizePoints($sourceLog);
        $lastPoint = !empty($points) ? $points[array_key_last($points)] : null;

        if (!$lastPoint) {
            $fallbackLat = $this->asFloat($sourceLog->latitud_destino) ?? $this->asFloat($sourceLog->latitud_inicio);
            $fallbackLng = $this->asFloat($sourceLog->logitud_destino) ?? $this->asFloat($sourceLog->logitud_inicio);
            if (!is_null($fallbackLat) && !is_null($fallbackLng)) {
                $lastPoint = ['lat' => $fallbackLat, 'lng' => $fallbackLng, 't' => null, 'is_marked' => false];
                if (empty($points)) {
                    $points[] = $lastPoint;
                }
            }
        }

        if (!$lastPoint) {
            return null;
        }

        if (empty($lastPoint['t'])) {
            $lastPoint['t'] = optional($latest->fecha)->toIso8601String()
                ?? optional($latest->updated_at)->toIso8601String()
                ?? optional($latest->created_at)->toIso8601String()
                ?? now()->toIso8601String();
        }

        return [
            'vehicle_id' => (int) ($latest->vehicles_id ?? 0),
            'placa' => (string) ($latest->vehicle?->placa ?? 'SIN PLACA'),
            'marca' => (string) ($latest->vehicle?->marca ?? ''),
            'modelo' => (string) ($latest->vehicle?->modelo ?? ''),
            'driver_id' => (int) ($latest->drivers_id ?? 0),
            'driver_name' => (string) ($latest->driver?->nombre ?? 'SIN CONDUCTOR'),
            'log_id' => (int) $latest->id,
            'fecha' => optional($latest->fecha)->toDateString(),
            'recorrido_inicio' => (string) ($latest->recorrido_inicio ?? ''),
            'recorrido_destino' => (string) ($latest->recorrido_destino ?? ''),
            'current_address' => (string) (
                ($lastPoint['address'] ?? '')
                ?: ($latest->recorrido_destino ?? '')
                ?: 'Sin direccion'
            ),
            'last_point' => $lastPoint,
            'points' => $points,
            'points_count' => count($points),
            'marked_points' => array_values(array_filter($points, fn (array $p) => !empty($p['is_marked']))),
            'heartbeat_received_at' => null,
            'current_speed_kmh' => null,
        ];
    }

    private function normalizePoints(VehicleLog $log): array
    {
        $raw = is_array($log->ruta_json) ? $log->ruta_json : [];
        $points = [];

        foreach ($raw as $point) {
            if (!is_array($point)) {
                continue;
            }

            $lat = $this->asFloat($point['lat'] ?? $point['latitude'] ?? null);
            $lng = $this->asFloat($point['lng'] ?? $point['longitude'] ?? null);
            if (is_null($lat) || is_null($lng)) {
                continue;
            }

            $t = $point['t'] ?? $point['timestamp'] ?? null;
            $points[] = [
                'lat' => $lat,
                'lng' => $lng,
                't' => is_scalar($t) ? (string) $t : null,
                'is_marked' => !empty($point['is_marked']) || !empty($point['marked']) || !empty($point['isMarked']),
                'point_label' => (string) ($point['point_label'] ?? $point['label'] ?? ''),
                'address' => (string) ($point['address'] ?? ''),
            ];
        }

        return $points;
    }

    private function decodeSnapshotPayload(?string $raw): array
    {
        if (!is_string($raw) || trim($raw) === '') {
            return [];
        }

        $payload = json_decode($raw, true);
        if (!is_array($payload)) {
            return [];
        }

        if (isset($payload['changes_json']) && is_string($payload['changes_json'])) {
            $decoded = json_decode($payload['changes_json'], true);
            if (is_array($decoded)) {
                $payload['changes_json'] = $decoded;
            }
        }

        return $payload;
    }

    /**
     * @param array<string, mixed> $payload
     * @return array<int, array<string, mixed>>
     */
    private function extractSnapshotRoutePoints(array $payload): array
    {
        $rowsCandidates = [
            $payload['tables']['route_points']['rows'] ?? null,
            $payload['changes_json']['tables']['route_points']['rows'] ?? null,
            $payload['route_points']['rows'] ?? null,
            $payload['local_sqlite']['full_data']['route_points']['rows'] ?? null,
            $payload['local_sqlite']['data']['points'] ?? null,
        ];

        $rows = [];
        foreach ($rowsCandidates as $candidate) {
            if (is_array($candidate)) {
                $rows = $candidate;
                break;
            }
        }

        if (empty($rows)) {
            return [];
        }

        $points = [];
        foreach ($rows as $item) {
            if (!is_array($item)) {
                continue;
            }

            $lat = $this->asFloat($item['latitude'] ?? $item['lat'] ?? null);
            $lng = $this->asFloat($item['longitude'] ?? $item['lng'] ?? null);
            if (is_null($lat) || is_null($lng)) {
                continue;
            }

            $timestamp = $item['timestamp'] ?? $item['t'] ?? $item['created_at'] ?? now()->toIso8601String();
            $points[] = [
                'lat' => $lat,
                'lng' => $lng,
                't' => is_scalar($timestamp) ? (string) $timestamp : now()->toIso8601String(),
                'is_marked' => !empty($item['is_marked']) || !empty($item['marked']) || !empty($item['isMarked']),
                'point_label' => (string) ($item['point_label'] ?? $item['label'] ?? ''),
                'address' => (string) ($item['address'] ?? ''),
            ];
        }

        return $points;
    }

    private function asFloat(mixed $value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        return is_numeric($value) ? (float) $value : null;
    }

    /**
     * @param array<string, mixed> $point
     */
    private function isPointFromToday(array $point): bool
    {
        $raw = $point['t'] ?? null;
        if (is_null($raw) || $raw === '') {
            return true;
        }

        $time = null;
        if (is_numeric($raw)) {
            $numeric = (float) $raw;
            $time = $numeric > 1000000000000
                ? Carbon::createFromTimestampMs((int) $numeric)
                : Carbon::createFromTimestamp((int) $numeric);
        } elseif (is_string($raw)) {
            try {
                $time = Carbon::parse($raw);
            } catch (\Throwable) {
                $time = null;
            }
        }

        if (!$time) {
            return true;
        }

        return $time->setTimezone(config('app.timezone'))->isSameDay(now(config('app.timezone')));
    }

    /**
     * @param array<int, array<string, mixed>> $vehicles
     * @return array<int, array<string, mixed>>
     */
    private function mergeHeartbeatVehicles(array $vehicles, $user): array
    {
        $index = Cache::get('mobile:heartbeat:index', []);
        if (!is_array($index) || empty($index)) {
            return $vehicles;
        }

        $vehicleIds = array_values(array_unique(array_map('intval', $index)));
        $vehiclesById = collect($vehicles)->keyBy(fn ($v) => (int) ($v['vehicle_id'] ?? 0));
        $vehicleModels = Vehicle::query()->whereIn('id', $vehicleIds)->get()->keyBy('id');
        $driverByVehicle = VehicleAssignment::query()
            ->whereIn('vehicle_id', $vehicleIds)
            ->where(function ($q) {
                $q->where('activo', true)->orWhereNull('activo');
            })
            ->orderByDesc('fecha_inicio')
            ->orderByDesc('id')
            ->get()
            ->groupBy('vehicle_id')
            ->map(fn (Collection $rows) => $rows->first());

        $heartbeatByVehicle = [];
        $heartbeatDriverIds = [];
        $heartbeatUserIds = [];
        foreach ($vehicleIds as $vehicleId) {
            $hb = Cache::get("mobile:heartbeat:vehicle:{$vehicleId}");
            if (!is_array($hb)) {
                continue;
            }
            $heartbeatByVehicle[$vehicleId] = $hb;
            $hbDriverId = (int) ($hb['driver_id'] ?? 0);
            $hbUserId = (int) ($hb['user_id'] ?? 0);
            if ($hbDriverId > 0) {
                $heartbeatDriverIds[] = $hbDriverId;
            }
            if ($hbUserId > 0) {
                $heartbeatUserIds[] = $hbUserId;
            }
        }

        $assignmentDriverIds = $driverByVehicle->pluck('driver_id')->filter()->map(fn ($v) => (int) $v)->values()->all();
        $driverIds = array_values(array_unique(array_merge($assignmentDriverIds, $heartbeatDriverIds)));
        $drivers = empty($driverIds) ? collect() : Driver::query()->whereIn('id', $driverIds)->get()->keyBy('id');
        $driversByUser = empty($heartbeatUserIds)
            ? collect()
            : Driver::query()->whereIn('user_id', array_values(array_unique($heartbeatUserIds)))->get()->keyBy('user_id');
        $currentDriverId = (int) ($user?->resolvedDriver()?->id ?? 0);

        foreach ($vehicleIds as $vehicleId) {
            $hb = $heartbeatByVehicle[$vehicleId] ?? null;
            if (!is_array($hb)) {
                continue;
            }

            $lat = $this->asFloat($hb['latitude'] ?? $hb['lat'] ?? null);
            $lng = $this->asFloat($hb['longitude'] ?? $hb['lng'] ?? null);
            if (is_null($lat) || is_null($lng)) {
                continue;
            }

            $assignment = $driverByVehicle->get($vehicleId);
            $driverId = (int) ($hb['driver_id'] ?? ($assignment->driver_id ?? 0));
            if ($driverId <= 0) {
                $hbUserId = (int) ($hb['user_id'] ?? 0);
                if ($hbUserId > 0) {
                    $driverId = (int) ($driversByUser->get($hbUserId)?->id ?? 0);
                }
            }
            if ($user?->role === 'conductor' && $currentDriverId > 0) {
                if ($driverId <= 0 || $driverId !== $currentDriverId) {
                    continue;
                }
            }

            $driver = $drivers->get($driverId);
            if (!$driver && $driverId > 0) {
                $driver = Driver::query()->find($driverId);
            }
            $vehicle = $vehicleModels->get($vehicleId);
            $lastPoint = [
                'lat' => $lat,
                'lng' => $lng,
                't' => (string) ($hb['point_timestamp'] ?? $hb['sent_at'] ?? $hb['received_at'] ?? now()->toIso8601String()),
                'is_marked' => false,
                'address' => '',
                'point_label' => (string) ($hb['estado'] ?? ($hb['waiting_stop'] ?? false ? 'ESPERA' : 'EN_RUTA')),
                'speed_kmh' => $this->asFloat($hb['speed_kmh'] ?? null),
            ];

            $existing = $vehiclesById->get($vehicleId);
            if (is_array($existing)) {
                $existing['last_point'] = $lastPoint;
                $existing['current_address'] = $lastPoint['point_label'];
                $existing['heartbeat_received_at'] = (string) ($hb['received_at'] ?? '');
                $existing['current_speed_kmh'] = $this->asFloat($hb['speed_kmh'] ?? null);
                if (($existing['driver_id'] ?? 0) <= 0 && $driverId > 0) {
                    $existing['driver_id'] = $driverId;
                }
                if (($existing['driver_name'] ?? '') === 'SIN CONDUCTOR' && $driver) {
                    $existing['driver_name'] = (string) ($driver->nombre ?? 'SIN CONDUCTOR');
                }
                $existingPoints = is_array($existing['points'] ?? null) ? $existing['points'] : [];
                $lastExistingPoint = !empty($existingPoints) ? $existingPoints[array_key_last($existingPoints)] : null;
                $sameAsLast = is_array($lastExistingPoint)
                    && ((float) ($lastExistingPoint['lat'] ?? 0) === (float) $lastPoint['lat'])
                    && ((float) ($lastExistingPoint['lng'] ?? 0) === (float) $lastPoint['lng'])
                    && ((string) ($lastExistingPoint['t'] ?? '') === (string) $lastPoint['t']);
                if (!$sameAsLast) {
                    $existingPoints[] = $lastPoint;
                }
                $existing['points'] = array_slice($existingPoints, -150);
                $existing['points_count'] = count($existing['points']);
                $vehiclesById->put($vehicleId, $existing);
                continue;
            }

            $vehiclesById->put($vehicleId, [
                'vehicle_id' => $vehicleId,
                'placa' => (string) ($vehicle->placa ?? 'SIN PLACA'),
                'marca' => (string) ($vehicle->marca ?? ''),
                'modelo' => (string) ($vehicle->modelo ?? ''),
                'driver_id' => $driverId,
                'driver_name' => (string) ($driver->nombre ?? 'SIN CONDUCTOR'),
                'log_id' => null,
                'fecha' => now()->toDateString(),
                'recorrido_inicio' => 'Heartbeat',
                'recorrido_destino' => 'Heartbeat',
                'current_address' => $lastPoint['point_label'],
                'last_point' => $lastPoint,
                'points' => [$lastPoint],
                'points_count' => 1,
                'marked_points' => [],
                'heartbeat_received_at' => (string) ($hb['received_at'] ?? ''),
                'current_speed_kmh' => $this->asFloat($hb['speed_kmh'] ?? null),
            ]);
        }

        return $vehiclesById->values()->all();
    }

    /**
     * @param array<int, array<string, mixed>> $vehicles
     * @return array<int, array<string, mixed>>
     */
    private function annotateStaleness(array $vehicles): array
    {
        return array_map(function (array $vehicle) {
            $reference = $vehicle['heartbeat_received_at'] ?? null;
            if (!is_string($reference) || trim($reference) === '') {
                $reference = (string) data_get($vehicle, 'last_point.t', '');
            }

            $seconds = $this->secondsSince($reference);
            $isStale = $seconds === null ? true : $seconds > self::LIVE_STALE_SECONDS;

            $vehicle['seconds_since_update'] = $seconds;
            $vehicle['is_stale'] = $isStale;
            $vehicle['stale_after_seconds'] = self::LIVE_STALE_SECONDS;

            return $vehicle;
        }, $vehicles);
    }

    private function secondsSince(?string $value): ?int
    {
        if (!is_string($value) || trim($value) === '') {
            return null;
        }

        try {
            if (is_numeric($value)) {
                $numeric = (float) $value;
                $time = $numeric > 1000000000000
                    ? Carbon::createFromTimestampMs((int) $numeric)
                    : Carbon::createFromTimestamp((int) $numeric);
            } else {
                $time = Carbon::parse($value);
            }
        } catch (\Throwable) {
            return null;
        }

        $seconds = $time->diffInSeconds(now(), false);
        return $seconds < 0 ? 0 : $seconds;
    }
}
