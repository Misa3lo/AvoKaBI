<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KBI Diagnóstico | @yield('title')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body style="background-color: var(--color-background);">

<div class="container-fluid p-0">
    <div class="d-flex">

        <nav class="sidebar d-flex flex-column p-0" style="width: 260px; background-color: var(--color-primary); min-height: 100vh;">
            <div class="user-info-box p-4 d-flex justify-content-between align-items-center" style="background-color: #122b1d;">
                <div class="text-truncate text-white">
                    <i class="fas fa-user-circle fa-2x align-middle me-2"></i>
                    <span class="fw-bold">{{ Auth::user()->Name ?? 'Invitado' }}</span>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm p-1 rounded-circle" title="Cerrar Sesión" style="color: var(--color-accent);">
                        <i class="fas fa-power-off fa-lg"></i>
                    </button>
                </form>
            </div>

            <ul class="nav nav-pills flex-column mb-auto p-3">
                {{-- ACCESO GENERAL --}}
                <li class="nav-item">
                    <a href="{{ route('inicio') }}" class="nav-link {{ request()->routeIs('inicio') ? 'active' : '' }}">
                        <i class="fas fa-home me-2"></i> Inicio
                    </a>
                </li>

                <li class="menu-divider mt-4 mb-2">Datos Base</li>
                {{-- Nutrientes es para ambos --}}
                <li>
                    <a href="{{ route('elementos.index') }}" class="nav-link {{ request()->is('elementos*') ? 'active' : '' }}">
                        <i class="fas fa-flask me-2"></i> Nutrientes
                    </a>
                </li>

                {{-- GESTIÓN (Solo Admin ve Unidades de Producción) --}}
                <li class="menu-divider mt-4 mb-2">Gestión y Operación</li>

                @if(auth()->user()->role === 'admin')

                    <li>
                        <a href="{{ route('usuarios.index') }}" class="nav-link {{ request()->is('usuarios*') ? 'active' : '' }}">
                            <i class="fas fa-users me-2"></i> Gestión de Usuarios
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('parcelas.index') }}" class="nav-link {{ request()->is('parcelas*') ? 'active' : '' }}">
                            <i class="fas fa-layer-group me-2"></i> Unidades de Producción
                        </a>
                    </li>
                    {{-- Gestión de Usuarios (Nueva para tu flujo de Admin) --}}

                @endif

                {{-- Registro de Muestreos es para ambos --}}
                <li>
                    <a href="{{ route('muestreos.index') }}" class="nav-link {{ request()->is('muestreos*') ? 'active' : '' }}">
                        <i class="fas fa-vial me-2"></i> Registro de Muestreos
                    </a>
                </li>

                {{-- RESULTADOS (Para ambos) --}}
                <li class="menu-divider mt-4 mb-2">Resultados</li>
                <li>
                    <a href="{{ route('analisis.index') }}" class="nav-link {{ request()->is('analisis*') ? 'active' : '' }}">
                        <i class="fas fa-chart-line me-2"></i> Análisis Kenworthy
                    </a>
                </li>
                <li>
                    <a href="{{ route('recomendaciones.index') }}" class="nav-link {{ request()->is('recomendaciones*') ? 'active' : '' }}">
                        <i class="fas fa-lightbulb me-2"></i> Recomendaciones
                    </a>
                </li>

                {{-- BITÁCORAS (Solo para Admin) --}}
                @if(auth()->user()->role === 'admin')
                    <li class="menu-divider mt-4 mb-2">Bitácoras</li>
                    <li>
                        <a href="{{ route('bitacora.index') }}" class="nav-link text-white {{ request()->is('bitacora*') ? 'active' : '' }}">
                            <i class="fas fa-history me-2 text-info"></i> Bitácora del Sistema
                        </a>
                    </li>
                @endif
            </ul>
        </nav>

        <main class="flex-grow-1 p-4 overflow-auto" style="height: 100vh;">
            <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom">
                <h1 class="h3 fw-bold" style="color: var(--color-primary);">@yield('title')</h1>
            </div>

            @if (session('success'))
                <div class="success-alert mb-4">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                </div>
            @endif

            <div class="content-area">
                @yield('content')
            </div>
        </main>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
@stack('scripts')
</body>
</html>
