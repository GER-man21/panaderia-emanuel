@extends('layouts.app')

@section('title', 'Editar usuario')
@section('page-heading', 'Editar usuario')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold" style="color:#713f2b;">Editar usuario</h4>
    <p class="text-muted">Actualiza los datos y permisos del trabajador.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold" style="color:#713f2b;">
            <i class="bi bi-person-gear me-2"></i>
            Datos de {{ $usuario->name }}
        </h5>
    </div>

    <div class="card-body p-4">

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Revisa los siguientes datos:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('usuarios.update', $usuario) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nombre completo *</label>
                    <input type="text" name="name" class="form-control"
                           value="{{ old('name', $usuario->name) }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Documento</label>
                    <input type="text" name="documento" class="form-control"
                           value="{{ old('documento', $usuario->documento) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Correo electrónico *</label>
                    <input type="email" name="email" class="form-control"
                           value="{{ old('email', $usuario->email) }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Teléfono</label>
                    <input type="text" name="telefono" class="form-control"
                           value="{{ old('telefono', $usuario->telefono) }}">
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Dirección</label>
                    <input type="text" name="direccion" class="form-control"
                           value="{{ old('direccion', $usuario->direccion) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nueva contraseña</label>
                    <input type="password" name="password" class="form-control"
                           placeholder="Dejar vacío para mantener la actual"
                           minlength="12" autocomplete="new-password">
                    <small class="text-muted">Mínimo 12 caracteres.</small>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Confirmar nueva contraseña</label>
                    <input type="password" name="password_confirmation"
                           class="form-control"
                           placeholder="Repite la nueva contraseña"
                           minlength="12" autocomplete="new-password">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Rol del usuario *</label>
                    <select name="rol_id" class="form-select" required>
                        @foreach($roles as $rol)
                            <option value="{{ $rol->id }}"
                                {{ old('rol_id', $usuario->roles->first()?->id) == $rol->id ? 'selected' : '' }}>
                                {{ $rol->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('usuarios.index') }}"
                   class="btn btn-outline-secondary">
                    Cancelar
                </a>

                <button type="submit" class="btn text-white"
                        style="background:#713f2b;">
                    <i class="bi bi-save me-2"></i>Actualizar usuario
                </button>
            </div>

        </form>
    </div>
</div>

@endsection
