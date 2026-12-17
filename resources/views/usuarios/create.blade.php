@extends('layouts.app')

@section('title', 'Registrar usuario')
@section('page-heading', 'Registrar usuario')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold" style="color:#713f2b;">Nuevo usuario</h4>
    <p class="text-muted">Registra un trabajador y asigna su rol en el sistema.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold" style="color:#713f2b;">
            <i class="bi bi-person-plus me-2"></i>Datos del usuario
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

        <form action="{{ route('usuarios.store') }}" method="POST">
            @csrf

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nombre completo *</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name') }}"
                           placeholder="Ej. Juan Pérez"
                           maxlength="255"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Documento de identidad</label>
                    <input type="text"
                           name="documento"
                           class="form-control"
                           value="{{ old('documento') }}"
                           placeholder="Número de documento"
                           maxlength="20">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Correo electrónico *</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email') }}"
                           placeholder="correo@ejemplo.com"
                           maxlength="255"
                           autocomplete="username"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Teléfono</label>
                    <input type="text"
                           name="telefono"
                           class="form-control"
                           value="{{ old('telefono') }}"
                           placeholder="Número de celular"
                           maxlength="20">
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Dirección</label>
                    <input type="text"
                           name="direccion"
                           class="form-control"
                           value="{{ old('direccion') }}"
                           placeholder="Dirección del trabajador"
                           maxlength="255">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Contraseña *</label>
                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Mínimo 12 caracteres"
                           minlength="12"
                           autocomplete="new-password"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Confirmar contraseña *</label>
                    <input type="password"
                           name="password_confirmation"
                           class="form-control"
                           placeholder="Repite la contraseña"
                           minlength="12"
                           autocomplete="new-password"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Rol del usuario *</label>
                    <select name="rol_id" class="form-select" required>
                        <option value="">Selecciona un rol</option>

                        @foreach($roles as $rol)
                            <option value="{{ $rol->id }}"
                                {{ old('rol_id') == $rol->id ? 'selected' : '' }}>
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

                <button type="submit"
                        class="btn text-white"
                        style="background:#713f2b;">
                    <i class="bi bi-save me-2"></i>Guardar usuario
                </button>
            </div>

        </form>
    </div>
</div>

@endsection
