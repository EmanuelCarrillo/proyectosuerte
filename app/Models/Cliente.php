<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $fillable = [
        'nombre',
        'telefono',
        'email',
        'fecha_nacimiento',
    ];

   protected $casts = [
    'fecha_nacimiento' => 'date',
];
    public function apuestas()
    {
        return $this->hasMany(Apuesta::class);
    }
}
