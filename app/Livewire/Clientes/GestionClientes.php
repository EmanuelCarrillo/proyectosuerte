<?php

namespace App\Livewire\Clientes;

use App\Models\Cliente;
use Livewire\Component;
use Livewire\WithPagination;

class GestionClientes extends Component
{
    use WithPagination;

    public $modo = 'crear'; // crear | editar
    public $cliente_id;

    public $nombre;
    public $telefono;
    public $email;
    public $fecha_nacimiento;

    public $buscar = '';

    protected $rules = [
        'nombre'           => 'required|string|max:255',
        'telefono'         => 'nullable|string|max:50',
        'email'            => 'nullable|email|max:255',
        'fecha_nacimiento' => 'nullable|date',
    ];

    protected $messages = [
        'nombre.required' => 'El nombre es obligatorio.',
        'email.email'     => 'El correo no tiene un formato válido.',
    ];

    public function updatingBuscar()
    {
        $this->resetPage();
    }

    public function seleccionarCliente($id)
    {
        $cliente = Cliente::findOrFail($id);

        $this->cliente_id       = $cliente->id;
        $this->nombre           = $cliente->nombre;
        $this->telefono         = $cliente->telefono;
        $this->email            = $cliente->email;
        $this->fecha_nacimiento = $cliente->fecha_nacimiento
            ? $cliente->fecha_nacimiento->format('Y-m-d')
            : null;

        $this->modo = 'editar';
    }

    public function cancelarEdicion()
    {
        $this->reset(['cliente_id', 'nombre', 'telefono', 'email', 'fecha_nacimiento']);
        $this->modo = 'crear';
    }

    public function guardar()
    {
        $datos = $this->validate();

        if ($this->modo === 'editar' && $this->cliente_id) {
            $cliente = Cliente::findOrFail($this->cliente_id);
            $cliente->update($datos);
            session()->flash('mensaje', 'Cliente actualizado correctamente.');
        } else {
            Cliente::create($datos);
            session()->flash('mensaje', 'Cliente creado correctamente.');
        }

        $this->cancelarEdicion(); // limpia el formulario
    }

    public function eliminar($id)
    {
        $cliente = Cliente::findOrFail($id);

        // TODO: si quieres, aquí puedes validar si tiene apuestas asociadas
        $cliente->delete();

        // Si estabas editando justo ese cliente, reseteamos el form
        if ($this->cliente_id == $id) {
            $this->cancelarEdicion();
        }

        session()->flash('mensaje', 'Cliente eliminado correctamente.');
    }

    public function render()
    {
        $clientes = Cliente::query()
            ->when($this->buscar, function ($q) {
                $q->where('nombre', 'like', '%' . $this->buscar . '%')
                  ->orWhere('email', 'like', '%' . $this->buscar . '%')
                  ->orWhere('telefono', 'like', '%' . $this->buscar . '%');
            })
            ->orderBy('nombre')
            ->paginate(10);

        return view('livewire.clientes.gestion-clientes', [
            'clientes' => $clientes,
        ]);
    }
}
