@extends('layouts.app')

@section('title', 'Bitácora del Sistema')

@section('content')

    <div class="action-bar d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="text-primary mb-0"><i class="fas fa-list-ul"></i> Registro de Actividad</h1>
            <p class="text-muted m-0">Historial de auditoría para el seguimiento de cambios en la base de datos.</p>
        </div>
    </div>

    @if ($bitacoras->isEmpty())
        <div class="empty-state text-center">
            <i class="fas fa-history fa-3x mb-3 text-muted"></i>
            <h3>Sin movimientos</h3>
            <p>No se han registrado actividades en la bitácora todavía.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                <tr>
                    <th style="width: 80px;">ID</th>
                    <th><i class="fas fa-bolt"></i> Operación</th>
                    <th><i class="fas fa-table"></i> Tabla</th>
                    <th><i class="fas fa-user"></i> Usuario</th>
                    <th class="text-center"><i class="fas fa-network-wired"></i> IP</th>
                    <th class="text-center"><i class="fas fa-calendar-alt"></i> Fecha y Hora</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($bitacoras as $log)
                    <tr>
                        {{-- En tu BD es 'id' en minúsculas --}}
                        <td><span class="text-muted">#{{ $log->id }}</span></td>

                        <td>
                            @php
                                // En tu BD la columna se llama 'accion'
                                $op = strtoupper($log->accion ?? 'DESCONOCIDO');
                                $badgeClass = 'bg-no-aplicar';
                                if(str_contains($op, 'INSERT')) $badgeClass = 'bg-normal';
                                if(str_contains($op, 'UPDATE')) $badgeClass = 'bg-alto';
                                if(str_contains($op, 'ELIMINAR')) $badgeClass = 'bg-bajo'; // Cambiado DELETE por ELIMINAR según tu captura
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ $op }}</span>
                        </td>

                        <td>
                            {{-- En tu BD la columna se llama 'tabla' --}}
                            <strong>{{ $log->tabla ?? 'N/A' }}</strong>

                            {{-- En tu BD la columna se llama 'detalles' --}}
                            @if($log->detalles)
                                <div class="mt-1" style="font-size: 0.8rem; color: #555; background: #fdfdfd; padding: 5px; border-radius: 4px; border-left: 2px solid var(--color-accent);">
                                    <i class="fas fa-info-circle text-muted"></i> {{ $log->detalles }}
                                </div>
                            @endif
                        </td>

                        <td>
                            <i class="fas fa-user-circle text-secondary"></i>
                            {{-- Verifica que la relación 'user' en el modelo Bitacora use 'user_id' --}}
                            {{ $log->user->Name ?? 'Sistema' }}
                        </td>

                        <td class="text-center">
                            {{-- En tu BD la columna se llama 'ip' --}}
                            <code style="font-size: 0.8rem;">{{ $log->ip ?? '127.0.0.1' }}</code>
                        </td>

                        <td class="text-center">
                            {{-- Usamos created_at que sí aparece en tu captura --}}
                            {{ $log->created_at ? $log->created_at->format('d/m/Y H:i') : 'S/F' }}
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $bitacoras->links() }}
        </div>
    @endif

@endsection
