@extends('layouts.app')

@section('title', 'Registrar movimiento de producto')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Registrar movimiento</h3>
        <p class="text-muted mb-0">
            Registra una entrada de producción o una salida por venta o entrega.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('movimientos-productos.store') }}" method="POST">
                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Producto</label>

                        <select name="inventario_producto_id"
                                class="form-select @error('inventario_producto_id') is-invalid @enderror"
                                required>
                            <option value="">Seleccione un producto</option>

                            @foreach($inventarios as $inventario)
                                <option value="{{ $inventario->id }}"
                                    {{ old('inventario_producto_id') == $inventario->id ? 'selected' : '' }}>
                                    {{ $inventario->producto->nombre }}
                                    (Stock: {{ number_format($inventario->stock_actual, 2) }})
                                </option>
                            @endforeach
                        </select>

                        @error('inventario_producto_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Tipo de movimiento</label>

                        <select name="tipo"
                                class="form-select @error('tipo') is-invalid @enderror"
                                required>
                            <option value="">Seleccione el tipo</option>
                            <option value="entrada" {{ old('tipo') == 'entrada' ? 'selected' : '' }}>
                                Entrada - Producción
                            </option>
                            <option value="salida" {{ old('tipo') == 'salida' ? 'selected' : '' }}>
                                Salida - Venta o entrega
                            </option>
                        </select>

                        @error('tipo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Cantidad</label>

                        <input type="number"
                               name="cantidad"
                               step="0.01"
                               min="0.01"
                               value="{{ old('cantidad') }}"
                               class="form-control @error('cantidad') is-invalid @enderror"
                               placeholder="Ingrese la cantidad"
                               required>

                        @error('cantidad')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Motivo</label>

                        <input type="text"
                               name="motivo"
                               maxlength="255"
                               value="{{ old('motivo') }}"
                               class="form-control @error('motivo') is-invalid @enderror"
                               placeholder="Ej. Producción del turno mañana"
                               required>

                        @error('motivo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label fw-semibold">Observaciones</label>

                        <textarea name="observaciones"
                                  rows="3"
                                  class="form-control"
                                  placeholder="Observaciones adicionales (opcional)">{{ old('observaciones') }}</textarea>
                    </div>

                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('movimientos-productos.index') }}"
                       class="btn btn-secondary">
                        Cancelar
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Guardar movimiento
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
