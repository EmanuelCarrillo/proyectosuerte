<?php

namespace App\Livewire\Eventos;

use Livewire\Component;
use App\Models\Evento;
use App\Models\Juego;
use App\Models\Apuesta;

class GestionEventos extends Component
{
    public $fecha;
    public $juego_id;
    public $mensaje;

    public function mount()
    {
        // Por defecto, hoy y el primer juego que exista
        $this->fecha    = now()->toDateString();
        $this->juego_id = Juego::query()->value('id');
    }

    /**
     * Crear un nuevo evento (programado) para la fecha + juego seleccionados
     */
    public function crearEvento()
    {
        $this->validate([
            'fecha'    => 'required|date',
            'juego_id' => 'required|exists:juegos,id',
        ], [
            'fecha.required'    => 'Debes indicar la fecha del evento.',
            'juego_id.required' => 'Debes seleccionar un juego.',
        ]);

        // Siguiente índice para ese juego + fecha (1, 2, 3, ...)
        $maxIndice = Evento::where('juego_id', $this->juego_id)
            ->where('fecha', $this->fecha)
            ->max('indice_en_dia');

        $indice = $maxIndice ? $maxIndice + 1 : 1;

        Evento::create([
            'juego_id'        => $this->juego_id,
            'fecha'           => $this->fecha,
            'indice_en_dia'   => $indice,
            'hora_programada' => null,
            'estado'          => 'programado',
            'numero_ganador'  => null,
            'cierre_ts'       => null,
        ]);

        $this->mensaje = "Evento creado para {$this->fecha} (juego ID {$this->juego_id}, índice {$indice}).";
    }

    /**
     * Abrir evento para venta de boletos
     */
    public function abrirEvento($eventoId)
    {
        $evento = Evento::findOrFail($eventoId);

        if ($evento->estado !== 'programado') {
            $this->mensaje = 'Solo se pueden abrir eventos en estado "programado".';
            return;
        }

        $evento->update(['estado' => 'abierto']);

        $this->mensaje = 'Evento abierto correctamente.';
    }

    /**
     * Sortear número ganador random y cerrar evento
     */
    public function sortearYCerrar($eventoId)
    {
        $evento = Evento::findOrFail($eventoId);

        if ($evento->estado !== 'abierto') {
            $this->mensaje = 'Solo se pueden cerrar eventos en estado "abierto".';
            return;
        }

        // Números jugados en ese evento
        $numeros = Apuesta::where('evento_id', $evento->id)
            ->pluck('numero')
            ->unique()
            ->values()
            ->all();

        if (count($numeros) > 0) {
            // random entre números vendidos
            $numeroGanadorString = (string) $numeros[array_rand($numeros)];
        } else {
            // sin apuestas → random 00–99
            $numeroGanadorString = str_pad(random_int(0, 99), 2, '0', STR_PAD_LEFT);
        }

        $numeroGanadorInt = (int) $numeroGanadorString;

        $evento->update([
            'numero_ganador' => $numeroGanadorInt,
            'estado'         => 'cerrado',
            'cierre_ts'      => now(),
        ]);

        $this->mensaje = 'Evento cerrado. Número ganador: ' . str_pad($numeroGanadorInt, 2, '0', STR_PAD_LEFT);
    }

       public function eliminarEvento($eventoId)
    {
        $evento = Evento::findOrFail($eventoId);

      
        $apuestas = Apuesta::where('evento_id', $evento->id)->get();

       
        if ($apuestas->isEmpty()) {
            $evento->delete();
            $this->mensaje = 'Evento eliminado correctamente (sin apuestas asociadas).';
            return;
        }

        
        $tieneNoPagadas = $apuestas->contains(function ($apuesta) {
          
            return !$apuesta->pagada;
        });

        if ($tieneNoPagadas) {
            $this->mensaje = 'No se puede eliminar el evento porque tiene apuestas que aún no han sido pagadas.';
            return;
        }

       
        Apuesta::where('evento_id', $evento->id)->delete();
        $evento->delete();

        $this->mensaje = 'Evento y sus apuestas pagadas fueron eliminados correctamente.';
    }

    public function render()
    {
        $juegos = Juego::all();

      
        $eventos = Evento::with('juego')
            ->orderBy('fecha', 'desc')
            ->orderBy('juego_id')
            ->orderBy('indice_en_dia')
            ->get();

        return view('livewire.eventos.gestion-eventos', [
            'juegos'  => $juegos,
            'eventos' => $eventos,
        ]);
    }
}
