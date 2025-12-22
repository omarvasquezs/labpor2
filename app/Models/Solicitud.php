<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Solicitud extends Model
{
    protected $table = 'solicitudes';

    protected $fillable = [
        'orden_id',
        'designer_id',
        'estado',
        'fecha_inicio',
        'fecha_aprobacion',
        'archivo_path',
        'titulo',
        'cliente',
        'tipo_trabajo',
        'fecha_solicitud',
        'fecha_entrega',
        'prioridad',
    ];

    public function orden()
    {
        return $this->belongsTo(Orden::class);
    }

    public function designer()
    {
        return $this->belongsTo(User::class, 'designer_id');
    }
}
