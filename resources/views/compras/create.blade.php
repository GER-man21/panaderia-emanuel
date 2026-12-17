@extends('layouts.app')

@section('title', 'Registrar compra')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <a href="{{ route('compras.index') }}" class="link-secondary text-decoration-none small">
                <i class="bi bi-arrow-left me-1"></i> Volver a compras
            </a>
            <h3 class="fw-bold mt-2 mb-1">Registrar compra</h3>
            <p class="text-muted mb-0">Registra la compra de insumos y su ingreso al inventario.</p>
        </div>
        <span class="badge rounded-pill text-bg-light border px-3 py-2">
            <i class="bi bi-box-seam text-primary me-1"></i> Entrada de inventario
        </span>
    </div>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <div class="d-flex gap-2">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>
                    <strong>Revisa los datos de la compra</strong>
                    <ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    @if($proveedores->isEmpty() || $insumos->isEmpty())
        <div class="alert alert-warning d-flex gap-2 shadow-sm" role="alert">
            <i class="bi bi-info-circle-fill"></i>
            <div>
            @if($proveedores->isEmpty())
                Registra primero un proveedor activo desde <a class="alert-link" href="{{ route('proveedores.create') }}">Nuevo proveedor</a>.
            @endif
            @if($insumos->isEmpty())
                No hay insumos activos para comprar.
            @endif
            </div>
        </div>
    @endif

    <form action="{{ route('compras.store') }}" method="POST" id="purchase-form">
        @csrf
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-semibold mb-1"><i class="bi bi-receipt-cutoff text-primary me-2"></i>Datos de la compra</h5>
                <p class="small text-muted mb-0">Completa proveedor, fecha y referencia del comprobante.</p>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Proveedor <span class="text-danger">*</span></label>
                        <select name="proveedor_id" class="form-select @error('proveedor_id') is-invalid @enderror" required>
                            <option value="">Selecciona un proveedor</option>
                            @foreach($proveedores as $proveedor)
                                <option value="{{ $proveedor->id }}" @selected(old('proveedor_id') == $proveedor->id)>
                                    {{ $proveedor->razon_social }}
                                </option>
                            @endforeach
                        </select>
                        @error('proveedor_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-medium">Fecha de compra <span class="text-danger">*</span></label>
                        <input type="date" name="fecha_compra" class="form-control"
                               value="{{ old('fecha_compra', now()->toDateString()) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-medium">N.º de comprobante</label>
                        <input name="numero_comprobante" class="form-control" maxlength="100"
                               value="{{ old('numero_comprobante') }}" placeholder="Factura o boleta">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-medium">Observaciones</label>
                        <textarea name="observaciones" class="form-control" rows="2" maxlength="2000">{{ old('observaciones') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 py-3">
                <div>
                    <h5 class="fw-semibold mb-1"><i class="bi bi-boxes text-primary me-2"></i>Insumos comprados</h5>
                    <small class="text-muted">Agrega cada insumo una sola vez; cantidades con hasta 3 decimales.</small>
                </div>
                <button type="button" class="btn btn-outline-primary" id="add-line">
                    <i class="bi bi-plus-lg me-1"></i> Agregar insumo
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="min-width: 220px">Insumo</th>
                                <th style="min-width: 145px">Cantidad</th>
                                <th style="min-width: 175px">Precio unitario</th>
                                <th style="min-width: 130px" class="text-end">Subtotal</th>
                                <th style="width: 52px"></th>
                            </tr>
                        </thead>
                        <tbody id="purchase-lines">
                            @foreach(old('insumos', [['insumo_id' => '', 'cantidad' => '', 'precio_unitario' => '']]) as $index => $linea)
                                <tr class="purchase-line">
                                    <td>
                                        <select name="insumos[{{ $index }}][insumo_id]" class="form-select" required>
                                            <option value="">Seleccionar insumo</option>
                                            @foreach($insumos as $insumo)
                                                <option value="{{ $insumo->id }}"
                                                    data-unit="{{ $insumo->unidad_medida }}"
                                                    @selected(($linea['insumo_id'] ?? '') == $insumo->id)>
                                                    {{ $insumo->nombre }} ({{ $insumo->unidad_medida }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" name="insumos[{{ $index }}][cantidad]"
                                               class="form-control line-quantity text-end" min="0.001" step="0.001"
                                               value="{{ $linea['cantidad'] ?? '' }}" placeholder="0.000" required>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <span class="input-group-text">S/</span>
                                            <input type="number" name="insumos[{{ $index }}][precio_unitario]"
                                                   class="form-control line-price text-end" min="0" step="0.01"
                                                   value="{{ $linea['precio_unitario'] ?? '' }}" placeholder="0.00" required>
                                        </div>
                                    </td>
                                    <td class="text-end fw-semibold text-nowrap">S/ <span class="line-subtotal">0.00</span></td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-danger remove-line"
                                                title="Quitar insumo" aria-label="Quitar insumo">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-light">
                                <th colspan="3" class="text-end py-3">Total estimado</th>
                                <th class="text-end py-3 fs-5 text-primary text-nowrap">S/ <span id="purchase-total">0.00</span></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="alert alert-info d-flex gap-2 align-items-start mt-3 mb-0 small" role="status">
                    <i class="bi bi-lightning-charge-fill"></i>
                    <span>Al guardar, la compra se registrará y el stock de los insumos aumentará inmediatamente.</span>
                </div>
                <div class="d-grid d-sm-flex justify-content-sm-end gap-2 mt-4">
                    <a href="{{ route('compras.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    <button class="btn btn-primary" type="submit" @disabled($proveedores->isEmpty() || $insumos->isEmpty())>
                        <i class="bi bi-save me-1"></i> Guardar compra y actualizar stock
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<template id="line-template">
    <tr class="purchase-line">
        <td>
            <select name="insumos[__INDEX__][insumo_id]" class="form-select" required>
                <option value="">Seleccionar insumo</option>
                @foreach($insumos as $insumo)
                    <option value="{{ $insumo->id }}">{{ $insumo->nombre }} ({{ $insumo->unidad_medida }})</option>
                @endforeach
            </select>
        </td>
        <td><input type="number" name="insumos[__INDEX__][cantidad]" class="form-control line-quantity text-end" min="0.001" step="0.001" placeholder="0.000" required></td>
        <td>
            <div class="input-group">
                <span class="input-group-text">S/</span>
                <input type="number" name="insumos[__INDEX__][precio_unitario]" class="form-control line-price text-end" min="0" step="0.01" placeholder="0.00" required>
            </div>
        </td>
        <td class="text-end fw-semibold text-nowrap">S/ <span class="line-subtotal">0.00</span></td>
        <td><button type="button" class="btn btn-sm btn-outline-danger remove-line" title="Quitar insumo" aria-label="Quitar insumo"><i class="bi bi-trash"></i></button></td>
    </tr>
</template>

@push('scripts')
<script>
    (() => {
        const lines = document.getElementById('purchase-lines');
        let nextIndex = lines.querySelectorAll('.purchase-line').length;
        const updateTotal = () => {
            let total = 0;
            lines.querySelectorAll('.purchase-line').forEach((row) => {
                const quantity = Number(row.querySelector('.line-quantity').value) || 0;
                const price = Number(row.querySelector('.line-price').value) || 0;
                const subtotal = Math.round(quantity * price * 100) / 100;
                row.querySelector('.line-subtotal').textContent = subtotal.toFixed(2);
                total += subtotal;
            });
            document.getElementById('purchase-total').textContent = total.toFixed(2);
        };

        document.getElementById('add-line').addEventListener('click', () => {
            const html = document.getElementById('line-template').innerHTML.replaceAll('__INDEX__', nextIndex++);
            lines.insertAdjacentHTML('beforeend', html);
        });
        lines.addEventListener('input', updateTotal);
        lines.addEventListener('click', (event) => {
            const button = event.target.closest('.remove-line');
            if (!button) return;
            if (lines.querySelectorAll('.purchase-line').length === 1) {
                button.closest('.purchase-line').querySelectorAll('input').forEach((input) => input.value = '');
                button.closest('.purchase-line').querySelector('select').value = '';
            } else {
                button.closest('.purchase-line').remove();
            }
            updateTotal();
        });
        updateTotal();
    })();
</script>
@endpush
@endsection
