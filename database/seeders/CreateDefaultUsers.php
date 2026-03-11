<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;

class CreateDefaultUsers extends Seeder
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
                'name' => 'Administrador',
                'password' => bcrypt('admin123'),
                'role_id' => $adminRole->id,
                'email_verified_at' => now(),
            ]
        );

        $userRole = Role::firstWhere('nombre', 'user') ?? Role::create(['nombre' => 'user']);
        User::firstOrCreate(
            ['email' => 'user@vitacora.com'],
            [
                'name' => 'Usuario Regular',
                'password' => bcrypt('user123'),
                'role_id' => $userRole->id,
                'email_verified_at' => now(),
            ]
        );
    }
}
