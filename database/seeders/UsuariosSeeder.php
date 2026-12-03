<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Usuarios de prueba. Contraseña de todos: password
 */
class UsuariosSeeder extends Seeder
{
    public function run(): void
    {
        $usuarios = [
            ['Luis Angel Alvarez Calloapaza', 'admin@facturacion.test', 'Administrador'],
            ['Juaquín David Velásquez Quille', 'jvelasquez@facturacion.test', 'Vendedor'],
            ['Aldair Alexander Araujo Chavez', 'aaraujo@facturacion.test', 'Vendedor'],
            ['Aaron Stef Choque Vargas', 'achoque@facturacion.test', 'Almacenero'],
        ];

        foreach ($usuarios as [$nombre, $email, $rol]) {
            $user = User::firstOrCreate(
                ['email' => $email],
                ['name' => $nombre, 'password' => 'password', 'activo' => true]
            );
            $user->syncRoles([$rol]);
        }
    }
}
