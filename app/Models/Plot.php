<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany; // Importante agregar esta línea

class Plot extends Model
{
    protected $table = 'plots';
    protected $primaryKey = 'Id';

    protected $fillable = [
        'User_plot_id',
        'Locality_id',
        'Latitude',
        'Longitude',
        'Area_ha',
        'Tree_count',
    ];

    // --- RELACIONES HACIA ARRIBA (Pertenencia) ---

    public function userPlot(): BelongsTo
    {
        return $this->belongsTo(UserPlot::class, 'User_plot_id', 'Id');
    }

    public function locality(): BelongsTo
    {
        return $this->belongsTo(Locality::class, 'Locality_id', 'Id');
    }

    // --- RELACIONES HACIA ABAJO (Dependencias) ---

    // Esta es la que te pide el controlador para el borrado
    public function reviews(): HasMany
    {
        return $this->hasMany(PlotReview::class, 'Plot_id', 'Id');
    }

    // También es bueno tener esta si borrarás muestras directamente
    public function plotElements(): HasMany
    {
        return $this->hasMany(PlotElement::class, 'Plot_id', 'Id');
    }

    protected $casts = [
        'Created_at' => 'datetime',
        'Updated_at' => 'datetime',
    ];

    // Laravel buscará estas columnas para los timestamps
    const CREATED_AT = 'Created_at';
    const UPDATED_AT = 'Updated_at';
}
