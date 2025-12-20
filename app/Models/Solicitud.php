<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Solicitud extends Model
{
    protected $table = 'solicitudes';

    protected $fillable = [
        'titulo',
        'cliente',
        'tipo_trabajo',
        'designer_id',
        'estado',
        'fecha_solicitud',
        'fecha_entrega',
        'prioridad',
        'archivo_path',
    ];

    public function designer()
    {
        return $this->belongsTo(User::class, 'designer_id');
    }
}
