<?php

namespace App\Livewire\Reportes;

use Livewire\Component;
use App\Models\Apuesta;
use App\Models\Juego;

class LogsVentas extends Component
{
    public $fecha_desde;
    public $fecha_hasta;
    public $juego_id = '';

    public function mount()
    {
        // Por defecto: desde inicio de mes hasta hoy
        $this->fecha_desde = now()->startOfMonth()->toDateString();
        $this->fecha_hasta = now()->toDateString();
        $this->juego_id    = '';
    }

    protected function baseQuery()
    {
        $query = Apuesta::with(['juego', 'evento', 'clienteModel']);

        // Filtro opcional por rango de fechas (creación de la apuesta)
        if ($this->fecha_desde) {
            $query->whereDate('created_at', '>=', $this->fecha_desde);
        }

        if ($this->fecha_hasta) {
            $query->whereDate('created_at', '<=', $this->fecha_hasta);
        }

        // Filtro opcional por juego
        if (!empty($this->juego_id)) {
            $query->where('juego_id', $this->juego_id);
        }

        return $query;
    }

    public function render()
    {
        $juegos = Juego::all();

        $base = $this->baseQuery();

        // Logs de ventas: todas las apuestas (pagadas o no)
        $logsVentas = (clone $base)
            ->orderBy('created_at', 'desc')
            ->get();

        // Logs de pagos: solo apuestas pagadas
        $logsPagos = (clone $base)
            ->where('pagada', true)
            ->orderBy('fecha_cobro', 'desc')
            ->get();

        return view('livewire.reportes.logs-ventas', [
            'juegos'     => $juegos,
            'logsVentas' => $logsVentas,
            'logsPagos'  => $logsPagos,
        ]);
    }
}
