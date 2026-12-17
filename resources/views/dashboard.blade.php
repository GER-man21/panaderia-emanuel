@extends('layouts.app')

@section('title', 'Panel principal')
@section('page-heading', 'Panel principal')

@section('content')

    <div class="mb-4">
        <h4 class="fw-bold" style="color: #713f2b;">
            ¡Bienvenido, {{ Auth::user()->name }}!
        </h4>
        <p class="text-muted">
            Aquí tienes el resumen general de Panadería Emanuel.
        </p>
    </div>

    <!-- INDICADORES PRINCIPALES -->
    <div class="row g-4 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm p-3">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Ventas de hoy</p>
                        <h3 class="fw-bold">S/ {{ number_format($ventasHoy, 2) }}</h3>
                        <small class="text-success">Ventas confirmadas hoy</small>
                    </div>
                    <i class="bi bi-cash-stack fs-1" style="color:#d99a42;"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm p-3">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Pedidos pendientes</p>
                        <h3 class="fw-bold">{{ number_format($pedidosPendientes) }}</h3>
                        <small class="text-warning">Por atender</small>
                    </div>
                    <i class="bi bi-clipboard-check fs-1" style="color:#d99a42;"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm p-3">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Clientes registrados</p>
                        <h3 class="fw-bold">{{ number_format($clientesRegistrados) }}</h3>
                        <small class="text-primary">Total de clientes</small>
                    </div>
                    <i class="bi bi-people fs-1" style="color:#d99a42;"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm p-3">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Productos registrados</p>
                        <h3 class="fw-bold">{{ number_format($productosRegistrados) }}</h3>
                        <small class="text-info">Catálogo general</small>
                    </div>
                    <i class="bi bi-basket fs-1" style="color:#d99a42;"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- CONTENIDO INFERIOR -->
    <div class="row g-4">

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4 h-100">
                <h5 class="fw-bold mb-3" style="color:#713f2b;">
                    Resumen de ventas
                </h5>

                <div class="py-2">
                    @foreach($ventasPorDia as $dia)
                        @php
                            $porcentaje = $dia['total'] > 0
                                ? max(2, ($dia['total'] / $maxVentaDiaria) * 100)
                                : 0;
                        @endphp
                        <div class="row align-items-center g-2 mb-3">
                            <div class="col-3 col-sm-2 small text-muted">
                                {{ $dia['date']->locale('es')->translatedFormat('D d/m') }}
                            </div>
                            <div class="col">
                                <div class="progress" role="progressbar"
                                     aria-label="Ventas del {{ $dia['date']->format('d/m') }}"
                                     aria-valuenow="{{ round($porcentaje) }}"
                                     aria-valuemin="0" aria-valuemax="100" style="height: 18px">
                                    <div class="progress-bar bg-warning"
                                         style="width: {{ $porcentaje }}%"></div>
                                </div>
                            </div>
                            <div class="col-3 col-sm-2 text-end small fw-semibold">
                                S/ {{ number_format($dia['total'], 2) }}
                            </div>
                        </div>
                    @endforeach
                    <div class="d-flex justify-content-between align-items-center border-top pt-3 mt-2">
                        <small class="text-muted">Ventas de los últimos 7 días</small>
                        @if(auth()->user()->hasPermission('ver_reportes'))
                            <a href="{{ route('reportes.index') }}" class="btn btn-sm btn-outline-primary">
                                Ver reportes
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 h-100">
                <h5 class="fw-bold mb-3" style="color:#713f2b;">
                    Accesos rápidos
                </h5>

                <div class="d-grid gap-3">

                    @if(auth()->user()->hasPermission('gestionar_clientes'))
                        <a href="{{ route('clientes.create') }}" class="btn btn-outline-secondary text-start">
                            <i class="bi bi-person-plus me-2"></i>
                            Registrar cliente
                        </a>
                    @endif

                    @if(auth()->user()->hasPermission('gestionar_productos'))
                        <a href="{{ route('productos.create') }}" class="btn btn-outline-secondary text-start">
                            <i class="bi bi-basket me-2"></i>
                            Registrar producto
                        </a>
                    @endif

                    @if(auth()->user()->hasPermission('gestionar_pedidos'))
                        <a href="{{ route('pedidos.create') }}" class="btn btn-outline-secondary text-start">
                            <i class="bi bi-clipboard-plus me-2"></i>
                            Registrar pedido
                        </a>
                    @endif

                    @if(auth()->user()->hasPermission('gestionar_compras'))
                        <a href="{{ route('compras.create') }}" class="btn btn-outline-secondary text-start">
                            <i class="bi bi-cart-plus me-2"></i>
                            Registrar compra
                        </a>
                    @endif

                </div>
            </div>
        </div>

    </div>

    <!-- INFORMACIÓN DEL SISTEMA -->
    <div class="card border-0 shadow-sm p-4 mt-4">
        <h5 class="fw-bold" style="color:#713f2b;">
            Información del sistema
        </h5>

        <p class="mb-1">
            <strong>Empresa:</strong> Panadería Emanuel
        </p>
        <p class="mb-1">
            <strong>Ubicación:</strong> Cusco - Perú
        </p>
        <p class="mb-0">
            <strong>Usuario:</strong> {{ Auth::user()->name }}
        </p>
    </div>

@endsection
