<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProduccionRegistro extends Model
{
    protected $fillable = [
        'etapa_id',
        'operador_id',
        'maquina',
        'cantidad_buena',
        'merma',
        'notas',
    ];

    public function etapa()
    {
        return $this->belongsTo(Etapa::class);
    }

    public function operador()
    {
        return $this->belongsTo(User::class, 'operador_id');
    }
}
