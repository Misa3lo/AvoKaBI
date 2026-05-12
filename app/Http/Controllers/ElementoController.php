<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Element; // Cambiado de Elemento a Element

class ElementoController extends Controller
{
    public function index()
    {
        // Eager loading para que cargue las referencias de una vez
        $elementos = Element::with('references')->get();
        return view('elementos.index', compact('elementos'));
    }

    public function create()
    {
        // Pasamos un objeto vacío para que la vista no explote
        $elemento = new \App\Models\Element();
        return view('elementos.create', compact('elemento'));
    }

    public function store(Request $request)
    {
        // 1. Validamos todo de un solo golpe
        $request->validate([
            'Name' => 'required|string|max:255',
            'Symbol' => 'nullable|string|max:10',
            'Unit' => 'required|string',
            'Reference_value' => 'required|numeric',
            'Variation_coefficient' => 'required|numeric',
        ]);

        // 2. Creamos el Elemento
        $elemento = Element::create($request->only(['Name', 'Symbol', 'Unit']));

        // 3. Creamos la Referencia asociada
        $elemento->references()->create([
            'Reference_value' => $request->Reference_value,
            'Variation_coefficient' => $request->Variation_coefficient,
        ]);

        return redirect()->route('elementos.index')->with('success', 'Nutriente creado con éxito');
    }

    public function update(Request $request, $id)
    {
        $elemento = Element::findOrFail($id);

        // Validación
        $request->validate([
            'Name' => 'required|string',
            'Reference_value' => 'required|numeric',
            'Variation_coefficient' => 'required|numeric',
        ]);

        // Actualizar datos del elemento
        $elemento->update($request->only(['Name', 'Symbol', 'Unit']));

        // Actualizar o crear la referencia (usando el nombre de columna de tu SQL)
        $elemento->references()->updateOrCreate(
            ['Element_id' => $elemento->Id],
            [
                'Reference_value' => $request->Reference_value,
                'Variation_coefficient' => $request->Variation_coefficient
            ]
        );

        return redirect()->route('elementos.index')->with('success', 'Nutriente actualizado');
    }

    public function edit($id)
    {
        $elemento = Element::findOrFail($id);
        return view('elementos.edit', compact('elemento'));
    }



    public function destroy($id)
    {
        $elemento = \App\Models\Element::findOrFail($id);

        // 1. Eliminamos las referencias asociadas primero
        $elemento->references()->delete();

        // 2. Ahora que no hay dependencias, podemos eliminar el elemento
        $elemento->delete();

        return redirect()->route('elementos.index')
            ->with('success', 'Nutriente y sus referencias eliminados correctamente.');
    }

    public function referencia() {
        return $this->hasOne(Referencia::class, 'elemento_id', 'Id');
    }
}
