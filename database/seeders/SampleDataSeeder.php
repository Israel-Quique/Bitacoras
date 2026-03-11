<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Driver;
use App\Models\Vehicle;
use App\Models\VehicleAssignment;
use App\Models\FuelLog;
use App\Models\GasStation;
use App\Models\FuelInvoice;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Crear o obtener roles
        $adminRole = Role::firstOrCreate(['nombre' => 'admin']);
        $driverRole = Role::firstOrCreate(['nombre' => 'conductor']);

        // 2. Crear usuario admin
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@vitacoraagbo.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('admin123'),
                'role_id' => $adminRole->id,
            ]
        );

        // 3. Crear conductores de prueba
        $drivers = [
            [
                'nombre' => 'Juan Pérez García',
                'licencia' => 'LIC-001-2024',
                'tipo_licencia' => 'Pesado',
                'fecha_vencimiento_licencia' => now()->addYear(),
                'telefono' => '3001234567',
                'email' => 'juan@example.com',
                'activo' => 1,
            ],
            [
                'nombre' => 'María López Rodríguez',
                'licencia' => 'LIC-002-2024',
                'tipo_licencia' => 'Pesado',
                'fecha_vencimiento_licencia' => now()->addYear(),
                'telefono' => '3007654321',
                'email' => 'maria@example.com',
                'activo' => 1,
            ],
            [
                'nombre' => 'Carlos Martínez Silva',
                'licencia' => 'LIC-003-2024',
                'tipo_licencia' => 'Pesado',
                'fecha_vencimiento_licencia' => now()->addYear(),
                'telefono' => '3005551234',
                'email' => 'carlos@example.com',
                'activo' => 1,
            ],
        ];

        $createdDrivers = [];
        foreach ($drivers as $driverData) {
            // Crear usuario para el conductor
            $userEmail = $driverData['email'];
            $user = User::firstOrCreate(
                ['email' => $userEmail],
                [
                    'name' => $driverData['nombre'],
                    'password' => Hash::make('conductor123'),
                    'role_id' => $driverRole->id,
                ]
            );

            // Crear conductor vinculado al usuario
            $driver = Driver::firstOrCreate(
                ['user_id' => $user->id],
                array_merge($driverData, ['user_id' => $user->id])
            );

            $createdDrivers[] = $driver;
        }

        // 4. Crear vehículos
        $vehiclesData = [
            [
                'placa' => 'ABC-123',
                'marca' => 'Toyota',
                'modelo' => 'Hilux 2024',
                'tipo_combustible' => 'Diesel',
                'color' => 'Blanco',
                'anio' => 2024,
                'capacidad_tanque' => 80.00,
                'activo' => 1,
            ],
            [
                'placa' => 'XYZ-789',
                'marca' => 'Hino',
                'modelo' => '500 Series',
                'tipo_combustible' => 'Diesel',
                'color' => 'Rojo',
                'anio' => 2023,
                'capacidad_tanque' => 150.00,
                'activo' => 1,
            ],
            [
                'placa' => 'LMN-456',
                'marca' => 'Chevrolet',
                'modelo' => 'NKR 5.9',
                'tipo_combustible' => 'Diesel',
                'color' => 'Azul',
                'anio' => 2022,
                'capacidad_tanque' => 120.00,
                'activo' => 1,
            ],
        ];

        $createdVehicles = [];
        foreach ($vehiclesData as $vehicleData) {
            $vehicle = Vehicle::firstOrCreate(
                ['placa' => $vehicleData['placa']],
                $vehicleData
            );
            $createdVehicles[] = $vehicle;
        }

        // 5. Crear asignaciones de vehículos
        if (count($createdDrivers) > 0 && count($createdVehicles) > 0) {
            for ($i = 0; $i < count($createdDrivers); $i++) {
                VehicleAssignment::firstOrCreate(
                    [
                        'driver_id' => $createdDrivers[$i]->id,
                        'vehicle_id' => $createdVehicles[$i]->id,
                    ],
                    [
                        'tipo_asignacion' => 'Fijo',
                        'fecha_inicio' => now()->subDays(30),
                        'fecha_fin' => null,
                        'activo' => 1,
                    ]
                );
            }
        }

        // 6. Crear estaciones de gasolina
        $gasStations = [
            [
                'nit_emisor' => '123456789',
                'razon_social' => 'Ecopetrol S.A.',
                'direccion' => 'Carrera 7 #50-20, Bogotá',
            ],
            [
                'nit_emisor' => '987654321',
                'razon_social' => 'Terpel',
                'direccion' => 'Calle 80 #15-30, Bogotá',
            ],
            [
                'nit_emisor' => '555666777',
                'razon_social' => 'Shell',
                'direccion' => 'Autopista Norte, Bogotá',
            ],
        ];

        $createdGasStations = [];
        foreach ($gasStations as $stationData) {
            $station = GasStation::firstOrCreate(
                ['nit_emisor' => $stationData['nit_emisor']],
                $stationData
            );
            $createdGasStations[] = $station;
        }

        // 7. Crear facturas de combustible de ejemplo
        if (count($createdGasStations) > 0 && count($createdVehicles) > 0) {
            foreach ($createdVehicles as $vehicle) {
                $invoice = FuelInvoice::firstOrCreate(
                    [
                        'numero_factura' => 'FAC-' . $vehicle->placa . '-001',
                        'gas_station_id' => $createdGasStations[0]->id,
                    ],
                    [
                        'fecha_emision' => now()->subDays(5),
                        'nombre_cliente' => 'AGBO SAS',
                        'monto_total' => 0, // Se calculará después
                    ]
                );

                // Crear detalles de combustible
                FuelLog::firstOrCreate(
                    [
                        'fuel_invoice_id' => $invoice->id,
                        'vehicle_id' => $vehicle->id,
                    ],
                    [
                        'driver_id' => $createdDrivers[array_rand($createdDrivers)]->id ?? null,
                        'gas_station_id' => $createdGasStations[0]->id,
                        'fecha_emision' => now()->subDays(5),
                        'cantidad' => 50.00,
                        'precio_unitario' => 12.50,
                        'subtotal' => 625.00,
                    ]
                );
            }
        }

        echo "✅ Datos de prueba creados correctamente:" . PHP_EOL;
        echo "   - " . count($createdDrivers) . " conductores" . PHP_EOL;
        echo "   - " . count($createdVehicles) . " vehículos" . PHP_EOL;
        echo "   - " . count($createdGasStations) . " estaciones" . PHP_EOL;
        echo "   - Asignaciones y combustibles creados" . PHP_EOL;
    }
}
