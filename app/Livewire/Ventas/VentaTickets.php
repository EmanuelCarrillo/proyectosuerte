<?php

namespace App\Livewire\Ventas;

use App\Models\Juego;
use App\Models\Evento;
use App\Models\Apuesta;
use App\Models\Cliente;
use Livewire\Component;
use Illuminate\Validation\ValidationException;

class VentaTickets extends Component
{
    public $juego_id;
    public $evento_id;
    public $cliente_id;
    public $numero;
    public $monto;
    public $mensaje;
    public $voucher;
    public $nuevo_cliente_nombre;
    public $nuevo_cliente_telefono;
    public $nuevo_cliente_email;
    public $nuevo_cliente_fecha_nacimiento;
    
    
    public function crearCliente()
    {
    $datos = $this->validate([
        'nuevo_cliente_nombre'           => 'required|string|max:255',
        'nuevo_cliente_telefono'         => 'nullable|string|max:50',
        'nuevo_cliente_email'            => 'nullable|email|max:255',
        'nuevo_cliente_fecha_nacimiento' => 'nullable|date',
    ], [
        'nuevo_cliente_nombre.required' => 'El nombre del cliente es obligatorio.',
        'nuevo_cliente_email.email'     => 'El correo no tiene un formato válido.',
    ]);

    $cliente = Cliente::create([
        'nombre'           => $datos['nuevo_cliente_nombre'],
        'telefono'         => $datos['nuevo_cliente_telefono'] ?? null,
        'email'            => $datos['nuevo_cliente_email'] ?? null,
        'fecha_nacimiento' => $datos['nuevo_cliente_fecha_nacimiento'] ?? null,
    ]);

    // Dejar seleccionado el nuevo cliente en el select principal
    $this->cliente_id = $cliente->id;

    // Limpiar el mini formulario
    $this->reset([
        'nuevo_cliente_nombre',
        'nuevo_cliente_telefono',
        'nuevo_cliente_email',
        'nuevo_cliente_fecha_nacimiento',
    ]);

    $this->mensaje = 'Cliente registrado y seleccionado correctamente.';
}

    public function mount()
    {
        $this->juego_id = Juego::query()->value('id');
        $this->setEventoPorDefecto();
    }

    public function updatedJuegoId()
    {
        $this->setEventoPorDefecto();
    }

    protected function setEventoPorDefecto()
    {
        $evento = Evento::where('juego_id', $this->juego_id)
            ->where('fecha', now()->toDateString())
            ->where('estado', 'abierto')
            ->orderBy('indice_en_dia')
            ->first();

        $this->evento_id  = $evento?->id;
    }

    public function save()
    {
        // Normalizar número a 2 dígitos
        if ($this->numero !== null) {
            $this->numero = str_pad($this->numero, 2, '0', STR_PAD_LEFT);
        }

        $this->validate([
            'juego_id'   => 'required|exists:juegos,id',
            'evento_id'  => 'required|exists:eventos,id',
            'numero'     => 'required|digits:2',
            'monto'      => 'required|numeric|min:0.01',
            'cliente_id' => 'nullable|exists:clientes,id',
        ], [
            'numero.regex' => 'El número debe tener exactamente dos dígitos (00–99).',
        ]);

        // Validar que el evento pertenece al juego
        $evento = Evento::where('id', $this->evento_id)
            ->where('juego_id', $this->juego_id)
            ->firstOrFail();

        $juego = $evento->juego;

       
        // Obtener nombre de cliente (opcional) para guardarlo como texto también
        $clienteNombre = null;
        if ($this->cliente_id) {
            $clienteNombre = optional(Cliente::find($this->cliente_id))->nombre;
        }

        $apuesta = Apuesta::create([
            'juego_id'   => $juego->id,
            'evento_id'  => $evento->id,
            'cliente_id' => $this->cliente_id,
            'numero'     => $this->numero,
            'monto'      => $this->monto,
            'cliente'    => $clienteNombre, // opcional, por si quieres seguir viendo el nombre rápido
        ]);

        $posiblePremio = $this->monto * $juego->multiplicador;

        $this->voucher = [
            'id'             => $apuesta->id,
            'fecha'          => $apuesta->created_at->format('Y-m-d H:i:s'),
            'juego'          => $juego->nombre,
            'evento'         => "Evento {$evento->indice_en_dia} ({$evento->fecha} {$evento->hora_programada})",
            'numero'         => $apuesta->numero,
            'monto'          => $apuesta->monto,
            'multiplicador'  => $juego->multiplicador,
            'posible_premio' => $posiblePremio,
            'cliente'        => $clienteNombre,
        ];

       
        $this->reset(['numero', 'monto', 'cliente_id']);
        $this->mensaje = 'Apuesta registrada correctamente. Voucher generado.';
    }

    public function render()
    {
      $eventos = Evento::where('estado', 'abierto')   
    ->orderBy('fecha')
    ->orderBy('juego_id')
    ->orderBy('indice_en_dia')
    ->get();


        $apuestas = Apuesta::with(['juego', 'evento', 'cliente'])
            ->latest()
            ->take(10)
            ->get();

        $clientes = Cliente::orderBy('nombre')->get();

        return view('livewire.ventas.venta-tickets', [
            'juegos'   => Juego::all(),
            'eventos'  => $eventos,
            'clientes' => $clientes,   
            'apuestas' => $apuestas,
        ]);
    }
}
