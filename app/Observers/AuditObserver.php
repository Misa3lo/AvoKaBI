<?php
namespace App\Observers;

use App\Models\Bitacora;
use Illuminate\Support\Facades\Auth;

class AuditObserver
{
    // Función privada para no repetir código
    private function audit($model, $accion)
    {
        Bitacora::create([
            'user_id' => Auth::id(),
            'accion'  => $accion,
            'tabla'   => $model->getTable(),
            'detalles' => "ID: {$model->Id} | Datos: " . json_encode($model->getAttributes()),
            'ip'      => request()->ip(),
        ]);
    }

    public function created($model) { $this->audit($model, 'INSERTAR'); }
    public function updated($model) { $this->audit($model, 'MODIFICAR'); }
    public function deleted($model) { $this->audit($model, 'ELIMINAR'); }
}
