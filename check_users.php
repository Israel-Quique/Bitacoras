<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Http\Kernel')->handle(
    $request = Illuminate\Http\Request::capture()
);

use App\Models\User;

echo "=== USUARIOS EN BASE DE DATOS ===\n";
$users = User::all(['id', 'name', 'email', 'role']);

if ($users->isEmpty()) {
    echo "\n⚠️  NO HAY USUARIOS REGISTRADOS\n";
    echo "Ejecuta: php artisan db:seed --class=CreateAdminUser\n";
} else {
    foreach ($users as $user) {
        echo "ID: {$user->id} | Nombre: {$user->name} | Email: {$user->email} | Role: {$user->role}\n";
    }
}

echo "\n=== CREDENCIALES DISPONIBLES ===\n";
echo "Usuario: admin@vitacora.com\n";
echo "Contraseña: admin123\n";
