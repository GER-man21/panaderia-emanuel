@extends('layouts.app')

@section('title', 'Detalle de pedido')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-column flex-md-row justify-content-between gap-3 mb-4">
        <div>
            <a href="{{ route('pedidos.index') }}" class="link-secondary text-decoration-none small"><i class="bi bi-arrow-left me-1"></i>Volver a pedidos</a>
            <h3 class="fw-bold mt-2 mb-1">Pedido PED-{{ str_pad((string) $pedido->id, 6, '0', STR_PAD_LEFT) }}</h3>
            <p class="text-muted mb-0">{{ $pedido->cliente->nombre }} · {{ $pedido->fecha_pedido->format('d/m/Y') }}</p>
        </div>
        <span class="badge align-self-start {{ $pedido->estado === 'Pendiente' ? 'text-bg-warning' : ($pedido->estado === 'Vendido' ? 'text-bg-success' : 'text-bg-secondary') }} fs-6">{{ $pedido->estado }}</span>
    </div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3"><div class="small text-muted">Fecha de entrega</div><strong>{{ $pedido->fecha_entrega?->format('d/m/Y') ?? 'No definida' }}</strong></div>
                <div class="col-md-3"><div class="small text-muted">Registrado por</div><strong>{{ $pedido->usuario->name }}</strong></div>
                <div class="col-md-3"><div class="small text-muted">Productos</div><strong>{{ $pedido->detalles->count() }}</strong></div>
                <div class="col-md-3"><div class="small text-muted">Total</div><strong class="text-primary">S/ {{ number_format((float) $pedido->total, 2) }}</strong></div>
                @if($pedido->observaciones)<div class="col-12"><div class="small text-muted">Observaciones</div>{{ $pedido->observaciones }}</div>@endif
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 pt-4 px-4"><h5 class="fw-semibold mb-0"><i class="bi bi-basket text-primary me-2"></i>Productos solicitados</h5></div>
        <div class="card-body px-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light"><tr><th>Producto</th><th class="text-end">Cantidad</th><th>Unidad</th><th class="text-end">Precio unitario</th><th class="text-end">Subtotal</th></tr></thead>
                    <tbody>
                        @foreach($pedido->detalles as $detalle)
                            <tr>
                                <td>{{ $detalle->producto->nombre }}</td>
                                <td class="text-end">{{ number_format((float) $detalle->cantidad, 2) }}</td>
                                <td>{{ $detalle->producto->unidad_medida }}</td>
                                <td class="text-end text-nowrap">S/ {{ number_format((float) $detalle->precio_unitario, 2) }}</td>
                                <td class="text-end text-nowrap">S/ {{ number_format((float) $detalle->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot><tr class="table-light"><th colspan="4" class="text-end">Total</th><th class="text-end text-primary">S/ {{ number_format((float) $pedido->total, 2) }}</th></tr></tfoot>
                </table>
            </div>

            @if($pedido->estado === 'Pendiente' && auth()->user()->hasPermission('gestionar_pedidos'))
                <div class="alert alert-info small"><i class="bi bi-info-circle me-2"></i>Al confirmar, se comprobará y descontará el inventario de productos terminados.</div>
                <div class="d-flex flex-wrap justify-content-end gap-2">
                    <form action="{{ route('pedidos.cancelar', $pedido) }}" method="POST" onsubmit="return confirm('¿Cancelar este pedido?')">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-outline-danger" type="submit">Cancelar pedido</button>
                    </form>
                    <form action="{{ route('pedidos.venta', $pedido) }}" method="POST" onsubmit="return confirm('¿Confirmar como venta y descontar el stock?')">
                        @csrf
                        <button class="btn btn-primary" type="submit"><i class="bi bi-check2-circle me-1"></i>Confirmar como venta</button>
                    </form>
                </div>
            @elseif($pedido->venta)
                <a href="{{ route('ventas.show', $pedido->venta) }}" class="btn btn-outline-primary">Ver venta VEN-{{ str_pad((string) $pedido->venta->id, 6, '0', STR_PAD_LEFT) }}</a>
            @endif
        </div>
    </div>
</div>
@endsection
