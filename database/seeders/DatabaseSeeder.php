<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Si quieres, puedes dejar esto comentado:
        // \App\Models\User::factory(10)->create();

        $this->call([
            JuegosSeeder::class,
            EventosSeeder::class,
            ClientesSeeder::class,
        ]);
    }
}
