@extends('layouts.app')

@section('title', 'Movimientos de inventario')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Movimientos de inventario</h3>
            <p class="text-muted mb-0">Historial de entradas y salidas de insumos.</p>
        </div>

        @if(auth()->user()->hasPermission('gestionar_inventario'))
            <a href="{{ route('movimientos.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>
                Registrar movimiento
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Fecha</th>
                            <th>Insumo</th>
                            <th>Tipo</th>
                            <th>Cantidad</th>
                            <th>Stock anterior</th>
                            <th>Stock resultante</th>
                            <th>Usuario</th>
                            <th>Motivo</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($movimientos as $movimiento)
                            <tr>
                                <td>{{ $movimiento->id }}</td>

                                <td>
                                    {{ $movimiento->created_at->format('d/m/Y H:i') }}
                                </td>

                                <td>
                                    {{ $movimiento->insumo->nombre }}
                                </td>

                                <td>
                                    @if($movimiento->tipo === 'entrada')
                                        <span class="badge bg-success">Entrada</span>
                                    @else
                                        <span class="badge bg-danger">Salida</span>
                                    @endif
                                </td>

                                <td>
                                    {{ number_format((float) $movimiento->cantidad, 3) }}
                                </td>

                                <td>
                                    {{ number_format((float) $movimiento->stock_anterior, 3) }}
                                </td>

                                <td>
                                    {{ number_format((float) $movimiento->stock_resultante, 3) }}
                                </td>

                                <td>
                                    {{ $movimiento->usuario->name ?? 'Usuario no disponible' }}
                                </td>

                                <td>
                                    @if($movimiento->compra && auth()->user()->hasPermission('ver_compras'))
                                        <a href="{{ route('compras.show', $movimiento->compra) }}">
                                            {{ $movimiento->motivo }}
                                        </a>
                                    @else
                                        {{ $movimiento->motivo ?: 'Sin motivo' }}
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    Todavía no hay movimientos registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $movimientos->links() }}
            </div>

        </div>
    </div>

</div>

@endsection
