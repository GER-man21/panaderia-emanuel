@extends('layouts.app')

@section('title', 'Detalle de orden de producción')

@section('content')
<div class="container-fluid">

    {{-- ENCABEZADO --}}
    <div class="mb-4">
        <a href="{{ route('ordenes-produccion.index') }}"
           class="btn btn-outline-secondary btn-sm mb-3">
            <i class="bi bi-arrow-left"></i> Volver a órdenes
        </a>

        <h3 class="fw-bold mb-1">
            Orden OP-{{ str_pad($orden->id, 4, '0', STR_PAD_LEFT) }}
        </h3>

        <p class="text-muted mb-0">
            Control de producción de Panadería Emanuel.
        </p>
    </div>

    {{-- MENSAJES --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>No se pudo completar la operación:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- INFORMACIÓN GENERAL --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">Producto</small>
                    <h5 class="fw-bold mt-2">
                        {{ $orden->producto->nombre ?? 'Sin producto' }}
                    </h5>
                    <small class="text-muted">
                        {{ $orden->receta->nombre ?? 'Sin receta' }}
                    </small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">Cantidad programada</small>
                    <h3 class="fw-bold mt-2">
                        {{ number_format($orden->cantidad_programada, 2) }}
                        {{ $orden->producto->unidad_medida ?? '' }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">Estado de producción</small>
                    <h5 class="mt-2">
                        @if($orden->estado === 'Pendiente')
                            <span class="badge bg-warning text-dark">Pendiente</span>
                        @elseif($orden->estado === 'En proceso')
                            <span class="badge bg-primary">En proceso</span>
                        @elseif($orden->estado === 'Finalizada')
                            <span class="badge bg-success">Finalizada</span>
                        @else
                            <span class="badge bg-secondary">{{ $orden->estado }}</span>
                        @endif
                    </h5>
                </div>
            </div>
        </div>

    </div>

    {{-- BOTÓN INICIAR PRODUCCIÓN --}}
    @if($orden->estado === 'Pendiente')
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h5 class="fw-bold mb-1">Producción pendiente</h5>
                    <p class="text-muted mb-0">
                        Inicia la orden para comenzar a registrar los insumos utilizados.
                    </p>
                </div>

                <form action="{{ route('ordenes-produccion.iniciar', $orden->id) }}"
                      method="POST">
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-play-circle me-1"></i>
                        Iniciar producción
                    </button>
                </form>
            </div>
        </div>
    @endif

    {{-- RECETA DE REFERENCIA --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-journal-text me-2"></i>
                Receta de referencia
            </h5>
        </div>

        <div class="card-body">
            <p class="text-muted">
                Esta receta sirve como orientación. El panadero debe registrar
                las cantidades que realmente utiliza durante cada producción.
            </p>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Insumo</th>
                            <th>Cantidad de referencia</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orden->receta->detalles ?? [] as $detalle)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $detalle->insumo->nombre ?? 'Insumo no disponible' }}
                                </td>
                                <td>
                                    {{ number_format($detalle->cantidad, 3) }}
                                    {{ $detalle->unidad_medida }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted">
                                    No hay insumos registrados en la receta.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- REGISTRAR CONSUMO REAL --}}
    @if($orden->estado === 'En proceso')
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-basket me-2"></i>
                    Registrar insumos utilizados
                </h5>
            </div>

            <div class="card-body">

                <p class="text-muted">
                    Selecciona cada insumo y escribe la cantidad real utilizada.
                    Puedes registrar varios insumos durante la producción.
                </p>

                <form action="{{ route('ordenes-produccion.consumos.store', $orden->id) }}"
                      method="POST">

                    @csrf

                    <div class="row g-3">

                        <div class="col-md-5">
                            <label class="form-label fw-semibold">
                                Insumo
                            </label>

                            <select name="insumo_id"
                                    class="form-select"
                                    required>
                                <option value="">Seleccionar insumo</option>

                                @foreach($insumos as $insumo)
                                    <option value="{{ $insumo->id }}"
                                        {{ old('insumo_id') == $insumo->id ? 'selected' : '' }}>
                                        {{ $insumo->nombre }}
                                        — Stock: {{ number_format($insumo->stock_actual, 2) }}
                                        {{ $insumo->unidad_medida }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold">
                                Cantidad utilizada
                            </label>

                            <input type="number"
                                   name="cantidad_utilizada"
                                   class="form-control"
                                   min="0.001"
                                   step="0.001"
                                   value="{{ old('cantidad_utilizada') }}"
                                   placeholder="Ej. 25.000"
                                   required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">
                                Observaciones
                            </label>

                            <input type="text"
                                   name="observaciones"
                                   class="form-control"
                                   value="{{ old('observaciones') }}"
                                   placeholder="Opcional">
                        </div>

                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-plus-circle me-1"></i>
                            Registrar consumo
                        </button>
                    </div>

                </form>
            </div>
        </div>
    @endif

    {{-- HISTORIAL DE CONSUMOS REALES --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-clock-history me-2"></i>
                Historial de insumos utilizados
            </h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Insumo</th>
                            <th>Cantidad utilizada</th>
                            <th>Registrado por</th>
                            <th>Fecha y hora</th>
                            <th>Observaciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($orden->consumos as $consumo)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $consumo->insumo->nombre ?? 'Insumo no disponible' }}
                                </td>

                                <td>
                                    {{ number_format($consumo->cantidad_utilizada, 3) }}
                                    {{ $consumo->unidad_medida }}
                                </td>

                                <td>
                                    {{ $consumo->usuario->name ?? 'No disponible' }}
                                </td>

                                <td>
                                    {{ $consumo->created_at->format('d/m/Y H:i') }}
                                </td>

                                <td>
                                    {{ $consumo->observaciones ?: 'Sin observaciones' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Todavía no se registraron consumos para esta orden.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            @if($orden->consumos->isNotEmpty())
                <div class="alert alert-info mb-0">
                    <strong>Total de registros:</strong>
                    {{ $orden->consumos->count() }}
                </div>
            @endif

        </div>
    </div>

    {{-- FINALIZAR PRODUCCIÓN --}}
    @if($orden->estado === 'En proceso')
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-check-circle me-2"></i>
                    Finalizar producción
                </h5>
            </div>

            <div class="card-body">

                <p class="text-muted">
                    Registra la cantidad real de bolsas o unidades obtenidas.
                    Al finalizar, el sistema descontará los insumos utilizados
                    y aumentará el inventario de productos terminados.
                </p>

                <form action="{{ route('ordenes-produccion.finalizar', $orden->id) }}"
                      method="POST"
                      onsubmit="return confirm('¿Estás seguro de finalizar esta producción? Se actualizarán los inventarios.');">

                    @csrf
                    @method('PATCH')

                    <div class="row g-3 align-items-end">

                        <div class="col-md-5">
                            <label class="form-label fw-semibold">
                                Cantidad realmente producida
                            </label>

                            <input type="number"
                                   name="cantidad_producida"
                                   class="form-control"
                                   min="0.01"
                                   step="0.01"
                                   value="{{ old('cantidad_producida') }}"
                                   placeholder="Ej. 20"
                                   required>
                            <small class="text-muted">
                                Unidad: {{ $orden->producto->unidad_medida ?? 'unidad' }}
                            </small>
                        </div>

                        <div class="col-md-4">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle me-1"></i>
                                Finalizar producción
                            </button>
                        </div>

                    </div>

                </form>
            </div>
        </div>
    @endif

    {{-- RESULTADO DE PRODUCCIÓN --}}
    @if($orden->estado === 'Finalizada')
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="alert alert-success mb-0">
                    <h5 class="fw-bold">
                        <i class="bi bi-check-circle me-2"></i>
                        Producción finalizada correctamente
                    </h5>

                    <p class="mb-0">
                        Cantidad producida:
                        <strong>
                            {{ number_format($orden->cantidad_producida, 2) }}
                            {{ $orden->producto->unidad_medida ?? '' }}
                        </strong>
                    </p>
                </div>
            </div>
        </div>
    @endif

    {{-- INFORMACIÓN DE LA ORDEN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <h5 class="fw-bold mb-3">Información de la orden</h5>

            <p class="mb-2">
                <strong>Fecha programada:</strong>
                {{ $orden->fecha_programada?->format('d/m/Y') }}
            </p>

            <p class="mb-2">
                <strong>Registrada por:</strong>
                {{ $orden->usuario->name ?? 'No disponible' }}
            </p>

            <p class="mb-2">
                <strong>Inicio:</strong>
                {{ $orden->fecha_inicio?->format('d/m/Y H:i') ?? 'Sin iniciar' }}
            </p>

            <p class="mb-2">
                <strong>Finalización:</strong>
                {{ $orden->fecha_fin?->format('d/m/Y H:i') ?? 'Sin finalizar' }}
            </p>

            <p class="mb-0">
                <strong>Observaciones:</strong>
                {{ $orden->observaciones ?: 'Sin observaciones' }}
            </p>

        </div>
    </div>

</div>
@endsection
