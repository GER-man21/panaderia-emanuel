@extends('layouts.app')

@section('title', 'Compras')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1"><i class="bi bi-cart-check text-primary me-2"></i>Compras de insumos</h3>
            <p class="text-muted mb-0">Registro de compras e ingresos al inventario.</p>
        </div>
        <div class="d-grid d-sm-flex gap-2">
            <a href="{{ route('proveedores.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-truck me-1"></i> Proveedores
            </a>
            @if(auth()->user()->hasPermission('gestionar_compras'))
                <a href="{{ route('compras.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i> Registrar compra
                </a>
            @endif
        </div>
    </div>
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center pt-4 px-4">
            <div>
                <h5 class="fw-semibold mb-1">Historial de compras</h5>
                <small class="text-muted">Consulta los comprobantes y montos registrados.</small>
            </div>
            <span class="badge rounded-pill text-bg-light border">{{ $compras->total() }} registros</span>
        </div>
        <div class="card-body px-4">
            <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Compra</th>
                        <th>Fecha</th>
                        <th>Proveedor</th>
                        <th>Comprobante</th>
                        <th>Registrado por</th>
                        <th class="text-end">Total (S/)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($compras as $compra)
                        <tr>
                            <td>
                                <a class="fw-semibold text-decoration-none" href="{{ route('compras.show', $compra) }}">
                                    COMP-{{ str_pad((string) $compra->id, 6, '0', STR_PAD_LEFT) }}
                                </a>
                            </td>
                            <td><span class="text-nowrap">{{ $compra->fecha_compra->format('d/m/Y') }}</span></td>
                            <td>{{ $compra->proveedor->razon_social }}</td>
                            <td>{{ $compra->numero_comprobante ?? '—' }}</td>
                            <td>{{ $compra->usuario->name }}</td>
                            <td class="text-end fw-semibold text-nowrap">S/ {{ number_format((float) $compra->total, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-receipt display-6 text-body-tertiary"></i>
                                <p class="text-muted mt-2 mb-0">Aún no hay compras registradas.</p>
                                @if(auth()->user()->hasPermission('gestionar_compras'))
                                    <a href="{{ route('compras.create') }}" class="btn btn-sm btn-outline-primary mt-3">Registrar primera compra</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            </div>
            {{ $compras->links() }}
        </div>
    </div>
</div>
@endsection
