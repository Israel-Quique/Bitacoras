<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;
use App\Models\User;
use App\Models\Driver;
use App\Models\Vehicle;
use App\Models\FuelLog;
use App\Models\VehicleLog;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function recepcion_can_see_activity_logs()
    {
        $user = User::factory()->create(['role' => 'recepcion']);
        $this->actingAs($user)
            ->get(route('activity-logs.index'))
            ->assertStatus(200);
    }

    #[Test]
    public function conductor_sees_only_their_vehicle_in_index()
    {
        $vehicle1 = Vehicle::factory()->create();
        $vehicle2 = Vehicle::factory()->create();

        $user = User::factory()->create(['role' => 'conductor']);
        $driver = Driver::factory()->create(['user_id' => $user->id]);

        // link driver to vehicle1 via a log
        \App\Models\VehicleLog::create([
            'drivers_id' => $driver->id,
            'vehicles_id' => $vehicle1->id,
            'fecha' => now(),
            'kilometraje_salida' => 0,
            'recorrido_inicio' => 'A',
            'recorrido_destino' => 'B',
        ]);

        $this->actingAs($user)
            ->get(route('vehicles.index'))
            ->assertSee($vehicle1->placa)
            ->assertDontSee($vehicle2->placa);
    }

    #[Test]
    public function conductor_cannot_access_fuel_log_index()
    {
        $user = User::factory()->create(['role' => 'conductor']);
        $this->actingAs($user)
            ->get(route('fuel-logs.index'))
            ->assertStatus(403);
    }
}
