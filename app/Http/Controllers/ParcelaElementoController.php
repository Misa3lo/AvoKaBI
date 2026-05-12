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
        // Cambia 'muestreos.index' por 'parcela_elementos.index'
        return view('parcela_elementos.index', compact('muestreos'));
    }

    public function create() {
        $parcelas = Plot::all();
        $elementos = Element::all();
        $revisiones = PlotReview::all();
        // Cambia 'muestreos.create' por 'parcela_elementos.create'
        return view('parcela_elementos.create', compact('parcelas', 'elementos', 'revisiones'));
    }

    public function edit($id) {
        $muestreo = PlotElement::findOrFail($id);
        $parcelas = Plot::all();
        $elementos = Element::all();
        $revisiones = PlotReview::all();
        // Cambia 'muestreos.edit' por 'parcela_elementos.edit'
        return view('parcela_elementos.edit', compact('muestreo', 'parcelas', 'elementos', 'revisiones'));
    }

    public function store(Request $request) {
        $request->validate([
            'Review_id' => 'required|exists:plot_reviews,Id',
            'Element_id' => 'required|exists:elements,Id',
            'Observed_value' => 'required|numeric',
        ]);

        // Buscamos la revisión para obtener automáticamente el Plot_id
        $revision = \App\Models\PlotReview::findOrFail($request->Review_id);

        $data = $request->all();
        $data['Plot_id'] = $revision->Plot_id; // Sincronizamos con la parcela de la visita

        \App\Models\PlotElement::create($data);
        return redirect()->route('muestreos.index')->with('success', 'Muestra guardada correctamente.');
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

    public function destroy($id)
    {
        // Buscamos la muestra (PlotElement) por su ID
        // Usamos 'Id' en mayúscula porque así está definido en tu SQL
        $muestreo = \App\Models\PlotElement::findOrFail($id);

        // Al eliminar la muestra, Laravel se encargará de borrarla.
        // IMPORTANTE: Si tienes un análisis vinculado (Kenworthy),
        // asegúrate de que en la base de datos la llave foránea sea 'ON DELETE CASCADE'
        // o bórralo manualmente aquí antes de borrar el muestreo.

        $muestreo->delete();

        return redirect()->route('muestreos.index')
            ->with('success', 'Muestra eliminada correctamente.');
    }
}
