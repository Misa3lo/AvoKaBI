<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ElementAnalysis extends Model
{
    public static function calcularBIK($valorMuestra, $valorEstandar, $cv)
    {
        if ($valorEstandar <= 0 || $cv <= 0) return 0;

        $p = ($valorMuestra / $valorEstandar) * 100;

        if ($valorMuestra < $valorEstandar) {
            $i = (100 - $p) * ($p / 100);
            $bik = $p - ($i * (100 / $cv));
        } else {
            $i = ($p - 100) * ($p / 100);
            $bik = $p + ($i * (100 / $cv));
        }

        return $bik;
    }

    // En App\Models\ElementAnalysis.php

    public static function obtenerEstado($bik)
    {
        // Deben coincidir con tu ENUM: 'bajo', 'normal', 'alto'
        if ($bik < 83) return 'bajo';
        if ($bik < 117) return 'normal';
        return 'alto';
    }

// Actualiza también la lógica de necesidad en el Observer
// 'aplicar' o 'no aplicar'

    // Nombre exacto de la tabla en el SQL
    protected $table = 'element_analysis';

    // Llave primaria según SQL
    protected $primaryKey = 'id';

    // Campos permitidos para asignación masiva
    protected $fillable = [
        'plot_element_id',
        'ind_kenworthy',
        'sufficiency_level',
        'application_need',
    ];

    /**
     * Relación con el dato de origen (Muestreo/PlotElement)
     */
    public function plotElement() {
        return $this->belongsTo(PlotElement::class, 'plot_element_id', 'Id');    }
}
