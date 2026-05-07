<?php

namespace App\Observers;

use App\Models\Bitacora;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditObserver
{
    public function created($model)
    {
        Bitacora::create([
            'accion'   => 'INSERTAR',
            'tabla'    => $model->getTable(),
            'row_id'   => $model->Id ?? $model->id, // row_id si existe en tu DB, si no bórralo
            'user_id'  => Auth::id(),
            'ip'       => Request::ip(),
            'detalles' => "Se creó un nuevo registro en la tabla " . $model->getTable()
        ]);
    }

    public function updated($model)
    {
        $cambios = $model->getChanges();
        unset($cambios['updated_at'], $cambios['Updated_at']);

        $detalles = [];
        foreach ($cambios as $campo => $nuevoValor) {
            $valorAnterior = $model->getOriginal($campo);
            $detalles[] = "[$campo]: de '$valorAnterior' a '$nuevoValor'";
        }

        Bitacora::create([
            'accion'   => 'ACTUALIZAR',
            'tabla'    => $model->getTable(),
            'user_id'  => Auth::id(),
            'ip'       => Request::ip(),
            'detalles' => "Cambios: " . implode(' | ', $detalles)
        ]);
    }

    public function deleted($model)
    {
        // Este es el que te dio el error en la línea 15 del Stack Trace
        Bitacora::create([
            'accion'   => 'ELIMINAR', // Nombre exacto en minúsculas
            'tabla'    => $model->getTable(),
            'user_id'  => Auth::id(),
            'ip'       => Request::ip(),
            'detalles' => "Registro eliminado permanentemente de la tabla " . $model->getTable()
        ]);
    }
}
