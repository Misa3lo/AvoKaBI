@extends('layouts.app')

@section('content')
    <div class="action-bar d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="text-primary mb-0"><i class="fas fa-clipboard-list"></i> Registro de Muestreos</h1>
            <p class="text-muted m-0">Historial de mediciones capturadas para el cálculo de Kenworthy.</p>
        </div>
        {{-- Usando tu clase btn-solid definida en style.css --}}
        <a href="{{ route('muestreos.create') }}" class="btn-pricing btn-solid" style="text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
            <i class="fas fa-plus"></i> Nueva Muestra
        </a>
    </div>

    {{-- Usando tu dashboard-grid para mantener la simetría --}}
    <div class="dashboard-grid">
        @foreach ($muestreos as $m)
            {{-- Usando dash-card con el borde de acento que ya tienes --}}
            <div class="dash-card" style="border-top: 4px solid var(--color-accent); text-align: left; padding: 20px;">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h3 class="mb-0" style="color: var(--color-primary);">
                            {{ $m->element->Symbol ?? '??' }}
                            <small class="text-muted" style="font-size: 0.8rem;">{{ $m->element->Name ?? 'Elemento' }}</small>
                        </h3>
                        <span class="badge bg-aplicar">{{ $m->element->Unit ?? 'unit' }}</span>
                    </div>
                    <div class="text-end">
                        <small class="d-block fw-bold" style="color: var(--color-secondary);">#{{ $m->Id }}</small>
                        <small class="text-muted">
                            <i class="far fa-calendar-alt"></i>
                            {{ \Carbon\Carbon::parse($m->review->Review_date ?? now())->format('d/M/y') }}
                        </small>
                    </div>
                </div>

                <div class="row g-2 mb-4">
                    <div class="col-6">
                        <div class="p-2 rounded text-center" style="background: rgba(120, 163, 9, 0.1);">
                            <small class="d-block text-muted" style="font-size: 0.7rem; text-transform: uppercase;">Medido</small>
                            <strong class="fs-5" style="color: var(--color-primary);">{{ $m->Observed_value }}</strong>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 rounded text-center" style="background: rgba(26, 58, 40, 0.05);">
                            <small class="d-block text-muted" style="font-size: 0.7rem; text-transform: uppercase;">Huerto</small>
                            <strong class="fs-6">ID: {{ $m->review->Plot_id ?? 'N/A' }}</strong>
                        </div>
                    </div>
                </div>

                <div class="card-actions mt-auto">
                    {{-- Botón de editar con tu estilo de borde --}}
                    <a href="{{ route('muestreos.edit', $m->Id) }}" class="btn-pricing btn-outline" style="flex: 1; padding: 8px; font-size: 0.8rem;">
                        <i class="fas fa-edit"></i> Editar
                    </a>

                    {{-- Botón de eliminar usando tu clase btn-delete-link --}}
                    <form action="{{ route('muestreos.destroy', $m->Id) }}" method="POST" style="flex: 1;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-delete-link w-100" onclick="return confirm('¿Borrar medición?')">
                            <i class="fas fa-trash"></i> Eliminar
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    @if($muestreos->isEmpty())
        {{-- Usando tu clase empty-state de style.css --}}
        <div class="empty-state">
            <i class="fas fa-vial"></i>
            <h3>Sin mediciones</h3>
            <p>No hay muestras registradas. Comienza agregando una nueva medición de laboratorio.</p>
        </div>
    @endif
@endsection
