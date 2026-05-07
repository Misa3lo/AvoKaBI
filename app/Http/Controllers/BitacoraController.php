<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bitacora; // Asegúrate de que el modelo esté importado

class BitacoraController extends Controller
{
    public function index()
    {
        // 1. Traemos las bitácoras con la relación al modelo UserPlot
        // Usamos paginate para no saturar la vista si hay muchos registros
        $bitacoras = Bitacora::with('user')->orderBy('created_at', 'desc')->paginate(20);

        // 2. Pasamos la variable 'bitacoras' a la vista
        return view('bitacora.index', compact('bitacoras'));
    }

    public function __construct()
    {
        $this->middleware('auth'); // Solo usuarios logueados
    }

}
