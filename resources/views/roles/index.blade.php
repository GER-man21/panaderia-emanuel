@extends('layouts.app')

@section('title', 'Gestión de roles')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Gestión de roles</h4>
            <p class="text-muted mb-0">Administra los roles y sus permisos.</p>
        </div>

        <a href="{{ route('roles.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Nuevo rol
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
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
                            <th>Nombre del rol</th>
                            <th>Descripción</th>
                            <th>Usuarios</th>
                            <th>Permisos</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($roles as $rol)
                            <tr>
                                <td>{{ $rol->id }}</td>

                                <td class="fw-semibold">
                                    {{ $rol->nombre }}
                                </td>

                                <td>
                                    {{ $rol->descripcion ?? 'Sin descripción' }}
                                </td>

                                <td>{{ $rol->users_count }}</td>

                                <td>
                                    <span class="badge bg-info text-dark">
                                        {{ $rol->permissions_count }}
                                    </span>
                                </td>

                                <td>
                                    @if($rol->activo)
                                        <span class="badge bg-success">Activo</span>
                                    @else
                                        <span class="badge bg-secondary">Inactivo</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex flex-wrap gap-1">

                                        <a href="{{ route('roles.permisos', $rol) }}"
                                           class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-shield-check"></i> Permisos
                                        </a>

                                        <a href="{{ route('roles.edit', $rol) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i> Editar
                                        </a>

                                        @if($rol->nombre === 'Administrador')
                                            <span class="badge bg-dark align-self-center">
                                                <i class="bi bi-lock-fill"></i> Protegido
                                            </span>
                                        @else
                                            <form action="{{ route('roles.estado', $rol) }}"
                                                  method="POST">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-warning">
                                                    {{ $rol->activo ? 'Desactivar' : 'Activar' }}
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    No hay roles registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $roles->links() }}

        </div>
    </div>
</div>
@endsection
