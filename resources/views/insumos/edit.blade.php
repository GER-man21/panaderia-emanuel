@extends('layouts.app')

@section('title', 'Editar insumo')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Editar insumo</h3>
        <p class="text-muted">Modifica la información del insumo seleccionado.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('insumos.update', $insumo) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nombre del insumo *</label>
                        <input type="text"
                               name="nombre"
                               class="form-control @error('nombre') is-invalid @enderror"
                               value="{{ old('nombre', $insumo->nombre) }}"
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
                            @foreach(['kilogramo', 'gramo', 'litro', 'mililitro', 'bolsa', 'unidad', 'saco', 'caja'] as $unidad)
                                <option value="{{ $unidad }}"
                                    {{ old('unidad_medida', $insumo->unidad_medida) == $unidad ? 'selected' : '' }}>
                                    {{ ucfirst($unidad) }}
                                </option>
                            @endforeach
                        </select>
                        @error('unidad_medida')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Stock actual</label>
                        <input type="text"
                               class="form-control"
                               value="{{ number_format((float) $insumo->stock_actual, 3) }} {{ $insumo->unidad_medida }}"
                               readonly>
                        <small class="text-muted">
                            Para modificar existencias utiliza Movimientos de inventario.
                        </small>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Stock mínimo *</label>
                        <input type="number"
                               name="stock_minimo"
                               step="0.001"
                               min="0"
                               class="form-control @error('stock_minimo') is-invalid @enderror"
                               value="{{ old('stock_minimo', $insumo->stock_minimo) }}"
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
                               value="{{ old('precio_compra', $insumo->precio_compra) }}"
                               required>
                        @error('precio_compra')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion"
                                  class="form-control @error('descripcion') is-invalid @enderror"
                                  rows="3">{{ old('descripcion', $insumo->descripcion) }}</textarea>
                        @error('descripcion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Actualizar insumo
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
