@extends('layouts.app')

@section('title', 'Órdenes de producción')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Órdenes de producción</h3>
            <p class="text-muted mb-0">
                Planificación y control de producción de Panadería Emanuel.
            </p>
        </div>

        <a href="{{ route('ordenes-produccion.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Nueva orden
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>N.º</th>
                            <th>Producto</th>
                            <th>Fecha programada</th>
                            <th>Programada</th>
                            <th>Producida</th>
                            <th>Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($ordenes as $orden)
                            <tr>
                                <td class="fw-bold">
                                    OP-{{ str_pad($orden->id, 4, '0', STR_PAD_LEFT) }}
                                </td>

                                <td>
                                    {{ $orden->producto->nombre ?? 'Sin producto' }}
                                    <br>
                                    <small class="text-muted">
                                        {{ $orden->receta->nombre ?? 'Sin receta' }}
                                    </small>
                                </td>

                                <td>
                                    {{ $orden->fecha_programada?->format('d/m/Y') }}
                                </td>

                                <td>
                                    {{ number_format($orden->cantidad_programada, 2) }}
                                </td>

                                <td>
                                    {{ number_format($orden->cantidad_producida, 2) }}
                                </td>

                                <td>
                                    @if($orden->estado === 'Pendiente')
                                        <span class="badge bg-warning text-dark">
                                            Pendiente
                                        </span>
                                    @elseif($orden->estado === 'En proceso')
                                        <span class="badge bg-primary">
                                            En proceso
                                        </span>
                                    @elseif($orden->estado === 'Finalizada')
                                        <span class="badge bg-success">
                                            Finalizada
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            {{ $orden->estado }}
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('ordenes-produccion.show', $orden) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                        Ver orden
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-clipboard-data fs-1 text-muted"></i>
                                    <p class="fw-bold mt-2 mb-1">
                                        No hay órdenes de producción.
                                    </p>
                                    <p class="text-muted mb-0">
                                        Registra una nueva orden para comenzar.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $ordenes->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
