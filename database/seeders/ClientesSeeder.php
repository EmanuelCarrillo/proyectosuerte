<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cliente;

class ClientesSeeder extends Seeder
{
    public function run(): void
    {
        Cliente::updateOrCreate(
            ['email' => 'juan@example.com'],
            [
                'nombre'           => 'Juan Pérez',
                'telefono'         => '5555-0001',
                'fecha_nacimiento' => '1990-11-14',
            ]
        );

        Cliente::updateOrCreate(
            ['email' => 'maria@example.com'],
            [
                'nombre'           => 'María López',
                'telefono'         => '5555-0002',
                'fecha_nacimiento' => '1985-03-10',
            ]
        );
    }
}
