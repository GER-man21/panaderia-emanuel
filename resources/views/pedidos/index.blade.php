@extends('layouts.app')

@section('title', 'Pedidos')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1"><i class="bi bi-clipboard-check text-primary me-2"></i>Pedidos</h3>
            <p class="text-muted mb-0">Los pedidos no descuentan inventario hasta confirmarse como venta.</p>
        </div>
        @if(auth()->user()->hasPermission('gestionar_pedidos'))
            <a href="{{ route('pedidos.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Registrar pedido
            </a>
        @endif
    </div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <div class="card border-0 shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr><th>Pedido</th><th>Fecha</th><th>Entrega</th><th>Cliente</th><th>Estado</th><th class="text-end">Total (S/)</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse($pedidos as $pedido)
                        <tr>
                            <td><a class="fw-semibold text-decoration-none" href="{{ route('pedidos.show', $pedido) }}">PED-{{ str_pad((string) $pedido->id, 6, '0', STR_PAD_LEFT) }}</a></td>
                            <td>{{ $pedido->fecha_pedido->format('d/m/Y') }}</td>
                            <td>{{ $pedido->fecha_entrega?->format('d/m/Y') ?? '—' }}</td>
                            <td>{{ $pedido->cliente->nombre }}</td>
                            <td>
                                <span class="badge {{ $pedido->estado === 'Pendiente' ? 'text-bg-warning' : ($pedido->estado === 'Vendido' ? 'text-bg-success' : 'text-bg-secondary') }}">
                                    {{ $pedido->estado }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">S/ {{ number_format((float) $pedido->total, 2) }}</td>
                            <td class="text-end"><a href="{{ route('pedidos.show', $pedido) }}" class="btn btn-sm btn-outline-primary">Ver</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-5"><i class="bi bi-clipboard display-6 d-block mb-2"></i>No hay pedidos registrados todavía.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $pedidos->links() }}
        </div>
    </div>
</div>
@endsection
