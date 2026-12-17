@extends('layouts.app')

@section('title', 'Productos')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Productos</h2>
            <p class="text-muted mb-0">Administra los productos de Panadería Emanuel.</p>
        </div>

        @if(auth()->user()->hasPermission('gestionar_productos'))
            <a href="{{ route('productos.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Nuevo producto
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
                            <th>Producto</th>
                            <th>Categoría</th>
                            <th>Unidad de medida</th>
                            <th>Precio base</th>
                            <th>Estado</th>
                            @if(auth()->user()->hasPermission('gestionar_productos'))
                                <th class="text-center">Acciones</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($productos as $producto)
                            <tr>
                                <td>{{ $productos->firstItem() + $loop->index }}</td>
                                <td>
                                    <span class="fw-semibold">{{ $producto->nombre }}</span>
                                    @if($producto->descripcion)
                                        <br>
                                        <small class="text-muted">{{ $producto->descripcion }}</small>
                                    @endif
                                </td>
                                <td>{{ $producto->categoria->nombre }}</td>
                                <td>{{ $producto->unidad_medida }}</td>
                                <td>S/ {{ number_format($producto->precio_base, 2) }}</td>
                                <td>
                                    @if($producto->activo)
                                        <span class="badge bg-success">Activo</span>
                                    @else
                                        <span class="badge bg-secondary">Inactivo</span>
                                    @endif
                                </td>

                                @if(auth()->user()->hasPermission('gestionar_productos'))
                                    <td class="text-center">
                                        <a href="{{ route('productos.edit', $producto) }}"
                                           class="btn btn-sm btn-warning">
                                            Editar
                                        </a>

                                        <form action="{{ route('productos.estado', $producto) }}"
                                              method="POST"
                                              class="d-inline">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="btn btn-sm {{ $producto->activo ? 'btn-secondary' : 'btn-success' }}"
                                                onclick="return confirm('¿Deseas cambiar el estado de este producto?')">
                                                {{ $producto->activo ? 'Desactivar' : 'Activar' }}
                                            </button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Todavía no hay productos registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $productos->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
