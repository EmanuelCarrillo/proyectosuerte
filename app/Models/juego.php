<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
/*
public function eventos()
{
    return $this->hasMany(Evento::class);
}

*/
class Juego extends Model
{
    protected $table = 'juegos';

    protected $fillable = [
        'nombre',
        'multiplicador',
    ];
    public function eventos()
{
    return $this->hasMany(Evento::class);
}

}
