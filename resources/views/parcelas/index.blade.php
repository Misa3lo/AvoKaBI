@extends('layouts.app')

@section('title', 'Unidades de Producción')

@section('content')
    <div class="action-bar d-flex justify-content-between align-items-center mb-4">
        <div class="description-text">
            <p class="text-muted m-0" style="color: var(--color-text) !important;">
                <i class="fas fa-leaf text-success"></i>
                Gestiona tus huertos y consulta el historial de muestreos realizados.
            </p>
        </div>
        <a href="{{ route('parcelas.create') }}" class="btn-pricing btn-solid" style="width: auto; padding: 10px 25px; font-size: 0.85rem;">
            <i class="fas fa-plus-circle"></i> Nueva Parcela
        </a>
    </div>

    <div class="pricing-container">
        @foreach($parcelas as $parcela)
            <div class="card-pricing enterprise">
                <div class="header-box">
                    <h3>{{ $parcela->userPlot->Name ?? 'Huerto sin Nombre' }}</h3>
                </div>

                <div class="price-section">
                    <i class="fas fa-user-circle"></i>
                    <div class="subtitle">Productor / Huerto</div>
                </div>

                <ul class="features-list">
                    <li>
                        <i class="fas fa-id-card text-primary"></i>
                        <strong>Dueño:</strong> {{ $parcela->userPlot->Name ?? 'N/A' }}
                    </li>
                    <li>
                        <i class="fas fa-map-marker-alt text-danger"></i>
                        <strong>Latitud:</strong> {{ $parcela->Latitude ?? 'Sin coordenadas' }}
                    </li>
                    <li>
                        <i class="fas fa-map-marker-alt text-danger"></i>
                        <strong>Longitud:</strong> {{ $parcela->Longitude ?? 'Sin coordenadas' }}
                    </li>
                    <li>
                        <i class="fas fa-tree text-success"></i>
                        <strong>Árboles:</strong> {{ $parcela->Tree_count ?? '0' }} ejemplares
                    </li>
                    <li>
                        <i class="fas fa-vector-square text-warning"></i>
                        <strong>Extensión:</strong> {{ $parcela->Area_ha ?? '0' }} ha.
                    </li>
                    <li class="mt-2 pt-2 border-top">
                        <i class="fas fa-calendar-alt opacity-50"></i>
                        <small class="text-muted">Alta: {{ $parcela->Created_at ? $parcela->Created_at->format('d/m/Y') : 'S/D' }}</small>
                    </li>
                </ul>

                <div class="actions-section">
                    <a href="{{ route('parcelas.edit', $parcela->Id) }}" class="btn-pricing btn-outline">
                        <i class="fas fa-edit"></i> Editar Datos
                    </a>
                    <a href="{{ route('muestreos.index', ['parcela' => $parcela->Id]) }}" class="btn-pricing btn-solid">
                        <i class="fas fa-eye"></i> Ver Historial
                    </a>

                    {{-- BOTÓN DE ELIMINAR --}}
                    <form action="{{ route('parcelas.destroy', $parcela->Id) }}" method="POST" class="w-100 mt-2">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="border-0 bg-transparent text-danger w-100 py-2"
                                style="font-size: 0.8rem; font-weight: 600; cursor: pointer;"
                                onclick="return confirm('¿Estás seguro de eliminar el huerto de {{ $parcela->dueño->Name ?? 'este productor' }}?')">
                            <i class="fas fa-trash-alt"></i> Eliminar Registro
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endsection
