@extends('layouts.app')

@section('title', 'Clientes')

@section('content')

<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Gestión de Clientes</h3>
            <p class="text-muted mb-0">
                Administra los clientes de Panadería Emanuel.
            </p>
        </div>

        @if(auth()->user()->roles->contains(function ($rol) {
            return $rol->permissions->contains('nombre', 'gestionar_clientes');
        }))
            <a href="{{ route('clientes.create') }}" class="btn text-white"
               style="background-color: #713F2B;">
                <i class="bi bi-person-plus me-1"></i>
                Nuevo cliente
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
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-people me-2"></i>
                Lista de clientes
            </h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Cliente</th>
                            <th>Tipo</th>
                            <th>Documento</th>
                            <th>Teléfono</th>
                            <th>Dirección</th>
                            <th>Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($clientes as $cliente)
                            <tr>
                                <td>{{ $clientes->firstItem() + $loop->index }}</td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $cliente->nombre }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $cliente->correo ?? 'Sin correo' }}
                                    </small>
                                </td>

                                <td>
                                    <span class="badge bg-warning-subtle text-dark">
                                        {{ $cliente->tipoCliente->nombre }}
                                    </span>
                                </td>

                                <td>
                                    {{ $cliente->tipo_documento
                                        ? $cliente->tipo_documento . ': ' . $cliente->numero_documento
                                        : ($cliente->numero_documento ?? 'Sin documento') }}
                                </td>

                                <td>{{ $cliente->telefono }}</td>

                                <td>
                                    @forelse($cliente->direcciones as $direccion)
                                        @if($direccion->es_principal && $direccion->activo)
                                            {{ $direccion->direccion }},
                                            {{ $direccion->distrito->nombre }}
                                        @endif
                                    @empty
                                        <span class="text-muted">Sin dirección</span>
                                    @endforelse
                                </td>

                                <td>
                                    @if($cliente->activo)
                                        <span class="badge bg-success">Activo</span>
                                    @else
                                        <span class="badge bg-secondary">Inactivo</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    @if(auth()->user()->roles->contains(function ($rol) {
                                        return $rol->permissions->contains('nombre', 'gestionar_clientes');
                                    }))
                                        <a href="{{ route('clientes.edit', $cliente) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('clientes.estado', $cliente) }}"
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="btn btn-sm btn-outline-secondary"
                                                title="Cambiar estado"
                                                onclick="return confirm('¿Deseas cambiar el estado de este cliente?')">
                                                <i class="bi bi-arrow-repeat"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted">Sin acciones</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-people fs-1 text-muted"></i>
                                    <p class="text-muted mt-2 mb-0">
                                        Todavía no hay clientes registrados.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $clientes->links() }}
            </div>

        </div>
    </div>

</div>

@endsection
