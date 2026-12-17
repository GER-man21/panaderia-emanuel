@extends('layouts.app')

@section('title', 'Distribución')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1"><i class="bi bi-truck text-primary me-2"></i>Distribución y entregas</h3>
            <p class="text-muted mb-0">Asigna ventas a repartidores y consulta el avance de las entregas.</p>
        </div>
        @if(auth()->user()->hasPermission('gestionar_rutas'))
            <a href="{{ route('distribucion.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Asignar entrega
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center pt-4 px-4">
            <div>
                <h5 class="fw-semibold mb-1">Entregas programadas</h5>
                <small class="text-muted">Las entregas se crean a partir de ventas confirmadas.</small>
            </div>
            <span class="badge rounded-pill text-bg-light border">{{ $entregas->total() }} registros</span>
        </div>
        <div class="card-body px-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Entrega</th>
                            <th>Fecha programada</th>
                            <th>Cliente</th>
                            <th>Dirección</th>
                            <th>Repartidor</th>
                            <th>Estado</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($entregas as $entrega)
                            <tr>
                                <td>
                                    <a class="fw-semibold text-decoration-none" href="{{ route('distribucion.show', $entrega) }}">
                                        ENT-{{ str_pad((string) $entrega->id, 6, '0', STR_PAD_LEFT) }}
                                    </a>
                                    @if(auth()->user()->hasPermission('ver_ventas'))
                                        <div class="small">
                                            <a href="{{ route('ventas.show', $entrega->venta) }}">VEN-{{ str_pad((string) $entrega->venta_id, 6, '0', STR_PAD_LEFT) }}</a>
                                        </div>
                                    @endif
                                </td>
                                <td>{{ $entrega->fecha_programada?->format('d/m/Y') ?? 'Sin fecha' }}</td>
                                <td>{{ $entrega->venta->cliente->nombre }}</td>
                                <td class="text-truncate" style="max-width: 260px" title="{{ $entrega->direccion_entrega }}">{{ $entrega->direccion_entrega }}</td>
                                <td>{{ $entrega->repartidor->name }}</td>
                                <td>
                                    <span class="badge
                                        {{ $entrega->estado === 'Entregada' ? 'text-bg-success' :
                                            ($entrega->estado === 'Incidencia' ? 'text-bg-danger' :
                                            ($entrega->estado === 'En camino' ? 'text-bg-primary' : 'text-bg-warning')) }}">
                                        {{ $entrega->estado }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('distribucion.show', $entrega) }}" class="btn btn-sm btn-outline-primary">Ver</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">
                                    <i class="bi bi-truck display-6 d-block mb-2"></i>
                                    No hay entregas asignadas.
                                    @if(auth()->user()->hasPermission('gestionar_rutas'))
                                        <div><a href="{{ route('distribucion.create') }}" class="btn btn-sm btn-outline-primary mt-3">Asignar primera entrega</a></div>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $entregas->links() }}
        </div>
    </div>
</div>
@endsection
