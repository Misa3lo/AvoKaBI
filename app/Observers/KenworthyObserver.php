<?php

namespace App\Observers;

use App\Models\PlotElement;
use App\Models\ElementAnalysis;

class KenworthyObserver
{
    /**
     * Se ejecuta tras crear el muestreo.
     * Solo crea el registro de análisis; el modelo calculará los valores solo.
     */
    public function created(PlotElement $muestreo)
    {
        // Verificamos si ya existe un análisis para este ID antes de crear otro
        $existe = ElementAnalysis::where('plot_element_id', $muestreo->Id)->exists();

        if (!$existe) {
            ElementAnalysis::create([
                'plot_element_id' => $muestreo->Id
            ]);
        }
    }

    /**
     * Si se actualiza el valor observado, recalculamos el análisis.
     */
    public function updated(PlotElement $muestreo)
    {
        $analisis = ElementAnalysis::where('plot_element_id', $muestreo->Id)->first();

        if ($analisis) {
            // Al disparar el save(), el modelo volverá a ejecutar calcularBIK()
            $analisis->save();
        }
    }
}
