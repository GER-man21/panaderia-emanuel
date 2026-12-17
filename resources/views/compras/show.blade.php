@extends('layouts.app')

@section('title', 'Detalle de compra')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3 mb-4">
        <div>
            <a href="{{ route('compras.index') }}" class="link-secondary text-decoration-none small">
                <i class="bi bi-arrow-left me-1"></i> Volver a compras
            </a>
            <h3 class="fw-bold mt-2 mb-1">
                <i class="bi bi-receipt text-primary me-2"></i>
                COMP-{{ str_pad((string) $compra->id, 6, '0', STR_PAD_LEFT) }}
            </h3>
            <p class="text-muted mb-0">Detalle de la compra y sus entradas de inventario.</p>
        </div>
        @if(auth()->user()->hasPermission('ver_inventario'))
            <a href="{{ route('movimientos.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left-right me-1"></i> Ver movimientos
            </a>
        @endif
    </div>
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h5 class="fw-semibold mb-0">Información general</h5>
        </div>
        <div class="card-body px-4 pb-4">
            <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3">
                <div class="col">
                    <div class="rounded bg-light p-3 h-100">
                        <div class="small text-muted mb-1"><i class="bi bi-truck me-1"></i>Proveedor</div>
                        <div class="fw-semibold">{{ $compra->proveedor->razon_social }}</div>
                    </div>
                </div>
                <div class="col">
                    <div class="rounded bg-light p-3 h-100">
                        <div class="small text-muted mb-1"><i class="bi bi-calendar3 me-1"></i>Fecha</div>
                        <div class="fw-semibold">{{ $compra->fecha_compra->format('d/m/Y') }}</div>
                    </div>
                </div>
                <div class="col">
                    <div class="rounded bg-light p-3 h-100">
                        <div class="small text-muted mb-1"><i class="bi bi-upc-scan me-1"></i>Comprobante</div>
                        <div class="fw-semibold">{{ $compra->numero_comprobante ?? '—' }}</div>
                    </div>
                </div>
                <div class="col">
                    <div class="rounded bg-light p-3 h-100">
                        <div class="small text-muted mb-1"><i class="bi bi-person me-1"></i>Registrado por</div>
                        <div class="fw-semibold">{{ $compra->usuario->name }}</div>
                    </div>
                </div>
                @if($compra->observaciones)
                    <div class="col-12">
                        <div class="border rounded p-3">
                            <div class="small text-muted mb-1">Observaciones</div>
                            <div>{{ $compra->observaciones }}</div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h5 class="fw-semibold mb-0"><i class="bi bi-boxes text-primary me-2"></i>Detalle de insumos</h5>
        </div>
        <div class="card-body px-4">
            <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr><th>Insumo</th><th class="text-end">Cantidad</th><th>Unidad</th><th class="text-end">Precio unitario (S/)</th><th class="text-end">Subtotal (S/)</th></tr>
                </thead>
                <tbody>
                    @foreach($compra->detalles as $detalle)
                        <tr>
                            <td>{{ $detalle->insumo->nombre }}</td>
                            <td class="text-end">{{ number_format((float) $detalle->cantidad, 3) }}</td>
                            <td>{{ $detalle->insumo->unidad_medida }}</td>
                            <td class="text-end text-nowrap">S/ {{ number_format((float) $detalle->precio_unitario, 2) }}</td>
                            <td class="text-end text-nowrap">S/ {{ number_format((float) $detalle->subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="table-light">
                        <th colspan="4" class="text-end py-3">Total</th>
                        <th class="text-end py-3 fs-5 text-primary text-nowrap">S/ {{ number_format((float) $compra->total, 2) }}</th>
                    </tr>
                </tfoot>
            </table>
            </div>
        </div>
    </div>
</div>
@endsection
