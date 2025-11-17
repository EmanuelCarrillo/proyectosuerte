<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JuegosSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('juegos')->insert([
            [
                'nombre'       => 'La Santa',
                'multiplicador'=> 25,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'nombre'       => 'La Rifa',
                'multiplicador'=> 70,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'nombre'       => 'El Sorteo',
                'multiplicador'=> 150,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
        ]);
    }
}
