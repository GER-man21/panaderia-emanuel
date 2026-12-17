@extends('layouts.app')

@section('title', 'Gestión de usuarios')
@section('page-heading', 'Gestión de usuarios')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h4 class="fw-bold mb-1" style="color:#713f2b;">Usuarios del sistema</h4>
        <p class="text-muted mb-0">Administra las cuentas y sus roles de acceso.</p>
    </div>

    <a href="{{ route('usuarios.create') }}" class="btn text-white" style="background:#713f2b;">
        <i class="bi bi-person-plus-fill me-2"></i>Nuevo usuario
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
    <div class="card-header bg-white py-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="mb-0 fw-bold" style="color:#713f2b;">
                <i class="bi bi-people me-2"></i>Listado de usuarios
            </h5>
            <span class="badge text-bg-secondary">
                Total: {{ $usuarios->total() }}
            </span>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Usuario</th>
                        <th>Correo electrónico</th>
                        <th>Teléfono</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($usuarios as $usuario)
                        <tr>
                            <td>{{ $usuario->id }}</td>

                            <td>
                                <div class="fw-semibold">{{ $usuario->name }}</div>
                                <small class="text-muted">
                                    {{ $usuario->documento ?? 'Sin documento' }}
                                </small>
                            </td>

                            <td>{{ $usuario->email }}</td>

                            <td>{{ $usuario->telefono ?? '—' }}</td>

                            <td>
                                @forelse($usuario->roles as $rol)
                                    <span class="badge rounded-pill"
                                          style="background:#f4e5d1;color:#713f2b;">
                                        {{ $rol->nombre }}
                                    </span>
                                @empty
                                    <span class="text-muted">Sin rol</span>
                                @endforelse
                            </td>

                            <td>
                                @if($usuario->activo)
                                    <span class="badge text-bg-success">Activo</span>
                                @else
                                    <span class="badge text-bg-danger">Inactivo</span>
                                @endif
                            </td>

                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">

                                    <a href="{{ route('usuarios.edit', $usuario) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="Editar usuario">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    @if($usuario->id !== auth()->id())
                                        <form action="{{ route('usuarios.estado', $usuario) }}"
                                              method="POST"
                                              onsubmit="return confirm('¿Deseas cambiar el estado de este usuario?')">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-sm {{ $usuario->activo ? 'btn-outline-danger' : 'btn-outline-success' }}"
                                                    title="Cambiar estado">
                                                <i class="bi {{ $usuario->activo ? 'bi-person-x' : 'bi-person-check' }}"></i>
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No hay usuarios registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $usuarios->links() }}
        </div>
    </div>
</div>

@endsection
