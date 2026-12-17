@extends('layouts.app')

@section('title', 'Recetas de producción')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Recetas de producción</h3>
            <p class="text-muted mb-0">
                Administración de recetas e ingredientes de Panadería Emanuel.
            </p>
        </div>

        @if(auth()->user()->hasPermission('gestionar_produccion'))
            <a href="{{ route('recetas.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>
                Nueva receta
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
                            <th>Nombre de receta</th>
                            <th>Producto</th>
                            <th>Producción</th>
                            <th>Insumos</th>
                            <th>Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($recetas as $receta)

                            <tr>
                                <td>{{ $receta->id }}</td>

                                <td>
                                    <strong>{{ $receta->nombre }}</strong>

                                    @if($receta->descripcion)
                                        <br>
                                        <small class="text-muted">
                                            {{ $receta->descripcion }}
                                        </small>
                                    @endif
                                </td>

                                <td>
                                    {{ $receta->producto->nombre ?? 'Sin producto' }}
                                </td>

                                <td>
                                    {{ $receta->cantidad_producida }}
                                    {{ $receta->unidad_produccion }}
                                </td>

                                <td>
                                    <button
                                        class="btn btn-sm btn-outline-primary"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#insumos{{ $receta->id }}"
                                        aria-expanded="false"
                                        aria-controls="insumos{{ $receta->id }}">

                                        <i class="bi bi-list-ul me-1"></i>
                                        Ver insumos
                                        ({{ $receta->detalles_count }})
                                    </button>
                                </td>

                                <td>
                                    @if($receta->activo)
                                        <span class="badge bg-success">Activa</span>
                                    @else
                                        <span class="badge bg-secondary">Inactiva</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    @if(auth()->user()->hasPermission('gestionar_produccion'))

                                        <a href="{{ route('recetas.edit', $receta) }}"
                                           class="btn btn-sm btn-warning mb-1">
                                            <i class="bi bi-pencil"></i>
                                            Editar
                                        </a>

                                        <form action="{{ route('recetas.estado', $receta) }}"
                                              method="POST"
                                              class="d-inline">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-secondary mb-1"
                                                    onclick="return confirm('¿Deseas cambiar el estado de esta receta?')">
                                                Cambiar estado
                                            </button>
                                        </form>

                                    @endif
                                </td>
                            </tr>

                            {{-- Fila desplegable de insumos --}}
                            <tr>
                                <td colspan="7" class="p-0 border-0">
                                    <div class="collapse"
                                         id="insumos{{ $receta->id }}">

                                        <div class="bg-light rounded p-3 m-2">

                                            <h6 class="fw-bold mb-3">
                                                <i class="bi bi-basket me-2"></i>
                                                Ingredientes de:
                                                {{ $receta->nombre }}
                                            </h6>

                                            @forelse($receta->detalles as $detalle)

                                                <div class="d-flex justify-content-between
                                                            align-items-center border-bottom py-2">

                                                    <span class="fw-semibold">
                                                        {{ $detalle->insumo->nombre ?? 'Insumo no encontrado' }}
                                                    </span>

                                                    <span class="text-muted">
                                                        {{ $detalle->cantidad }}
                                                        {{ $detalle->unidad_medida }}
                                                    </span>

                                                </div>

                                            @empty
                                                <p class="text-muted mb-0">
                                                    Esta receta todavía no tiene insumos registrados.
                                                </p>
                                            @endforelse

                                        </div>
                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-journal-text fs-1 text-muted"></i>
                                    <p class="mt-2 mb-1 fw-bold">
                                        Todavía no hay recetas registradas.
                                    </p>
                                    <p class="text-muted mb-0">
                                        Registra la primera receta de producción.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $recetas->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
