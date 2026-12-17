@extends('layouts.app')

@section('title', 'Categorías de productos')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Categorías de productos</h2>
            <p class="text-muted mb-0">Organiza los productos de Panadería Emanuel.</p>
        </div>

        @if(auth()->user()->hasPermission('gestionar_categorias'))
            <a href="{{ route('categorias.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Nueva categoría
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
                            <th>Productos</th>
                            <th>Estado</th>
                            @if(auth()->user()->hasPermission('gestionar_categorias'))
                                <th class="text-center">Acciones</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($categorias as $categoria)
                            <tr>
                                <td>{{ $categorias->firstItem() + $loop->index }}</td>

                                <td class="fw-semibold">
                                    {{ $categoria->nombre }}
                                </td>

                                <td>{{ $categoria->descripcion ?? 'Sin descripción' }}</td>

                                <td>
                                    <span class="badge bg-info text-dark">
                                        {{ $categoria->productos_count }}
                                    </span>
                                </td>

                                <td>
                                    @if($categoria->activo)
                                        <span class="badge bg-success">Activa</span>
                                    @else
                                        <span class="badge bg-secondary">Inactiva</span>
                                    @endif
                                </td>

                                @if(auth()->user()->hasPermission('gestionar_categorias'))
                                    <td class="text-center">
                                        <a href="{{ route('categorias.edit', $categoria) }}"
                                           class="btn btn-sm btn-warning">
                                            Editar
                                        </a>

                                        <form action="{{ route('categorias.estado', $categoria) }}"
                                              method="POST"
                                              class="d-inline">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="btn btn-sm {{ $categoria->activo ? 'btn-secondary' : 'btn-success' }}"
                                                onclick="return confirm('¿Deseas cambiar el estado de esta categoría?')">
                                                {{ $categoria->activo ? 'Desactivar' : 'Activar' }}
                                            </button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No hay categorías registradas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $categorias->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
