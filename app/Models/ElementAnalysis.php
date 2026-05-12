<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ElementAnalysis extends Model
{
    protected $table = 'element_analysis';
    protected $primaryKey = 'Id';
    public $timestamps = false; // Ajusta según tu SQL

    protected $fillable = [
        'plot_element_id',
        'ind_kenworthy',
        'sufficiency_level',
        'application_need'
    ];

    // Relación con el muestreo (obligatoria para el cálculo)
    public function plotElement()
    {
        return $this->belongsTo(PlotElement::class, 'plot_element_id', 'Id');
    }

    /**
     * Esta es la función que el Observer está llamando y que causaba el error.
     * Realiza el cálculo de Kenworthy automáticamente.
     */
    protected static function booted()
    {
        // Antes de crear o actualizar, ejecutamos la lógica Kenworthy
        static::creating(function ($analysis) {
            $analysis->calcularBIK();
        });

        static::updating(function ($analysis) {
            $analysis->calcularBIK();
        });
    }

    public function calcularBIK()
    {
        $muestreo = $this->plotElement;
        if (!$muestreo) return;

        $referencia = \App\Models\ElementReference::where('Element_id', $muestreo->Element_id)->first();
        if (!$referencia) return;

        $O = $muestreo->Observed_value;
        $R = $referencia->Reference_value;
        $CV = abs($referencia->Variation_coefficient);

        // Evitar división por cero
        if ($R == 0 || $CV == 0) return;

        $P = ($O / $R) * 100;

        if ($O < $R) {
            $indice = $P + ((100 - $P) * $CV / 100);
        } else {
            $indice = $P - (($P - 100) * $CV / 100);
        }

        $this->ind_kenworthy = round($indice, 2);

        // Asignación de estados según rangos Kenworthy

        // ... (tu lógica de cálculo anterior)

        // 1. Determinar el Estado Nutricional (sufficiency_level)
        if ($this->ind_kenworthy < 50) {
            $this->sufficiency_level = 'Deficiente';
            $this->application_need = 'aplicar';
        } elseif ($this->ind_kenworthy < 83) {
            $this->sufficiency_level = 'Bajo';
            $this->application_need = 'aplicar';
        } elseif ($this->ind_kenworthy <= 117) {
            $this->sufficiency_level = 'Normal';
            $this->application_need = 'no aplicar';
        } elseif ($this->ind_kenworthy <= 150) {
            $this->sufficiency_level = 'Alto';
            $this->application_need = 'no aplicar';
        } else {
            $this->sufficiency_level = 'Excesivo';
            $this->application_need = 'no aplicar';
        }

    }
}
