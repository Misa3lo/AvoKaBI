<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bitacora extends Model
{
    // Nombre exacto de la tabla que creamos en la migración
    protected $table = 'bitacoras';

    // Campos que permitimos llenar masivamente
    protected $fillable = [
        'user_id',
        'accion',
        'tabla',
        'detalles',
        'ip'
    ];

    // Relación para saber quién hizo el movimiento
    public function user()
    {
        return $this->belongsTo(UserPlot::class, 'user_id', 'Id');
    }
}
