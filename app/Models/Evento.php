<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{
    protected $table = 'eventos';

    protected $fillable = [
        'juego_id',
        'fecha',
        'indice_en_dia',
        'hora_programada',
        'estado',
        'numero_ganador',
        'cierre_ts',
    ];

    // app/Models/Evento.php
public function juego()
{
    return $this->belongsTo(\App\Models\Juego::class);
}


    public function apuestas()
    {
        return $this->hasMany(Apuesta::class);
    }

    public function getEtiquetaAttribute()
    {
        $hora = $this->hora_programada ? $this->hora_programada : '--:--';
        return "Evento {$this->indice_en_dia} ({$this->fecha} {$hora})";
    }
}
