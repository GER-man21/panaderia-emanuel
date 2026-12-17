@extends('layouts.app')

@section('title', 'Detalle de venta')

@section('content')
@php
    $pagado = (float) $venta->pagos->sum('monto');
    $saldo = max(0, round((float) $venta->total - $pagado, 2));
@endphp
<div class="container-fluid">
    <div class="d-flex flex-column flex-md-row justify-content-between gap-3 mb-4">
        <div>
            <a href="{{ route('ventas.index') }}" class="link-secondary text-decoration-none small"><i class="bi bi-arrow-left me-1"></i>Volver a ventas</a>
            <h3 class="fw-bold mt-2 mb-1">Venta VEN-{{ str_pad((string) $venta->id, 6, '0', STR_PAD_LEFT) }}</h3>
            <p class="text-muted mb-0">{{ $venta->cliente->nombre }} · {{ $venta->fecha_venta->format('d/m/Y') }}</p>
        </div>
        <span class="badge align-self-start {{ $venta->estado_pago === 'Pagada' ? 'text-bg-success' : ($venta->estado_pago === 'Parcial' ? 'text-bg-warning' : 'text-bg-secondary') }} fs-6">{{ $venta->estado_pago }}</span>
    </div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="small text-muted">Total de la venta</div><div class="fs-4 fw-bold">S/ {{ number_format((float) $venta->total, 2) }}</div></div></div></div>
        <div class="col-md-4"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="small text-muted">Pagado</div><div class="fs-4 fw-bold text-success">S/ {{ number_format($pagado, 2) }}</div></div></div></div>
        <div class="col-md-4"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="small text-muted">Saldo pendiente</div><div class="fs-4 fw-bold {{ $saldo > 0 ? 'text-danger' : 'text-success' }}">S/ {{ number_format($saldo, 2) }}</div></div></div></div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-0 pt-4 px-4"><h5 class="fw-semibold mb-0"><i class="bi bi-basket text-primary me-2"></i>Productos vendidos</h5></div>
        <div class="card-body px-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light"><tr><th>Producto</th><th class="text-end">Cantidad</th><th>Unidad</th><th class="text-end">Precio</th><th class="text-end">Subtotal</th></tr></thead>
                    <tbody>
                        @foreach($venta->detalles as $detalle)
                            <tr>
                                <td>{{ $detalle->producto->nombre }}</td>
                                <td class="text-end">{{ number_format((float) $detalle->cantidad, 2) }}</td>
                                <td>{{ $detalle->producto->unidad_medida }}</td>
                                <td class="text-end text-nowrap">S/ {{ number_format((float) $detalle->precio_unitario, 2) }}</td>
                                <td class="text-end text-nowrap">S/ {{ number_format((float) $detalle->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-4 px-4"><h5 class="fw-semibold mb-0"><i class="bi bi-cash-coin text-success me-2"></i>Pagos registrados</h5></div>
                <div class="card-body px-4">
                    @forelse($venta->pagos as $pago)
                        <div class="d-flex justify-content-between align-items-center border-bottom py-3">
                            <div>
                                <div class="fw-semibold">{{ $pago->metodo === 'efectivo' ? 'Efectivo' : 'Yape / Plin' }}</div>
                                <small class="text-muted">{{ $pago->pagado_en->format('d/m/Y H:i') }} · {{ $pago->usuario->name }}</small>
                                @if($pago->referencia)<div class="small text-muted">Ref: {{ $pago->referencia }}</div>@endif
                            </div>
                            <span class="fw-semibold text-success text-nowrap">S/ {{ number_format((float) $pago->monto, 2) }}</span>
                        </div>
                    @empty
                        <p class="text-muted mb-0 py-3">Esta venta todavía no tiene pagos.</p>
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-4 px-4"><h5 class="fw-semibold mb-0"><i class="bi bi-plus-circle text-primary me-2"></i>Registrar abono</h5></div>
                <div class="card-body px-4">
                    @if($saldo <= 0)
                        <div class="alert alert-success mb-0">La venta está pagada completamente.</div>
                    @elseif(!auth()->user()->hasPermission('gestionar_pagos'))
                        <p class="text-muted mb-0">No tienes permiso para registrar pagos.</p>
                    @elseif(!$cajaAbierta)
                        <div class="alert alert-warning mb-0">
                            <i class="bi bi-exclamation-circle me-1"></i>Abre la caja antes de cobrar.
                            @if(auth()->user()->hasPermission('ver_caja'))
                                <a href="{{ route('caja.index') }}" class="alert-link">Ir a caja</a>
                            @endif
                        </div>
                    @else
                        <form action="{{ route('ventas.pagos.store', $venta) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-medium">Medio de pago</label>
                                <select name="metodo" class="form-select" required>
                                    <option value="efectivo">Efectivo</option>
                                    <option value="yape_plin">Yape / Plin</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-medium">Monto del abono (S/)</label>
                                <input type="number" name="monto" class="form-control" min="0.01" max="{{ number_format($saldo, 2, '.', '') }}" step="0.01" required>
                                <div class="form-text">Saldo máximo: S/ {{ number_format($saldo, 2) }}</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-medium">Referencia (opcional)</label>
                                <input name="referencia" class="form-control" maxlength="100" placeholder="Número de operación">
                            </div>
                            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-check2-circle me-1"></i>Registrar pago</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
