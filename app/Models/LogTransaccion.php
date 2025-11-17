<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogTransaccion extends Model
{
    // Nombre de la tabla en la BD
    protected $table = 'logs_transacciones';

    // Campos que se pueden asignar en masa (create / update)
    protected $fillable = [
        'tipo',        // 'venta', 'pago', etc.
        'apuesta_id',  // referencia a apuestas.id
        'cliente_id',  // referencia a clientes.id
        'monto',       // monto de la transacción
        'descripcion', // texto explicando qué pasó
    ];

    public function apuesta()
    {
        return $this->belongsTo(Apuesta::class);
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
}
