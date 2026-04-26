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

        // 1. Validar (buena práctica para evitar errores de nulos)
        $request->validate([
            'Reference_value' => 'required|numeric',
            'Variation_coefficient' => 'required|numeric',
        ]);

        // 2. Actualizar datos básicos
        $elemento->update($request->only(['Name', 'Symbol', 'Unit']));

        // 3. Actualizar Referencia
        $elemento->references()->updateOrCreate(
            ['Element_id' => $elemento->Id],
            [
                'Reference_value' => $request->Reference_value,
                'Variation_coefficient' => $request->Variation_coefficient // <--- Verifica que en la BD se llame así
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
        $elemento = Element::findOrFail($id);
        $elemento->delete();
        return redirect()->route('elementos.index')->with('success', 'Nutriente eliminado correctamente.');
    }

    public function referencia() {
        return $this->hasOne(Referencia::class, 'elemento_id', 'Id');
    }
}
