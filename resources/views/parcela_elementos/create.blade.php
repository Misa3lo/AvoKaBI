@extends('layouts.app')

@section('content')
    <div class="card-form">
        <form action="{{ isset($muestreo) ? route('muestreos.update', $muestreo->Id) : route('muestreos.store') }}" method="POST">
            @csrf
            @if(isset($muestreo)) @method('PUT') @endif

            <div class="card-pricing enterprise" style="width: 100%; max-width: 800px; margin: 0 auto; text-align: left;">
                <div class="header-box">
                    <h3><i class="fas fa-microscope"></i> {{ isset($muestreo) ? 'Editar Medición' : 'Nueva Medición de Laboratorio' }}</h3>
                </div>

                <div class="p-4">
                    <div class="row">
                        {{-- Selección de la Revisión (Contenedor) --}}
                        <div class="col-md-12 form-group mb-4">
                            <label><i class="fas fa-calendar-check"></i> Seleccionar Evento de Revisión</label>
                            <select name="Review_id" required>
                                <option value="">-- Selecciona la fecha de visita y parcela --</option>
                                @foreach($revisiones as $rev)
                                    <option value="{{ $rev->Id }}" {{ (isset($muestreo) && $muestreo->Review_id == $rev->Id) ? 'selected' : '' }}>
                                        Fecha: {{ \Carbon\Carbon::parse($rev->Review_date)->format('d/m/Y') }} - Parcela ID: {{ $rev->Plot_id }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">Si no aparece la fecha, primero regístrala en el módulo de Revisiones.</small>
                        </div>

                        {{-- Selección del Nutriente --}}
                        <div class="col-md-6 form-group">
                            <label><i class="fas fa-vial"></i> Elemento / Nutriente</label>
                            <select name="Element_id" required>
                                @foreach($elementos as $elem)
                                    <option value="{{ $elem->Id }}" {{ (isset($muestreo) && $muestreo->Element_id == $elem->Id) ? 'selected' : '' }}>
                                        {{ $elem->Name }} ({{ $elem->Symbol }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Valor Observado --}}
                        <div class="col-md-6 form-group">
                            <label><i class="fas fa-chart-line"></i> Valor Observado (Resultado)</label>
                            <input type="number" step="0.0001" name="Observed_value"
                                   value="{{ $muestreo->Observed_value ?? '' }}"
                                   placeholder="Ej: 1.45" required>
                        </div>
                    </div>

                    {{-- Campo oculto para la Parcela (Se hereda de la revisión) --}}
                    <input type="hidden" name="Plot_id" id="Plot_id_hidden" value="{{ $muestreo->Plot_id ?? '1' }}">
                </div>

                <div class="actions-section">
                    <button type="submit" class="btn-pricing btn-solid w-100">
                        <i class="fas fa-save"></i> Guardar Resultado
                    </button>
                    <a href="{{ route('muestreos.index') }}" class="btn-pricing btn-outline w-100">
                        Cancelar
                    </a>
                </div>
            </div>
        </form>
    </div>
@endsection
