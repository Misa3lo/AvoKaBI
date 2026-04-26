@extends('layouts.app')

@section('title', 'Bitácora del Sistema')

@section('content')
    <div class="action-bar d-flex justify-content-between align-items-center mb-4">
        <div class="description-text">
            <p class="text-muted m-0" style="color: var(--color-text) !important;">
                <i class="fas fa-history text-primary"></i>
                Registro detallado de auditoría: seguimiento de inserciones, cambios y eliminaciones.
            </p>
        </div>
        {{-- Botón opcional para limpiar filtros si llegas a agregarlos --}}
        <button onclick="window.location.reload()" class="btn-pricing btn-outline" style="width: auto; padding: 8px 15px;">
            <i class="fas fa-sync-alt"></i> Actualizar
        </button>
    </div>

    <div class="table-responsive bg-white p-3 rounded shadow-sm">
        <table class="data-table w-100">
            <thead>
            <tr>
                <th style="width: 150px;">Fecha y Hora</th>
                <th>Usuario</th>
                <th class="text-center">Acción</th>
                <th>Módulo / Tabla</th>
                <th>Detalle del Movimiento</th>
                <th class="text-center">Origen</th>
            </tr>
            </thead>
            <tbody>
            @foreach($logs as $log)
                <tr>
                    <td class="align-middle">
                        <span class="fw-bold">{{ $log->created_at->format('d/m/Y') }}</span>
                        <div class="text-muted small">{{ $log->created_at->format('H:i:s A') }}</div>
                    </td>
                    <td class="align-middle">
                        <i class="fas fa-user-circle text-secondary me-1"></i>
                        {{ $log->usuario->Name ?? 'Sistema / Invitado' }}
                    </td>
                    <td class="text-center align-middle">
                        @php
                            // Asignamos colores según tu lógica de estados
                            $badgeClass = match(strtoupper($log->accion)) {
                                'INSERTAR' => 'bg-success',  // Verde
                                'MODIFICAR' => 'bg-warning text-dark', // Amarillo/Naranja
                                'ELIMINAR' => 'bg-danger',   // Rojo
                                default => 'bg-secondary'
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }} px-3 py-2" style="font-size: 0.75rem; min-width: 85px;">
                                {{ $log->accion }}
                            </span>
                    </td>
                    <td class="align-middle">
                            <span class="text-uppercase fw-bold text-primary" style="font-size: 0.8rem;">
                                {{ $log->tabla }}
                            </span>
                    </td>
                    <td class="align-middle">
                        <div class="text-truncate" style="max-width: 350px;" title="{{ $log->detalles }}">
                            <code class="small text-dark">{{ $log->detalles }}</code>
                        </div>
                    </td>
                    <td class="text-center align-middle">
                            <span class="badge bg-light text-muted border">
                                <i class="fas fa-network-wired small"></i> {{ $log->ip ?? 'L-IP' }}
                            </span>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        @if($logs->isEmpty())
            <div class="text-center py-5">
                <i class="fas fa-clipboard-list fa-3x text-light mb-3"></i>
                <p class="text-muted">No hay registros de actividad en la bitácora aún.</p>
            </div>
        @endif
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $logs->links() }}
    </div>
@endsection
