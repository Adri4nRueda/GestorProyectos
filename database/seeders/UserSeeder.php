<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear usuario administrador por defecto
        User::updateOrCreate(
            ['email' => 'admin@sistema.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
            ]
        );

        // Opcional: Crear usuario de prueba
        User::updateOrCreate(
            ['email' => 'test@sistema.com'],
            [
                'name' => 'Usuario Prueba',
                'password' => Hash::make('test123'),
                'email_verified_at' => now(),
            ]
        );
    }
}
