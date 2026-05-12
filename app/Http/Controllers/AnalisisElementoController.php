<?php

namespace App\Http\Controllers;

use App\Models\ElementAnalysis;
use App\Models\PlotElement;
use App\Models\ElementReference;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalisisElementoController extends Controller
{
    public function index()
    {
        $analisis = ElementAnalysis::with(['plotElement.element', 'plotElement.plot'])->get();
        return view('analisis_elementos.index', compact('analisis'));
    }

    /**
     * Procesa un nuevo análisis basado en un muestreo (PlotElement)
     */
    public function store(Request $request)
    {
        // 1. Recibir el ID del muestreo recién creado
        $plotElementId = $request->input('plot_element_id');
        $muestreo = PlotElement::findOrFail($plotElementId);

        // 2. Obtener los valores de referencia del elemento químico
        $referencia = ElementReference::where('Element_id', $muestreo->Element_id)->first();

        if (!$referencia) {
            return back()->with('error', 'No hay valores de referencia configurados para este elemento.');
        }

        // 3. Variables para la fórmula de Kenworthy
        $O = $muestreo->Observed_value; // Valor que ingresó el técnico
        $R = $referencia->Reference_value; // Valor de referencia (%)
        $CV = abs($referencia->Variation_coefficient); // Coeficiente de variación

        // 4. Lógica de la fórmula (Traducción de tu Excel)
        $P = ($O / $R) * 100;

        if ($O < $R) {
            $indice = $P + ((100 - $P) * $CV / 100);
        } else {
            $indice = $P - (($P - 100) * $CV / 100);
        }

        // 5. Determinar nivel y necesidad de aplicación
        $nivel = 'normal';
        $aplicar = 'no aplicar';

        if ($indice < 83) {
            $nivel = 'bajo';
            $aplicar = 'aplicar';
        } elseif ($indice > 117) {
            $nivel = 'alto';
        }

        // 6. Guardar el resultado final
        ElementAnalysis::create([
            'plot_element_id'   => $plotElementId,
            'ind_kenworthy'     => round($indice, 2),
            'sufficiency_level' => $nivel,
            'application_need'  => $aplicar
        ]);

        return redirect()->route('analisis.index')->with('success', 'Análisis nutricional generado.');
    }

    public function show($id)
    {
        $analisis = ElementAnalysis::with(['plotElement.element'])->findOrFail($id);
        return view('analisis_elementos.show', compact('analisis'));
    }

    public function destroy($id)
    {
        $analisis = ElementAnalysis::findOrFail($id);
        $analisis->delete();
        return redirect()->route('analisis.index')->with('success', 'Análisis eliminado correctamente.');
    }
}
