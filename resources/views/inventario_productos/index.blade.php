@extends('layouts.app')

@section('title', 'Inventario de productos')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Inventario de productos terminados</h3>
        <p class="text-muted mb-0">Control de existencias de productos de Panadería Emanuel.</p>
    </div>

    <a href="{{ route('inventario-productos.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Registrar inventario
    </a>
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
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Unidad</th>
                        <th>Stock actual</th>
                        <th>Stock mínimo</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($inventarios as $inventario)
                        <tr>
                            <td>{{ $inventario->id }}</td>

                            <td class="fw-semibold">
                                {{ $inventario->producto->nombre }}
                            </td>

                            <td>
                                {{ $inventario->producto->categoria->nombre ?? 'Sin categoría' }}
                            </td>

                            <td>
                                {{ $inventario->producto->unidad_medida }}
                            </td>

                            <td>
                                {{ number_format($inventario->stock_actual, 2) }}
                            </td>

                            <td>
                                {{ number_format($inventario->stock_minimo, 2) }}
                            </td>

                            <td>
                                @if($inventario->stock_actual <= $inventario->stock_minimo)
                                    <span class="badge bg-danger">Stock bajo</span>
                                @else
                                    <span class="badge bg-success">Disponible</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('inventario-productos.edit', $inventario) }}"
                                   class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i> Editar mínimo
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Todavía no hay productos registrados en el inventario.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $inventarios->links() }}
        </div>
    </div>
</div>

@endsection
