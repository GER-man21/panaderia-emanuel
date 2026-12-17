@extends('layouts.app')

@section('title', 'Registrar movimiento')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Registrar movimiento de inventario</h3>
        <p class="text-muted mb-0">Registra una entrada o salida de insumos.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('movimientos.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label for="insumo_id" class="form-label">Insumo</label>
                        <select name="insumo_id" id="insumo_id"
                            class="form-select @error('insumo_id') is-invalid @enderror" required>

                            <option value="">Seleccionar insumo</option>

                            @foreach($insumos as $insumo)
                                <option value="{{ $insumo->id }}"
                                    {{ old('insumo_id') == $insumo->id ? 'selected' : '' }}>
                                    {{ $insumo->nombre }} - Stock: {{ $insumo->stock_actual }}
                                    {{ $insumo->unidad_medida }}
                                </option>
                            @endforeach

                        </select>
                        @error('insumo_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="tipo" class="form-label">Tipo de movimiento</label>
                        <select name="tipo" id="tipo"
                            class="form-select @error('tipo') is-invalid @enderror" required>
                            <option value="">Seleccionar tipo</option>
                            <option value="entrada" {{ old('tipo') == 'entrada' ? 'selected' : '' }}>
                                Entrada
                            </option>
                            <option value="salida" {{ old('tipo') == 'salida' ? 'selected' : '' }}>
                                Salida
                            </option>
                        </select>
                        @error('tipo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="cantidad" class="form-label">Cantidad</label>
                        <input type="number" name="cantidad" id="cantidad"
                            class="form-control @error('cantidad') is-invalid @enderror"
                            value="{{ old('cantidad') }}"
                            min="0.01" step="0.01" required>
                        @error('cantidad')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="motivo" class="form-label">Motivo</label>
                        <input type="text" name="motivo" id="motivo"
                            class="form-control @error('motivo') is-invalid @enderror"
                            value="{{ old('motivo') }}"
                            maxlength="255"
                            placeholder="Ejemplo: Compra de harina">
                        @error('motivo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="observaciones" class="form-label">Observaciones</label>
                        <textarea name="observaciones" id="observaciones" rows="3"
                            class="form-control @error('observaciones') is-invalid @enderror"
                            placeholder="Detalles adicionales del movimiento">{{ old('observaciones') }}</textarea>
                        @error('observaciones')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('movimientos.index') }}" class="btn btn-outline-secondary">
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
