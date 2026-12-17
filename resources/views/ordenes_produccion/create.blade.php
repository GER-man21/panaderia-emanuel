@extends('layouts.app')

@section('title', 'Nueva orden de producción')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <a href="{{ route('ordenes-produccion.index') }}"
           class="btn btn-outline-secondary btn-sm mb-3">
            <i class="bi bi-arrow-left"></i> Volver
        </a>

        <h3 class="fw-bold mb-1">Nueva orden de producción</h3>
        <p class="text-muted mb-0">
            Programa la elaboración de productos de Panadería Emanuel.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('ordenes-produccion.store') }}"
                  method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Producto *
                        </label>

                        <select name="producto_id"
                                class="form-select @error('producto_id') is-invalid @enderror"
                                required>
                            <option value="">Seleccionar producto</option>

                            @foreach($productos as $producto)
                                <option value="{{ $producto->id }}"
                                    {{ old('producto_id') == $producto->id ? 'selected' : '' }}>
                                    {{ $producto->nombre }}
                                    — Receta: {{ $producto->receta->nombre }}
                                </option>
                            @endforeach
                        </select>

                        @error('producto_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Solo aparecen productos con receta activa.
                        </small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Cantidad programada *
                        </label>

                        <input type="number"
                               name="cantidad_programada"
                               class="form-control @error('cantidad_programada') is-invalid @enderror"
                               value="{{ old('cantidad_programada') }}"
                               min="0.01"
                               step="0.01"
                               placeholder="Ejemplo: 20"
                               required>

                        @error('cantidad_programada')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Fecha programada *
                        </label>

                        <input type="date"
                               name="fecha_programada"
                               class="form-control @error('fecha_programada') is-invalid @enderror"
                               value="{{ old('fecha_programada', now()->format('Y-m-d')) }}"
                               required>

                        @error('fecha_programada')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">
                            Observaciones
                        </label>

                        <textarea name="observaciones"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Indicaciones para el panadero...">{{ old('observaciones') }}</textarea>
                    </div>

                </div>

                <div class="alert alert-info mt-4 mb-4">
                    <i class="bi bi-info-circle me-2"></i>
                    Al registrar la orden, su estado será
                    <strong>Pendiente</strong>. Los insumos no se descontarán
                    hasta que se registre la producción.
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('ordenes-produccion.index') }}"
                       class="btn btn-light">
                        Cancelar
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Registrar orden
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
