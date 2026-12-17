@extends('layouts.app')

@section('title', 'Registrar insumo')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Registrar nuevo insumo</h3>
        <p class="text-muted">Ingresa los datos de la materia prima.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('insumos.store') }}" method="POST">
                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nombre del insumo *</label>
                        <input type="text"
                               name="nombre"
                               class="form-control @error('nombre') is-invalid @enderror"
                               value="{{ old('nombre') }}"
                               placeholder="Ejemplo: Harina de trigo"
                               required>
                        @error('nombre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Unidad de medida *</label>
                        <select name="unidad_medida"
                                class="form-select @error('unidad_medida') is-invalid @enderror"
                                required>
                            <option value="">Seleccionar unidad</option>
                            @foreach(['kilogramo', 'gramo', 'litro', 'mililitro', 'bolsa', 'unidad', 'saco', 'caja'] as $unidad)
                                <option value="{{ $unidad }}" {{ old('unidad_medida') == $unidad ? 'selected' : '' }}>
                                    {{ ucfirst($unidad) }}
                                </option>
                            @endforeach
                        </select>
                        @error('unidad_medida')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Stock actual *</label>
                        <input type="number"
                               name="stock_actual"
                               step="0.01"
                               min="0"
                               class="form-control @error('stock_actual') is-invalid @enderror"
                               value="{{ old('stock_actual', 0) }}"
                               required>
                        @error('stock_actual')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Stock mínimo *</label>
                        <input type="number"
                               name="stock_minimo"
                               step="0.01"
                               min="0"
                               class="form-control @error('stock_minimo') is-invalid @enderror"
                               value="{{ old('stock_minimo', 0) }}"
                               required>
                        @error('stock_minimo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Precio de compra (S/) *</label>
                        <input type="number"
                               name="precio_compra"
                               step="0.01"
                               min="0"
                               class="form-control @error('precio_compra') is-invalid @enderror"
                               value="{{ old('precio_compra', 0) }}"
                               required>
                        @error('precio_compra')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion"
                                  class="form-control @error('descripcion') is-invalid @enderror"
                                  rows="3"
                                  placeholder="Detalles adicionales del insumo">{{ old('descripcion') }}</textarea>
                        @error('descripcion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Guardar insumo
                    </button>

                    <a href="{{ route('insumos.index') }}" class="btn btn-secondary">
                        Cancelar
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
