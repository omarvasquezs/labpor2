<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etapa extends Model
{
    protected $fillable = [
        'codigo_orden',
        'nombre',
        'estado',
        'bloqueado',
    ];
}
