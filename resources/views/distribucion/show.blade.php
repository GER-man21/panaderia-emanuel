@extends('layouts.app')

@section('title', 'Detalle de entrega')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3 mb-4">
        <div>
            <a href="{{ route('distribucion.index') }}" class="link-secondary text-decoration-none small">
                <i class="bi bi-arrow-left me-1"></i>Volver a distribución
            </a>
            <h3 class="fw-bold mt-2 mb-1">Entrega ENT-{{ str_pad((string) $entrega->id, 6, '0', STR_PAD_LEFT) }}</h3>
            <p class="text-muted mb-0">{{ $entrega->venta->cliente->nombre }}</p>
        </div>
        <span class="badge fs-6 align-self-start
            {{ $entrega->estado === 'Entregada' ? 'text-bg-success' :
                ($entrega->estado === 'Incidencia' ? 'text-bg-danger' :
                ($entrega->estado === 'En camino' ? 'text-bg-primary' : 'text-bg-warning')) }}">
            {{ $entrega->estado }}
        </span>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-semibold mb-0"><i class="bi bi-geo-alt text-primary me-2"></i>Destino</h5>
                </div>
                <div class="card-body px-4">
                    <address class="mb-0">
                        <strong>{{ $entrega->venta->cliente->nombre }}</strong><br>
                        {{ $entrega->direccion_entrega }}<br>
                        @if($entrega->referencia)<span class="text-muted">Referencia: {{ $entrega->referencia }}</span>@endif
                    </address>
                    <hr>
                    <div class="row g-3">
                        <div class="col-sm-6"><div class="small text-muted">Repartidor</div><strong>{{ $entrega->repartidor->name }}</strong></div>
                        <div class="col-sm-6"><div class="small text-muted">Fecha programada</div><strong>{{ $entrega->fecha_programada?->format('d/m/Y') ?? 'Sin fecha' }}</strong></div>
                        <div class="col-sm-6"><div class="small text-muted">Salida</div><strong>{{ $entrega->salida_en?->format('d/m/Y H:i') ?? 'Aún no salió' }}</strong></div>
                        <div class="col-sm-6"><div class="small text-muted">Entregada</div><strong>{{ $entrega->entregada_en?->format('d/m/Y H:i') ?? 'Pendiente' }}</strong></div>
                    </div>
                    @if($entrega->observaciones)
                        <div class="alert alert-light border mt-3 mb-0"><strong>Indicaciones / incidencia:</strong><br>{{ $entrega->observaciones }}</div>
                    @endif
                    @if(auth()->user()->hasPermission('ver_ventas'))
                        <a href="{{ route('ventas.show', $entrega->venta) }}" class="btn btn-sm btn-outline-primary mt-3">
                            Ver venta VEN-{{ str_pad((string) $entrega->venta_id, 6, '0', STR_PAD_LEFT) }}
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-semibold mb-0"><i class="bi bi-arrow-repeat text-primary me-2"></i>Actualizar estado</h5>
                </div>
                <div class="card-body px-4">
                    @if($entrega->estado === 'Entregada')
                        <div class="alert alert-success mb-0"><i class="bi bi-check-circle me-2"></i>La entrega fue completada.</div>
                    @elseif($entrega->estado === 'Cancelada')
                        <div class="alert alert-secondary mb-0">La entrega fue cancelada.</div>
                    @elseif(
                        auth()->user()->hasPermission('gestionar_rutas')
                        || (
                            (int) $entrega->repartidor_id === (int) auth()->id()
                            && auth()->user()->hasPermission('actualizar_estado_entrega')
                        )
                    )
                        @if($entrega->estado === 'Pendiente')
                            <form action="{{ route('distribucion.estado', $entrega) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="estado" value="En camino">
                                <button class="btn btn-primary w-100" type="submit"><i class="bi bi-truck me-1"></i>Marcar salida a ruta</button>
                            </form>
                        @elseif($entrega->estado === 'En camino')
                            <form action="{{ route('distribucion.estado', $entrega) }}" method="POST" class="mb-3">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="estado" value="Entregada">
                                <button class="btn btn-success w-100" type="submit"><i class="bi bi-check2-circle me-1"></i>Confirmar entrega</button>
                            </form>
                            <form action="{{ route('distribucion.estado', $entrega) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="estado" value="Incidencia">
                                <label class="form-label fw-medium">Si no se pudo entregar, describe la incidencia</label>
                                <textarea name="observaciones" class="form-control mb-2" rows="3" maxlength="2000" required>{{ old('observaciones') }}</textarea>
                                <button class="btn btn-outline-danger w-100" type="submit"><i class="bi bi-exclamation-circle me-1"></i>Reportar incidencia</button>
                            </form>
                        @elseif($entrega->estado === 'Incidencia')
                            <p class="text-muted">La entrega tiene una incidencia. Cuando esté lista para reintentar, actualiza el estado.</p>
                            <form action="{{ route('distribucion.estado', $entrega) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="estado" value="En camino">
                                <button class="btn btn-primary w-100" type="submit"><i class="bi bi-arrow-clockwise me-1"></i>Reintentar entrega</button>
                            </form>
                        @endif
                    @else
                        <div class="alert alert-info mb-0">Solo el repartidor asignado puede actualizar el estado de esta entrega.</div>
                    @endif
                    <p class="small text-muted mt-3 mb-0">Los pagos y cobros no se registran desde este módulo.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 pt-4 px-4"><h5 class="fw-semibold mb-0"><i class="bi bi-box-seam text-primary me-2"></i>Productos del pedido</h5></div>
        <div class="card-body px-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light"><tr><th>Producto</th><th class="text-end">Cantidad</th><th>Unidad</th></tr></thead>
                    <tbody>
                        @foreach($entrega->venta->detalles as $detalle)
                            <tr>
                                <td>{{ $detalle->producto->nombre }}</td>
                                <td class="text-end">{{ number_format((float) $detalle->cantidad, 2) }}</td>
                                <td>{{ $detalle->producto->unidad_medida }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
