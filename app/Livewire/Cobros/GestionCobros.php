<?php

namespace App\Livewire\Cobros;

use Livewire\Component;
use App\Models\Apuesta;
use App\Models\Juego;
use App\Models\Cliente;
use App\Models\LogTransaccion; // modelo de logs que ya usas para ventas
use Carbon\Carbon;

class GestionCobros extends Component
{
    public $fecha;          // filtro opcional por fecha de evento
    public $juego_id = '';  // filtro opcional por juego ('' = todos)
    public $soloPendientes = true; // mostrar solo apuestas no pagadas
    public $mensaje;

    public function mount()
    {
        // Por defecto, sin filtros de fecha/juego, solo pendientes
        $this->fecha          = null;
        $this->juego_id       = '';
        $this->soloPendientes = true;
    }

    /**
     * Cobrar una apuesta ganadora
     */
    public function cobrar($apuestaId)
    {
        // Traemos la apuesta con sus relaciones
        $apuesta = Apuesta::with(['juego', 'evento', 'clienteModel'])->findOrFail($apuestaId);

        // 1) Validaciones básicas
        if (!$apuesta->evento) {
            $this->mensaje = 'Esta apuesta no tiene evento asociado.';
            return;
        }

        if ($apuesta->evento->estado !== 'cerrado' || is_null($apuesta->evento->numero_ganador)) {
            $this->mensaje = 'Solo se pueden cobrar apuestas de eventos cerrados con número ganador.';
            return;
        }

        if ((int)$apuesta->numero !== (int)$apuesta->evento->numero_ganador) {
            $this->mensaje = 'Esta apuesta no es ganadora.';
            return;
        }

        if ($apuesta->pagada) {
            $this->mensaje = 'Esta apuesta ya fue cobrada anteriormente.';
            return;
        }

        // 2) Cálculo del premio
        $multiplicador = $apuesta->juego->multiplicador ?? 0;
        $premioBase    = $apuesta->monto * $multiplicador;
        $montoFinal    = $premioBase;

        // 3) Bono de cumpleaños (+10%) si el cliente cobra el día de su cumpleaños
        $cliente = null;
        if ($apuesta->cliente_id) {
            $cliente = Cliente::find($apuesta->cliente_id);
        }

        if ($cliente && !empty($cliente->fecha_nacimiento)) {
            $fn = $cliente->fecha_nacimiento;

            // Asegurarnos de tener un Carbon
            if (!$fn instanceof Carbon) {
                $fn = Carbon::parse($fn);
            }

            $hoy = now();

            if ($hoy->month === $fn->month && $hoy->day === $fn->day) {
                $montoFinal = $premioBase * 1.10;
            }
        }

        // 4) Marcar apuesta como pagada
        $apuesta->update([
            'pagada'       => true,
            'fecha_cobro'  => now(),
            'monto_pagado' => $montoFinal,
        ]);

        // 5) Registrar el pago en el log de transacciones
        $nombreCliente = $apuesta->clienteModel->nombre
            ?? $apuesta->cliente
            ?? 'Cliente no identificado';

        if (class_exists(LogTransaccion::class)) {
            LogTransaccion::create([
                'tipo'       => 'pago', // ventas usan 'venta', pagos usan 'pago'
                'apuesta_id' => $apuesta->id,
                'cliente_id' => $apuesta->cliente_id,
                'monto'      => $montoFinal,
                'descripcion'=> sprintf(
                    'Pago de premio para apuesta #%d (juego: %s, evento: %s, número: %s, cliente: %s)',
                    $apuesta->id,
                    $apuesta->juego->nombre ?? '-',
                    $apuesta->evento->fecha ?? '-',
                    str_pad($apuesta->numero, 2, '0', STR_PAD_LEFT),
                    $nombreCliente
                ),
            ]);
        }

        $this->mensaje = 'Cobro registrado correctamente por Q' . number_format($montoFinal, 2);
    }

    /**
     * Devuelve apuestas ganadoras según filtros (fecha, juego, pendientes/todas)
     */
    protected function obtenerGanadoras()
    {
        $query = Apuesta::with(['juego', 'evento', 'clienteModel'])
            ->whereHas('evento', function ($q) {
                $q->whereNotNull('numero_ganador')
                  ->where('estado', 'cerrado');

                // Filtro opcional por fecha de evento
                if ($this->fecha) {
                    $q->where('fecha', $this->fecha);
                }
            });

        // Filtro opcional por juego
        if (!empty($this->juego_id)) {
            $query->where('juego_id', $this->juego_id);
        }

        $apuestas = $query
            ->orderBy('created_at', 'desc')
            ->get();

        // Filtramos solo las realmente ganadoras (por si acaso)
        $ganadoras = $apuestas->filter(function ($apuesta) {
            return $apuesta->evento
                && !is_null($apuesta->evento->numero_ganador)
                && (int)$apuesta->numero === (int)$apuesta->evento->numero_ganador;
        });

        if ($this->soloPendientes) {
            $ganadoras = $ganadoras->where('pagada', false);
        }

        return $ganadoras;
    }

    public function render()
    {
        $juegos    = Juego::all();
        $ganadoras = $this->obtenerGanadoras();

        return view('livewire.cobros.gestion-cobros', [
            'juegos'    => $juegos,
            'ganadoras' => $ganadoras,
        ]);
    }
}
