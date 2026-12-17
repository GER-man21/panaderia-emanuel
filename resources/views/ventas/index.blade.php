@extends('layouts.app')

@section('title', 'Ventas')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1"><i class="bi bi-receipt text-primary me-2"></i>Ventas</h3>
            <p class="text-muted mb-0">Ventas confirmadas desde pedidos; el inventario ya fue actualizado.</p>
        </div>
        @if(auth()->user()->hasPermission('ver_pedidos'))
            <a href="{{ route('pedidos.index') }}" class="btn btn-outline-primary"><i class="bi bi-clipboard-check me-1"></i>Ir a pedidos</a>
        @endif
    </div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="card border-0 shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light"><tr><th>Venta</th><th>Fecha</th><th>Cliente</th><th>Pedido</th><th>Pago</th><th class="text-end">Total</th><th class="text-end">Pagado</th><th class="text-end">Saldo</th><th></th></tr></thead>
                <tbody>
                    @forelse($ventas as $venta)
                        @php
                            $pagado = (float) ($venta->pagos_sum_monto ?? 0);
                            $saldo = max(0, round((float) $venta->total - $pagado, 2));
                        @endphp
                        <tr>
                            <td><a href="{{ route('ventas.show', $venta) }}" class="fw-semibold text-decoration-none">VEN-{{ str_pad((string) $venta->id, 6, '0', STR_PAD_LEFT) }}</a></td>
                            <td>{{ $venta->fecha_venta->format('d/m/Y') }}</td>
                            <td>{{ $venta->cliente->nombre }}</td>
                            <td><a href="{{ route('pedidos.show', $venta->pedido) }}">PED-{{ str_pad((string) $venta->pedido_id, 6, '0', STR_PAD_LEFT) }}</a></td>
                            <td><span class="badge {{ $venta->estado_pago === 'Pagada' ? 'text-bg-success' : ($venta->estado_pago === 'Parcial' ? 'text-bg-warning' : 'text-bg-secondary') }}">{{ $venta->estado_pago }}</span></td>
                            <td class="text-end text-nowrap">S/ {{ number_format((float) $venta->total, 2) }}</td>
                            <td class="text-end text-nowrap">S/ {{ number_format($pagado, 2) }}</td>
                            <td class="text-end text-nowrap {{ $saldo > 0 ? 'text-danger fw-semibold' : 'text-success' }}">S/ {{ number_format($saldo, 2) }}</td>
                            <td class="text-end"><a href="{{ route('ventas.show', $venta) }}" class="btn btn-sm btn-outline-primary">Ver</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center text-muted py-5"><i class="bi bi-receipt display-6 d-block mb-2"></i>No hay ventas confirmadas todavía.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $ventas->links() }}
        </div>
    </div>
</div>
@endsection
