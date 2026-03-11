<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;

class CreateAdminUser extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::firstWhere('nombre', 'admin') ?? Role::create(['nombre' => 'admin']);
        User::firstOrCreate(
            ['email' => 'admin@vitacora.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('admin123'),
                'role_id' => $adminRole->id,
            ]
        );

        // Usuario de prueba adicional
        $userRole = Role::firstWhere('nombre', 'user') ?? Role::create(['nombre' => 'user']);
        User::firstOrCreate(
            ['email' => 'demo@vitacora.com'],
            [
                'name' => 'Usuario Demo',
                'password' => bcrypt('demo123'),
                'role_id' => $userRole->id,
            ]
        );
    }
}
