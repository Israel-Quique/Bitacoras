<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;
use App\Models\User;

class UserRegistrationTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function registering_driver_redirects_to_drivers_create()
    {
        $response = $this->post('/register', [
            'name' => 'Test Driver',
            'email' => 'driver@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'driver',
        ]);

        $response->assertRedirect(route('drivers.create'));
        $this->assertDatabaseHas('users', [
            'email' => 'driver@example.com',
            'role' => 'driver',
        ]);
    }

    #[Test]
    public function registering_normal_user_redirects_to_dashboard()
    {
        $response = $this->post('/register', [
            'name' => 'Normal User',
            'email' => 'user@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'user',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('users', [
            'email' => 'user@example.com',
            'role' => 'user',
        ]);
    }

    #[Test]
    public function registering_recepcion_redirects_to_dashboard()
    {
        $response = $this->post('/register', [
            'name' => 'Recepcion User',
            'email' => 'recepcion@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'recepcion',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('users', [
            'email' => 'recepcion@example.com',
            'role' => 'recepcion',
        ]);
    }
}
