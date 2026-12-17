@extends('layouts.app')

@section('title', 'Editar rol')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Editar rol</h4>
        <p class="text-muted mb-0">Actualiza la información del rol seleccionado.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('roles.update', $role) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Nombre del rol --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nombre del rol</label>

                    @if($role->nombre === 'Administrador')
                        <input type="text"
                               class="form-control bg-light"
                               value="{{ $role->nombre }}"
                               disabled>

                        <div class="form-text text-danger">
                            <i class="bi bi-shield-lock"></i>
                            El nombre del rol Administrador está protegido.
                        </div>
                    @else
                        <input type="text"
                               name="nombre"
                               class="form-control @error('nombre') is-invalid @enderror"
                               value="{{ old('nombre', $role->nombre) }}"
                               maxlength="50"
                               required>

                        @error('nombre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    @endif
                </div>

                {{-- Descripción --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Descripción</label>

                    <textarea name="descripcion"
                              class="form-control @error('descripcion') is-invalid @enderror"
                              rows="3"
                              maxlength="255">{{ old('descripcion', $role->descripcion) }}</textarea>

                    @error('descripcion')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('roles.index') }}" class="btn btn-light">
                        Cancelar
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Actualizar rol
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
