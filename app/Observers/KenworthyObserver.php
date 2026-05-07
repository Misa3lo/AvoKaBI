<?php

namespace App\Observers;

use App\Models\PlotElement;
use App\Models\ElementAnalysis;
use App\Models\ElementReference;

class KenworthyObserver
{
    /**
     * Se ejecuta automáticamente después de que se inserta un nuevo muestreo (PlotElement).
     *
     * @param  \App\Models\PlotElement  $muestreo
     * @return void
     */

    public function created(PlotElement $muestreo)
    {
        // 1. Buscar usando los nombres exactos del SQL
        $referencia = \App\Models\ElementReference::where('Element_id', $muestreo->Element_id)->first();

        if ($referencia) {
            $bik = ElementAnalysis::calcularBIK(
                $muestreo->Observed_value,
                $referencia->Reference_value,       // Cambiado de Standard_value
                $referencia->Variation_coefficient  // Cambiado de Cv
            );

            $estado = ElementAnalysis::obtenerEstado($bik);

            ElementAnalysis::create([
                'plot_element_id'   => $muestreo->Id,
                'ind_kenworthy'     => $bik,
                'sufficiency_level' => $estado,
                'application_need'  => ($bik < 83) ? 'aplicar' : 'no aplicar' // Valores del ENUM
            ]);
        }
    }

    /**
     * Opcional: Si quieres que el análisis se actualice si el usuario edita el muestreo.
     */
    public function updated(PlotElement $muestreo)
    {
        // Buscamos si ya existe un análisis para este muestreo
        $analisis = ElementAnalysis::where('plot_element_id', $muestreo->Id)->first();

        if ($analisis) {
            $referencia = ElementReference::where('Element_id', $muestreo->Element_id)->first();

            if ($referencia) {
                $bik = ElementAnalysis::calcularBIK(
                    $muestreo->Observed_value,
                    $referencia->Standard_value,
                    $referencia->Cv
                );

                $analisis->update([
                    'ind_kenworthy'     => $bik,
                    'sufficiency_level' => ElementAnalysis::obtenerEstado($bik),
                    'application_need'  => ($bik < 83) ? 'Aplicar Fertilizante' : 'Sin acción requerida'
                ]);
            }
        }
    }
}
