@extends('layouts.app')

@section('title', 'Pagos')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h3 class="fw-bold mb-1"><i class="bi bi-cash-coin text-primary me-2"></i>Pagos</h3>
        <p class="text-muted mb-0">Historial de cobros de ventas registrados en caja.</p>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light"><tr><th>Fecha y hora</th><th>Venta</th><th>Cliente</th><th>Medio</th><th>Referencia</th><th>Usuario</th><th class="text-end">Monto</th></tr></thead>
                <tbody>
                    @forelse($pagos as $pago)
                        <tr>
                            <td class="text-nowrap">{{ $pago->pagado_en->format('d/m/Y H:i') }}</td>
                            <td><a href="{{ route('ventas.show', $pago->venta) }}">VEN-{{ str_pad((string) $pago->venta_id, 6, '0', STR_PAD_LEFT) }}</a></td>
                            <td>{{ $pago->venta->cliente->nombre }}</td>
                            <td><span class="badge {{ $pago->metodo === 'efectivo' ? 'text-bg-success' : 'text-bg-primary' }}">{{ $pago->metodo === 'efectivo' ? 'Efectivo' : 'Yape / Plin' }}</span></td>
                            <td>{{ $pago->referencia ?? '—' }}</td>
                            <td>{{ $pago->usuario->name }}</td>
                            <td class="text-end fw-semibold text-nowrap">S/ {{ number_format((float) $pago->monto, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-5"><i class="bi bi-cash-stack display-6 d-block mb-2"></i>Aún no hay pagos registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $pagos->links() }}
        </div>
    </div>
</div>
@endsection
