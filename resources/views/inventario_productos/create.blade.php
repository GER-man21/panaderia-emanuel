@extends('layouts.app')

@section('title', 'Registrar inventario')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">Registrar inventario de producto</h3>
    <p class="text-muted">Registra las existencias iniciales de un producto terminado.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form action="{{ route('inventario-productos.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Producto</label>

                <select name="producto_id" class="form-select @error('producto_id') is-invalid @enderror" required>
                    <option value="">Seleccionar producto</option>

                    @foreach($productos as $producto)
                        <option value="{{ $producto->id }}" {{ old('producto_id') == $producto->id ? 'selected' : '' }}>
                            {{ $producto->nombre }} - {{ $producto->unidad_medida }}
                        </option>
                    @endforeach
                </select>

                @error('producto_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Stock inicial</label>

                    <input type="number"
                           name="stock_actual"
                           class="form-control @error('stock_actual') is-invalid @enderror"
                           value="{{ old('stock_actual', 0) }}"
                           min="0"
                           step="0.01"
                           required>

                    @error('stock_actual')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Stock mínimo</label>

                    <input type="number"
                           name="stock_minimo"
                           class="form-control @error('stock_minimo') is-invalid @enderror"
                           value="{{ old('stock_minimo', 5) }}"
                           min="0"
                           step="0.01"
                           required>

                    @error('stock_minimo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="alert alert-info">
                <i class="bi bi-info-circle me-1"></i>
                El stock inicial representa la cantidad disponible al comenzar el control de inventario.
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Guardar inventario
                </button>

                <a href="{{ route('inventario-productos.index') }}" class="btn btn-secondary">
                    Cancelar
                </a>
            </div>

        </form>

    </div>
</div>

@endsection
