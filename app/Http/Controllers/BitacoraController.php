<?php

namespace App\Http\Controllers;

use App\Models\Bitacora;
use Illuminate\Http\Request;

class BitacoraController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Solo usuarios logueados
    }

    public function index()
    {
        // Traemos los logs, cargamos la relación 'usuario' y paginamos de 20 en 20
        $logs = Bitacora::with('usuario')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('bitacora.index', compact('logs'));
    }
}
