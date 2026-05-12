<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PlotElement;
use App\Models\Plot;
use App\Models\Element;
use App\Models\PlotReview;

class ParcelaElementoController extends Controller
{
    public function index() {
        $muestreos = PlotElement::with(['plot', 'element', 'review'])->get();
        return view('parcela_elementos.index', compact('muestreos'));
    }

    public function create() {
        // Cambiamos 'Name' por 'Id' que es la columna real
        $parcelas = Plot::with('userPlot')->orderBy('Id', 'asc')->get();

        $elementos = Element::all();
        $revisiones = PlotReview::with('plot.userPlot')->orderBy('Review_date', 'desc')->get();

        return view('parcela_elementos.create', compact('parcelas', 'elementos', 'revisiones'));
    }

    public function store(Request $request) {
        $request->validate([
            'Plot_id' => 'required|exists:plots,Id',
            'Element_id' => 'required|exists:elements,Id',
            'Observed_value' => 'required|numeric',
            'New_Review_date' => 'nullable|date',
        ]);

        $reviewId = $request->Review_id;

        if (empty($reviewId)) {
            $nuevaRevision = PlotReview::create([
                'Plot_id' => $request->Plot_id,
                'Review_date' => $request->New_Review_date ?? now(),
            ]);
            $reviewId = $nuevaRevision->Id;
        }

        // Al ejecutar este 'create', el KenworthyObserver entra en acción automáticamente
        $muestreo = PlotElement::create([
            'Plot_id' => $request->Plot_id,
            'Element_id' => $request->Element_id,
            'Review_id' => $reviewId,
            'Observed_value' => $request->Observed_value,
        ]);

        // ELIMINADO: Ya no llamamos manualmente al AnalisisElementoController
        // porque el Observer ya generó el registro en la tabla element_analysis.

        return redirect()->route('muestreos.index')->with('success', 'Medición registrada y análisis generado con éxito.');
    }

    public function edit($id) {
        $muestreo = PlotElement::findOrFail($id);
        $parcelas = Plot::all();
        $elementos = Element::all();
        $revisiones = PlotReview::all();
        return view('parcela_elementos.edit', compact('muestreo', 'parcelas', 'elementos', 'revisiones'));
    }

    public function update(Request $request, $id) {
        $muestreo = PlotElement::findOrFail($id);
        $request->validate([
            'Plot_id' => 'required|exists:plots,Id',
            'Element_id' => 'required|exists:elements,Id',
            'Review_id' => 'required|exists:plot_reviews,Id',
            'Observed_value' => 'required|numeric',
        ]);

        $muestreo->update($request->all());
        return redirect()->route('muestreos.index')->with('success', 'Muestra actualizada.');
    }

    public function destroy($id) {
        $muestreo = PlotElement::findOrFail($id);

        // Eliminamos análisis vinculados manualmente si no tienes CASCADE en la BD
        \App\Models\ElementAnalysis::where('plot_element_id', $id)->delete();

        $muestreo->delete();
        return redirect()->route('muestreos.index')->with('success', 'Muestra y análisis eliminados.');
    }
}
