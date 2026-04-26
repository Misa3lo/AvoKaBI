@extends('layouts.app')

@section('title', 'Crear Nuevo Nutriente')

@section('content')

    <div class="card-form">
        <form action="{{ isset($elemento) ? route('elementos.update', $elemento->Id) : route('elementos.store') }}" method="POST">
            @csrf
            @if(isset($elemento)) @method('PUT') @endif

            <div class="card-pricing enterprise" style="width: 100%; max-width: 600px; margin: 0 auto; text-align: left;">
                <div class="header-box">
                    <h3>{{ isset($elemento) ? 'Editar Nutriente' : 'Nuevo Nutriente' }}</h3>
                </div>

                <div class="p-4">
                    {{-- SECCIÓN A: Datos del Elemento --}}
                    <h5 class="text-success mb-3"><i class="fas fa-flask"></i> Identificación</h5>
                    <div class="row">
                        <div class="col-md-8 form-group">
                            <label>Nombre del Elemento</label>
                            <input type="text" name="Name" value="{{ $elemento->Name ?? '' }}" placeholder="Ej: Nitrógeno" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Símbolo</label>
                            <input type="text" name="Symbol" value="{{ $elemento->Symbol ?? '' }}" placeholder="Ej: N">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Unidad de Medida</label>
                        <select name="Unit" required>
                            <option value="%" {{ (isset($elemento) && $elemento->Unit == '%') ? 'selected' : '' }}>Porcentaje (%)</option>
                            <option value="ppm" {{ (isset($elemento) && $elemento->Unit == 'ppm') ? 'selected' : '' }}>Partes por millón (ppm)</option>
                        </select>
                    </div>

                    <hr class="my-4" style="border-top: 1px dashed var(--color-border);">

                    {{-- SECCIÓN B: Valores Kenworthy (La Referencia) --}}
                    {{-- SECCIÓN B: Valores Kenworthy (La Referencia) --}}
                    <h5 class="text-success mb-3"><i class="fas fa-chart-line"></i> Valores de Referencia</h5>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Media (P)</label>
                            <input type="number" step="0.0001" name="Reference_value"
                                   {{-- Si $elemento existe, saca el valor, si no, deja vacío --}}
                                   value="{{ isset($elemento) ? $elemento->references->first()->Reference_value : '' }}" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Desviación (S)</label>
                            <input type="number" step="0.0001" name="Variation_coefficient"
                                   {{-- Lo mismo para el coeficiente de variación --}}
                                   value="{{ isset($elemento) ? $elemento->references->first()->Variation_coefficient : '' }}" required>
                        </div>
                    </div>
                </div>

                <div class="actions-section">
                    <button type="submit" class="btn-pricing btn-solid w-100">
                        <i class="fas fa-save"></i> Guardar Configuración
                    </button>
                    <a href="{{ route('elementos.index') }}" class="btn-pricing btn-outline w-100">
                        Cancelar
                    </a>
                </div>
            </div>
        </form>
    </div>

@endsection
