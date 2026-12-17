@extends('layouts.app')

@section('title', 'Editar inventario')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">Editar inventario</h3>
    <p class="text-muted">Actualizar el nivel mínimo de existencias.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <div class="mb-3">
            <label class="form-label fw-semibold">Producto</label>
            <input type="text"
                   class="form-control"
                   value="{{ $inventarioProducto->producto->nombre }}"
                   disabled>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Stock actual</label>
            <input type="text"
                   class="form-control"
                   value="{{ number_format($inventarioProducto->stock_actual, 2) }}"
                   disabled>
        </div>

        <form action="{{ route('inventario-productos.update', $inventarioProducto) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Stock mínimo</label>

                <input type="number"
                       name="stock_minimo"
                       class="form-control @error('stock_minimo') is-invalid @enderror"
                       value="{{ old('stock_minimo', $inventarioProducto->stock_minimo) }}"
                       min="0"
                       step="0.01"
                       required>

                @error('stock_minimo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Actualizar
                </button>

                <a href="{{ route('inventario-productos.index') }}" class="btn btn-secondary">
                    Cancelar
                </a>
            </div>
        </form>

    </div>
</div>

@endsection
