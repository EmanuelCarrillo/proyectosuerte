<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Apuesta extends Model
{
    protected $fillable = [
        'juego_id',
        'evento_id',
        'cliente_id',
        'numero',
        'monto',
        'cliente',
        'pagada',
        'fecha_cobro',
        'monto_pagado',
    ];

    protected $casts = [
        'pagada'      => 'boolean',
        'fecha_cobro' => 'datetime',
    ];

  public function juego()
{
    return $this->belongsTo(\App\Models\Juego::class);
}

public function evento()
{
    return $this->belongsTo(\App\Models\Evento::class);
}
public function clienteModel()
{
    return $this->belongsTo(\App\Models\Cliente::class, 'cliente_id');
}

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
}
