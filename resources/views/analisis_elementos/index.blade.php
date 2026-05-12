@extends('layouts.app')

@section('title', 'Resultados: Índice de Kenworthy')

@section('content')

    <div class="action-bar d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="text-primary mb-0"><i class="fas fa-microscope"></i> Diagnóstico Nutricional</h1>
            <p class="text-muted m-0">Interpretación de valores minerales mediante el Índice de Kenworthy.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('muestreos.index') }}" class="btn-pricing btn-outline" style="text-decoration: none; padding: 10px 20px;">
                <i class="fas fa-flask"></i> Ver Muestras
            </a>
        </div>
    </div>

    @if ($analisis->isEmpty())
        <div class="empty-state">
            <i class="fas fa-chart-line fa-3x mb-3 text-muted"></i>
            <h3>No hay análisis procesados</h3>
            <p>Los resultados aparecerán aquí una vez que se capturen las muestras y se procese el cálculo.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>🌱 Elemento Diagnosticado</th>
                    <th>% Índice</th>
                    <th>🌡️ Estado Nutricional</th>
                    <th>📋 Recomendación</th>
                </tr>
                </thead>
                <tbody>
                @foreach($analisis as $item)
                    <tr>
                        <td><strong>#{{ $item->Id }}</strong></td> {{-- Verifica si es Id o id --}}
                        <td>
                            <strong>{{ $item->plotElement?->element?->Name ?? 'N/A' }}</strong>
                            <br><small class="text-muted">Muestra ID: {{ $item->plot_element_id }}</small>
                        </td>
                        <td class="h5 {{ $item->ind_kenworthy < 83 ? 'text-danger' : ($item->ind_kenworthy > 117 ? 'text-warning' : 'text-success') }}">
                            {{ number_format($item->ind_kenworthy, 2) }}%
                        </td>
                        <td>
                            {{-- Usamos strtolower para evitar problemas de mayúsculas/minúsculas en la BD --}}
                            @php $estado = strtolower($item->sufficiency_level); @endphp

                            @if($estado == 'deficiente' || $estado == 'bajo')
                                <span class="badge bg-danger">BAJO / DEFICIENTE</span>
                            @elseif($estado == 'normal')
                                <span class="badge bg-success">NORMAL</span>
                            @elseif($estado == 'alto' || $estado == 'excesivo')
                                <span class="badge bg-warning text-dark">ALTO / EXCESIVO</span>
                            @else
                                <span class="badge bg-secondary">{{ strtoupper($item->sufficiency_level) }}</span>
                            @endif
                        </td>
                        <td>
                            @if($item->ind_kenworthy < 83)
                                <span class="text-danger">
                    <i class="fas fa-exclamation-triangle"></i> Requiere fertilización inmediata
                </span>
                            @elseif($item->ind_kenworthy > 117)
                                <span class="text-warning font-weight-bold">
                    <i class="fas fa-hand-paper"></i> Exceso detectado: Suspender aplicación
                </span>
                            @else
                                <span class="text-success">
                    <i class="fas fa-check-circle"></i> Nutriente balanceado
                </span>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4 p-3 rounded" style="background: var(--color-white); border: 1px solid var(--color-secondary); border-left: 5px solid var(--color-accent);">
            <small class="text-muted">
                <i class="fas fa-info-circle"></i> <strong>Nota:</strong> Los índices de Kenworthy cercanos a 100 indican un equilibrio nutricional óptimo respecto al estándar de referencia.
            </small>
        </div>
    @endif

@endsection
