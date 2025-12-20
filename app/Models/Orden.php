<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Orden extends Model
{
    protected $table = 'ordenes';

    protected $fillable = [
        'codigo',
        'cliente',
        'producto',
        'cantidad',
        'estado',
        'fecha_entrega',
        'progreso',
    ];
}
