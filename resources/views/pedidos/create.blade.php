@extends('layouts.app')

@section('title', 'Registrar pedido')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <a href="{{ route('pedidos.index') }}" class="link-secondary text-decoration-none small"><i class="bi bi-arrow-left me-1"></i>Volver a pedidos</a>
        <h3 class="fw-bold mt-2 mb-1">Registrar pedido</h3>
        <p class="text-muted mb-0">Los precios se toman del catálogo y el inventario no cambia al guardar el pedido.</p>
    </div>
    @if($errors->any())
        <div class="alert alert-danger"><strong>Revisa los datos:</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    @if($clientes->isEmpty() || $productos->isEmpty())
        <div class="alert alert-warning">
            @if($clientes->isEmpty()) Registra un cliente activo antes de crear pedidos. @endif
            @if($productos->isEmpty()) Registra un producto activo antes de crear pedidos. @endif
        </div>
    @endif

    <form action="{{ route('pedidos.store') }}" method="POST">
        @csrf
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-semibold mb-1"><i class="bi bi-person-vcard text-primary me-2"></i>Datos del pedido</h5>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Cliente <span class="text-danger">*</span></label>
                        <select name="cliente_id" class="form-select" required>
                            <option value="">Selecciona un cliente</option>
                            @foreach($clientes as $cliente)
                                <option value="{{ $cliente->id }}" @selected(old('cliente_id') == $cliente->id)>{{ $cliente->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-medium">Fecha del pedido *</label>
                        <input type="date" name="fecha_pedido" class="form-control" value="{{ old('fecha_pedido', now()->toDateString()) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-medium">Fecha de entrega</label>
                        <input type="date" name="fecha_entrega" class="form-control" value="{{ old('fecha_entrega') }}">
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
                <div><h5 class="fw-semibold mb-1"><i class="bi bi-basket text-primary me-2"></i>Productos</h5><small class="text-muted">El precio unitario se guarda como referencia del pedido.</small></div>
                <button type="button" class="btn btn-outline-primary" id="add-order-line"><i class="bi bi-plus-lg me-1"></i>Agregar producto</button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light"><tr><th style="min-width:220px">Producto</th><th style="min-width:140px">Cantidad</th><th class="text-end" style="min-width:140px">Precio unitario</th><th class="text-end" style="min-width:140px">Subtotal</th><th></th></tr></thead>
                        <tbody id="order-lines">
                            @foreach(old('productos', [['producto_id' => '', 'cantidad' => '']]) as $index => $linea)
                                <tr class="order-line">
                                    <td>
                                        <select name="productos[{{ $index }}][producto_id]" class="form-select order-product" required>
                                            <option value="">Seleccionar producto</option>
                                            @foreach($productos as $producto)
                                                <option value="{{ $producto->id }}" data-price="{{ $producto->precio_base }}" @selected(($linea['producto_id'] ?? '') == $producto->id)>
                                                    {{ $producto->nombre }} — S/ {{ number_format((float) $producto->precio_base, 2) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td><input type="number" name="productos[{{ $index }}][cantidad]" class="form-control order-quantity" min="0.01" step="0.01" value="{{ $linea['cantidad'] ?? '' }}" placeholder="0.00" required></td>
                                    <td class="text-end text-nowrap">S/ <span class="order-price">0.00</span></td>
                                    <td class="text-end fw-semibold text-nowrap">S/ <span class="order-subtotal">0.00</span></td>
                                    <td><button type="button" class="btn btn-sm btn-outline-danger remove-order-line" aria-label="Quitar producto"><i class="bi bi-trash"></i></button></td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot><tr class="table-light"><th colspan="3" class="text-end py-3">Total estimado</th><th class="text-end py-3 fs-5 text-primary text-nowrap">S/ <span id="order-total">0.00</span></th><th></th></tr></tfoot>
                    </table>
                </div>
                <div class="alert alert-info small mb-0"><i class="bi bi-info-circle me-2"></i>El stock se descuenta solo cuando el pedido se confirma como venta.</div>
                <div class="d-grid d-sm-flex justify-content-sm-end gap-2 mt-4">
                    <a href="{{ route('pedidos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    <button class="btn btn-primary" type="submit" @disabled($clientes->isEmpty() || $productos->isEmpty())><i class="bi bi-save me-1"></i>Guardar pedido</button>
                </div>
            </div>
        </div>
    </form>
</div>

<template id="order-line-template">
    <tr class="order-line">
        <td>
            <select name="productos[__INDEX__][producto_id]" class="form-select order-product" required>
                <option value="">Seleccionar producto</option>
                @foreach($productos as $producto)
                    <option value="{{ $producto->id }}" data-price="{{ $producto->precio_base }}">{{ $producto->nombre }} — S/ {{ number_format((float) $producto->precio_base, 2) }}</option>
                @endforeach
            </select>
        </td>
        <td><input type="number" name="productos[__INDEX__][cantidad]" class="form-control order-quantity" min="0.01" step="0.01" placeholder="0.00" required></td>
        <td class="text-end text-nowrap">S/ <span class="order-price">0.00</span></td>
        <td class="text-end fw-semibold text-nowrap">S/ <span class="order-subtotal">0.00</span></td>
        <td><button type="button" class="btn btn-sm btn-outline-danger remove-order-line" aria-label="Quitar producto"><i class="bi bi-trash"></i></button></td>
    </tr>
</template>

@push('scripts')
<script>
    (() => {
        const lines = document.getElementById('order-lines');
        let nextIndex = lines.querySelectorAll('.order-line').length;
        const updateTotal = () => {
            let total = 0;
            lines.querySelectorAll('.order-line').forEach((row) => {
                const select = row.querySelector('.order-product');
                const price = Number(select.selectedOptions[0]?.dataset.price) || 0;
                const quantity = Number(row.querySelector('.order-quantity').value) || 0;
                const subtotal = Math.round(price * quantity * 100) / 100;
                row.querySelector('.order-price').textContent = price.toFixed(2);
                row.querySelector('.order-subtotal').textContent = subtotal.toFixed(2);
                total += subtotal;
            });
            document.getElementById('order-total').textContent = total.toFixed(2);
        };
        document.getElementById('add-order-line').addEventListener('click', () => {
            const html = document.getElementById('order-line-template').innerHTML.replaceAll('__INDEX__', nextIndex++);
            lines.insertAdjacentHTML('beforeend', html);
        });
        lines.addEventListener('input', updateTotal);
        lines.addEventListener('change', updateTotal);
        lines.addEventListener('click', (event) => {
            const button = event.target.closest('.remove-order-line');
            if (!button) return;
            if (lines.querySelectorAll('.order-line').length === 1) {
                button.closest('.order-line').querySelector('.order-product').value = '';
                button.closest('.order-line').querySelector('.order-quantity').value = '';
            } else {
                button.closest('.order-line').remove();
            }
            updateTotal();
        });
        updateTotal();
    })();
</script>
@endpush
@endsection
