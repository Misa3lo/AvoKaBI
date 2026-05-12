<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Plot;
use App\Models\UserPlot;
use App\Models\Locality; // <--- Importa el modelo aquí
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ParcelaController extends Controller
{
    public function index()
    {
        // Usamos Eager Loading para traer los nombres de una vez
        $parcelas = Plot::with(['userPlot', 'locality'])->get();
        return view('parcelas.index', compact('parcelas'));
    }

    public function create()
    {
        $usuarios = UserPlot::orderBy('Name', 'asc')->get();
        // Ordenamos las localidades por nombre de la A a la Z
        $localidades = Locality::orderBy('Name', 'asc')->get();

        return view('parcelas.create', compact('usuarios', 'localidades'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'User_plot_id' => 'required|exists:users_plot,Id',
            'Locality_id'  => 'required', // Verifica que tengas registros en la tabla localities
            'Latitude'     => 'required|numeric',
            'Longitude'    => 'required|numeric',
            'Area_ha'      => 'required|numeric|min:0',
            'Tree_count'   => 'required|integer|min:0',
        ]);

        // Al usar $request->all(), Laravel mapea los nombres del HTML con el $fillable
        Plot::create($request->all());

        return redirect()->route('parcelas.index')
            ->with('success', 'Huerto registrado correctamente.');
    }

    public function edit($id)
    {
        $parcela = Plot::findOrFail($id);
        $usuarios = UserPlot::all();
        $localidades = Locality::all(); // <--- También es necesario para la vista de edición

        return view('parcelas.edit', compact('parcela', 'usuarios', 'localidades'));
    }

    public function update(Request $request, $id)
    {
        $parcela = Plot::findOrFail($id);

        $request->validate([
            'User_plot_id' => 'required|exists:users_plot,Id',
            'Locality_id'  => 'required',
            'Latitude'     => 'required|numeric',
            'Longitude'    => 'required|numeric',
            'Area_ha'      => 'required|numeric|min:0',
            'Tree_count'   => 'required|integer|min:0',
        ]);

        $parcela->update($request->all());

        return redirect()->route('parcelas.index')
            ->with('success', 'Información del huerto actualizada.');
    }

    public function destroy($id)
    {
        // 1. Buscamos la parcela
        $parcela = \App\Models\Plot::findOrFail($id);

        // 2. Eliminamos las revisiones (muestreos) asociadas
        // Esto disparará el borrado de los registros que dependen de Plot_id
        $parcela->reviews()->delete();

        // 3. Si tienes mediciones directas (plot_elements), también bórralas:
        // $parcela->elements()->delete();

        // 4. Finalmente borramos la parcela
        $parcela->delete();

        return redirect()->route('parcelas.index')
            ->with('success', 'Unidad de producción eliminada correctamente junto con sus registros.');
    }
}
