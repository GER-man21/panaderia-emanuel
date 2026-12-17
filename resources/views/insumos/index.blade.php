@extends('layouts.app')

@section('title', 'Inventario de insumos')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Inventario de insumos</h3>
            <p class="text-muted mb-0">Control de materias primas de la panadería.</p>
        </div>

        @if(auth()->user()->hasPermission('gestionar_inventario'))
            <a href="{{ route('insumos.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>
                Nuevo insumo
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Unidad</th>
                            <th>Stock actual</th>
                            <th>Stock mínimo</th>
                            <th>Precio de compra</th>
                            <th>Estado</th>

                            @if(auth()->user()->hasPermission('gestionar_inventario'))
                                <th>Acciones</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($insumos as $insumo)
                            <tr>
                                <td>{{ $insumo->id }}</td>

                                <td class="fw-semibold">
                                    {{ $insumo->nombre }}
                                </td>

                                <td>
                                    {{ $insumo->descripcion ?: 'Sin descripción' }}
                                </td>

                                <td>{{ ucfirst($insumo->unidad_medida) }}</td>

                                <td>
                                    <span class="fw-semibold">
                                        {{ number_format($insumo->stock_actual, 2) }}
                                    </span>

                                    @if($insumo->stock_actual <= $insumo->stock_minimo)
                                        <span class="badge bg-danger ms-1">Stock bajo</span>
                                    @endif
                                </td>

                                <td>{{ number_format($insumo->stock_minimo, 2) }}</td>

                                <td>S/ {{ number_format($insumo->precio_compra, 2) }}</td>

                                <td>
                                    @if($insumo->activo)
                                        <span class="badge bg-success">Activo</span>
                                    @else
                                        <span class="badge bg-secondary">Inactivo</span>
                                    @endif
                                </td>

                                @if(auth()->user()->hasPermission('gestionar_inventario'))
                                    <td>
                                        <a href="{{ route('insumos.edit', $insumo) }}"
                                           class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('insumos.estado', $insumo) }}"
                                              method="POST"
                                              class="d-inline">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-sm btn-secondary"
                                                    onclick="return confirm('¿Deseas cambiar el estado de este insumo?')">
                                                <i class="bi bi-arrow-repeat"></i>
                                            </button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    Todavía no hay insumos registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $insumos->links() }}
            </div>

        </div>
    </div>

</div>

@endsection
