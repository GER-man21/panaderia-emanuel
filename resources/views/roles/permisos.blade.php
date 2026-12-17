@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Permisos del rol</h2>
            <p class="text-muted mb-0">
                Configuración de accesos para: <strong>{{ $role->nombre }}</strong>
            </p>
        </div>

        <a href="{{ route('roles.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Volver a roles
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            Revisa los datos seleccionados.
        </div>
    @endif

    @if ($role->nombre === 'Administrador')
        <div class="alert alert-warning">
            <i class="bi bi-shield-lock"></i>
            El rol Administrador está protegido y conserva todos sus permisos.
        </div>
    @else
        <div class="alert alert-info">
            Marca los permisos que tendrá este rol dentro del sistema.
        </div>
    @endif

    <form action="{{ route('roles.permisos.actualizar', $role) }}"
          method="POST">
        @csrf
        @method('PUT')

        @foreach ($permisos as $modulo => $listaPermisos)
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-light py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-folder2-open me-2"></i>
                        {{ ucfirst($modulo) }}
                    </h5>
                </div>

                <div class="card-body">
                    <div class="row">
                        @foreach ($listaPermisos as $permiso)
                            <div class="col-md-6 col-lg-4 mb-3">
                                <div class="form-check">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="permisos[]"
                                        value="{{ $permiso->id }}"
                                        id="permiso{{ $permiso->id }}"
                                        {{ in_array($permiso->id, old('permisos', $permisosAsignados)) ? 'checked' : '' }}
                                        {{ $role->nombre === 'Administrador' ? 'disabled' : '' }}
                                    >

                                    <label class="form-check-label"
                                           for="permiso{{ $permiso->id }}">
                                        <strong>{{ $permiso->nombre }}</strong>

                                        @if ($permiso->descripcion)
                                            <small class="d-block text-muted">
                                                {{ $permiso->descripcion }}
                                            </small>
                                        @endif
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach

        @if ($role->nombre !== 'Administrador')
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('roles.index') }}"
                   class="btn btn-outline-secondary">
                    Cancelar
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    Guardar permisos
                </button>
            </div>
        @endif
    </form>

</div>
@endsection
