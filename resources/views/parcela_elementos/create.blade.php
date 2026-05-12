@extends('layouts.app')

@section('content')
    <div class="card-form">
        @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <strong><i class="fas fa-exclamation-triangle"></i> Por favor revisa los siguientes errores:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ isset($muestreo) ? route('muestreos.update', $muestreo->Id) : route('muestreos.store') }}" method="POST">
            @csrf
            @if(isset($muestreo)) @method('PUT') @endif

            <div class="card-pricing enterprise" style="width: 100%; max-width: 800px; margin: 0 auto; text-align: left;">
                <div class="header-box">
                    <h3><i class="fas fa-microscope"></i> {{ isset($muestreo) ? 'Editar Medición' : 'Nueva Medición de Laboratorio' }}</h3>
                </div>

                <div class="p-4">
                    <div class="row">
                        {{-- 1. Selección de la Parcela --}}
                        <div class="col-md-12 form-group mb-4">
                            <label><i class="fas fa-leaf"></i> Parcela / Huerto</label>
                            <select name="Plot_id" id="Plot_id" required>
                                <option value="">-- Selecciona la parcela --</option>
                                @foreach($parcelas as $p)
                                    <option value="{{ $p->Id }}" {{ (old('Plot_id', $muestreo->Plot_id ?? '') == $p->Id) ? 'selected' : '' }}>
                                        {{ $p->Name ?? 'Huerto '.$p->Id }} -
                                        (Productor: {{ $p->userPlot->Name ?? 'Sin nombre' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- 2. Selección de la Revisión --}}
                        <div class="col-md-12 form-group mb-4">
                            <label><i class="fas fa-calendar-check"></i> Evento de Revisión</label>
                            <select name="Review_id" id="Review_id">
                                <option value="">-- CREAR NUEVA REVISIÓN (Usa la fecha de abajo) --</option>
                                @foreach($revisiones as $rev)
                                    <option value="{{ $rev->Id }}" {{ (old('Review_id', $muestreo->Review_id ?? '') == $rev->Id) ? 'selected' : '' }}>
                                        Fecha: {{ \Carbon\Carbon::parse($rev->Review_date)->format('d/m/Y') }} -
                                        {{ $rev->plot->Name ?? 'ID: '.$rev->Plot_id }}
                                        ({{ $rev->plot->userPlot->Name ?? 'N/A' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- 3. Nueva Fecha --}}
                        <div class="col-md-12 form-group mb-4">
                            <label><i class="fas fa-calendar-plus"></i> Fecha de la nueva Revisión:</label>
                            <input type="date" name="New_Review_date" value="{{ old('New_Review_date', date('Y-m-d')) }}">
                        </div>

                        {{-- 4. Nutriente --}}
                        <div class="col-md-6 form-group">
                            <label><i class="fas fa-vial"></i> Nutriente</label>
                            <select name="Element_id" required>
                                <option value="">-- Selecciona --</option>
                                @foreach($elementos as $elem)
                                    <option value="{{ $elem->Id }}" {{ (old('Element_id', $muestreo->Element_id ?? '') == $elem->Id) ? 'selected' : '' }}>
                                        {{ $elem->Name }} ({{ $elem->Symbol }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- 5. Valor --}}
                        <div class="col-md-6 form-group">
                            <label><i class="fas fa-chart-line"></i> Valor Observado</label>
                            <input type="number" step="any" name="Observed_value"
                                   value="{{ old('Observed_value', $muestreo->Observed_value ?? '') }}"
                                   placeholder="Ej: 1.45" required>
                        </div>
                    </div>
                </div>

                <div class="actions-section">
                    <button type="submit" class="btn-pricing btn-solid w-100">
                        <i class="fas fa-save"></i> Guardar y Generar Análisis
                    </button>
                    <a href="{{ route('muestreos.index') }}" class="btn-pricing btn-outline w-100">Cancelar</a>
                </div>
            </div>
        </form>
    </div>
@endsection
