<?php

namespace Database\Seeders;

use App\Models\Evento;
use App\Models\Juego;
use Illuminate\Database\Seeder;

class EventosSeeder extends Seeder
{
    public function run(): void
    {
        $fecha = now()->toDateString();

        $laSanta  = Juego::where('nombre', 'La Santa')->first();
        $laRifa   = Juego::where('nombre', 'La Rifa')->first();
        $elSorteo = Juego::where('nombre', 'El Sorteo')->first();

        if ($laSanta) {
            $horas = ['10:00:00', '15:00:00', '20:00:00'];
            foreach ($horas as $idx => $hora) {
                Evento::updateOrCreate(
                    [
                        'juego_id'      => $laSanta->id,
                        'fecha'         => $fecha,
                        'indice_en_dia' => $idx + 1,
                    ],
                    [
                        'hora_programada' => $hora,
                    
                    ]
                );
            }
        }

        if ($laRifa) {
            Evento::updateOrCreate(
                [
                    'juego_id'      => $laRifa->id,
                    'fecha'         => $fecha,
                    'indice_en_dia' => 1,
                ],
                [
                    'hora_programada' => '18:00:00',
                    // 'estado' => 'abierto',
                ]
            );
        }

        if ($elSorteo) {
            $horas = ['12:00:00', '21:00:00'];
            foreach ($horas as $idx => $hora) {
                Evento::updateOrCreate(
                    [
                        'juego_id'      => $elSorteo->id,
                        'fecha'         => $fecha,
                        'indice_en_dia' => $idx + 1,
                    ],
                    [
                        'hora_programada' => $hora,
                        // 'estado' => 'abierto',
                    ]
                );
            }
        }
    }
}
